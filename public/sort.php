<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Water Sort Puzzle Solver</title>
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

		const COLOR_PALETTES = {
			COLOR_1: ['#FFE640', '#682F8E', '#B43A3A', '#55A3E5', '#D98235', '#00E6A7', '#B059C0', '#707070', '#0026CB', '#66AA0D', '#DB687D', '#395210', '#FFAEF4'],
			COLOR_2: ['#ABE4DE', '#E978A3', '#F6C5E2', '#DA3351', '#B48ABC', '#5B355E', '#BBDB92', '#6CABA2', '#3374A2', '#F5DEBC', '#EEA093', '#B38F5D', '#4C1C00'],
			COLOR_3: ['#EDD4E9', '#EF88B3', '#DF4B85', '#F1B4B3', '#E46828', '#F7EEA9', '#EDDD4A', '#C9E376', '#B7B93C', '#84B04F', '#AAA4EC', '#A963F7', '#5B00F3'],
			COLOR_4: ['#638232', '#A9BA4A', '#D1DB4C', '#F0E2C8', '#ECBD63', '#7F66CE', '#EB678D', '#B9B2B3', '#F3A68C', '#A9C3F6', '#C4A2F9', '#8A6D69', '#F16300'],
			COLOR_5: ['#DA3351', '#FFA200', '#FFEA01', '#87D608', '#41FEBE', '#1FC6FD', '#314FFF', '#7C149B', '#A887FB', '#FF44EB', '#FFABC9', '#8D9BA4', '#00600E'],
			COLOR_6: ['#F1D3C0', '#E8C176', '#DA8E90', '#DCBDE9', '#B74EDF', '#851658', '#FF8DB6', '#CE416C', '#F84B44', '#BACDF1', '#9A9FE3', '#704EDF', '#FF02D7'],
		};
		const COLOR_IDS = Array.from({ length: 13 }, (_, index) => `color-${index + 1}`);

		function waterSortSolver() {
			return {
				numColors: 5,
				numEmptyBottles: 2,
				bottleCapacity: 4,
				bottles: [],
				configuredColors: 0,
				solved: false,
				solution: [],
				currentStep: 0,
				solutionMessage: '',
				solutionKind: '',
				investigationStarted: false,
				revealPositions: [],
				investigationHistory: [],
				inputMessage: '',
				availableColors: COLOR_IDS,
				paletteNames: Object.keys(COLOR_PALETTES),
				selectedPalette: 'COLOR_1',
				paletteMenuOpen: false,
				selectedColor: COLOR_IDS[0],

				init() {
					this.generateBottles();
					this.$watch('numColors', () => this.generateBottles());
					this.$watch('numEmptyBottles', () => this.generateBottles());
					this.$watch('bottleCapacity', () => this.generateBottles());
				},

				isConfigurationValid() {
					return Number.isInteger(Number(this.numColors)) && Number(this.numColors) >= 2 && Number(this.numColors) <= 13 &&
						Number.isInteger(Number(this.numEmptyBottles)) && Number(this.numEmptyBottles) >= 1 && Number(this.numEmptyBottles) <= 8 &&
						Number.isInteger(Number(this.bottleCapacity)) && Number(this.bottleCapacity) >= 2 && Number(this.bottleCapacity) <= 10;
				},

				generateBottles() {
					this.clearSolution();
					this.inputMessage = '';
					if (!this.isConfigurationValid()) return;
					const numColors = Number(this.numColors);
					const capacity = Number(this.bottleCapacity);
					const colors = this.availableColors.slice(0, numColors);
					if (this.selectedColor && this.selectedColor !== '?' && !colors.includes(this.selectedColor)) {
						this.selectedColor = this.availableColors[0];
					}
					const previousBottles = this.bottles.slice(0, this.configuredColors);
					const totalBottles = numColors + Number(this.numEmptyBottles);
					this.bottles = Array.from({ length: totalBottles }, (_, index) => {
						const previousSlots = index < numColors && previousBottles[index] ? previousBottles[index].slots : [];
						return {
							slots: Array.from({ length: capacity }, (_, slotIndex) =>
								previousSlots[slotIndex] === '?' || colors.includes(previousSlots[slotIndex]) ? previousSlots[slotIndex] : null)
						};
					});
					this.configuredColors = numColors;
				},

				clearSolution() {
					this.solved = false;
					this.solution = [];
					this.currentStep = 0;
					this.solutionMessage = '';
					this.solutionKind = '';
				},

				isSlotEditable(bottleIndex, slotIndex, displayedBottle) {
					if (!this.isConfigurationValid()) return false;
					if (this.solution.length > 0) {
						if (this.solutionKind !== 'investigate') return false;
						if (this.currentStep > 0) {
							const bottle = displayedBottle || this.displayBottles()[bottleIndex];
							return !!bottle && bottle.slots[slotIndex] === '?' &&
								bottle.slots.findIndex(slot => slot !== null) === slotIndex &&
								this.availableColors.slice(0, this.configuredColors).includes(this.selectedColor);
						}
					}
					if (this.investigationStarted) {
						return this.revealPositions.some(position => position.bottleIndex === bottleIndex && position.slotIndex === slotIndex);
					}
					return bottleIndex >= 0 && bottleIndex < this.configuredColors &&
						!(slotIndex === 0 && this.selectedColor === '?');
				},

				setSlotColor(bottleIndex, slotIndex, colorName) {
					if (!this.isSlotEditable(bottleIndex, slotIndex) || !this.bottles[bottleIndex] ||
						slotIndex < 0 || slotIndex >= Number(this.bottleCapacity)) return;
					const revealing = this.investigationStarted || (this.solutionKind === 'investigate' && this.currentStep > 0);
					if (colorName === '?' && slotIndex === 0) return;
					if ((revealing && !this.availableColors.slice(0, this.configuredColors).includes(colorName)) ||
						(!revealing && colorName !== '' && colorName !== '?' &&
							!this.availableColors.slice(0, this.configuredColors).includes(colorName))) {
						this.inputMessage = 'Select a valid color for this layer.';
						return;
					}
					this.inputMessage = '';
					if (this.solutionKind === 'investigate' && this.currentStep > 0) this.applyInvestigation();
					this.clearSolution();
					this.bottles[bottleIndex].slots[slotIndex] = colorName || null;
				},

				autofillHiddenColors() {
					if (!this.isConfigurationValid() || this.investigationStarted ||
						(this.solution.length > 0 && (this.solutionKind !== 'investigate' || this.currentStep > 0))) return;
					this.clearSolution();
					this.inputMessage = '';
					this.bottles.slice(0, this.configuredColors).forEach(bottle => {
						for (let index = 1; index < bottle.slots.length; index++) bottle.slots[index] = '?';
					});
				},

				allowColorDrop(event, bottleIndex, slotIndex) {
					if (this.isSlotEditable(bottleIndex, slotIndex) &&
						Array.from(event.dataTransfer.types).includes('application/x-water-sort-color')) {
						event.preventDefault();
						event.dataTransfer.dropEffect = 'copy';
					}
				},

				dropColor(event, bottleIndex, slotIndex) {
					if (!this.isSlotEditable(bottleIndex, slotIndex) ||
						!Array.from(event.dataTransfer.types).includes('application/x-water-sort-color')) return;
					event.preventDefault();
					this.setSlotColor(bottleIndex, slotIndex, event.dataTransfer.getData('application/x-water-sort-color'));
				},

				checkIfReady() {
					const numColors = Number(this.numColors);
					const capacity = Number(this.bottleCapacity);
					if (!this.isConfigurationValid() || this.configuredColors !== numColors ||
						this.bottles.length !== numColors + Number(this.numEmptyBottles) ||
						this.bottles.length === 0 || this.bottles.some(bottle => bottle.slots.length !== capacity)) return false;
					const counts = {};
					let filled = 0;
					let unknown = 0;
					for (let index = 0; index < this.bottles.length; index++) {
						const bottle = this.bottles[index];
						if (this.getTopColor(bottle.slots) === '?') return false;
						let hasColor = false;
						for (const color of bottle.slots) {
							if (color === null) {
								if (hasColor || (!this.investigationStarted && index < numColors)) return false;
								continue;
							}
							if (!this.investigationStarted && index >= numColors) return false;
							hasColor = true;
							filled++;
							if (color === '?') {
								unknown++;
							} else {
								if (!this.availableColors.slice(0, numColors).includes(color)) return false;
								counts[color] = (counts[color] || 0) + 1;
								if (counts[color] > capacity) return false;
							}
						}
					}
					return filled === numColors * capacity &&
						(unknown > 0 || (Object.keys(counts).length === numColors &&
							Object.values(counts).every(count => count === capacity)));
				},

				hasHiddenColors() {
					return this.bottles.some(bottle => bottle.slots.includes('?'));
				},

				canSolve() {
					return this.checkIfReady();
				},

				solve() {
					if (!this.checkIfReady()) return;
					this.clearSolution();
					const bottlesState = this.bottles.map(b => [...b.slots]);
					this.solutionKind = this.hasHiddenColors() ? 'investigate' : 'solve';
					const result = this.solutionKind === 'investigate' ?
						this.findInvestigation(bottlesState) : this.findSolution(bottlesState);
					this.solution = result.moves.map(move => {
						const step = {
							...move,
							bottles: bottlesState.map(bottle => [...bottle])
						};
						this.performMove(bottlesState, move.from, move.to);
						return step;
					});
					this.solutionMessage = result.message;
					if (this.solutionKind === 'solve' && this.solution.length === 0 && this.isSolved(bottlesState)) {
						this.solved = true;
					}
				},

				findInvestigation(bottles) {
					const key = state => JSON.stringify(state.map(bottle => JSON.stringify(bottle)).sort());
					const queue = [{ bottles, parent: null, move: null }];
					const visited = new Set([key(bottles)]);
					const maxStates = 20000;
					const target = bottles.filter(bottle => bottle.includes('?')).length;
					let best = null;
					let bestCount = 0;
					let limitReached = false;
					search: for (let index = 0; index < queue.length; index++) {
						const node = queue[index];
						for (let from = 0; from < bottles.length; from++) {
							for (let to = 0; to < bottles.length; to++) {
								if (from === to || !this.canMove(node.bottles, from, to)) continue;
								const next = node.bottles.map(bottle => [...bottle]);
								this.performMove(next, from, to);
								const stateKey = key(next);
								if (visited.has(stateKey)) continue;
								const child = { bottles: next, parent: node, move: { from, to } };
								const exposed = next.filter(bottle => this.getTopColor(bottle) === '?').length;
								if (exposed > bestCount) {
									best = child;
									bestCount = exposed;
									if (bestCount === target) break search;
								}
								if (visited.size >= maxStates) {
									limitReached = true;
									break search;
								}
								visited.add(stateKey);
								queue.push(child);
							}
						}
					}
					if (!best) {
						return {
							moves: [],
							message: limitReached ? 'Search limit reached before finding a hidden layer.' :
								'No hidden layer can be exposed with the available moves.'
						};
					}
					const moves = [];
					for (let current = best; current.parent; current = current.parent) moves.push(current.move);
					const message = limitReached ?
						`Search limit reached. This plan exposes ${bestCount} of ${target} bottles containing hidden layers.` :
						`This plan exposes ${bestCount} of ${target} bottles containing hidden layers.`;
					return { moves: moves.reverse(), message };
				},

				findSolution(bottles) {
					if (this.isSolved(bottles)) return { moves: [], message: 'The puzzle is already solved.' };
					const key = state => JSON.stringify(state.map(bottle => JSON.stringify(bottle)).sort());
					const queue = [{ bottles, parent: null, move: null }];
					const visited = new Set([key(bottles)]);
					const maxStates = 100000;
					for (let index = 0; index < queue.length; index++) {
						const node = queue[index];
						for (let from = 0; from < bottles.length; from++) {
							for (let to = 0; to < bottles.length; to++) {
								if (from === to || !this.canMove(node.bottles, from, to)) continue;
								const next = node.bottles.map(bottle => [...bottle]);
								this.performMove(next, from, to);
								const stateKey = key(next);
								if (visited.has(stateKey)) continue;
								const child = { bottles: next, parent: node, move: { from, to } };
								if (this.isSolved(next)) {
									const moves = [];
									for (let current = child; current.parent; current = current.parent) moves.push(current.move);
									return { moves: moves.reverse(), message: '' };
								}
								if (visited.size >= maxStates) {
									return { moves: [], message: 'Search limit reached. Try a smaller puzzle.' };
								}
								visited.add(stateKey);
								queue.push(child);
							}
						}
					}
					return { moves: [], message: 'No solution found for this puzzle.' };
				},

				canMove(bottles, from, to) {
					const fromBottle = bottles[from];
					const toBottle = bottles[to];
					
					const fromTopColor = this.getTopColor(fromBottle);
					if (!fromTopColor || fromTopColor === '?') return false;
					
					const toTopColor = this.getTopColor(toBottle);
					if (toTopColor && toTopColor !== fromTopColor) return false;
					
					const fromCount = this.countColor(fromBottle, fromTopColor);
					const toSpace = this.getEmptySlots(toBottle);
					
					return fromCount > 0 && toSpace > 0;
				},

				performMove(bottles, from, to) {
					const fromBottle = bottles[from];
					const toBottle = bottles[to];
					
					const fromTopColor = this.getTopColor(fromBottle);
					const fromCount = this.countColor(fromBottle, fromTopColor);
					const toSpace = this.getEmptySlots(toBottle);
					const moveCount = Math.min(fromCount, toSpace);
					
					for (let i = 0; i < moveCount; i++) {
						for (let j = 0; j < fromBottle.length; j++) {
							if (fromBottle[j] === fromTopColor) {
								fromBottle[j] = null;
								break;
							}
						}
						
						for (let j = toBottle.length - 1; j >= 0; j--) {
							if (toBottle[j] === null) {
								toBottle[j] = fromTopColor;
								break;
							}
						}
					}
				},

				getTopColor(bottle) {
					for (let i = 0; i < bottle.length; i++) {
						if (bottle[i] !== null) return bottle[i];
					}
					return null;
				},

				countColor(bottle, color) {
					let count = 0;
					for (let i = 0; i < bottle.length; i++) {
						if (bottle[i] === color) count++;
						else if (bottle[i] !== null) break;
					}
					return count;
				},

				getEmptySlots(bottle) {
					return bottle.filter(slot => slot === null).length;
				},

				isSolved(bottles) {
					return bottles.every(bottle => {
						const color = bottle.find(slot => slot !== null);
						if (!color) return true;
						if (color === '?') return false;
						return bottle.every(slot => slot === color);
					});
				},

				displayBottles() {
					const bottles = this.bottles.map(bottle => [...bottle.slots]);
					for (let i = 0; i < this.currentStep; i++) {
						const move = this.solution[i];
						this.performMove(bottles, move.from, move.to);
					}
					return bottles.map(slots => ({ slots }));
				},

				goToStep(step) {
					if (step < 0 || step > this.solution.length) return;
					this.currentStep = step;
					this.solved = this.solutionKind === 'solve' && step === this.solution.length && step > 0;
				},

				applyInvestigation() {
					if (this.solutionKind !== 'investigate' || this.solution.length === 0 ||
						this.currentStep === 0) return;
					this.investigationHistory.push(...this.solution.slice(0, this.currentStep).map(move => ({
						from: move.from,
						to: move.to,
						bottles: move.bottles.map(bottle => [...bottle])
					})));
					this.bottles = this.displayBottles();
					this.revealPositions = [];
					this.bottles.forEach((bottle, bottleIndex) => {
						const slotIndex = bottle.slots.findIndex(slot => slot !== null);
						if (slotIndex >= 0 && bottle.slots[slotIndex] === '?') {
							this.revealPositions.push({ bottleIndex, slotIndex });
						}
					});
					this.investigationStarted = true;
					if (!this.availableColors.slice(0, this.configuredColors).includes(this.selectedColor)) {
						this.selectedColor = this.availableColors[0];
					}
					this.inputMessage = '';
					this.clearSolution();
				},

				returnToStart() {
					const bottles = this.bottles.map(bottle => [...bottle.slots]);
					for (const move of [...this.investigationHistory].reverse()) {
						const fromBefore = move.bottles[move.from];
						const toBefore = move.bottles[move.to];
						const color = this.getTopColor(fromBefore);
						const source = [...fromBefore];
						const destination = [...toBefore];
						const transfers = [];
						const count = Math.min(this.countColor(source, color), this.getEmptySlots(destination));
						for (let i = 0; i < count; i++) {
							const sourceIndex = source.findIndex(slot => slot === color);
							let destinationIndex = -1;
							for (let index = destination.length - 1; index >= 0; index--) {
								if (destination[index] === null) {
									destinationIndex = index;
									break;
								}
							}
							if (sourceIndex < 0 || destinationIndex < 0) break;
							source[sourceIndex] = null;
							destination[destinationIndex] = color;
							transfers.push({ sourceIndex, destinationIndex });
						}
						for (const transfer of transfers.reverse()) {
							bottles[move.from][transfer.sourceIndex] = bottles[move.to][transfer.destinationIndex];
							bottles[move.to][transfer.destinationIndex] = null;
						}
					}
					this.bottles = bottles.map(slots => ({ slots }));
					this.investigationHistory = [];
					this.investigationStarted = false;
					this.revealPositions = [];
					this.inputMessage = '';
					this.clearSolution();
				},

				getMoveDescription() {
					if (this.currentStep === 0) return 'Starting position';
					
					const move = this.solution[this.currentStep - 1];
					return `Step ${this.currentStep}: Bottle ${move.from + 1} → Bottle ${move.to + 1}`;
				},

				reset() {
					this.bottles = [];
					this.configuredColors = 0;
					this.investigationStarted = false;
					this.revealPositions = [];
					this.investigationHistory = [];
					this.inputMessage = '';
					this.generateBottles();
				},

				getBottleClass(bottle) {
					if (!bottle || bottle.slots.every(s => s === null)) {
						return 'border-dashed border-orange-200 bg-white/50';
					}
					return 'border-orange-200 bg-gradient-to-b from-white/60 to-white/40';
				},

				colorValue(colorName) {
					const colorIndex = this.availableColors.indexOf(colorName);
					return colorIndex >= 0 ? COLOR_PALETTES[this.selectedPalette][colorIndex] : '';
				},

				palettePreview(paletteName) {
					return COLOR_PALETTES[paletteName];
				},

				paletteLabel(paletteName) {
					return `Palette ${this.paletteNames.indexOf(paletteName) + 1}`;
				},

				togglePaletteMenu() {
					this.paletteMenuOpen = !this.paletteMenuOpen;
					if (this.paletteMenuOpen) this.focusSelectedPalette();
				},

				focusSelectedPalette() {
					this.$nextTick(() => {
						const options = this.$refs.paletteMenu.querySelectorAll('[role="menuitemradio"]');
						options[this.paletteNames.indexOf(this.selectedPalette)]?.focus();
					});
				},

				focusPaletteOption(event, direction) {
					const options = this.$refs.paletteMenu.querySelectorAll('[role="menuitemradio"]');
					const currentIndex = Array.from(options).indexOf(event.currentTarget);
					const nextIndex = (currentIndex + direction + options.length) % options.length;
					options[nextIndex]?.focus();
				},

				closePaletteMenu() {
					this.paletteMenuOpen = false;
					this.$nextTick(() => this.$refs.paletteTrigger.focus());
				},

				selectPalette(paletteName) {
					this.selectedPalette = paletteName;
					this.paletteMenuOpen = false;
					this.$nextTick(() => this.$refs.paletteTrigger.focus());
				},

				colorLabel(colorName) {
					if (colorName === '?') return 'Hidden color';
					if (!colorName) return 'Empty';
					return `Color ${this.availableColors.indexOf(colorName) + 1}`;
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

		<main class="relative mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8" x-data="waterSortSolver()">
			<section class="rounded-[2rem] border border-white/70 bg-panel/90 p-6 shadow-card backdrop-blur sm:p-8 lg:p-10">
				<div class="mb-8">
					<p class="text-sm font-semibold uppercase tracking-[0.3em] text-accent">Puzzle Solver</p>
					<h1 class="mt-3 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Water Sort Puzzle Solver</h1>
					<p class="mt-4 text-sm leading-6 text-slate-600 sm:text-base">
						Configure your puzzle, fill the bottles with colors, then let the solver find the optimal solution.
					</p>
				</div>

				<div class="grid gap-8 lg:grid-cols-[minmax(14rem,0.65fr)_minmax(0,1.35fr)]">
					<!-- Configuration Panel -->
					<div class="contents">
						<div class="order-1 rounded-[1.5rem] border border-orange-100 bg-white/80 p-6 lg:col-span-2">
							<h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-700 mb-4">Configuration</h2>
							<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
							<label class="block">
								<span class="mb-2 block text-sm font-medium text-slate-700">Number of Colors</span>
								<input type="number" x-model.number="numColors" :disabled="investigationStarted" min="2" max="13" class="w-full rounded-2xl border border-orange-200 bg-white px-4 py-3 text-sm font-medium text-slate-800 shadow-sm outline-none transition focus:border-accent focus:ring-4 focus:ring-orange-100 disabled:opacity-50">
							</label>

							<label class="block">
								<span class="mb-2 block text-sm font-medium text-slate-700">Empty Bottles</span>
								<input type="number" x-model.number="numEmptyBottles" :disabled="investigationStarted" min="1" max="8" class="w-full rounded-2xl border border-orange-200 bg-white px-4 py-3 text-sm font-medium text-slate-800 shadow-sm outline-none transition focus:border-accent focus:ring-4 focus:ring-orange-100 disabled:opacity-50">
							</label>

							<label class="block">
								<span class="mb-2 block text-sm font-medium text-slate-700">Bottle Capacity</span>
								<input type="number" x-model.number="bottleCapacity" :disabled="investigationStarted" min="2" max="10" class="w-full rounded-2xl border border-orange-200 bg-white px-4 py-3 text-sm font-medium text-slate-800 shadow-sm outline-none transition focus:border-accent focus:ring-4 focus:ring-orange-100 disabled:opacity-50">
							</label>
							<div class="relative w-full" @click.outside="paletteMenuOpen = false" @keydown.escape.stop.prevent="closePaletteMenu()">
								<span id="palette-label" class="mb-2 block text-sm font-medium text-slate-700">Water color palette</span>
								<button x-ref="paletteTrigger" type="button" aria-labelledby="palette-label" aria-haspopup="menu" :aria-expanded="paletteMenuOpen" aria-controls="palette-options" @click="togglePaletteMenu()" @keydown.arrow-down.prevent="togglePaletteMenu()" @keydown.arrow-up.prevent="togglePaletteMenu()" class="flex h-11 w-full items-center gap-3 rounded-xl border border-orange-200 bg-white px-3 shadow-sm outline-none transition hover:bg-orange-50 focus:border-accent focus:ring-4 focus:ring-orange-100">
									<span class="flex min-w-0 flex-1 gap-1" aria-hidden="true">
										<template x-for="(color, colorIndex) in palettePreview(selectedPalette)" :key="colorIndex">
											<span class="h-4 min-w-0 flex-1 rounded-sm border border-black/10" :style="`background-color: ${color}`"></span>
										</template>
									</span>
									<span class="sr-only" x-text="paletteLabel(selectedPalette)"></span>
									<span aria-hidden="true" class="h-2 w-2 shrink-0 rotate-45 border-b-2 border-r-2 border-slate-500"></span>
								</button>
								<div x-ref="paletteMenu" id="palette-options" x-show="paletteMenuOpen" x-transition.origin.top.left role="menu" aria-label="Choose a water color palette" class="absolute left-0 top-full z-20 mt-2 w-full space-y-1 rounded-xl border border-orange-200 bg-white p-2 shadow-lg">
									<template x-for="paletteName in paletteNames" :key="paletteName">
										<button type="button" role="menuitemradio" :aria-label="paletteLabel(paletteName)" :aria-checked="selectedPalette === paletteName" @click="selectPalette(paletteName)" @keydown.arrow-down.prevent="focusPaletteOption($event, 1)" @keydown.arrow-up.prevent="focusPaletteOption($event, -1)" :class="selectedPalette === paletteName ? 'border-orange-400 bg-orange-50' : 'border-transparent hover:bg-slate-50'" class="flex h-10 w-full items-center rounded-lg border px-2 outline-none focus:ring-2 focus:ring-accent">
											<span class="sr-only" x-text="paletteLabel(paletteName)"></span>
											<span class="flex w-full gap-1" aria-hidden="true">
												<template x-for="(color, colorIndex) in palettePreview(paletteName)" :key="colorIndex">
													<span class="h-4 min-w-0 flex-1 rounded-sm border border-black/10" :style="`background-color: ${color}`"></span>
												</template>
											</span>
										</button>
									</template>
								</div>
							</div>
							</div>
							<p class="mt-4 text-xs leading-5 text-slate-600">Existing colors are kept when settings change. Reducing capacity removes layers from the bottom.</p>
							<p x-show="investigationStarted" class="mt-2 text-xs text-slate-600">Reset to change the configuration after applying an investigation.</p>
							<p x-show="!isConfigurationValid()" role="status" class="mt-2 text-xs text-red-700">Enter valid values: 2–13 colors, 1–8 empty bottles and capacity 2–10.</p>
						</div>

						<!-- Color Assignment -->
						<div class="order-2 rounded-[1.5rem] border border-orange-100 bg-white/80 p-6 lg:col-start-1">
							<h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-700 mb-4">Colors</h2>
							<div class="flex flex-wrap gap-3" role="group" aria-label="Color palette">
								<template x-for="colorName in availableColors.slice(0, configuredColors)" :key="colorName">
									<button type="button" draggable="true" @click="selectedColor = colorName" @dragstart="selectedColor = colorName; $event.dataTransfer.setData('application/x-water-sort-color', colorName); $event.dataTransfer.effectAllowed = 'copy'" :aria-label="colorLabel(colorName)" :title="colorLabel(colorName)" :aria-pressed="selectedColor === colorName" :style="`background-color: ${colorValue(colorName)}`" :class="selectedColor === colorName ? 'ring-2 ring-offset-2 ring-slate-700' : ''" class="h-10 w-10 cursor-grab rounded-lg border border-black/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-700"></button>
								</template>
								<button type="button" draggable="true" :disabled="investigationStarted" @click="selectedColor = '?'" @dragstart="selectedColor = '?'; $event.dataTransfer.setData('application/x-water-sort-color', '?'); $event.dataTransfer.effectAllowed = 'copy'" aria-label="Hidden color" title="Hidden color" :aria-pressed="selectedColor === '?'" :class="selectedColor === '?' ? 'ring-2 ring-offset-2 ring-slate-700' : ''" class="h-10 w-10 cursor-grab rounded-lg border border-slate-400 bg-slate-200 text-lg font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-700 disabled:opacity-50">?</button>
								<button type="button" draggable="true" :disabled="investigationStarted" @click="selectedColor = ''" @dragstart="selectedColor = ''; $event.dataTransfer.setData('application/x-water-sort-color', ''); $event.dataTransfer.effectAllowed = 'copy'" :aria-pressed="selectedColor === ''" :class="selectedColor === '' ? 'ring-2 ring-offset-2 ring-slate-700' : ''" class="h-10 rounded-lg border border-orange-200 bg-white px-3 text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-700 disabled:opacity-50">Clear</button>
								<button type="button" @click="autofillHiddenColors()" :disabled="!isConfigurationValid() || investigationStarted || (solution.length > 0 && (solutionKind !== 'investigate' || currentStep > 0))" class="h-10 rounded-lg border border-orange-200 bg-white px-3 text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-700 disabled:opacity-50 disabled:cursor-not-allowed">Autofill ?</button>
							</div>
							<p class="mt-4 text-xs text-slate-600">Selected: <span class="font-semibold" x-text="selectedColor === '' ? 'Clear' : colorLabel(selectedColor)"></span></p>
							<p x-show="inputMessage" x-text="inputMessage" role="alert" class="mt-4 text-xs text-red-700"></p>
						</div>
					</div>

					<!-- Bottles Display & Solution -->
					<div class="contents">
						<!-- Bottles Grid -->
						<div class="order-3 rounded-[1.5rem] border border-orange-100 bg-white/80 p-6 lg:col-start-2">
							<h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-700 mb-4">Bottles</h2>
							<div class="overflow-x-auto pb-2">
								<div class="grid w-full gap-4" :style="`grid-template-columns: repeat(${Math.ceil(bottles.length / 2)}, minmax(4rem, 1fr))`">
									<template x-for="(bottle, index) in displayBottles()" :key="index">
										<div class="flex flex-col items-center">
										<div class="w-16 h-48 rounded border-2 flex flex-col overflow-hidden mb-2" :class="getBottleClass(bottle)">
											<template x-for="(slot, slotIndex) in bottle.slots" :key="slotIndex">
											<button type="button" :disabled="!isSlotEditable(index, slotIndex, bottle)" @click="setSlotColor(index, slotIndex, selectedColor)" @dragover="allowColorDrop($event, index, slotIndex)" @drop="dropColor($event, index, slotIndex)" :aria-label="`Bottle ${index + 1}, layer ${slotIndex + 1} from top: ${colorLabel(slot)}`" :title="`Bottle ${index + 1}, layer ${slotIndex + 1}: ${colorLabel(slot)}`" :style="slot === '?' ? 'background-color: #e2e8f0' : (slot ? `background-color: ${colorValue(slot)}` : '')" :class="(investigationStarted || (solutionKind === 'investigate' && currentStep > 0)) && isSlotEditable(index, slotIndex, bottle) ? 'ring-2 ring-inset ring-violet-700' : ''" x-text="slot === '?' ? '?' : ''" class="flex-1 min-h-0 w-full border-b border-slate-400/40 last:border-b-0 text-lg font-bold text-slate-900 enabled:cursor-pointer enabled:hover:brightness-90 focus:relative focus:z-10 focus:outline focus:outline-2 focus:outline-slate-800 focus:-outline-offset-2"></button>
											</template>
										</div>
										<span class="text-xs font-medium text-slate-600">B<span x-text="index + 1"></span></span>
										<span x-show="index >= configuredColors" class="text-xs text-slate-500">Extra</span>
									</div>
									</template>
								</div>
							</div>
						</div>

						<!-- Solution Display -->
						<div class="order-5 rounded-[1.5rem] border border-orange-100 bg-white/80 p-6 lg:col-span-2">
							<div class="flex items-center justify-between mb-4">
								<h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-700">Solution</h2>
								<span x-show="solution.length > 0" class="text-xs font-semibold text-orange-600">
									Step <span x-text="currentStep"></span> / <span x-text="solution.length"></span>
								</span>
							</div>

							<div x-show="solution.length === 0 && !solutionMessage" class="text-center py-8 text-slate-500">
								<p class="text-sm mb-4">Configure the puzzle and assign colors, then click "Solve" or "Investigate".</p>
							</div>
							<p x-show="solutionMessage" x-text="solutionMessage" role="status" class="text-sm text-slate-600"></p>

							<div x-show="solution.length > 0" class="space-y-3">
								<div class="p-4 rounded-xl bg-orange-50 border border-orange-200" aria-live="polite">
									<p class="text-sm font-medium text-slate-800" x-text="getMoveDescription()"></p>
									<p x-show="solved" class="mt-1 text-sm font-semibold text-green-700">Solved!</p>
									<p x-show="solutionKind === 'investigate' && currentStep === solution.length" class="mt-1 text-sm font-semibold text-slate-700">Select a color and click an exposed ?, or apply these moves to enter the colors.</p>
								</div>
								<div class="flex flex-wrap gap-2">
									<button type="button" @click="goToStep(currentStep - 1)" :disabled="currentStep === 0" class="rounded-full border border-orange-200 bg-white px-4 py-2 text-sm font-semibold text-accent disabled:opacity-50 disabled:cursor-not-allowed hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100">Previous</button>
									<button type="button" @click="goToStep(currentStep + 1)" :disabled="currentStep === solution.length" class="rounded-full border border-orange-200 bg-accent px-4 py-2 text-sm font-semibold text-white disabled:opacity-50 disabled:cursor-not-allowed hover:bg-orange-700 focus:outline-none focus:ring-4 focus:ring-orange-100">Next</button>
									<button type="button" x-show="solutionKind === 'investigate' && currentStep === solution.length" @click="applyInvestigation()" class="rounded-full border border-orange-200 bg-white px-4 py-2 text-sm font-semibold text-accent hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100">Apply &amp; reveal</button>
								</div>
								<p class="text-xs text-slate-600">Each preview shows all bottles before the move. ↑ marks the source, ↓ the destination. Select a step to show the board after it.</p>
								<div class="max-h-80 overflow-y-auto space-y-2">
									<template x-for="(move, idx) in solution" :key="idx">
										<button type="button" @click="goToStep(idx + 1)" :aria-current="idx + 1 === currentStep ? 'step' : null" class="w-full flex flex-col items-start gap-3 text-left text-xs px-3 py-2 rounded-lg border focus:outline-none focus:ring-2 focus:ring-accent" :class="idx + 1 === currentStep ? 'bg-orange-50 text-orange-800 border-orange-400' : 'bg-slate-50 text-slate-600 border-transparent hover:border-orange-200'">
											<span>Step <span x-text="idx + 1"></span>: Bottle <span x-text="move.from + 1"></span> → Bottle <span x-text="move.to + 1"></span></span>
											<span class="flex flex-wrap gap-x-1 gap-y-2" aria-hidden="true">
												<template x-for="(bottle, bottleIndex) in move.bottles" :key="bottleIndex">
													<span class="w-6 flex flex-col items-center gap-1">
														<span class="h-5 text-lg font-bold leading-5 text-slate-900" x-text="bottleIndex === move.from ? '↑' : (bottleIndex === move.to ? '↓' : '')"></span>
														<span class="flex flex-col h-10 w-4 overflow-hidden rounded-sm border bg-white" :class="bottleIndex === move.from ? 'border-orange-600 ring-1 ring-orange-600' : (bottleIndex === move.to ? 'border-green-600 ring-1 ring-green-600' : 'border-slate-400')">
															<template x-for="(slot, slotIndex) in bottle" :key="slotIndex">
																<span class="flex-1 min-h-0 w-full border-b border-slate-300/50 last:border-b-0 text-center text-[7px] font-bold leading-none text-slate-900" :style="slot === '?' ? 'background-color: #e2e8f0' : (slot ? `background-color: ${colorValue(slot)}` : '')" x-text="slot === '?' ? '?' : ''"></span>
															</template>
														</span>
														<span x-text="`B${bottleIndex + 1}`"></span>
													</span>
												</template>
											</span>
										</button>
									</template>
								</div>
							</div>
						</div>
					</div>

				<!-- Actions -->
				<div class="order-4 flex flex-wrap gap-3 justify-center sm:justify-start lg:col-span-2">
					<button @click="solve()" :disabled="!canSolve()" class="inline-flex items-center justify-center rounded-full border border-orange-200 bg-accent px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white transition disabled:opacity-50 disabled:cursor-not-allowed hover:bg-orange-700 focus:outline-none focus:ring-4 focus:ring-orange-100">
						<span x-text="hasHiddenColors() ? 'Investigate' : 'Solve'"></span>
					</button>

					<button @click="reset()" class="inline-flex items-center justify-center rounded-full border border-orange-200 bg-white px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-accent transition hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100">
						Reset
					</button>
					<button x-show="investigationHistory.length > 0" @click="returnToStart()" class="inline-flex items-center justify-center rounded-full border border-orange-200 bg-white px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-accent transition hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100">
						Zurück zur Ausgangsposition
					</button>
					<button x-show="solution.length > 0" @click="clearSolution()" class="inline-flex items-center justify-center rounded-full border border-orange-200 bg-white px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-accent transition hover:bg-orange-50 focus:outline-none focus:ring-4 focus:ring-orange-100">
						Discard plan
					</button>
				</div>
				</div>
			</section>
		</main>
	</div>
</body>
</html>
