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
				resultsCIEDE2000: [],
				resultsOKLab: [],
				resultsCAM16UCS: [],
				resultsDIN99o: [],
				resultsIPT: [],
				resultsJzAzBz: [],
				resultsICtCp: [],
				indexedColors: [],
				selectedMethods: ['oklab', 'ciede2000', 'rgb'],
				methodOptions: [
					{ id: 'rgb', label: 'RGB Delta', resultsKey: 'resultsRGB' },
					{ id: 'hsl', label: 'HSL Delta', resultsKey: 'resultsHSL' },
					{ id: 'lab', label: 'LAB Delta', resultsKey: 'resultsLAB' },
					{ id: 'ciede2000', label: 'CIEDE2000 Delta', resultsKey: 'resultsCIEDE2000' },
					{ id: 'oklab', label: 'OKLab Delta', resultsKey: 'resultsOKLab' },
					{ id: 'cam16-ucs', label: 'CAM16-UCS Delta', resultsKey: 'resultsCAM16UCS' },
					{ id: 'din99o', label: 'DIN99o Delta', resultsKey: 'resultsDIN99o' },
					{ id: 'ipt', label: 'IPT Delta (x100)', resultsKey: 'resultsIPT' },
					{ id: 'jzazbz', label: 'JzAzBz Delta (x100)', resultsKey: 'resultsJzAzBz' },
					{ id: 'ictcp', label: 'ICtCp Delta EITP', resultsKey: 'resultsICtCp' },
				],

				init() {
					this.updateColorScheme();
					this.$watch('hexInput', () => this.calculate());
					this.$watch('colorScheme', () => this.updateColorScheme());
				},

				methodDefinition(methodId) {
					const method = this.methodOptions.find((option) => option.id === methodId);
					if (!method) {
						throw new Error(`Unknown color distance method: ${methodId}`);
					}

					return method;
				},

				resultsFor(methodId) {
					return this[this.methodDefinition(methodId).resultsKey];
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
						const oklab = this.rgbToOKLab(rgba.r, rgba.g, rgba.b);
						const xyz = this.rgbToXYZ(rgba.r, rgba.g, rgba.b);

						return {
							name: entry.name,
							hex: this.toHex6(rgba.r, rgba.g, rgba.b),
							rgb: { r: rgba.r, g: rgba.g, b: rgba.b },
							hsl,
							lab,
							oklab,
							cam16ucs: this.xyzToCAM16UCS(xyz),
							din99o: this.labToDIN99o(lab),
							ipt: this.xyzToIPT(xyz),
							jzazbz: this.xyzToJzAzBz(xyz),
							ictcp: this.xyzToICtCp(xyz),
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
						this.resultsCIEDE2000 = [];
						this.resultsOKLab = [];
						this.resultsCAM16UCS = [];
						this.resultsDIN99o = [];
						this.resultsIPT = [];
						this.resultsJzAzBz = [];
						this.resultsICtCp = [];
						this.message = 'Enter a valid hex value (#RGB, #RRGGBB, #RGBA, #RRGGBBAA).';
						return;
					}

					const normalizedHex = this.toHex6(parsed.r, parsed.g, parsed.b);
					const normalizedHexAlpha = this.toHex8(parsed.r, parsed.g, parsed.b, parsed.a);
					const hsl = this.rgbToHsl(parsed.r, parsed.g, parsed.b);
					const lab = this.rgbToLab(parsed.r, parsed.g, parsed.b);
					const oklab = this.rgbToOKLab(parsed.r, parsed.g, parsed.b);
					const xyz = this.rgbToXYZ(parsed.r, parsed.g, parsed.b);
					const cam16ucs = this.xyzToCAM16UCS(xyz);
					const din99o = this.labToDIN99o(lab);
					const ipt = this.xyzToIPT(xyz);
					const jzazbz = this.xyzToJzAzBz(xyz);
					const ictcp = this.xyzToICtCp(xyz);

					this.parsed = {
						rgb: { r: parsed.r, g: parsed.g, b: parsed.b },
						hsl,
						lab,
						oklab,
						cam16ucs,
						din99o,
						ipt,
						jzazbz,
						ictcp,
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

					const ciede2000Rows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.ciede2000Distance(lab, candidate.lab),
					}));

					const oklabRows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.oklabDistance(oklab, candidate.oklab),
					}));

					const cam16ucsRows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.euclideanDistance(cam16ucs, candidate.cam16ucs),
					}));

					const din99oRows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.euclideanDistance(din99o, candidate.din99o),
					}));

					const iptRows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.euclideanDistance(ipt, candidate.ipt, 100),
					}));

					const jzazbzRows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.euclideanDistance(jzazbz, candidate.jzazbz, 100),
					}));

					const ictcpRows = this.indexedColors.map((candidate) => ({
						...candidate,
						distance: this.ictcpDistance(ictcp, candidate.ictcp),
					}));

					this.resultsRGB = this.selectTopWithTies(rgbRows, 10);
					this.resultsHSL = this.selectTopWithTies(hslRows, 10);
					this.resultsLAB = this.selectTopWithTies(labRows, 10);
					this.resultsCIEDE2000 = this.selectTopWithTies(ciede2000Rows, 10);
					this.resultsOKLab = this.selectTopWithTies(oklabRows, 10);
					this.resultsCAM16UCS = this.selectTopWithTies(cam16ucsRows, 10);
					this.resultsDIN99o = this.selectTopWithTies(din99oRows, 10);
					this.resultsIPT = this.selectTopWithTies(iptRows, 10);
					this.resultsJzAzBz = this.selectTopWithTies(jzazbzRows, 10);
					this.resultsICtCp = this.selectTopWithTies(ictcpRows, 10);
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

				euclideanDistance(source, target, scale = 1) {
					return scale * Math.hypot(
						source.x - target.x,
						source.y - target.y,
						source.z - target.z
					);
				},

				ictcpDistance(source, target) {
					const di = source.x - target.x;
					const dct = (source.y - target.y) / 2;
					const dcp = source.z - target.z;
					return 720 * Math.hypot(di, dct, dcp);
				},

				oklabDistance(source, target) {
					const dl = source.l - target.l;
					const da = source.a - target.a;
					const db = source.b - target.b;
					return 100 * Math.hypot(dl, da, db);
				},

				ciede2000Distance(source, target) {
					const degreesToRadians = Math.PI / 180;
					const radiansToDegrees = 180 / Math.PI;
					const chroma1 = Math.hypot(source.a, source.b);
					const chroma2 = Math.hypot(target.a, target.b);
					const meanChroma = (chroma1 + chroma2) / 2;
					const meanChroma7 = Math.pow(meanChroma, 7);
					const twentyFive7 = Math.pow(25, 7);
					const g = 0.5 * (1 - Math.sqrt(meanChroma7 / (meanChroma7 + twentyFive7)));
					const adjustedA1 = (1 + g) * source.a;
					const adjustedA2 = (1 + g) * target.a;
					const adjustedChroma1 = Math.hypot(adjustedA1, source.b);
					const adjustedChroma2 = Math.hypot(adjustedA2, target.b);
					const hue1 = (Math.atan2(source.b, adjustedA1) * radiansToDegrees + 360) % 360;
					const hue2 = (Math.atan2(target.b, adjustedA2) * radiansToDegrees + 360) % 360;
					const deltaLightness = target.l - source.l;
					const deltaChroma = adjustedChroma2 - adjustedChroma1;
					const hueDifference = hue2 - hue1;
					let deltaHueAngle = 0;

					if (adjustedChroma1 * adjustedChroma2 !== 0) {
						if (Math.abs(hueDifference) <= 180) {
							deltaHueAngle = hueDifference;
						} else if (hueDifference > 180) {
							deltaHueAngle = hueDifference - 360;
						} else {
							deltaHueAngle = hueDifference + 360;
						}
					}

					const deltaHue = 2 * Math.sqrt(adjustedChroma1 * adjustedChroma2)
						* Math.sin((deltaHueAngle / 2) * degreesToRadians);
					const meanLightness = (source.l + target.l) / 2;
					const meanAdjustedChroma = (adjustedChroma1 + adjustedChroma2) / 2;
					let meanHue = hue1 + hue2;

					if (adjustedChroma1 * adjustedChroma2 === 0) {
						meanHue = hue1 + hue2;
					} else if (Math.abs(hueDifference) <= 180) {
						meanHue /= 2;
					} else if (meanHue < 360) {
						meanHue = (meanHue + 360) / 2;
					} else {
						meanHue = (meanHue - 360) / 2;
					}

					const meanHueRadians = meanHue * degreesToRadians;
					const t = 1
						- 0.17 * Math.cos(meanHueRadians - 30 * degreesToRadians)
						+ 0.24 * Math.cos(2 * meanHueRadians)
						+ 0.32 * Math.cos(3 * meanHueRadians + 6 * degreesToRadians)
						- 0.20 * Math.cos(4 * meanHueRadians - 63 * degreesToRadians);
					const deltaTheta = 30 * Math.exp(-Math.pow((meanHue - 275) / 25, 2));
					const meanChroma7Adjusted = Math.pow(meanAdjustedChroma, 7);
					const rc = 2 * Math.sqrt(
						meanChroma7Adjusted / (meanChroma7Adjusted + twentyFive7)
					);
					const lightnessOffset = meanLightness - 50;
					const sl = 1 + (0.015 * Math.pow(lightnessOffset, 2))
						/ Math.sqrt(20 + Math.pow(lightnessOffset, 2));
					const sc = 1 + 0.045 * meanAdjustedChroma;
					const sh = 1 + 0.015 * meanAdjustedChroma * t;
					const rt = -Math.sin(2 * deltaTheta * degreesToRadians) * rc;
					const lightnessTerm = deltaLightness / sl;
					const chromaTerm = deltaChroma / sc;
					const hueTerm = deltaHue / sh;

					return Math.sqrt(
						Math.pow(lightnessTerm, 2)
						+ Math.pow(chromaTerm, 2)
						+ Math.pow(hueTerm, 2)
						+ rt * chromaTerm * hueTerm
					);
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

				rgbToXYZ(r, g, b) {
					const linear = [r, g, b].map((value) => {
						const channel = value / 255;
						return channel <= 0.04045
							? channel / 12.92
							: Math.pow((channel + 0.055) / 1.055, 2.4);
					});

					return {
						x: linear[0] * 0.4124564 + linear[1] * 0.3575761 + linear[2] * 0.1804375,
						y: linear[0] * 0.2126729 + linear[1] * 0.7151522 + linear[2] * 0.072175,
						z: linear[0] * 0.0193339 + linear[1] * 0.119192 + linear[2] * 0.9503041,
					};
				},

				multiplyMatrixVector(matrix, vector) {
					return matrix.map((row) => row.reduce((sum, value, index) => sum + value * vector[index], 0));
				},

				signedPower(value, exponent) {
					return Math.sign(value) * Math.pow(Math.abs(value), exponent);
				},

				labToDIN99o(lab) {
					const angle = 26 * Math.PI / 180;
					const e = lab.a * Math.cos(angle) + lab.b * Math.sin(angle);
					const f = 0.83 * (lab.b * Math.cos(angle) - lab.a * Math.sin(angle));
					const chroma = Math.hypot(e, f);
					const compressedChroma = Math.log1p(0.075 * chroma) / 0.0435;
					const hue = Math.atan2(f, e) + angle;

					return {
						x: (100 / Math.log(1.39)) * Math.log1p(0.0039 * lab.l),
						y: compressedChroma * Math.cos(hue),
						z: compressedChroma * Math.sin(hue),
					};
				},

				xyzToIPT(xyz) {
					const xyzToLms = [
						[0.4002, 0.7075, -0.0807],
						[-0.228, 1.15, 0.0612],
						[0, 0, 0.9184],
					];
					const lmsToIpt = [
						[0.4, 0.4, 0.2],
						[4.455, -4.851, 0.396],
						[0.8056, 0.3572, -1.1628],
					];
					const lms = this.multiplyMatrixVector(xyzToLms, [xyz.x, xyz.y, xyz.z]);
					const ipt = this.multiplyMatrixVector(lmsToIpt, lms.map((value) => this.signedPower(value, 0.43)));

					return { x: ipt[0], y: ipt[1], z: ipt[2] };
				},

				xyzToCAM16UCS(xyz) {
					const cat16 = [
						[0.401288, 0.650173, -0.051461],
						[-0.250268, 1.204414, 0.045854],
						[-0.002079, 0.048952, 0.953127],
					];
					const white = [95.047, 100, 108.883];
					const adaptingLuminance = (64 / Math.PI) * 0.2;
					const backgroundLuminance = 20;
					const surroundF = 1;
					const surroundC = 0.69;
					const surroundNc = 1;
					const whiteCone = this.multiplyMatrixVector(cat16, white);
					const degreeOfAdaptation = Math.max(0, Math.min(
						surroundF * (1 - (1 / 3.6) * Math.exp((-adaptingLuminance - 42) / 92)),
						1
					));
					const adaptation = whiteCone.map((channel) =>
						(1 - degreeOfAdaptation) + degreeOfAdaptation * 100 / channel
					);
					const k = 1 / (5 * adaptingLuminance + 1);
					const k4 = Math.pow(k, 4);
					const fl = k4 * adaptingLuminance
						+ 0.1 * Math.pow(1 - k4, 2) * Math.cbrt(5 * adaptingLuminance);
					const n = backgroundLuminance / 100;
					const zFactor = 1.48 + Math.sqrt(n);
					const nbb = 0.725 * Math.pow(n, -0.2);
					const adaptResponse = (channel) => {
						const compressed = Math.pow(fl * Math.abs(channel) / 100, 0.42);
						return Math.sign(channel) * 400 * compressed / (compressed + 27.13);
					};
					const adaptedWhite = whiteCone.map((channel, index) =>
						adaptResponse(channel * adaptation[index])
					);
					const achromaticWhite = nbb * (
						2 * adaptedWhite[0] + adaptedWhite[1] + 0.05 * adaptedWhite[2]
					);
					const cone = this.multiplyMatrixVector(cat16, [xyz.x * 100, xyz.y * 100, xyz.z * 100])
						.map((channel, index) => channel * adaptation[index]);
					const adapted = cone.map(adaptResponse);
					const a = adapted[0] + (-12 * adapted[1] + adapted[2]) / 11;
					const b = (adapted[0] + adapted[1] - 2 * adapted[2]) / 9;
					const hue = Math.atan2(b, a);
					const eccentricity = 0.25 * (Math.cos(hue + 2) + 3.8);
					const t = (50000 / 13) * surroundNc * nbb * eccentricity * Math.hypot(a, b)
						/ (adapted[0] + adapted[1] + 1.05 * adapted[2] + 0.305);
					const alpha = Math.pow(t, 0.9) * Math.pow(1.64 - Math.pow(0.29, n), 0.73);
					const achromatic = nbb * (2 * adapted[0] + adapted[1] + 0.05 * adapted[2]);
					const lightness = 100 * Math.pow(achromatic / achromaticWhite, surroundC * zFactor);
					const chroma = alpha * Math.sqrt(lightness / 100);
					const colorfulness = chroma * Math.pow(fl, 0.25);
					const jPrime = (1 + 100 * 0.007) * lightness / (1 + 0.007 * lightness);
					const mPrime = Math.log1p(0.0228 * colorfulness) / 0.0228;

					return {
						x: jPrime,
						y: mPrime * Math.cos(hue),
						z: mPrime * Math.sin(hue),
					};
				},

				xyzToJzAzBz(xyz) {
					const xyzToLms = [
						[0.41478972, 0.579999, 0.014648],
						[-0.20151, 1.120649, 0.0531008],
						[-0.0166008, 0.2648, 0.6684799],
					];
					const b = 1.15;
					const g = 0.66;
					const absoluteX = xyz.x * 203;
					const absoluteY = xyz.y * 203;
					const absoluteZ = xyz.z * 203;
					const modifiedX = b * absoluteX - (b - 1) * absoluteZ;
					const modifiedY = g * absoluteY - (g - 1) * absoluteX;
					const lms = this.multiplyMatrixVector(xyzToLms, [modifiedX, modifiedY, absoluteZ]);
					const n = 2610 / 16384;
					const c1 = 3424 / 4096;
					const c2 = 2413 / 128;
					const c3 = 2392 / 128;
					const p = (1.7 * 2523) / 32;
					const pq = (value) => {
						const powered = Math.pow(value / 10000, n);
						return Math.pow((c1 + c2 * powered) / (1 + c3 * powered), p);
					};
					const [iz, az, bz] = this.multiplyMatrixVector(
						[
							[0.5, 0.5, 0],
							[3.524, -4.066708, 0.542708],
							[0.199076, 1.096799, -1.295875],
						],
						lms.map(pq)
					);
					const d = -0.56;
					const d0 = 1.6295499532821566e-11;
					const jz = ((1 + d) * iz) / (1 + d * iz) - d0;

					return { x: jz, y: az, z: bz };
				},

				xyzToICtCp(xyz) {
					const xyzToLms = [
						[0.3592832590121217, 0.6976051147779502, -0.035891593232029],
						[-0.1920808463704993, 1.1004767970374321, 0.0753748658519118],
						[0.0070797844607479, 0.0748396662186362, 0.8433265453898765],
					];
					const lms = this.multiplyMatrixVector(
						xyzToLms,
						[xyz.x * 203, xyz.y * 203, xyz.z * 203]
					);
					const m1 = 2610 / 16384;
					const m2 = 2523 / 32;
					const c1 = 3424 / 4096;
					const c2 = 2413 / 128;
					const c3 = 2392 / 128;
					const pq = (value) => {
						const powered = Math.pow(value / 10000, m1);
						return Math.pow((c1 + c2 * powered) / (1 + c3 * powered), m2);
					};
					const [l, m, s] = lms.map(pq);

					return {
						x: (l + m) / 2,
						y: (6610 * l - 13613 * m + 7003 * s) / 4096,
						z: (17933 * l - 17390 * m - 543 * s) / 4096,
					};
				},

				rgbToOKLab(r, g, b) {
					const linear = [r, g, b].map((value) => {
						const channel = value / 255;
						return channel <= 0.04045
							? channel / 12.92
							: Math.pow((channel + 0.055) / 1.055, 2.4);
					});
					const red = linear[0];
					const green = linear[1];
					const blue = linear[2];
					const l = Math.cbrt(0.4122214708 * red + 0.5363325363 * green + 0.0514459929 * blue);
					const m = Math.cbrt(0.2119034982 * red + 0.6806995451 * green + 0.1073969566 * blue);
					const s = Math.cbrt(0.0883024619 * red + 0.2817188376 * green + 0.6299787005 * blue);

					return {
						l: 0.2104542553 * l + 0.793617785 * m - 0.0040720468 * s,
						a: 1.9779984951 * l - 2.428592205 * m + 0.4505937099 * s,
						b: 0.0259040371 * l + 0.7827717662 * m - 0.808675766 * s,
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
							Choose a color scheme, then enter any hex color to compare nearest matches using ten distance models: RGB, HSL, LAB, CIEDE2000, OKLab, CAM16-UCS, DIN99o, IPT, JzAzBz, and ICtCp.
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
							<p class="text-sm text-slate-600">Choose a distance model for each column. Top 10 matches with ties included.</p>
							<p class="mt-1 text-xs leading-5 text-slate-500">CAM16-UCS uses average sRGB viewing conditions. JzAzBz and ICtCp assume a 203 cd/m² reference white; IPT and JzAzBz distances are scaled x100, and ICtCp uses Delta E ITP.</p>
						</div>
						<div class="flex items-center gap-4">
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

					<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
						<template x-for="(method, index) in selectedMethods" :key="`method-column-${index}`">
							<article class="rounded-2xl border border-orange-100 bg-white p-4">
								<div class="mb-3 flex items-end justify-between gap-3">
									<label class="min-w-0 flex-1">
										<span class="mb-1 block text-xs font-semibold uppercase tracking-[0.16em] text-slate-500" x-text="`Column ${index + 1}`"></span>
										<select
											x-model="selectedMethods[index]"
											:aria-label="`Distance method for column ${index + 1}`"
											class="w-full rounded-lg border border-orange-200 bg-white px-2 py-2 text-sm font-semibold text-slate-800 outline-none focus:border-accent focus:ring-4 focus:ring-orange-100"
										>
											<template x-for="option in methodOptions" :key="option.id">
												<option :value="option.id" x-text="option.label"></option>
											</template>
										</select>
									</label>
									<span class="shrink-0 text-xs font-medium text-slate-500" x-text="`${resultsFor(method).length} rows`"></span>
								</div>
								<ul class="grid gap-2">
									<template x-for="row in resultsFor(method)" :key="`${method}-${row.name}`">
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
								<p x-show="!hasValidInput" class="pt-2 text-sm text-slate-500" x-text="`Enter a valid hex value to calculate ${methodDefinition(method).label} matches.`"></p>
							</article>
						</template>
					</div>
				</section>
			</section>
		</main>
	</div>
</body>
</html>
