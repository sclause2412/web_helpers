<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/head.php'; ?>
<?= $pageHead ?>
</head>
<body<?php if (!$offline): ?> class="min-h-screen bg-canvas font-sans text-ink"<?php endif; ?>>
<?php if (!$offline): ?>
	<div class="relative overflow-hidden">
<?php require __DIR__ . '/backdrop.php'; ?>
<?= $pageContent ?>
	</div>
<?php else: ?>
<?= $pageContent ?>
<?php endif; ?>
</body>
</html>
