<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>SVG Path Optimizer</title>
	<link rel="preconnect" href="https://fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=sora:400,500,600,700" rel="stylesheet" />
	<script src="https://cdn.tailwindcss.com"></script>
	<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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

		function svgPathOptimizer() {
			return {
				input: '',
				output: '',
				precision: 'keep',
				copyLabel: 'Copy output',
				previewBox: '0 0 100 100',
				previewViewBoxLabel: '0 0 100 100',
				previewReady: false,
				previewError: '',
				previewMode: 'stroke-fill',
				previewColor: '#c2410c',
				previewSize: 'auto',
				resizeObserver: null,

				init() {
					this.setupPreviewObserver();
					this.optimize();
					this.$watch('input', () => this.optimize());
					this.$watch('precision', () => this.optimize());
					this.$watch('previewSize', () => this.updatePreview());
				},

				destroy() {
					if (this.resizeObserver) {
						this.resizeObserver.disconnect();
					}
				},

				optimize() {
					const tokens = this.tokenize(this.input);
					const optimized = [];
					let previousType = null;

					for (const token of tokens) {
						if (token.type === 'number') {
							const value = this.precision === 'keep'
								? token.value
								: this.formatNumber(token.value, Number(this.precision));

							if (value === '') {
								continue;
							}

							if (previousType === 'number') {
								optimized.push(' ');
							}

							optimized.push(value);
							previousType = 'number';
							continue;
						}

						optimized.push(token.value);
						previousType = token.type;
					}

					this.output = optimized.join('');
					this.updatePreview();
				},

				tokenize(source) {
					const commandPattern = /^[AaCcHhLlMmQqSsTtVvZz]$/;
					const numberPattern = /^[+-]?(?:\d*\.\d+|\d+\.?)(?:[eE][+-]?\d+)?/;
					const tokens = [];
					let index = 0;

					while (index < source.length) {
						const current = source[index];

						if (/\s|,/.test(current)) {
							index += 1;
							continue;
						}

						if (commandPattern.test(current)) {
							tokens.push({ type: 'command', value: current });
							index += 1;
							continue;
						}

						const numberMatch = source.slice(index).match(numberPattern);

						if (numberMatch) {
							tokens.push({ type: 'number', value: numberMatch[0] });
							index += numberMatch[0].length;
							continue;
						}

						tokens.push({ type: 'literal', value: current });
						index += 1;
					}

					return tokens;
				},

				formatNumber(rawValue, precision) {
					const numericValue = Number(rawValue);

					if (!Number.isFinite(numericValue)) {
						return rawValue;
					}

					const rounded = numericValue.toFixed(precision);

					if (precision === 0) {
						return String(Number(rounded));
					}

					return rounded
						.replace(/(?:\.0+|(?:(\.[0-9]*?)0+))$/, '$1')
						.replace(/\.$/, '')
						.replace(/^-0$/, '0');
				},

				async copyOutput() {
					if (!this.output) {
						this.copyLabel = 'Nothing to copy';
						window.setTimeout(() => {
							this.copyLabel = 'Copy output';
						}, 1600);
						return;
					}

					try {
						if (navigator.clipboard && window.isSecureContext) {
							await navigator.clipboard.writeText(this.output);
						} else {
							const ghostField = document.createElement('textarea');
							ghostField.value = this.output;
							ghostField.setAttribute('readonly', 'readonly');
							ghostField.style.position = 'absolute';
							ghostField.style.left = '-9999px';
							document.body.appendChild(ghostField);
							ghostField.select();
							document.execCommand('copy');
							document.body.removeChild(ghostField);
						}

						this.copyLabel = 'Copied';
					} catch (error) {
						this.copyLabel = 'Copy failed';
					}

					window.setTimeout(() => {
						this.copyLabel = 'Copy output';
					}, 1600);
				},

				updatePreview() {
					const pathData = this.output.trim();

					if (!pathData) {
						this.previewReady = false;
						this.previewError = '';
						this.previewBox = '0 0 100 100';
						return;
					}

					this.$nextTick(() => {
						try {
							const svgNamespace = 'http://www.w3.org/2000/svg';
							const svg = this.$refs.measurementCanvas;
							const previewFrame = this.$refs.previewFrame;
							const samplePath = document.createElementNS(svgNamespace, 'path');

							svg.replaceChildren(samplePath);
							samplePath.setAttribute('d', pathData);

							const box = samplePath.getBBox();
							const maxDimension = Math.max(box.width, box.height, 1);
							const padding = this.previewSize === 'auto'
								? Math.max(maxDimension * 0.08, 4)
								: 0;
							const contentWidth = (box.width || 1) + padding * 2;
							const contentHeight = (box.height || 1) + padding * 2;
							let viewWidth = contentWidth;
							let viewHeight = contentHeight;

							if (previewFrame) {
								const frameBox = previewFrame.getBoundingClientRect();
								const frameBorder = this.previewSize === 'auto' ? 0 : 4;
								const frameWidth = Math.max(frameBox.width - frameBorder, 1);
								const frameHeight = Math.max(frameBox.height - frameBorder, 1);
								const frameAspect = frameWidth > 0 && frameHeight > 0
									? frameWidth / frameHeight
									: 1;
								const contentAspect = contentWidth / contentHeight;

								if (contentAspect > frameAspect) {
									viewHeight = viewWidth / frameAspect;
								} else {
									viewWidth = viewHeight * frameAspect;
								}
							}

							const viewX = box.x - padding - (viewWidth - contentWidth) / 2;
							const viewY = box.y - padding - (viewHeight - contentHeight) / 2;

							this.previewBox = [viewX, viewY, viewWidth, viewHeight].join(' ');
							this.previewReady = true;
							this.previewError = '';
						} catch (error) {
							this.previewReady = false;
							this.previewError = 'Preview unavailable for the current path data.';
						}
					});
				},

				setupPreviewObserver() {
					this.$nextTick(() => {
						const previewFrame = this.$refs.previewFrame;

						if (!previewFrame || typeof ResizeObserver === 'undefined') {
							return;
						}

						this.resizeObserver = new ResizeObserver(() => {
							if (this.output.trim()) {
								this.updatePreview();
							}
						});

						this.resizeObserver.observe(previewFrame);
					});
				},

				previewFillColor() {
					if (this.previewMode === 'stroke') {
						return 'none';
					}

					if (this.previewMode === 'filled') {
						return this.previewColor;
					}

					return this.hexToRgba(this.previewColor, 0.2);
				},

				previewStrokeColor() {
					if (this.previewMode === 'filled') {
						return 'none';
					}

					return this.previewColor;
				},

				hexToRgba(hex, alpha) {
					const normalized = hex.replace('#', '');

					if (!/^[0-9a-fA-F]{6}$/.test(normalized)) {
						return `rgba(194, 65, 12, ${alpha})`;
					}

					const red = Number.parseInt(normalized.slice(0, 2), 16);
					const green = Number.parseInt(normalized.slice(2, 4), 16);
					const blue = Number.parseInt(normalized.slice(4, 6), 16);

					return `rgba(${red}, ${green}, ${blue}, ${alpha})`;
				},

				previewFrameClass() {
					if (this.previewSize === 'auto') {
						return 'h-full w-full';
					}

					return 'shrink-0';
				},

				previewFrameStyle() {
					if (this.previewSize === 'auto') {
						return {};
					}

					const innerSize = Number(this.previewSize);
					const safeSize = Number.isFinite(innerSize) && innerSize > 0 ? innerSize : 32;

					return {
						width: `${safeSize}px`,
						height: `${safeSize}px`,
						boxSizing: 'content-box',
						borderWidth: '2px',
						borderStyle: 'solid',
						borderColor: '#fb923c',
						background: '#ffffff',
					};
				},
			};
		}
	</script>
