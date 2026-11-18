<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Web &amp; Tailwind Color Finder</title>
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

		const RAW_WEB_COLORS = [
			{ name: 'AliceBlue', hex: '#F0F8FF' },
			{ name: 'AntiqueWhite', hex: '#FAEBD7' },
			{ name: 'Aquamarine', hex: '#7FFFD4' },
			{ name: 'Azure', hex: '#F0FFFF' },
			{ name: 'Beige', hex: '#F5F5DC' },
			{ name: 'Bisque', hex: '#FFE4C4' },
			{ name: 'Black', hex: '#000000' },
			{ name: 'BlanchedAlmond', hex: '#FFEBCD' },
			{ name: 'Blue', hex: '#0000FF' },
			{ name: 'BlueViolet', hex: '#8A2BE2' },
			{ name: 'Brown', hex: '#A52A2A' },
			{ name: 'BurlyWood', hex: '#DEB887' },
			{ name: 'CadetBlue', hex: '#5F9EA0' },
			{ name: 'Chartreuse', hex: '#7FFF00' },
			{ name: 'Chocolate', hex: '#D2691E' },
			{ name: 'Coral', hex: '#FF7F50' },
			{ name: 'CornflowerBlue', hex: '#6495ED' },
			{ name: 'Cornsilk', hex: '#FFF8DC' },
			{ name: 'Crimson', hex: '#DC143C' },
			{ name: 'Cyan / Aqua', hex: '#00FFFF' },
			{ name: 'DarkBlue', hex: '#00008B' },
			{ name: 'DarkCyan', hex: '#008B8B' },
			{ name: 'DarkGoldenrod', hex: '#B8860B' },
			{ name: 'DarkGray', hex: '#A9A9A9' },
			{ name: 'DarkGreen', hex: '#006400' },
			{ name: 'DarkKhaki', hex: '#BDB76B' },
			{ name: 'DarkMagenta', hex: '#8B008B' },
			{ name: 'DarkOliveGreen', hex: '#556B2F' },
			{ name: 'DarkOrange', hex: '#FF8C00' },
			{ name: 'DarkOrchid', hex: '#9932CC' },
			{ name: 'DarkRed', hex: '#8B0000' },
			{ name: 'DarkSalmon', hex: '#E9967A' },
			{ name: 'DarkSeaGreen', hex: '#8FBC8F' },
			{ name: 'DarkSlateBlue', hex: '#483D8B' },
			{ name: 'DarkSlateGray', hex: '#2F4F4F' },
			{ name: 'DarkTurquoise', hex: '#00CED1' },
			{ name: 'DarkViolet', hex: '#9400D3' },
			{ name: 'DeepPink', hex: '#FF1493' },
			{ name: 'DeepSkyBlue', hex: '#00BFFF' },
			{ name: 'DimGray', hex: '#696969' },
			{ name: 'DodgerBlue', hex: '#1E90FF' },
			{ name: 'FireBrick', hex: '#B22222' },
			{ name: 'FloralWhite', hex: '#FFFAF0' },
			{ name: 'ForestGreen', hex: '#228B22' },
			{ name: 'Gainsboro', hex: '#DCDCDC' },
			{ name: 'GhostWhite', hex: '#F8F8FF' },
			{ name: 'Gold', hex: '#FFD700' },
			{ name: 'Goldenrod', hex: '#DAA520' },
			{ name: 'Gray', hex: '#808080' },
			{ name: 'Green', hex: '#008000' },
			{ name: 'GreenYellow', hex: '#ADFF2F' },
			{ name: 'Honeydew', hex: '#F0FFF0' },
			{ name: 'HotPink', hex: '#FF69B4' },
			{ name: 'IndianRed', hex: '#CD5C5C' },
			{ name: 'Indigo', hex: '#4B0082' },
			{ name: 'Ivory', hex: '#FFFFF0' },
			{ name: 'Khaki', hex: '#F0E68C' },
			{ name: 'Lavender', hex: '#E6E6FA' },
			{ name: 'LavenderBlush', hex: '#FFF0F5' },
			{ name: 'LawnGreen', hex: '#7CFC00' },
			{ name: 'LemonChiffon', hex: '#FFFACD' },
			{ name: 'LightBlue', hex: '#ADD8E6' },
			{ name: 'LightCoral', hex: '#F08080' },
			{ name: 'LightCyan', hex: '#E0FFFF' },
			{ name: 'LightGoldenrodYellow', hex: '#FAFAD2' },
			{ name: 'LightGray', hex: '#D3D3D3' },
			{ name: 'LightGreen', hex: '#90EE90' },
			{ name: 'LightPink', hex: '#FFB6C1' },
			{ name: 'LightSalmon', hex: '#FFA07A' },
			{ name: 'LightSeaGreen', hex: '#20B2AA' },
			{ name: 'LightSkyBlue', hex: '#87CEFA' },
			{ name: 'LightSlateGray', hex: '#778899' },
			{ name: 'LightSteelBlue', hex: '#B0C4DE' },
			{ name: 'LightYellow', hex: '#FFFFE0' },
			{ name: 'Lime', hex: '#00FF00' },
			{ name: 'LimeGreen', hex: '#32CD32' },
			{ name: 'Linen', hex: '#FAF0E6' },
			{ name: 'Magenta / Fuchsia', hex: '#FF00FF' },
			{ name: 'Maroon', hex: '#800000' },
			{ name: 'MediumAquamarine', hex: '#66CDAA' },
			{ name: 'MediumBlue', hex: '#0000CD' },
			{ name: 'MediumOrchid', hex: '#BA55D3' },
			{ name: 'MediumPurple', hex: '#9370DB' },
			{ name: 'MediumSeaGreen', hex: '#3CB371' },
			{ name: 'MediumSlateBlue', hex: '#7B68EE' },
			{ name: 'MediumSpringGreen', hex: '#00FA9A' },
			{ name: 'MediumTurquoise', hex: '#48D1CC' },
			{ name: 'MediumVioletRed', hex: '#C71585' },
			{ name: 'MidnightBlue', hex: '#191970' },
			{ name: 'MintCream', hex: '#F5FFFA' },
			{ name: 'MistyRose', hex: '#FFE4E1' },
			{ name: 'Moccasin', hex: '#FFE4B5' },
			{ name: 'NavajoWhite', hex: '#FFDEAD' },
			{ name: 'Navy', hex: '#000080' },
			{ name: 'OldLace', hex: '#FDF5E6' },
			{ name: 'Olive', hex: '#808000' },
			{ name: 'OliveDrab', hex: '#6B8E23' },
			{ name: 'Orange', hex: '#FFA500' },
			{ name: 'OrangeRed', hex: '#FF4500' },
			{ name: 'Orchid', hex: '#DA70D6' },
			{ name: 'PaleGoldenrod', hex: '#EEE8AA' },
			{ name: 'PaleGreen', hex: '#98FB98' },
			{ name: 'PaleTurquoise', hex: '#AFEEEE' },
			{ name: 'PaleVioletRed', hex: '#DB7093' },
			{ name: 'PapayaWhip', hex: '#FFEFD5' },
			{ name: 'PeachPuff', hex: '#FFDAB9' },
			{ name: 'Peru', hex: '#CD853F' },
			{ name: 'Pink', hex: '#FFC0CB' },
			{ name: 'Plum', hex: '#DDA0DD' },
			{ name: 'PowderBlue', hex: '#B0E0E6' },
			{ name: 'Purple', hex: '#800080' },
			{ name: 'RebeccaPurple', hex: '#663399' },
			{ name: 'Red', hex: '#FF0000' },
			{ name: 'RosyBrown', hex: '#BC8F8F' },
			{ name: 'RoyalBlue', hex: '#4169E1' },
			{ name: 'SaddleBrown', hex: '#8B4513' },
			{ name: 'Salmon', hex: '#FA8072' },
			{ name: 'SandyBrown', hex: '#F4A460' },
			{ name: 'SeaGreen', hex: '#2E8B57' },
			{ name: 'Seashell', hex: '#FFF5EE' },
			{ name: 'Sienna', hex: '#A0522D' },
			{ name: 'Silver', hex: '#C0C0C0' },
			{ name: 'SkyBlue', hex: '#87CEEB' },
			{ name: 'SlateBlue', hex: '#6A5ACD' },
			{ name: 'SlateGray', hex: '#708090' },
			{ name: 'Snow', hex: '#FFFAFA' },
			{ name: 'SpringGreen', hex: '#00FF7F' },
			{ name: 'SteelBlue', hex: '#4682B4' },
			{ name: 'Tan', hex: '#D2B48C' },
			{ name: 'Teal', hex: '#008080' },
			{ name: 'Thistle', hex: '#D8BFD8' },
			{ name: 'Tomato', hex: '#FF6347' },
			{ name: 'Turquoise', hex: '#40E0D0' },
			{ name: 'Violet', hex: '#EE82EE' },
			{ name: 'Wheat', hex: '#F5DEB3' },
			{ name: 'White', hex: '#FFFFFF' },
			{ name: 'WhiteSmoke', hex: '#F5F5F5' },
			{ name: 'Yellow', hex: '#FFFF00' },
			{ name: 'YellowGreen', hex: '#9ACD32' },
		];

		// Tailwind CSS default palette: https://tailwindcss.com/docs/colors
		// OKLCH colors converted to 8-bit sRGB hex for the existing distance models.
		const TAILWIND_SHADES = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];
		const TAILWIND_COLOR_FAMILIES = {
			red: 'FEF2F2 FFE2E2 FFC9C9 FFA2A2 FF6467 FB2C36 E7000B C10007 9F0712 82181A 460809',
			orange: 'FFF7ED FFEDD4 FFD6A8 FFB86A FF8904 FF6900 F54A00 CA3500 9F2D00 7E2A0C 441306',
			amber: 'FFFBEB FEF3C6 FEE685 FFD230 FFB900 FE9A00 E17100 BB4D00 973C00 7B3306 461901',
			yellow: 'FEFCE8 FEF9C2 FFF085 FFDF20 FDC700 F0B100 D08700 A65F00 894B00 733E0A 432004',
			lime: 'F7FEE7 ECFCCA D8F999 BBF451 9AE600 7CCF00 5EA500 497D00 3C6300 35530E 192E03',
			green: 'F0FDF4 DBFCE7 B9F8CF 7BF1A8 05DF72 00C950 00A63E 008236 016630 0D542B 032E15',
			emerald: 'ECFDF5 D0FAE5 A4F4CF 5EE9B5 00D492 00BC7D 009966 007A55 006045 004F3B 002C22',
			teal: 'F0FDFA CBFBF1 96F7E4 46EDD5 00D5BE 00BBA7 009689 00786F 005F5A 0B4F4A 022F2E',
			cyan: 'ECFEFF CEFAFE A2F4FD 53EAFD 00D3F3 00B8DB 0092B8 007595 005F78 104E64 053345',
			sky: 'F0F9FF DFF2FE B8E6FE 74D4FF 00BCFF 00A6F4 0084D1 0069A8 00598A 024A70 052F4A',
			blue: 'EFF6FF DBEAFE BEDBFF 8EC5FF 50A2FF 2B7FFF 155DFC 1447E6 193CB8 1C398E 162556',
			indigo: 'EEF2FF E0E7FF C6D2FF A3B3FF 7C86FF 615FFF 4F39F6 432DD7 372AAC 312C85 1E1A4D',
			violet: 'F5F3FF EDE9FE DDD6FF C4B4FF A684FF 8E51FF 7F22FE 7008E7 5D0EC0 4D179A 2F0D68',
			purple: 'FAF5FF F3E8FF E9D4FF DAB2FF C27AFF AD46FF 9810FA 8200DB 6E11B0 59168B 3C0366',
			fuchsia: 'FDF4FF FAE8FF F6CFFF F4A8FF ED6AFF E12AFB C800DE A800B7 8A0194 721378 4B004F',
			pink: 'FDF2F8 FCE7F3 FCCEE8 FDA5D5 FB64B6 F6339A E60076 C6005C A3004C 861043 510424',
			rose: 'FFF1F2 FFE4E6 FFCCD3 FFA1AD FF637E FF2056 EC003F C70036 A50036 8B0836 4D0218',
			slate: 'F8FAFC F1F5F9 E2E8F0 CAD5E2 90A1B9 62748E 45556C 314158 1D293D 0F172B 020618',
			gray: 'F9FAFB F3F4F6 E5E7EB D1D5DC 99A1AF 6A7282 4A5565 364153 1E2939 101828 030712',
			zinc: 'FAFAFA F4F4F5 E4E4E7 D4D4D8 9F9FA9 71717B 52525C 3F3F47 27272A 18181B 09090B',
			neutral: 'FAFAFA F5F5F5 E5E5E5 D4D4D4 A1A1A1 737373 525252 404040 262626 171717 0A0A0A',
			stone: 'FAFAF9 F5F5F4 E7E5E4 D6D3D1 A6A09B 79716B 57534D 44403B 292524 1C1917 0C0A09',
			mauve: 'FAFAFA F3F1F3 E7E4E7 D7D0D7 A89EA9 79697B 594C5B 463947 2A212C 1D161E 0C090C',
			olive: 'FBFBF9 F4F4F0 E8E8E3 D8D8D0 ABAB9C 7C7C67 5B5B4B 474739 2B2B22 1D1D16 0C0C09',
			mist: 'F9FBFB F1F3F3 E3E7E8 D0D6D8 9CA8AB 67787C 4B585B 394447 22292B 161B1D 090B0C',
			taupe: 'FBFAF9 F3F1F1 E8E4E3 D8D2D0 ABA09C 7C6D67 5B4F4B 473C39 2B2422 1D1816 0C0A09',
		};
		const RAW_TAILWIND_COLORS = [
			{ name: 'black', hex: '#000000' },
			{ name: 'white', hex: '#FFFFFF' },
			...Object.entries(TAILWIND_COLOR_FAMILIES).flatMap(([family, colors]) =>
				colors.split(' ').map((hex, index) => ({
					name: `${family}-${TAILWIND_SHADES[index]}`,
					hex: `#${hex}`,
				}))
			),
		];

		function colorMatcher() {
			return {
				colorScheme: 'web',
				hexInput: '#C2410C',
				message: '',
				showCombinedSwatch: false,
				hasValidInput: false,
				parsed: null,
				resultsRGB: [],
				resultsHSL: [],
				resultsLAB: [],
				indexedColors: [],

				init() {
					this.updateColorScheme();
					this.$watch('hexInput', () => this.calculate());
					this.$watch('colorScheme', () => this.updateColorScheme());
				},

				updateColorScheme() {
					const colors = this.colorScheme === 'tailwind' ? RAW_TAILWIND_COLORS : RAW_WEB_COLORS;
					this.indexedColors = colors.map((entry) => {
						const rgba = this.parseHexColor(entry.hex);
						if (!rgba) {
							throw new Error(`Invalid indexed color: ${entry.name} (${entry.hex})`);
						}

						const hsl = this.rgbToHsl(rgba.r, rgba.g, rgba.b);
						const lab = this.rgbToLab(rgba.r, rgba.g, rgba.b);

						return {
							name: entry.name,
							hex: this.toHex6(rgba.r, rgba.g, rgba.b),
							rgb: { r: rgba.r, g: rgba.g, b: rgba.b },
							hsl,
							lab,
						};
					});

					this.calculate();
				},

				calculate() {
					const parsed = this.parseHexColor(this.hexInput);

					if (!parsed) {
						this.hasValidInput = false;
						this.parsed = null;
						this.resultsRGB = [];
						this.resultsHSL = [];
						this.resultsLAB = [];
						this.message = 'Enter a valid hex value (#RGB, #RRGGBB, #RGBA, #RRGGBBAA).';
						return;
					}

					const normalizedHex = this.toHex6(parsed.r, parsed.g, parsed.b);
					const normalizedHexAlpha = this.toHex8(parsed.r, parsed.g, parsed.b, parsed.a);
					const hsl = this.rgbToHsl(parsed.r, parsed.g, parsed.b);
					const lab = this.rgbToLab(parsed.r, parsed.g, parsed.b);

					this.parsed = {
						rgb: { r: parsed.r, g: parsed.g, b: parsed.b },
						hsl,
						lab,
						normalizedHex,
						normalizedHexAlpha,
						alpha: parsed.a,
					};

					this.hasValidInput = true;
					this.message = '';

					const rgbRows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.rgbDistance(parsed, candidate.rgb),
					}));

					const hslRows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.hslDistance(hsl, candidate.hsl),
					}));

					const labRows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.labDistance(lab, candidate.lab),
					}));

					this.resultsRGB = this.selectTopWithTies(rgbRows, 10);
					this.resultsHSL = this.selectTopWithTies(hslRows, 10);
					this.resultsLAB = this.selectTopWithTies(labRows, 10);
				},

				parseHexColor(inputValue) {
					if (typeof inputValue !== 'string') {
						return null;
					}

					const trimmed = inputValue.trim();
					if (trimmed.length === 0) {
						return null;
					}

					const normalized = trimmed.startsWith('#') ? trimmed.slice(1) : trimmed;
					if (!/^[0-9a-fA-F]{3,4}$|^[0-9a-fA-F]{6}$|^[0-9a-fA-F]{8}$/.test(normalized)) {
						return null;
					}

					let expanded = normalized;
					if (normalized.length === 3 || normalized.length === 4) {
						expanded = normalized.split('').map((char) => char + char).join('');
					}

					let r;
					let g;
					let b;
					let a = 255;

					if (expanded.length === 6) {
						r = Number.parseInt(expanded.slice(0, 2), 16);
						g = Number.parseInt(expanded.slice(2, 4), 16);
						b = Number.parseInt(expanded.slice(4, 6), 16);
					} else if (expanded.length === 8) {
						r = Number.parseInt(expanded.slice(0, 2), 16);
						g = Number.parseInt(expanded.slice(2, 4), 16);
						b = Number.parseInt(expanded.slice(4, 6), 16);
						a = Number.parseInt(expanded.slice(6, 8), 16);
					} else {
						return null;
					}

					if (![r, g, b, a].every((value) => Number.isInteger(value) && value >= 0 && value <= 255)) {
						return null;
					}

					return { r, g, b, a };
				},

				selectTopWithTies(rows, limit) {
					const sorted = rows.slice().sort((left, right) => {
						if (left.distance !== right.distance) {
							return left.distance - right.distance;
						}

						return left.name.localeCompare(right.name);
					});

					if (sorted.length <= limit) {
						return sorted;
					}

					const cutoff = sorted[limit - 1].distance;
					return sorted.filter((item) => item.distance <= cutoff);
				},

				rgbDistance(source, target) {
					const dr = Math.abs(source.r - target.r);
					const dg = Math.abs(source.g - target.g);
					const db = Math.abs(source.b - target.b);
					return (dr + dg + db) / 3;
				},

				hslDistance(source, target) {
					const hueDeltaRaw = Math.abs(source.h - target.h);
					const hueDelta = Math.min(hueDeltaRaw, 360 - hueDeltaRaw);
					const hueDeltaPercent = (hueDelta / 180) * 100;
					const satDelta = Math.abs(source.s - target.s);
					const lightDelta = Math.abs(source.l - target.l);
					return (hueDeltaPercent + satDelta + lightDelta) / 3;
				},

				labDistance(source, target) {
					const dl = Math.abs(source.l - target.l);
					const da = Math.abs(source.a - target.a);
					const db = Math.abs(source.b - target.b);
					return (dl + da + db) / 3;
				},

				rgbToHsl(r, g, b) {
					const rn = r / 255;
					const gn = g / 255;
					const bn = b / 255;
					const max = Math.max(rn, gn, bn);
					const min = Math.min(rn, gn, bn);
					const delta = max - min;
					let h = 0;
					const l = (max + min) / 2;
					let s = 0;

					if (delta !== 0) {
						s = delta / (1 - Math.abs(2 * l - 1));

						switch (max) {
							case rn:
								h = ((gn - bn) / delta) % 6;
								break;
							case gn:
								h = (bn - rn) / delta + 2;
								break;
							default:
								h = (rn - gn) / delta + 4;
								break;
						}

						h *= 60;
						if (h < 0) {
							h += 360;
						}
					}

					return {
						h,
						s: s * 100,
						l: l * 100,
					};
				},

				rgbToLab(r, g, b) {
					const linear = [r, g, b].map((value) => {
						const channel = value / 255;
						return channel <= 0.04045
							? channel / 12.92
							: Math.pow((channel + 0.055) / 1.055, 2.4);
					});

					const x = linear[0] * 0.4124564 + linear[1] * 0.3575761 + linear[2] * 0.1804375;
					const y = linear[0] * 0.2126729 + linear[1] * 0.7151522 + linear[2] * 0.072175;
					const z = linear[0] * 0.0193339 + linear[1] * 0.119192 + linear[2] * 0.9503041;

					const whiteX = 0.95047;
					const whiteY = 1.0;
					const whiteZ = 1.08883;

					const fx = this.labTransform(x / whiteX);
					const fy = this.labTransform(y / whiteY);
					const fz = this.labTransform(z / whiteZ);

					return {
						l: 116 * fy - 16,
						a: 500 * (fx - fy),
						b: 200 * (fy - fz),
					};
				},

				labTransform(value) {
					const epsilon = 216 / 24389;
					const kappa = 24389 / 27;

					if (value > epsilon) {
						return Math.cbrt(value);
					}

					return (kappa * value + 16) / 116;
				},

				toHex6(r, g, b) {
					return `#${this.byteToHex(r)}${this.byteToHex(g)}${this.byteToHex(b)}`;
				},

				toHex8(r, g, b, a) {
					return `#${this.byteToHex(r)}${this.byteToHex(g)}${this.byteToHex(b)}${this.byteToHex(a)}`;
				},

				byteToHex(value) {
					return value.toString(16).toUpperCase().padStart(2, '0');
				},

				distanceLabel(value) {
					return value.toFixed(2);
				},

				resultSwatchStyle(foundHex) {
					if (!this.showCombinedSwatch || !this.parsed) {
						return { backgroundColor: foundHex };
					}

					return {
						background: `linear-gradient(90deg, ${foundHex} 0 50%, ${this.parsed.normalizedHex} 50% 100%)`,
					};
				},

				previewStyle() {
					if (!this.parsed) {
						return {
							background: 'repeating-linear-gradient(45deg, rgba(148,163,184,0.3), rgba(148,163,184,0.3) 12px, rgba(255,255,255,0.8) 12px, rgba(255,255,255,0.8) 24px)',
						};
					}

					const { r, g, b } = this.parsed.rgb;
					const alpha = this.parsed.alpha / 255;
					return {
						background: `linear-gradient(135deg, rgba(${r}, ${g}, ${b}, ${alpha}) 0%, rgba(${r}, ${g}, ${b}, 1) 100%)`,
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

		<main class="relative mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8" x-data="colorMatcher()">
			<section class="rounded-[2rem] border border-white/70 bg-panel/90 p-6 shadow-card backdrop-blur sm:p-8 lg:p-10">
				<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
					<div class="max-w-3xl">
						<p class="text-sm font-semibold uppercase tracking-[0.3em] text-accent">Client-side color utility</p>
						<h1 class="mt-3 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Find nearest web or Tailwind colors from a hex value</h1>
						<p class="mt-4 text-sm leading-6 text-slate-600 sm:text-base">
							Choose a color scheme, then enter any hex color to compare nearest matches using three distance models: RGB, HSL, and LAB.
						</p>
					</div>

					<div class="shrink-0 rounded-2xl border border-orange-200 bg-white/90 px-4 py-3 shadow-sm">
						<label class="block">
							<span class="mb-2 block text-sm font-medium text-slate-700">Color scheme</span>
							<select
								x-model="colorScheme"
								class="w-full rounded-xl border border-orange-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none focus:border-accent focus:ring-4 focus:ring-orange-100"
							>
								<option value="web">Web colors</option>
								<option value="tailwind">Tailwind CSS (v4)</option>
							</select>
						</label>
						<p class="mt-3 text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Colors indexed</p>
						<p class="mt-1 text-lg font-semibold text-slate-800" x-text="indexedColors.length" aria-live="polite"></p>
					</div>
				</div>

				<p x-show="colorScheme === 'web'" x-cloak class="mt-4 text-sm leading-6 text-slate-600">
					Uses <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/named-color" class="font-medium text-accent underline">CSS named web colors</a>,
					with aliases sharing the same hex value grouped together.
				</p>

				<p x-show="colorScheme === 'tailwind'" x-cloak class="mt-4 text-sm leading-6 text-slate-600">
					Uses the <a href="https://tailwindcss.com/docs/colors" class="font-medium text-accent underline">Tailwind CSS v4 default palette</a>,
					including black and white. Matching and swatches use sRGB hex approximations of its OKLCH colors.
				</p>

				<div class="mt-8 grid gap-5 lg:grid-cols-[minmax(0,1fr)_20rem]">
					<section class="rounded-[1.5rem] border border-orange-100 bg-white/90 p-5 shadow-sm">
						<label class="block">
							<span class="mb-2 block text-sm font-medium text-slate-700">Hex input</span>
							<input
								x-model="hexInput"
								type="text"
								placeholder="#C2410C"
								spellcheck="false"
								class="w-full rounded-2xl border border-orange-200 bg-white px-4 py-3 text-base font-medium text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-accent focus:ring-4 focus:ring-orange-100"
							>
						</label>

						<div class="mt-4 grid gap-3 sm:grid-cols-2">
							<div class="rounded-2xl border border-orange-100 bg-orange-50/50 px-4 py-3">
								<p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Normalized RGB hex</p>
								<p class="mt-1 text-sm font-semibold text-slate-800" x-text="parsed ? parsed.normalizedHex : 'n/a'"></p>
							</div>
							<div class="rounded-2xl border border-orange-100 bg-orange-50/50 px-4 py-3">
								<p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Normalized RGBA hex</p>
								<p class="mt-1 text-sm font-semibold text-slate-800" x-text="parsed ? parsed.normalizedHexAlpha : 'n/a'"></p>
							</div>
						</div>

						<p
							x-show="message"
							x-cloak
							class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
							x-text="message"
						></p>
					</section>

					<section class="rounded-[1.5rem] border border-orange-100 bg-white/90 p-5 shadow-sm">
						<div class="flex items-center justify-between gap-3">
							<h2 class="text-sm font-medium text-slate-700">Preview</h2>
							<span class="text-[0.7rem] font-semibold uppercase tracking-[0.24em] text-slate-400">Input color</span>
						</div>

						<div class="mt-4 h-36 rounded-2xl border border-dashed border-orange-200" :style="previewStyle()"></div>

						<dl class="mt-4 grid gap-2 text-sm">
							<div class="flex items-baseline justify-between gap-3">
								<dt class="text-slate-500">RGB</dt>
								<dd class="font-semibold text-slate-800" x-text="parsed ? `${parsed.rgb.r}, ${parsed.rgb.g}, ${parsed.rgb.b}` : 'n/a'"></dd>
							</div>
							<div class="flex items-baseline justify-between gap-3">
								<dt class="text-slate-500">HSL</dt>
								<dd class="font-semibold text-slate-800" x-text="parsed ? `${parsed.hsl.h.toFixed(1)}deg, ${parsed.hsl.s.toFixed(1)}%, ${parsed.hsl.l.toFixed(1)}%` : 'n/a'"></dd>
							</div>
							<div class="flex items-baseline justify-between gap-3">
								<dt class="text-slate-500">LAB</dt>
								<dd class="font-semibold text-slate-800" x-text="parsed ? `${parsed.lab.l.toFixed(2)}, ${parsed.lab.a.toFixed(2)}, ${parsed.lab.b.toFixed(2)}` : 'n/a'"></dd>
							</div>
						</dl>
					</section>
				</div>

				<section class="mt-6 rounded-[1.5rem] border border-orange-100 bg-white/80 p-4 shadow-sm sm:p-5">
					<div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
						<div>
							<h2 class="text-lg font-semibold text-slate-800">Nearest color candidates</h2>
							<p class="text-sm text-slate-600">Top 10 per method with tie expansion at the cutoff distance.</p>
						</div>
						<div class="flex items-center gap-4">
							<p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Methods: RGB | HSL | LAB</p>
							<label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
								<input
									type="checkbox"
									x-model="showCombinedSwatch"
									class="h-4 w-4 rounded border-orange-300 text-accent focus:ring-orange-200"
								>
								<span>Original + found swatch</span>
							</label>
						</div>
					</div>

					<div class="grid gap-4 lg:grid-cols-3">
						<article class="rounded-2xl border border-orange-100 bg-white p-4">
							<div class="mb-3 flex items-center justify-between gap-2">
								<h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-700">RGB Delta</h3>
								<span class="text-xs font-medium text-slate-500" x-text="`${resultsRGB.length} rows`"></span>
							</div>
							<ul class="grid gap-2">
								<template x-for="row in resultsRGB" :key="`rgb-${row.name}`">
									<li class="flex items-center gap-3 rounded-xl border border-slate-100 px-3 py-2">
										<span class="h-7 shrink-0 rounded-lg border border-slate-200" :class="showCombinedSwatch ? 'w-14' : 'w-7'" :style="resultSwatchStyle(row.hex)" aria-hidden="true"></span>
										<div class="min-w-0 flex-1">
											<p class="truncate text-sm font-semibold text-slate-800" x-text="row.name"></p>
											<p class="text-xs text-slate-500" x-text="row.hex"></p>
										</div>
										<span class="text-xs font-semibold text-slate-500" x-text="distanceLabel(row.distance)"></span>
									</li>
								</template>
							</ul>
							<p x-show="!hasValidInput" class="pt-2 text-sm text-slate-500">Enter a valid hex value to calculate RGB matches.</p>
						</article>

						<article class="rounded-2xl border border-orange-100 bg-white p-4">
							<div class="mb-3 flex items-center justify-between gap-2">
								<h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-700">HSL Delta</h3>
								<span class="text-xs font-medium text-slate-500" x-text="`${resultsHSL.length} rows`"></span>
							</div>
							<ul class="grid gap-2">
								<template x-for="row in resultsHSL" :key="`hsl-${row.name}`">
									<li class="flex items-center gap-3 rounded-xl border border-slate-100 px-3 py-2">
										<span class="h-7 shrink-0 rounded-lg border border-slate-200" :class="showCombinedSwatch ? 'w-14' : 'w-7'" :style="resultSwatchStyle(row.hex)" aria-hidden="true"></span>
										<div class="min-w-0 flex-1">
											<p class="truncate text-sm font-semibold text-slate-800" x-text="row.name"></p>
											<p class="text-xs text-slate-500" x-text="row.hex"></p>
										</div>
										<span class="text-xs font-semibold text-slate-500" x-text="distanceLabel(row.distance)"></span>
									</li>
								</template>
							</ul>
							<p x-show="!hasValidInput" class="pt-2 text-sm text-slate-500">Enter a valid hex value to calculate HSL matches.</p>
						</article>

						<article class="rounded-2xl border border-orange-100 bg-white p-4">
							<div class="mb-3 flex items-center justify-between gap-2">
								<h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-700">LAB Delta</h3>
								<span class="text-xs font-medium text-slate-500" x-text="`${resultsLAB.length} rows`"></span>
							</div>
							<ul class="grid gap-2">
								<template x-for="row in resultsLAB" :key="`lab-${row.name}`">
									<li class="flex items-center gap-3 rounded-xl border border-slate-100 px-3 py-2">
										<span class="h-7 shrink-0 rounded-lg border border-slate-200" :class="showCombinedSwatch ? 'w-14' : 'w-7'" :style="resultSwatchStyle(row.hex)" aria-hidden="true"></span>
										<div class="min-w-0 flex-1">
											<p class="truncate text-sm font-semibold text-slate-800" x-text="row.name"></p>
											<p class="text-xs text-slate-500" x-text="row.hex"></p>
										</div>
										<span class="text-xs font-semibold text-slate-500" x-text="distanceLabel(row.distance)"></span>
									</li>
								</template>
							</ul>
							<p x-show="!hasValidInput" class="pt-2 text-sm text-slate-500">Enter a valid hex value to calculate LAB matches.</p>
						</article>
					</div>
				</section>
			</section>
		</main>
	</div>
</body>
</html>
