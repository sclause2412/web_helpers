<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Web Helpers</title>
	<link rel="preconnect" href="https://fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=sora:400,500,600,700" rel="stylesheet" />
	<script src="https://cdn.tailwindcss.com"></script>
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
</head>
<body class="min-h-screen bg-canvas font-sans text-ink">
	<div class="relative overflow-hidden">
		<div class="absolute inset-x-0 top-0 h-64 bg-gradient-to-br from-accentSoft via-transparent to-canvas"></div>
		<div class="absolute -left-24 top-24 h-56 w-56 rounded-full bg-accent/10 blur-3xl"></div>
		<div class="absolute -right-16 top-40 h-64 w-64 rounded-full bg-amber-200/40 blur-3xl"></div>

		<main class="relative mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
			<section class="rounded-[2rem] border border-white/70 bg-panel/90 p-6 shadow-card backdrop-blur sm:p-8 lg:p-10">
				<div class="max-w-2xl">
					<p class="text-sm font-semibold uppercase tracking-[0.3em] text-accent">Web development utilities</p>
					<h1 class="mt-3 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Web Helpers</h1>
					<p class="mt-4 text-sm leading-6 text-slate-600 sm:text-base">
						A small collection of client-side tools for everyday web development.
					</p>
				</div>

				<div class="mt-8 grid gap-5 sm:grid-cols-2">
					<a href="color.php" class="group flex flex-col rounded-[1.5rem] border border-orange-100 bg-white/80 p-6 shadow-sm transition hover:border-accent hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100">
						<span class="text-xs font-semibold uppercase tracking-[0.2em] text-accent">Color utility</span>
						<h2 class="mt-3 text-xl font-semibold text-ink">Color Scheme Finder</h2>
						<p class="mt-3 flex-1 text-sm leading-6 text-slate-600">Find the closest colors across nine color palettes using ten color-distance models.</p>
						<span class="mt-6 text-sm font-semibold text-accent">Open color finder &rarr;</span>
					</a>

					<a href="svg.php" class="group flex flex-col rounded-[1.5rem] border border-orange-100 bg-white/80 p-6 shadow-sm transition hover:border-accent hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100">
						<span class="text-xs font-semibold uppercase tracking-[0.2em] text-accent">SVG utility</span>
						<h2 class="mt-3 text-xl font-semibold text-ink">SVG Path Optimizer</h2>
						<p class="mt-3 flex-1 text-sm leading-6 text-slate-600">Optimize SVG path data, optionally round numeric values, and preview or copy the result.</p>
						<span class="mt-6 text-sm font-semibold text-accent">Open SVG optimizer &rarr;</span>
					</a>

					<a href="sort.php" class="group flex flex-col rounded-[1.5rem] border border-orange-100 bg-white/80 p-6 shadow-sm transition hover:border-accent hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100">
						<span class="text-xs font-semibold uppercase tracking-[0.2em] text-accent">Puzzle solver</span>
						<h2 class="mt-3 text-xl font-semibold text-ink">Water Sort Puzzle Solver</h2>
						<p class="mt-3 flex-1 text-sm leading-6 text-slate-600">Solve water sort puzzles or find moves that reveal hidden color layers.</p>
						<span class="mt-6 text-sm font-semibold text-accent">Open puzzle solver &rarr;</span>
					</a>

					<a href="totp.php" class="group flex flex-col rounded-[1.5rem] border border-orange-100 bg-white/80 p-6 shadow-sm transition hover:border-accent hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100">
						<span class="text-xs font-semibold uppercase tracking-[0.2em] text-accent">Authentication utility</span>
						<h2 class="mt-3 text-xl font-semibold text-ink">TOTP Tester</h2>
						<p class="mt-3 flex-1 text-sm leading-6 text-slate-600">Calculate and refresh time-based one-time passwords from a Base32 secret entirely in your browser.</p>
						<span class="mt-6 text-sm font-semibold text-accent">Open TOTP tester &rarr;</span>
					</a>
				</div>
			</section>
		</main>
	</div>
</body>
</html>