</head>
<body class="min-h-screen bg-canvas font-sans text-ink">
	<div class="relative overflow-hidden">
		<div class="absolute inset-x-0 top-0 h-64 bg-gradient-to-br from-accentSoft via-transparent to-canvas"></div>
		<div class="absolute -left-24 top-24 h-56 w-56 rounded-full bg-accent/10 blur-3xl"></div>
		<div class="absolute -right-16 top-40 h-64 w-64 rounded-full bg-amber-200/40 blur-3xl"></div>

		<main class="relative mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8" x-data="svgPathOptimizer()">
			<section class="rounded-[2rem] border border-white/70 bg-panel/90 p-6 shadow-card backdrop-blur sm:p-8 lg:p-10">
				<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
					<div class="max-w-2xl">
						<p class="text-sm font-semibold uppercase tracking-[0.3em] text-accent">Client-side SVG utility</p>
						<h1 class="mt-3 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Optimize SVG path strings instantly</h1>
						<p class="mt-4 text-sm leading-6 text-slate-600 sm:text-base">
							Paste path data into the upper field. The lower field updates automatically by removing unnecessary separators and optionally rounding numeric values.
						</p>
					</div>

					<label class="block min-w-52">
						<span class="mb-2 block text-sm font-medium text-slate-700">Precision</span>
						<select
							x-model="precision"
							class="w-full rounded-2xl border border-orange-200 bg-white px-4 py-3 text-sm font-medium text-slate-800 shadow-sm outline-none transition focus:border-accent focus:ring-4 focus:ring-orange-100"
						>
							<option value="keep">No change</option>
							<option value="0">0 decimal digits</option>
							<option value="1">1 decimal digit</option>
							<option value="2">2 decimal digits</option>
							<option value="3">3 decimal digits</option>
							<option value="4">4 decimal digits</option>
						</select>
					</label>
				</div>

				<div class="mt-8 grid gap-5">
					<label class="block">
						<span class="mb-2 block text-sm font-medium text-slate-700">Input path</span>
						<textarea
							x-model="input"
							spellcheck="false"
							placeholder="M 10,20 C 22.125,18 40,30 48.5,64 Z"
							class="min-h-[16rem] w-full rounded-[1.5rem] border border-orange-100 bg-white/95 px-5 py-4 text-sm leading-7 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-accent focus:ring-4 focus:ring-orange-100"
						></textarea>
					</label>

					<div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-stretch">
						<div class="flex min-h-0 flex-col">
							<div class="mb-2 flex items-center justify-between gap-3">
								<span class="block text-sm font-medium text-slate-700">Optimized path</span>
								<button
									type="button"
									@click="copyOutput()"
									class="inline-flex items-center justify-center rounded-full border border-orange-200 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-accent transition hover:border-accent hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100"
									x-text="copyLabel"
								></button>
							</div>

							<label class="flex min-h-0 flex-1 flex-col">
						<textarea
							x-model="output"
							spellcheck="false"
							readonly
							class="min-h-[22rem] w-full flex-1 rounded-[1.5rem] border border-slate-200 bg-slate-950 px-5 py-4 font-medium leading-7 text-orange-100 shadow-sm outline-none lg:min-h-0"
						></textarea>
							</label>
						</div>

						<section class="flex h-full min-h-[22rem] flex-col rounded-[1.5rem] border border-orange-100 bg-white/80 p-4 shadow-sm">
							<div class="flex items-center justify-between gap-3">
								<h2 class="text-sm font-medium text-slate-700">Live preview</h2>
								<span class="text-[0.7rem] font-semibold uppercase tracking-[0.24em] text-slate-400">SVG</span>
							</div>

							<div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-3">
								<label class="block">
									<span class="mb-2 block text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Style</span>
									<select
										x-model="previewMode"
										class="w-full rounded-2xl border border-orange-200 bg-white px-4 py-3 text-sm font-medium text-slate-800 shadow-sm outline-none transition focus:border-accent focus:ring-4 focus:ring-orange-100"
									>
										<option value="stroke-fill">Stroke + Fill</option>
										<option value="filled">Filled</option>
										<option value="stroke">Stroke only</option>
									</select>
								</label>

								<label class="block">
									<span class="mb-2 block text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Color</span>
									<div class="flex items-center gap-3 rounded-2xl border border-orange-200 bg-white px-3 py-2 shadow-sm">
										<input x-model="previewColor" type="color" class="h-10 w-12 cursor-pointer rounded-lg border-0 bg-transparent p-0">
										<input x-model="previewColor" type="text" class="min-w-0 flex-1 border-0 bg-transparent text-sm font-medium text-slate-800 outline-none" spellcheck="false">
									</div>
								</label>

								<label class="block">
									<span class="mb-2 block text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Preview size</span>
									<select
										x-model="previewSize"
										class="w-full rounded-2xl border border-orange-200 bg-white px-4 py-3 text-sm font-medium text-slate-800 shadow-sm outline-none transition focus:border-accent focus:ring-4 focus:ring-orange-100"
									>
										<option value="auto">Auto</option>
										<option value="16">16x16</option>
										<option value="24">24x24</option>
										<option value="32">32x32</option>
										<option value="48">48x48</option>
										<option value="64">64x64</option>
										<option value="128">128x128</option>
										<option value="256">256x256</option>
									</select>
								</label>
							</div>

							<div class="mt-4 flex flex-1 items-center justify-center rounded-[1.25rem] border border-dashed border-orange-200 bg-[radial-gradient(circle_at_center,_rgba(251,146,60,0.12),_rgba(255,255,255,0.9)_60%)] p-4 min-h-[14rem]">
								<div x-ref="previewFrame" :class="previewFrameClass()" :style="previewFrameStyle()" class="flex items-center justify-center overflow-hidden">
									<svg
									x-show="previewReady"
									x-cloak
									x-bind:view-box.camel="previewBox"
									class="h-full w-full"
									preserveAspectRatio="xMidYMid meet"
									fill="none"
									xmlns="http://www.w3.org/2000/svg"
									aria-label="Optimized SVG path preview"
									>
										<path :d="output" :fill="previewFillColor()" :stroke="previewStrokeColor()" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
									</svg>
								</div>

								<p x-show="!previewReady" class="max-w-40 text-center text-sm leading-6 text-slate-500" x-text="previewError || 'Enter valid SVG path data to render a preview.'"></p>
							</div>

						</section>
					</div>
				</div>
			</section>
			<svg x-ref="measurementCanvas" class="absolute h-0 w-0 overflow-hidden opacity-0 pointer-events-none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"></svg>
		</main>
	</div>
</body>
</html>
