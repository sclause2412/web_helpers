<?php
$pageTitle = 'Web Helpers';
$offline = false;
$useAlpine = false;
$pageHead = '';
ob_start();
?>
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
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/../includes/layout.php';
