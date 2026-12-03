<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function respond($status, $data) {
	http_response_code($status);
	echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
	exit;
}

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'POST') {
	header('Allow: GET, POST');
	respond(405, ['error' => 'Method not allowed.']);
}

$input = null;
if ($method === 'POST') {
	if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest' ||
		stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
		respond(400, ['error' => 'Invalid request.']);
	}
	$body = file_get_contents('php://input', false, null, 0, 8193);
	if ($body === false || strlen($body) > 8192) {
		respond(400, ['error' => 'Invalid request body.']);
	}
	$input = json_decode($body, true);
	if (!is_array($input) || !isset($input['action']) || !is_string($input['action'])) {
		respond(400, ['error' => 'Invalid request body.']);
	}
	if ($input['action'] === 'save') {
		if (!isset($input['name'], $input['secret']) || !is_string($input['name']) ||
			!is_string($input['secret']) || trim($input['name']) === '' ||
			strlen($input['name']) > 800 || strlen($input['secret']) > 1024) {
			respond(400, ['error' => 'A name and a valid Base32 secret are required.']);
		}
		if (!isset($input['digits'], $input['period']) || !is_int($input['digits']) ||
			$input['digits'] < 6 || $input['digits'] > 8 || !is_int($input['period']) ||
			$input['period'] < 1 || $input['period'] > 9007199254740991) {
			respond(400, ['error' => 'Invalid code length or duration.']);
		}
		$normalized = strtoupper(preg_replace('/\s/', '', $input['secret']));
		$text = rtrim($normalized, '=');
		$padding = [0 => 0, 2 => 6, 4 => 4, 5 => 3, 7 => 1];
		$remainder = strlen($text) % 8;
		$paddingLength = strlen($normalized) - strlen($text);
		if (!preg_match('/^[A-Z2-7]+=*$/D', $normalized) || !isset($padding[$remainder]) ||
			($paddingLength !== 0 && $paddingLength !== $padding[$remainder]) ||
			(strpos('ABCDEFGHIJKLMNOPQRSTUVWXYZ234567', substr($text, -1)) & ((1 << ((strlen($text) * 5) % 8)) - 1)) !== 0) {
			respond(400, ['error' => 'The secret is not valid Base32.']);
		}
	} elseif ($input['action'] === 'delete') {
		if (!isset($input['name']) || !is_string($input['name']) ||
			trim($input['name']) === '' || strlen($input['name']) > 800) {
			respond(400, ['error' => 'Invalid key selection.']);
		}
		$input['name'] = trim($input['name']);
	} else {
		respond(400, ['error' => 'Invalid action.']);
	}
}

$directory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage';
$path = $directory . DIRECTORY_SEPARATOR . 'totp.json';
$lock = null;
$temporary = null;
$status = 200;
$result = null;
try {
	if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
		throw new RuntimeException('Cannot create storage directory.');
	}
	$lock = @fopen($directory . DIRECTORY_SEPARATOR . 'totp.lock', 'c');
	if ($lock === false || !flock($lock, LOCK_EX)) {
		throw new RuntimeException('Cannot lock storage.');
	}
	$keys = [];
	if (file_exists($path)) {
		$json = @file_get_contents($path);
		if ($json === false) throw new RuntimeException('Cannot read storage.');
		$stored = json_decode($json, false, 512, JSON_THROW_ON_ERROR);
		if (!is_array($stored) && !is_object($stored)) {
			throw new RuntimeException('Invalid storage format.');
		}
		foreach ($stored as $storedName => $entry) {
			if (!is_object($entry)) throw new RuntimeException('Invalid storage entry.');
			$item = (array) $entry;
			$name = is_array($stored) ? ($item['name'] ?? null) : (string) $storedName;
			if (!is_string($name) || trim($name) !== $name || $name === '' || strlen($name) > 800 ||
				!isset($item['secret']) || !is_string($item['secret'])) {
				throw new RuntimeException('Invalid storage entry.');
			}
			if (!array_key_exists('digits', $item)) $item['digits'] = 6;
			if (!array_key_exists('period', $item)) $item['period'] = 30;
			if (!is_int($item['digits']) || $item['digits'] < 6 || $item['digits'] > 8 ||
				!is_int($item['period']) || $item['period'] < 1 || $item['period'] > 9007199254740991) {
				throw new RuntimeException('Invalid stored TOTP settings.');
			}
			$entry = ['name' => $name, 'secret' => $item['secret'], 'digits' => $item['digits'], 'period' => $item['period']];
			$existing = null;
			foreach ($keys as $key) {
				if ($key['name'] === $name) {
					$existing = $key;
					break;
				}
			}
			if ($existing !== null && $existing !== $entry) {
				throw new DomainException('Conflicting saved entries share a name; resolve them in storage/totp.json.');
			}
			if ($existing === null) $keys[] = $entry;
		}
	}
	if ($method === 'POST') {
		if ($input['action'] === 'save') {
			$entry = [
				'name' => trim($input['name']), 'secret' => $input['secret'],
				'digits' => $input['digits'], 'period' => $input['period']
			];
			$found = false;
			foreach ($keys as $index => $key) {
				if ($key['name'] === $entry['name']) {
					$keys[$index] = $entry;
					$found = true;
					break;
				}
			}
			if (!$found) $keys[] = $entry;
		} else {
			$remaining = array_values(array_filter($keys, function ($item) use ($input) {
				return $item['name'] !== $input['name'];
			}));
			if (count($remaining) === count($keys)) {
				$status = 404;
				$result = ['error' => 'Saved key not found.'];
			} else {
				$keys = $remaining;
			}
		}
		if ($status === 200) {
			$stored = new stdClass();
			foreach ($keys as $item) {
				$stored->{$item['name']} = ['secret' => $item['secret'], 'digits' => $item['digits'], 'period' => $item['period']];
			}
			$encoded = json_encode($stored, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
			$temporary = @tempnam($directory, 'totp-');
			if ($temporary === false || @file_put_contents($temporary, $encoded) !== strlen($encoded) ||
				!@rename($temporary, $path)) {
				throw new RuntimeException('Cannot write storage.');
			}
			$temporary = null;
		}
	}
} catch (DomainException $exception) {
	$status = 409;
	$result = ['error' => $exception->getMessage()];
} catch (Throwable $exception) {
	error_log('TOTP storage error: ' . $exception->getMessage());
	$status = 500;
	$result = ['error' => 'Storage is unavailable or invalid. Check the server logs and storage permissions.'];
} finally {
	if (is_string($temporary) && file_exists($temporary)) @unlink($temporary);
	if (is_resource($lock)) {
		flock($lock, LOCK_UN);
		fclose($lock);
	}
}
respond($status, $result ?? $keys);
