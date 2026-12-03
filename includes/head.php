	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if ($offline): ?>
	<meta name="referrer" content="no-referrer">
	<meta http-equiv="Content-Security-Policy" content="default-src 'none'; script-src 'unsafe-inline'; style-src 'unsafe-inline'; connect-src <?= !empty($allowLocalConnections) ? "'self'" : "'none'" ?>; form-action 'none'; base-uri 'none'">
<?php endif; ?>
	<style>
		.back-link {
			display: inline-flex;
			align-items: center;
			gap: 0.5rem;
			margin-bottom: 1.5rem;
			padding: 0.75rem 1.25rem;
			border: 1px solid #fed7aa;
			border-radius: 1rem;
			background: #fff7ed;
			color: #9a3412;
			font-size: 0.875rem;
			font-weight: 600;
			text-decoration: none;
		}
		.back-link:hover { background: #ffedd5; }
		.back-link:focus-visible { outline: 2px solid #c2410c; outline-offset: 3px; }
	</style>
	<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
<?php if (!$offline): ?>
	<link rel="preconnect" href="https://fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=sora:400,500,600,700" rel="stylesheet" />
	<script src="https://cdn.tailwindcss.com"></script>
<?php if ($useAlpine): ?>
	<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<?php endif; ?>
	<script>
		tailwind.config = {
			theme: {
				extend: {
					fontFamily: {
						sans: ['Sora', 'sans-serif'],
					},
					colors: {
						canvas: '#f4efe7',
						ink: '#1f2937',
						accent: '#c2410c',
						accentSoft: '#fed7aa',
						panel: '#fffaf3',
					},
					boxShadow: {
						card: '0 24px 60px rgba(31, 41, 55, 0.12)',
					},
				},
			},
		};
	</script>
<?php endif; ?>
