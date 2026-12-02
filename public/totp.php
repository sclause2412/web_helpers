<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="referrer" content="no-referrer">
	<meta http-equiv="Content-Security-Policy" content="default-src 'none'; script-src 'unsafe-inline'; style-src 'unsafe-inline'; connect-src 'none'; form-action 'none'; base-uri 'none'">
	<title>TOTP Tester</title>
	<style>
		:root {
			color-scheme: light;
			font-family: 'Sora', system-ui, sans-serif;
			color: #1f2937;
			background: #f4efe7;
		}
		* { box-sizing: border-box; }
		body { margin: 0; min-height: 100vh; }
		.backdrop {
			min-height: 100vh;
			background: radial-gradient(circle at 0% 15%, #c2410c15, transparent 25rem),
				radial-gradient(circle at 100% 25%, #fde68a66, transparent 25rem),
				linear-gradient(135deg, #fed7aa, transparent 22rem);
		}
		main { position: relative; max-width: 1152px; margin: auto; padding: 40px 24px; }
		.card {
			padding: 40px;
			border: 1px solid #ffffffb3;
			border-radius: 32px;
			background: #fffaf3e6;
			box-shadow: 0 24px 60px #1f29371f;
		}
		.eyebrow { color: #c2410c; font-size: 14px; font-weight: 600; letter-spacing: .3em; text-transform: uppercase; }
		h1 { margin: 12px 0 16px; font-size: 36px; font-weight: 600; letter-spacing: -.025em; }
		h2 { margin: 0 0 20px; font-size: 14px; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; }
		p { font-size: 14px; line-height: 1.7; color: #475569; }
		.intro { margin-bottom: 32px; max-width: 720px; font-size: 16px; }
		.grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 24px; }
		.panel { padding: 24px; border: 1px solid #ffedd5; border-radius: 24px; background: #ffffffcc; }
		label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 500; color: #334155; }
		input {
			width: 100%;
			padding: 12px 16px;
			border: 1px solid #fed7aa;
			border-radius: 16px;
			background: white;
			color: #1f2937;
			font: inherit;
			font-size: 14px;
			outline: none;
			box-shadow: 0 1px 2px #0000000d;
		}
		input:focus { border-color: #c2410c; box-shadow: 0 0 0 4px #ffedd5; }
		.secret { font-family: ui-monospace, monospace; }
		.hint { margin: 8px 0 20px; font-size: 12px; }
		.settings { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
		button {
			margin-top: 20px;
			padding: 12px 20px;
			border: 1px solid #fed7aa;
			border-radius: 16px;
			background: #fff7ed;
			color: #9a3412;
			font: inherit;
			font-size: 14px;
			font-weight: 600;
			cursor: pointer;
		}
		button:hover { background: #ffedd5; }
		button:focus-visible { outline: 2px solid #c2410c; outline-offset: 3px; }
		.result { display: flex; flex-direction: column; justify-content: center; text-align: center; }
		.code {
			display: block;
			margin: 12px 0 24px;
			font-family: ui-monospace, monospace;
			font-size: clamp(32px, 5vw, 52px);
			font-weight: 700;
			letter-spacing: .08em;
			color: #c2410c;
			font-variant-numeric: tabular-nums;
			overflow-wrap: anywhere;
		}
		progress { display: block; width: 100%; height: 8px; border: 0; border-radius: 8px; overflow: hidden; background: #ffedd5; }
		progress::-webkit-progress-bar { background: #ffedd5; }
		progress::-webkit-progress-value { background: #c2410c; }
		progress::-moz-progress-bar { background: #c2410c; }
		.countdown { min-height: 24px; font-variant-numeric: tabular-nums; }
		.error { margin: 20px 0 0; padding: 12px 16px; border-radius: 16px; background: #fef2f2; color: #b91c1c; }
		[hidden] { display: none !important; }
		.privacy { margin: 24px 0 0; }
		@media (max-width: 760px) {
			main { padding: 24px 16px; }
			.card { padding: 24px; }
			h1 { font-size: 30px; }
			.grid { grid-template-columns: 1fr; }
		}
		@media (max-width: 380px) {
			.settings { grid-template-columns: 1fr; }
			.panel { padding: 16px; }
		}
	</style>
</head>
<body>
	<div class="backdrop">
		<main>
			<section class="card" aria-labelledby="title">
				<div class="eyebrow">Authentication Tool</div>
				<h1 id="title">TOTP Tester</h1>
				<p class="intro">Test time-based one-time codes directly in your browser. Enter your secret key: the current code is calculated automatically and continuously refreshed.</p>
				<div class="grid">
					<section class="panel" aria-labelledby="configuration-title">
						<h2 id="configuration-title">Configuration</h2>
						<form id="configuration" autocomplete="off">
							<label for="secret">Secret Key / Hash Code (Base32)</label>
							<input id="secret" class="secret" type="text" placeholder="JBSWY3DPEHPK3PXP" autocomplete="off" spellcheck="false" autocapitalize="off" aria-describedby="secret-hint">
							<p id="secret-hint" class="hint">The Base32 secret from your TOTP setup, not a password or a generated one-time code. Spaces and lowercase letters are allowed.</p>
							<div class="settings">
								<div>
									<label for="digits">Code Length</label>
									<input id="digits" type="number" min="6" max="8" step="1" value="6" aria-describedby="digits-hint">
									<p id="digits-hint" class="hint">6 to 8 digits, default: 6.</p>
								</div>
								<div>
									<label for="period">Duration (Seconds)</label>
									<input id="period" type="number" min="1" step="1" value="30" aria-describedby="period-hint">
									<p id="period-hint" class="hint">A positive integer, default: 30.</p>
								</div>
							</div>
							<button id="clear" type="button">Clear Inputs</button>
						</form>
					</section>
					<section class="panel result" aria-labelledby="result-title">
						<h2 id="result-title">Current TOTP Code</h2>
						<output id="code" class="code" for="secret digits period" aria-live="polite" aria-atomic="true">------</output>
						<progress id="progress" max="1" value="0" aria-label="Remaining Validity"></progress>
						<p id="countdown" class="countdown">Please enter a Base32 secret key.</p>
						<p class="hint">TOTP according to RFC 6238 &middot; HMAC-SHA-1<br>Your computer's clock must be accurate.</p>
					</section>
				</div>
				<p id="error" class="error" role="alert" hidden></p>
				<p class="privacy">Entirely local: no network requests, cookies, browser storage or external libraries. The secret key stays only in this page's memory. Use test keys whenever possible.</p>
				<noscript><p class="error">Please enable JavaScript to calculate TOTP codes.</p></noscript>
			</section>
		</main>
	</div>
	<script>
		function decodeBase32(input) {
			const normalized = input.replace(/\s/g, '').toUpperCase();
			if (!/^[A-Z2-7]+=*$/.test(normalized)) {
				throw new Error('The secret key must contain Base32 characters (A-Z and 2-7, optionally followed by = padding).');
			}
			const text = normalized.replace(/=+$/, '');
			const remainder = text.length % 8;
			const padding = { 0: 0, 2: 6, 4: 4, 5: 3, 7: 1 };
			if (!(remainder in padding) || (normalized.length !== text.length && normalized.length - text.length !== padding[remainder])) {
				throw new Error('The Base32 secret key has an invalid length or padding.');
			}
			const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
			const bytes = [];
			let buffer = 0;
			let bits = 0;
			for (const character of text) {
				buffer = (buffer << 5) | alphabet.indexOf(character);
				bits += 5;
				if (bits >= 8) {
					bits -= 8;
					bytes.push((buffer >> bits) & 255);
					buffer &= (1 << bits) - 1;
				}
			}
			if (buffer !== 0) {
				throw new Error('The Base32 secret key has invalid trailing bits. Please check your input.');
			}
			return new Uint8Array(bytes);
		}

		async function generateTotp(key, counter, digits) {
			const message = new ArrayBuffer(8);
			const view = new DataView(message);
			view.setUint32(0, Math.floor(counter / 0x100000000));
			view.setUint32(4, counter % 0x100000000);
			const digest = new Uint8Array(await crypto.subtle.sign('HMAC', key, message));
			const offset = digest[digest.length - 1] & 15;
			const binary = ((digest[offset] & 127) << 24) | (digest[offset + 1] << 16) |
				(digest[offset + 2] << 8) | digest[offset + 3];
			return String(binary % (10 ** digits)).padStart(digits, '0');
		}

		(() => {
			const form = document.getElementById('configuration');
			const secret = document.getElementById('secret');
			const digits = document.getElementById('digits');
			const period = document.getElementById('period');
			const code = document.getElementById('code');
			const progress = document.getElementById('progress');
			const countdown = document.getElementById('countdown');
			const error = document.getElementById('error');
			let key = null;
			let configuration = null;
			let revision = 0;
			let generatedCounter = null;

			function clearOutput() {
				code.textContent = '------';
				progress.value = 0;
				countdown.textContent = 'Please enter a Base32 secret key.';
			}

			function showError(message) {
				clearOutput();
				countdown.textContent = 'No code available.';
				error.textContent = message;
				error.hidden = false;
			}

			async function configure() {
				const currentRevision = ++revision;
				key = null;
				configuration = null;
				generatedCounter = null;
				error.hidden = true;
				error.textContent = '';
				clearOutput();
				if (!secret.value.trim()) return;
				try {
					const length = Number(digits.value);
					const seconds = Number(period.value);
					if (!Number.isInteger(length) || length < 6 || length > 8) {
						throw new Error('The code length must be an integer between 6 and 8.');
					}
					if (!Number.isSafeInteger(seconds) || seconds < 1) {
						throw new Error('The duration must be a positive, safely representable integer in seconds.');
					}
					const bytes = decodeBase32(secret.value);
					if (!globalThis.crypto?.subtle) {
						throw new Error('Web Crypto is unavailable. Please open the file directly in a current browser or use HTTPS or localhost.');
					}
					countdown.textContent = 'Calculating code...';
					const importedKey = await crypto.subtle.importKey(
						'raw', bytes, { name: 'HMAC', hash: 'SHA-1' }, false, ['sign']
					);
					if (currentRevision !== revision) return;
					key = importedKey;
					configuration = { digits: length, period: seconds };
					update();
				} catch (cause) {
					if (currentRevision !== revision) return;
					showError(`Could not calculate TOTP: ${cause.message}`);
				}
			}

			async function update() {
				if (!key || !configuration) return;
				const now = Date.now() / 1000;
				const counter = Math.floor(now / configuration.period);
				const remaining = configuration.period - (now % configuration.period);
				progress.value = remaining / configuration.period;
				countdown.textContent = `Valid for ${Math.ceil(remaining)} more seconds`;
				if (counter === generatedCounter) return;
				const currentRevision = revision;
				const currentConfiguration = configuration;
				generatedCounter = counter;
				code.textContent = '------';
				try {
					const result = await generateTotp(key, counter, currentConfiguration.digits);
					// Ignore results from replaced inputs or an already expired time step.
					if (currentRevision !== revision) return;
					if (Math.floor(Date.now() / 1000 / currentConfiguration.period) !== counter) {
						generatedCounter = null;
						update();
						return;
					}
					code.textContent = result;
				} catch (cause) {
					if (currentRevision !== revision) return;
					key = null;
					showError(`Could not calculate TOTP: ${cause.message}`);
				}
			}

			function reset() {
				form.reset();
				secret.value = '';
				configure();
			}

			form.addEventListener('submit', event => event.preventDefault());
			form.addEventListener('input', configure);
			document.getElementById('clear').addEventListener('click', reset);
			document.addEventListener('visibilitychange', () => {
				if (!document.hidden) update();
			});
			window.addEventListener('pagehide', reset);
			window.addEventListener('pageshow', reset);
			setInterval(update, 200);
			reset();
		})();
	</script>
</body>
</html>
