<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Color Scheme Finder</title>
	<link rel="preconnect" href="https://fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=sora:400,500,600,700" rel="stylesheet" />
	<script src="https://cdn.tailwindcss.com"></script>
	<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
	<script>
		// License: The Open Group and Oracle permissive licenses. Source: https://www.x.org/releases/individual/app/rgb-1.1.1.tar.gz
		const X11_COLOR_DATA = "FFFAFA=snow / snow1|F8F8FF=ghost white / GhostWhite|F5F5F5=white smoke / WhiteSmoke / gray96 / grey96|DCDCDC=gainsboro|FFFAF0=floral white / FloralWhite|FDF5E6=old lace / OldLace|FAF0E6=linen|FAEBD7=antique white / AntiqueWhite|FFEFD5=papaya whip / PapayaWhip|FFEBCD=blanched almond / BlanchedAlmond|FFE4C4=bisque / bisque1|FFDAB9=peach puff / PeachPuff / PeachPuff1|FFDEAD=navajo white / NavajoWhite / NavajoWhite1|FFE4B5=moccasin|FFF8DC=cornsilk / cornsilk1|FFFFF0=ivory / ivory1|FFFACD=lemon chiffon / LemonChiffon / LemonChiffon1|FFF5EE=seashell / seashell1|F0FFF0=honeydew / honeydew1|F5FFFA=mint cream / MintCream|F0FFFF=azure / azure1|F0F8FF=alice blue / AliceBlue|E6E6FA=lavender|FFF0F5=lavender blush / LavenderBlush / LavenderBlush1|FFE4E1=misty rose / MistyRose / MistyRose1|FFFFFF=white / gray100 / grey100|000000=black / gray0 / grey0|2F4F4F=dark slate gray / DarkSlateGray / dark slate grey / DarkSlateGrey|696969=dim gray / DimGray / dim grey / DimGrey / gray41 / grey41|708090=slate gray / SlateGray / slate grey / SlateGrey|778899=light slate gray / LightSlateGray / light slate grey / LightSlateGrey|BEBEBE=gray / grey / x11 gray / X11Gray / x11 grey / X11Grey|808080=web gray / WebGray / web grey / WebGrey|D3D3D3=light grey / LightGrey / light gray / LightGray|191970=midnight blue / MidnightBlue|000080=navy / navy blue / NavyBlue|6495ED=cornflower blue / CornflowerBlue|483D8B=dark slate blue / DarkSlateBlue|6A5ACD=slate blue / SlateBlue|7B68EE=medium slate blue / MediumSlateBlue|8470FF=light slate blue / LightSlateBlue|0000CD=medium blue / MediumBlue / blue3|4169E1=royal blue / RoyalBlue|0000FF=blue / blue1|1E90FF=dodger blue / DodgerBlue / DodgerBlue1|00BFFF=deep sky blue / DeepSkyBlue / DeepSkyBlue1|87CEEB=sky blue / SkyBlue|87CEFA=light sky blue / LightSkyBlue|4682B4=steel blue / SteelBlue|B0C4DE=light steel blue / LightSteelBlue|ADD8E6=light blue / LightBlue|B0E0E6=powder blue / PowderBlue|AFEEEE=pale turquoise / PaleTurquoise|00CED1=dark turquoise / DarkTurquoise|48D1CC=medium turquoise / MediumTurquoise|40E0D0=turquoise|00FFFF=cyan / aqua / cyan1|E0FFFF=light cyan / LightCyan / LightCyan1|5F9EA0=cadet blue / CadetBlue|66CDAA=medium aquamarine / MediumAquamarine / aquamarine3|7FFFD4=aquamarine / aquamarine1|006400=dark green / DarkGreen|556B2F=dark olive green / DarkOliveGreen|8FBC8F=dark sea green / DarkSeaGreen|2E8B57=sea green / SeaGreen / SeaGreen4|3CB371=medium sea green / MediumSeaGreen|20B2AA=light sea green / LightSeaGreen|98FB98=pale green / PaleGreen|00FF7F=spring green / SpringGreen / SpringGreen1|7CFC00=lawn green / LawnGreen|00FF00=green / lime / x11 green / X11Green / green1|008000=web green / WebGreen|7FFF00=chartreuse / chartreuse1|00FA9A=medium spring green / MediumSpringGreen|ADFF2F=green yellow / GreenYellow|32CD32=lime green / LimeGreen|9ACD32=yellow green / YellowGreen / OliveDrab3|228B22=forest green / ForestGreen|6B8E23=olive drab / OliveDrab|BDB76B=dark khaki / DarkKhaki|F0E68C=khaki|EEE8AA=pale goldenrod / PaleGoldenrod|FAFAD2=light goldenrod yellow / LightGoldenrodYellow|FFFFE0=light yellow / LightYellow / LightYellow1|FFFF00=yellow / yellow1|FFD700=gold / gold1|EEDD82=light goldenrod / LightGoldenrod|DAA520=goldenrod|B8860B=dark goldenrod / DarkGoldenrod|BC8F8F=rosy brown / RosyBrown|CD5C5C=indian red / IndianRed|8B4513=saddle brown / SaddleBrown / chocolate4|A0522D=sienna|CD853F=peru / tan3|DEB887=burlywood|F5F5DC=beige|F5DEB3=wheat|F4A460=sandy brown / SandyBrown|D2B48C=tan|D2691E=chocolate|B22222=firebrick|A52A2A=brown|E9967A=dark salmon / DarkSalmon|FA8072=salmon|FFA07A=light salmon / LightSalmon / LightSalmon1|FFA500=orange / orange1|FF8C00=dark orange / DarkOrange|FF7F50=coral|F08080=light coral / LightCoral|FF6347=tomato / tomato1|FF4500=orange red / OrangeRed / OrangeRed1|FF0000=red / red1|FF69B4=hot pink / HotPink|FF1493=deep pink / DeepPink / DeepPink1|FFC0CB=pink|FFB6C1=light pink / LightPink|DB7093=pale violet red / PaleVioletRed|B03060=maroon / x11 maroon / X11Maroon|800000=web maroon / WebMaroon|C71585=medium violet red / MediumVioletRed|D02090=violet red / VioletRed|FF00FF=magenta / fuchsia / magenta1|EE82EE=violet|DDA0DD=plum|DA70D6=orchid|BA55D3=medium orchid / MediumOrchid|9932CC=dark orchid / DarkOrchid|9400D3=dark violet / DarkViolet|8A2BE2=blue violet / BlueViolet|A020F0=purple / x11 purple / X11Purple|800080=web purple / WebPurple|9370DB=medium purple / MediumPurple|D8BFD8=thistle|EEE9E9=snow2|CDC9C9=snow3|8B8989=snow4|EEE5DE=seashell2|CDC5BF=seashell3|8B8682=seashell4|FFEFDB=AntiqueWhite1|EEDFCC=AntiqueWhite2|CDC0B0=AntiqueWhite3|8B8378=AntiqueWhite4|EED5B7=bisque2|CDB79E=bisque3|8B7D6B=bisque4|EECBAD=PeachPuff2|CDAF95=PeachPuff3|8B7765=PeachPuff4|EECFA1=NavajoWhite2|CDB38B=NavajoWhite3|8B795E=NavajoWhite4|EEE9BF=LemonChiffon2|CDC9A5=LemonChiffon3|8B8970=LemonChiffon4|EEE8CD=cornsilk2|CDC8B1=cornsilk3|8B8878=cornsilk4|EEEEE0=ivory2|CDCDC1=ivory3|8B8B83=ivory4|E0EEE0=honeydew2|C1CDC1=honeydew3|838B83=honeydew4|EEE0E5=LavenderBlush2|CDC1C5=LavenderBlush3|8B8386=LavenderBlush4|EED5D2=MistyRose2|CDB7B5=MistyRose3|8B7D7B=MistyRose4|E0EEEE=azure2|C1CDCD=azure3|838B8B=azure4|836FFF=SlateBlue1|7A67EE=SlateBlue2|6959CD=SlateBlue3|473C8B=SlateBlue4|4876FF=RoyalBlue1|436EEE=RoyalBlue2|3A5FCD=RoyalBlue3|27408B=RoyalBlue4|0000EE=blue2|00008B=blue4 / dark blue / DarkBlue|1C86EE=DodgerBlue2|1874CD=DodgerBlue3|104E8B=DodgerBlue4|63B8FF=SteelBlue1|5CACEE=SteelBlue2|4F94CD=SteelBlue3|36648B=SteelBlue4|00B2EE=DeepSkyBlue2|009ACD=DeepSkyBlue3|00688B=DeepSkyBlue4|87CEFF=SkyBlue1|7EC0EE=SkyBlue2|6CA6CD=SkyBlue3|4A708B=SkyBlue4|B0E2FF=LightSkyBlue1|A4D3EE=LightSkyBlue2|8DB6CD=LightSkyBlue3|607B8B=LightSkyBlue4|C6E2FF=SlateGray1|B9D3EE=SlateGray2|9FB6CD=SlateGray3|6C7B8B=SlateGray4|CAE1FF=LightSteelBlue1|BCD2EE=LightSteelBlue2|A2B5CD=LightSteelBlue3|6E7B8B=LightSteelBlue4|BFEFFF=LightBlue1|B2DFEE=LightBlue2|9AC0CD=LightBlue3|68838B=LightBlue4|D1EEEE=LightCyan2|B4CDCD=LightCyan3|7A8B8B=LightCyan4|BBFFFF=PaleTurquoise1|AEEEEE=PaleTurquoise2|96CDCD=PaleTurquoise3|668B8B=PaleTurquoise4|98F5FF=CadetBlue1|8EE5EE=CadetBlue2|7AC5CD=CadetBlue3|53868B=CadetBlue4|00F5FF=turquoise1|00E5EE=turquoise2|00C5CD=turquoise3|00868B=turquoise4|00EEEE=cyan2|00CDCD=cyan3|008B8B=cyan4 / dark cyan / DarkCyan|97FFFF=DarkSlateGray1|8DEEEE=DarkSlateGray2|79CDCD=DarkSlateGray3|528B8B=DarkSlateGray4|76EEC6=aquamarine2|458B74=aquamarine4|C1FFC1=DarkSeaGreen1|B4EEB4=DarkSeaGreen2|9BCD9B=DarkSeaGreen3|698B69=DarkSeaGreen4|54FF9F=SeaGreen1|4EEE94=SeaGreen2|43CD80=SeaGreen3|9AFF9A=PaleGreen1|90EE90=PaleGreen2 / light green / LightGreen|7CCD7C=PaleGreen3|548B54=PaleGreen4|00EE76=SpringGreen2|00CD66=SpringGreen3|008B45=SpringGreen4|00EE00=green2|00CD00=green3|008B00=green4|76EE00=chartreuse2|66CD00=chartreuse3|458B00=chartreuse4|C0FF3E=OliveDrab1|B3EE3A=OliveDrab2|698B22=OliveDrab4|CAFF70=DarkOliveGreen1|BCEE68=DarkOliveGreen2|A2CD5A=DarkOliveGreen3|6E8B3D=DarkOliveGreen4|FFF68F=khaki1|EEE685=khaki2|CDC673=khaki3|8B864E=khaki4|FFEC8B=LightGoldenrod1|EEDC82=LightGoldenrod2|CDBE70=LightGoldenrod3|8B814C=LightGoldenrod4|EEEED1=LightYellow2|CDCDB4=LightYellow3|8B8B7A=LightYellow4|EEEE00=yellow2|CDCD00=yellow3|8B8B00=yellow4|EEC900=gold2|CDAD00=gold3|8B7500=gold4|FFC125=goldenrod1|EEB422=goldenrod2|CD9B1D=goldenrod3|8B6914=goldenrod4|FFB90F=DarkGoldenrod1|EEAD0E=DarkGoldenrod2|CD950C=DarkGoldenrod3|8B6508=DarkGoldenrod4|FFC1C1=RosyBrown1|EEB4B4=RosyBrown2|CD9B9B=RosyBrown3|8B6969=RosyBrown4|FF6A6A=IndianRed1|EE6363=IndianRed2|CD5555=IndianRed3|8B3A3A=IndianRed4|FF8247=sienna1|EE7942=sienna2|CD6839=sienna3|8B4726=sienna4|FFD39B=burlywood1|EEC591=burlywood2|CDAA7D=burlywood3|8B7355=burlywood4|FFE7BA=wheat1|EED8AE=wheat2|CDBA96=wheat3|8B7E66=wheat4|FFA54F=tan1|EE9A49=tan2|8B5A2B=tan4|FF7F24=chocolate1|EE7621=chocolate2|CD661D=chocolate3|FF3030=firebrick1|EE2C2C=firebrick2|CD2626=firebrick3|8B1A1A=firebrick4|FF4040=brown1|EE3B3B=brown2|CD3333=brown3|8B2323=brown4|FF8C69=salmon1|EE8262=salmon2|CD7054=salmon3|8B4C39=salmon4|EE9572=LightSalmon2|CD8162=LightSalmon3|8B5742=LightSalmon4|EE9A00=orange2|CD8500=orange3|8B5A00=orange4|FF7F00=DarkOrange1|EE7600=DarkOrange2|CD6600=DarkOrange3|8B4500=DarkOrange4|FF7256=coral1|EE6A50=coral2|CD5B45=coral3|8B3E2F=coral4|EE5C42=tomato2|CD4F39=tomato3|8B3626=tomato4|EE4000=OrangeRed2|CD3700=OrangeRed3|8B2500=OrangeRed4|EE0000=red2|CD0000=red3|8B0000=red4 / dark red / DarkRed|EE1289=DeepPink2|CD1076=DeepPink3|8B0A50=DeepPink4|FF6EB4=HotPink1|EE6AA7=HotPink2|CD6090=HotPink3|8B3A62=HotPink4|FFB5C5=pink1|EEA9B8=pink2|CD919E=pink3|8B636C=pink4|FFAEB9=LightPink1|EEA2AD=LightPink2|CD8C95=LightPink3|8B5F65=LightPink4|FF82AB=PaleVioletRed1|EE799F=PaleVioletRed2|CD6889=PaleVioletRed3|8B475D=PaleVioletRed4|FF34B3=maroon1|EE30A7=maroon2|CD2990=maroon3|8B1C62=maroon4|FF3E96=VioletRed1|EE3A8C=VioletRed2|CD3278=VioletRed3|8B2252=VioletRed4|EE00EE=magenta2|CD00CD=magenta3|8B008B=magenta4 / dark magenta / DarkMagenta|FF83FA=orchid1|EE7AE9=orchid2|CD69C9=orchid3|8B4789=orchid4|FFBBFF=plum1|EEAEEE=plum2|CD96CD=plum3|8B668B=plum4|E066FF=MediumOrchid1|D15FEE=MediumOrchid2|B452CD=MediumOrchid3|7A378B=MediumOrchid4|BF3EFF=DarkOrchid1|B23AEE=DarkOrchid2|9A32CD=DarkOrchid3|68228B=DarkOrchid4|9B30FF=purple1|912CEE=purple2|7D26CD=purple3|551A8B=purple4|AB82FF=MediumPurple1|9F79EE=MediumPurple2|8968CD=MediumPurple3|5D478B=MediumPurple4|FFE1FF=thistle1|EED2EE=thistle2|CDB5CD=thistle3|8B7B8B=thistle4|030303=gray1 / grey1|050505=gray2 / grey2|080808=gray3 / grey3|0A0A0A=gray4 / grey4|0D0D0D=gray5 / grey5|0F0F0F=gray6 / grey6|121212=gray7 / grey7|141414=gray8 / grey8|171717=gray9 / grey9|1A1A1A=gray10 / grey10|1C1C1C=gray11 / grey11|1F1F1F=gray12 / grey12|212121=gray13 / grey13|242424=gray14 / grey14|262626=gray15 / grey15|292929=gray16 / grey16|2B2B2B=gray17 / grey17|2E2E2E=gray18 / grey18|303030=gray19 / grey19|333333=gray20 / grey20|363636=gray21 / grey21|383838=gray22 / grey22|3B3B3B=gray23 / grey23|3D3D3D=gray24 / grey24|404040=gray25 / grey25|424242=gray26 / grey26|454545=gray27 / grey27|474747=gray28 / grey28|4A4A4A=gray29 / grey29|4D4D4D=gray30 / grey30|4F4F4F=gray31 / grey31|525252=gray32 / grey32|545454=gray33 / grey33|575757=gray34 / grey34|595959=gray35 / grey35|5C5C5C=gray36 / grey36|5E5E5E=gray37 / grey37|616161=gray38 / grey38|636363=gray39 / grey39|666666=gray40 / grey40|6B6B6B=gray42 / grey42|6E6E6E=gray43 / grey43|707070=gray44 / grey44|737373=gray45 / grey45|757575=gray46 / grey46|787878=gray47 / grey47|7A7A7A=gray48 / grey48|7D7D7D=gray49 / grey49|7F7F7F=gray50 / grey50|828282=gray51 / grey51|858585=gray52 / grey52|878787=gray53 / grey53|8A8A8A=gray54 / grey54|8C8C8C=gray55 / grey55|8F8F8F=gray56 / grey56|919191=gray57 / grey57|949494=gray58 / grey58|969696=gray59 / grey59|999999=gray60 / grey60|9C9C9C=gray61 / grey61|9E9E9E=gray62 / grey62|A1A1A1=gray63 / grey63|A3A3A3=gray64 / grey64|A6A6A6=gray65 / grey65|A8A8A8=gray66 / grey66|ABABAB=gray67 / grey67|ADADAD=gray68 / grey68|B0B0B0=gray69 / grey69|B3B3B3=gray70 / grey70|B5B5B5=gray71 / grey71|B8B8B8=gray72 / grey72|BABABA=gray73 / grey73|BDBDBD=gray74 / grey74|BFBFBF=gray75 / grey75|C2C2C2=gray76 / grey76|C4C4C4=gray77 / grey77|C7C7C7=gray78 / grey78|C9C9C9=gray79 / grey79|CCCCCC=gray80 / grey80|CFCFCF=gray81 / grey81|D1D1D1=gray82 / grey82|D4D4D4=gray83 / grey83|D6D6D6=gray84 / grey84|D9D9D9=gray85 / grey85|DBDBDB=gray86 / grey86|DEDEDE=gray87 / grey87|E0E0E0=gray88 / grey88|E3E3E3=gray89 / grey89|E5E5E5=gray90 / grey90|E8E8E8=gray91 / grey91|EBEBEB=gray92 / grey92|EDEDED=gray93 / grey93|F0F0F0=gray94 / grey94|F2F2F2=gray95 / grey95|F7F7F7=gray97 / grey97|FAFAFA=gray98 / grey98|FCFCFC=gray99 / grey99|A9A9A9=dark grey / DarkGrey / dark gray / DarkGray|DC143C=crimson|4B0082=indigo|808000=olive|663399=rebecca purple / RebeccaPurple|C0C0C0=silver|008080=teal";
		window.RAW_X11_COLORS = X11_COLOR_DATA.split('|').map((entry) => {
			const [hex, name] = entry.split('=');
			return { name, hex: `#${hex}` };
		});

		const colorEntriesFromFamilies = (families, shades) =>
			Object.entries(families).flatMap(([family, values]) =>
				values.split(' ').map((hex, index) => ({
					name: `${family.replace(/-/g, ' ')} ${shades[index]}`,
					hex: `#${hex}`,
				}))
			);

		// Source: https://materialui.co/colors (classic palette, v6.4.0).
		const MATERIAL_SHADES = ['50', '100', '200', '300', '400', '500', '600', '700', '800', '900', 'A100', 'A200', 'A400', 'A700'];
		const MATERIAL_COLOR_FAMILIES = {
			red: 'FFEBEE FFCDD2 EF9A9A E57373 EF5350 F44336 E53935 D32F2F C62828 B71C1C FF8A80 FF5252 FF1744 D50000',
			pink: 'FCE4EC F8BBD0 F48FB1 F06292 EC407A E91E63 D81B60 C2185B AD1457 880E4F FF80AB FF4081 F50057 C51162',
			purple: 'F3E5F5 E1BEE7 CE93D8 BA68C8 AB47BC 9C27B0 8E24AA 7B1FA2 6A1B9A 4A148C EA80FC E040FB D500F9 AA00FF',
			'deep-purple': 'EDE7F6 D1C4E9 B39DDB 9575CD 7E57C2 673AB7 5E35B1 512DA8 4527A0 311B92 B388FF 7C4DFF 651FFF 6200EA',
			indigo: 'E8EAF6 C5CAE9 9FA8DA 7986CB 5C6BC0 3F51B5 3949AB 303F9F 283593 1A237E 8C9EFF 536DFE 3D5AFE 304FFE',
			blue: 'E3F2FD BBDEFB 90CAF9 64B5F6 42A5F5 2196F3 1E88E5 1976D2 1565C0 0D47A1 82B1FF 448AFF 2979FF 2962FF',
			'light-blue': 'E1F5FE B3E5FC 81D4FA 4FC3F7 29B6F6 03A9F4 039BE5 0288D1 0277BD 01579B 80D8FF 40C4FF 00B0FF 0091EA',
			cyan: 'E0F7FA B2EBF2 80DEEA 4DD0E1 26C6DA 00BCD4 00ACC1 0097A7 00838F 006064 84FFFF 18FFFF 00E5FF 00B8D4',
			teal: 'E0F2F1 B2DFDB 80CBC4 4DB6AC 26A69A 009688 00897B 00796B 00695C 004D40 A7FFEB 64FFDA 1DE9B6 00BFA5',
			green: 'E8F5E9 C8E6C9 A5D6A7 81C784 66BB6A 4CAF50 43A047 388E3C 2E7D32 1B5E20 B9F6CA 69F0AE 00E676 00C853',
			'light-green': 'F1F8E9 DCEDC8 C5E1A5 AED581 9CCC65 8BC34A 7CB342 689F38 558B2F 33691E CCFF90 B2FF59 76FF03 64DD17',
			lime: 'F9FBE7 F0F4C3 E6EE9C DCE775 D4E157 CDDC39 C0CA33 AFB42B 9E9D24 827717 F4FF81 EEFF41 C6FF00 AEEA00',
			yellow: 'FFFDE7 FFF9C4 FFF59D FFF176 FFEE58 FFEB3B FDD835 FBC02D F9A825 F57F17 FFFF8D FFFF00 FFEA00 FFD600',
			amber: 'FFF8E1 FFECB3 FFE082 FFD54F FFCA28 FFC107 FFB300 FFA000 FF8F00 FF6F00 FFE57F FFD740 FFC400 FFAB00',
			orange: 'FFF3E0 FFE0B2 FFCC80 FFB74D FFA726 FF9800 FB8C00 F57C00 EF6C00 E65100 FFD180 FFAB40 FF9100 FF6D00',
			'deep-orange': 'FBE9E7 FFCCBC FFAB91 FF8A65 FF7043 FF5722 F4511E E64A19 D84315 BF360C FF9E80 FF6E40 FF3D00 DD2C00',
			brown: 'EFEBE9 D7CCC8 BCAAA4 A1887F 8D6E63 795548 6D4C41 5D4037 4E342E 3E2723',
			grey: 'FAFAFA F5F5F5 EEEEEE E0E0E0 BDBDBD 9E9E9E 757575 616161 424242 212121',
			'blue-grey': 'ECEFF1 CFD8DC B0BEC5 90A4AE 78909C 607D8B 546E7A 455A64 37474F 263238',
		};
		const RAW_MATERIAL_COLORS = colorEntriesFromFamilies(MATERIAL_COLOR_FAMILIES, MATERIAL_SHADES);

		// License: MIT License. Source: https://github.com/twbs/bootstrap/tree/v5.3.9
		const BOOTSTRAP_SHADES = ['100', '200', '300', '400', '500', '600', '700', '800', '900'];
		const BOOTSTRAP_COLOR_FAMILIES = {
			blue: 'CFE2FF 9EC5FE 6EA8FE 3D8BFD 0D6EFD 0A58CA 084298 052C65 031633',
			indigo: 'E0CFFC C29FFA A370F7 8540F5 6610F2 520DC2 3D0A91 290661 140330',
			purple: 'E2D9F3 C5B3E6 A98EDA 8C68CD 6F42C1 59359A 432874 2C1A4D 160D27',
			pink: 'F7D6E6 EFADCE E685B5 DE5C9D D63384 AB296A 801F4F 561435 2B0A1A',
			red: 'F8D7DA F1AEB5 EA868F E35D6A DC3545 B02A37 842029 58151C 2C0B0E',
			orange: 'FFE5D0 FECBA1 FEB272 FD9843 FD7E14 CA6510 984C0C 653208 331904',
			yellow: 'FFF3CD FFE69C FFDA6A FFCD39 FFC107 CC9A06 997404 664D03 332701',
			green: 'D1E7DD A3CFBB 75B798 479F76 198754 146C43 0F5132 0A3622 051B11',
			teal: 'D2F4EA A6E9D5 79DFC1 4DD4AC 20C997 1AA179 13795B 0D503C 06281E',
			cyan: 'CFF4FC 9EEAF9 6EDFF6 3DD5F3 0DCAF0 0AA2C0 087990 055160 032830',
			gray: 'F8F9FA E9ECEF DEE2E6 CED4DA ADB5BD 6C757D 495057 343A40 212529',
		};
		const RAW_BOOTSTRAP_COLORS = [
			{ name: 'white', hex: '#FFFFFF' },
			{ name: 'black', hex: '#000000' },
			...colorEntriesFromFamilies(BOOTSTRAP_COLOR_FAMILIES, BOOTSTRAP_SHADES),
		];

		// License: Apache License 2.0. Source: https://www.npmjs.com/package/@spectrum-css/tokens/v/16.0.2
		const SPECTRUM_COLOR_SHADES = ['100', '200', '300', '400', '500', '600', '700', '800', '900', '1000', '1100', '1200', '1300', '1400', '1500', '1600'];
		const SPECTRUM_GRAY_SHADES = ['25', '50', '75', ...SPECTRUM_COLOR_SHADES.slice(0, 9), '1000'];
		const SPECTRUM_COLOR_FAMILIES = {
			gray: '111111 1B1B1B 222222 2C2C2C 323232 393939 444444 6D6D6D 8A8A8A AFAFAF DBDBDB F2F2F2 FFFFFF',
			blue: '0E173F 0F1C52 0C2175 122D9A 1A3AC3 2549E5 345BF8 4069FD 5681FF 6995FE 7CA9FC 98C0FC B5D5FD D5E7FE EEF5FF FFFFFF',
			red: '360A03 440D05 571107 73180B 931F11 B12617 CD2E1D DF3422 FC432E FF6756 FF8678 FFA79D FFC4BD FFDEDB FFF2F0 FFFFFF',
			orange: '311000 3D1500 501B00 6A2400 872F00 A23B00 B94900 C75200 E06400 F37500 FF8900 FFAD2D FFC974 FFE1B2 FFF3E1 FFFFFF',
			yellow: '251700 2F1D00 3D2700 533400 6B4300 825200 976100 A46A00 BA7C00 CB8D00 DA9F00 EBB700 F9CE00 FFE656 FFF6C3 FFFFFF',
			chartreuse: '171C00 1E2400 272F00 353F00 445200 536400 617400 6A7F00 7A9300 88A400 97B500 A9CB00 BBE100 DBF075 F2F9CE FFFFFF',
			celery: '0B1F00 0F2600 153301 1F4304 295608 32690B 3C7A0F 428612 4E9A17 58AC1C 64BE23 74D52E 88EA41 AAFB70 DEFFC6 FFFFFF',
			green: '001E17 00261D 003326 004430 02573A 036A43 047C4B 068850 099D59 0EAF62 18C16E 39D786 7EE7AC BDF1D0 E5FAEC FFFFFF',
			seafoam: '001E1B 002723 00322C 00433B 02564B 046959 067A67 088670 0A9A80 0CAD8E 0EBE9C 1DD6B0 7AE5CB BAF1DE E5F9F3 FFFFFF',
			cyan: '001D27 002431 003041 004058 005271 03638C 0873A8 0D7DBA 188EDC 269FF4 3FB1FF 6BC7FF 98DBFF C3ECFC E6F8FD FFFFFF',
			indigo: '1E005D 23006E 2F008C 3E0CAE 4F1ED1 5F34EB 6D4BF8 745BFC 8077FE 8B8DFE 99A1FF B0BAFF C7D0FF DFE4FF F3F4FF FFFFFF',
			purple: '29004F 320060 40007A 53009F 6B06C3 8222D7 943EE0 9D4EE4 AD69E9 BA7FED C595F0 D4B0F4 E1C9F7 EEE0FA F8F3FD FFFFFF',
			fuchsia: '32003D 3D004A 4F005F 660978 7F1792 9726AA AD33C0 BA3CCE D549EB E85BFD F07AFF F59FFF F8BFFF FBDBFF FDF1FF FFFFFF',
			magenta: '3B0016 4A001B 5D0022 7B002D 98073C B5134C CF1F5C E02665 FF3377 FF6095 FF80AB FFA3C2 FFC1D6 FFDCE8 FFF1F6 FFFFFF',
			pink: '3A0025 47002C 5A0039 73074B 8F1261 AB1D77 C4278A D52D97 EC43AF FB5AC4 FF7AD2 FF9FDF FFBFEA FFDBF3 FFF1FA FFFFFF',
			turquoise: '001E21 002529 003136 004248 03545C 056770 077883 09838E 0B97A4 0DA8B6 10BACA 40D0DC 80E1E7 B7F0F0 E4F9F9 FFFFFF',
			brown: '231808 2C1F0B 3A280E 4E3713 62471E 73582F 84683D 8F7245 A38454 B59362 C7A370 DEB982 E8CFA9 F2E3CE FAF4EC FFFFFF',
			silver: '1A1A1A 212121 2C2C2C 3B3B3B 4C4C4C 5C5C5C 6C6C6C 767676 898989 989898 A9A9A9 BEBEBE D3D3D3 E5E5E5 F4F4F4 FFFFFF',
			cinnamon: '301104 3B1505 4F1C07 64290F 7A391C 8F4A28 A35834 B0623B C07750 CE8863 DC9A76 E8B395 EFCBB7 F6E1D6 FCF4EF FFFFFF',
		};
		const RAW_SPECTRUM_COLORS = Object.entries(SPECTRUM_COLOR_FAMILIES).flatMap(([family, values]) => {
			const shades = family === 'gray' ? SPECTRUM_GRAY_SHADES : SPECTRUM_COLOR_SHADES;
			return values.split(' ').map((hex, index) => ({
				name: `${family} ${shades[index]}`,
				hex: `#${hex}`,
			}));
		});

		// License: MIT License. Source: https://github.com/yeun/open-color/tree/v1.9.1
		const OPEN_COLOR_SHADES = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
		const OPEN_COLOR_FAMILIES = {
			gray: 'F8F9FA F1F3F5 E9ECEF DEE2E6 CED4DA ADB5BD 868E96 495057 343A40 212529',
			red: 'FFF5F5 FFE3E3 FFC9C9 FFA8A8 FF8787 FF6B6B FA5252 F03E3E E03131 C92A2A',
			pink: 'FFF0F6 FFDEEB FCC2D7 FAA2C1 F783AC F06595 E64980 D6336C C2255C A61E4D',
			grape: 'F8F0FC F3D9FA EEBEFA E599F7 DA77F2 CC5DE8 BE4BDB AE3EC9 9C36B5 862E9C',
			violet: 'F3F0FF E5DBFF D0BFFF B197FC 9775FA 845EF7 7950F2 7048E8 6741D9 5F3DC4',
			indigo: 'EDF2FF DBE4FF BAC8FF 91A7FF 748FFC 5C7CFA 4C6EF5 4263EB 3B5BDB 364FC7',
			blue: 'E7F5FF D0EBFF A5D8FF 74C0FC 4DABF7 339AF0 228BE6 1C7ED6 1971C2 1864AB',
			cyan: 'E3FAFC C5F6FA 99E9F2 66D9E8 3BC9DB 22B8CF 15AABF 1098AD 0C8599 0B7285',
			teal: 'E6FCF5 C3FAE8 96F2D7 63E6BE 38D9A9 20C997 12B886 0CA678 099268 087F5B',
			green: 'EBFBEE D3F9D8 B2F2BB 8CE99A 69DB7C 51CF66 40C057 37B24D 2F9E44 2B8A3E',
			lime: 'F4FCE3 E9FAC8 D8F5A2 C0EB75 A9E34B 94D82D 82C91E 74B816 66A80F 5C940D',
			yellow: 'FFF9DB FFF3BF FFEC99 FFE066 FFD43B FCC419 FAB005 F59F00 F08C00 E67700',
			orange: 'FFF4E6 FFE8CC FFD8A8 FFC078 FFA94D FF922B FD7E14 F76707 E8590C D9480F',
		};
		const RAW_OPEN_COLOR_COLORS = [
			{ name: 'white', hex: '#FFFFFF' },
			{ name: 'black', hex: '#000000' },
			...colorEntriesFromFamilies(OPEN_COLOR_FAMILIES, OPEN_COLOR_SHADES),
		];
		// License: not stated by the source. Source: https://usemuro.com/en/ral-to-rgb-hex-converter
		const RAL_NAMES_MAP = {"1000":["Green beige","Grünbeige"],"1001":["Beige","Beige"],"1002":["Sand yellow","Sandgelb"],"1003":["Signal yellow","Signalgelb"],"1004":["Golden yellow","Goldgelb"],"1005":["Honey yellow","Honiggelb"],"1006":["Maize yellow","Maisgelb"],"1007":["Daffodil yellow","Narzissengelb"],"1011":["Brown beige","Braunbeige"],"1012":["Lemon yellow","Zitronengelb"],"1013":["Oyster white","Perlweiß"],"1014":["Ivory","Elfenbein"],"1015":["Light ivory","Hellelfenbein"],"1016":["Sulfur yellow","Schwefelgelb"],"1017":["Saffron yellow","Safrangelb"],"1018":["Zinc yellow","Zinkgelb"],"1019":["Grey beige","Graubeige"],"1020":["Olive yellow","Olivgelb"],"1021":["Colza yellow","Rapsgelb"],"1023":["Traffic yellow","Verkehrsgelb"],"1024":["Ochre yellow","Ockergelb"],"1026":["Luminous yellow","Leuchtgelb"],"1027":["Curry","Currygelb"],"1028":["Melon yellow","Melonengelb"],"1032":["Broom yellow","Ginstergelb"],"1033":["Dahlia yellow","Dahliengelb"],"1034":["Pastel yellow","Pastellgelb"],"1035":["Pearl beige","Perlbeige"],"1036":["Pearl gold","Perlgold"],"1037":["Sun yellow","Sonnengelb"],"2000":["Yellow orange","Gelborange"],"2001":["Red orange","Rotorange"],"2002":["Vermilion","Blutorange"],"2003":["Pastel orange","Pastellorange"],"2004":["Pure orange","Reinorange"],"2005":["Luminous orange","Leuchtorange"],"2007":["Luminous bright orange","Leuchthellorange"],"2008":["Bright red orange","Hellrotorange"],"2009":["Traffic orange","Verkehrsorange"],"2010":["Signal orange","Signalorange"],"2011":["Deep orange","Tieforange"],"2012":["Salmon orange","Lachsorange"],"2013":["Pearl orange","Perlorange"],"2017":["RAL orange","RAL-Orange"],"3000":["Flame red","Feuerrot"],"3001":["Signal red","Signalrot"],"3002":["Carmine red","Karminrot"],"3003":["Ruby red","Rubinrot"],"3004":["Purple red","Purpurrot"],"3005":["Wine red","Weinrot"],"3007":["Black red","Schwarzrot"],"3009":["Oxide red","Oxidrot"],"3011":["Brown red","Braunrot"],"3012":["Beige red","Beigerot"],"3013":["Tomato red","Tomatenrot"],"3014":["Antique pink","Altrosa"],"3015":["Light pink","Hellrosa"],"3016":["Coral red","Korallenrot"],"3017":["Rose","Rose"],"3018":["Strawberry red","Erdbeerrot"],"3020":["Traffic red","Verkehrsrot"],"3022":["Salmon pink","Lachsrot"],"3024":["Luminous red","Leuchtrot"],"3026":["Luminous bright red","Leuchthellrot"],"3027":["Raspberry red","Himbeerrot"],"3028":["Pure red","Reinrot"],"3031":["Orient red","Orientrot"],"3032":["Pearl ruby red","Perlrubinrot"],"3033":["Pearl pink","Perlrosa"],"4001":["Red lilac","Rotlila"],"4002":["Red violet","Rotviolett"],"4003":["Heather violet","Erikaviolett"],"4004":["Claret violet","Bordeauxviolett"],"4005":["Blue lilac","Blaulila"],"4006":["Traffic purple","Verkehrsviolett"],"4007":["Purple violet","Purpurviolett"],"4008":["Signal violet","Signalviolett"],"4009":["Pastel violet","Pastellviolett"],"4010":["Telemagenta","Telemagenta"],"4011":["Pearl violet","Perlviolett"],"4012":["Pearl blackberry","Perlbrombeer"],"5000":["Violet blue","Violettblau"],"5001":["Green blue","Grünblau"],"5002":["Ultramarine blue","Ultramarinblau"],"5003":["Sapphire blue","Saphirblau"],"5004":["Black blue","Schwarzblau"],"5005":["Signal blue","Signalblau"],"5007":["Brillant blue","Brillantblau"],"5008":["Grey blue","Graublau"],"5009":["Azure blue","Azurblau"],"5010":["Gentian blue","Enzianblau"],"5011":["Steel blue","Stahlblau"],"5012":["Light blue","Lichtblau"],"5013":["Cobalt blue","Kobaltblau"],"5014":["Pigeon blue","Taubenblau"],"5015":["Sky blue","Himmelblau"],"5017":["Traffic blue","Verkehrsblau"],"5018":["Turquoise blue","Türkisblau"],"5019":["Capri blue","Capriblau"],"5020":["Ocean blue","Ozeanblau"],"5021":["Water blue","Wasserblau"],"5022":["Night blue","Nachtblau"],"5023":["Distant blue","Fernblau"],"5024":["Pastel blue","Pastellblau"],"5025":["Pearl gentian blue","Perlenzian"],"5026":["Pearl night blue","Perlnachtblau"],"6000":["Patina green","Patinagrün"],"6001":["Emerald green","Smaragdgrün"],"6002":["Leaf green","Laubgrün"],"6003":["Olive green","Olivgrün"],"6004":["Blue green","Blaugrün"],"6005":["Moss green","Moosgrün"],"6006":["Grey olive","Grauoliv"],"6007":["Bottle green","Flaschengrün"],"6008":["Brown green","Braungrün"],"6009":["Fir green","Tannengrün"],"6010":["Grass green","Grasgrün"],"6011":["Reseda green","Resedagrün"],"6012":["Black green","Schwarzgrün"],"6013":["Reed green","Schilfgrün"],"6014":["Yellow olive","Gelboliv"],"6015":["Black olive","Schwarzoliv"],"6016":["Turquoise green","Türkisgrün"],"6017":["May green","Maigrün"],"6018":["Yellow green","Gelbgrün"],"6019":["Pastel green","Weißgrün"],"6020":["Chrome green","Chromoxidgrün"],"6021":["Pale green","Blassgrün"],"6022":["Olive drab","Braunoliv"],"6024":["Traffic green","Verkehrsgrün"],"6025":["Fern green","Farngrün"],"6026":["Opal green","Opalgrün"],"6027":["Light green","Lichtgrün"],"6028":["Pine green","Kieferngrün"],"6029":["Mint green","Minzgrün"],"6032":["Signal green","Signalgrün"],"6033":["Mint turquoise","Minttürkis"],"6034":["Pastel turquoise","Pastelltürkis"],"6035":["Pearl green","Perlgrün"],"6036":["Pearl opal green","Perlopalgrün"],"6037":["Pure green","Reingrün"],"6038":["Luminous green","Leuchtgrün"],"6039":["Fibrous green","Fasergrün"],"7000":["Squirrel grey","Fehgrau"],"7001":["Silver grey","Silbergrau"],"7002":["Olive grey","Olivgrau"],"7003":["Moss grey","Moosgrau"],"7004":["Signal grey","Signalgrau"],"7005":["Mouse grey","Mausgrau"],"7006":["Beige grey","Beigegrau"],"7008":["Khaki grey","Khakigrau"],"7009":["Green grey","Grüngrau"],"7010":["Tarpaulin grey","Zeltgrau"],"7011":["Iron grey","Eisengrau"],"7012":["Basalt grey","Basaltgrau"],"7013":["Brown grey","Braungrau"],"7015":["Slate grey","Schiefergrau"],"7016":["Anthracite grey","Anthrazitgrau"],"7021":["Black grey","Schwarzgrau"],"7022":["Umbra grey","Umbragrau"],"7023":["Concrete grey","Betongrau"],"7024":["Graphite grey","Graphitgrau"],"7026":["Granite grey","Granitgrau"],"7030":["Stone grey","Steingrau"],"7031":["Blue grey","Blaugrau"],"7032":["Pebble grey","Kieselgrau"],"7033":["Cement grey","Zementgrau"],"7034":["Yellow grey","Gelbgrau"],"7035":["Light grey","Lichtgrau"],"7036":["Platinum grey","Platingrau"],"7037":["Dusty grey","Staubgrau"],"7038":["Agate grey","Achatgrau"],"7039":["Quartz grey","Quarzgrau"],"7040":["Window grey","Fenstergrau"],"7042":["Traffic grey A","Verkehrsgrau A"],"7043":["Traffic grey B","Verkehrsgrau B"],"7044":["Silk grey","Seidengrau"],"7045":["Telegrey 1","Telegrau 1"],"7046":["Telegrey 2","Telegrau 2"],"7047":["Telegrey 4","Telegrau 4"],"7048":["Pearl mouse grey","Perlmausgrau"],"8000":["Green brown","Grünbraun"],"8001":["Ochre brown","Ockerbraun"],"8002":["Signal brown","Signalbraun"],"8003":["Clay brown","Lehmbraun"],"8004":["Copper brown","Kupferbraun"],"8007":["Fawn brown","Rehbraun"],"8008":["Olive brown","Olivbraun"],"8011":["Nut brown","Nußbraun"],"8012":["Red brown","Rotbraun"],"8014":["Sepia brown","Sepiabraun"],"8015":["Chestnut brown","Kastanienbraun"],"8016":["Mahogany brown","Mahagonibraun"],"8017":["Chocolate brown","Schokoladenbraun"],"8019":["Grey brown","Graubraun"],"8022":["Black brown","Schwarzbraun"],"8023":["Orange brown","Orangebraun"],"8024":["Beige brown","Beigebraun"],"8025":["Pale brown","Blassbraun"],"8028":["Terra brown","Terrabraun"],"8029":["Pearl copper","Perlkupfer"],"9001":["Cream","Cremeweiß"],"9002":["Grey white","Grauweiß"],"9003":["Signal white","Signalweiß"],"9004":["Signal black","Signalschwarz"],"9005":["Jet black","Tiefschwarz"],"9006":["White aluminium","Weißaluminium"],"9007":["Grey aluminium","Graualuminium"],"9010":["Pure white","Reinweiß"],"9011":["Graphite black","Graphitschwarz"],"9012":["Cleanroom white","Cleanroom White"],"9016":["Traffic white","Verkehrsweiß"],"9017":["Traffic black","Verkehrsschwarz"],"9018":["Papyrus white","Papyrusweiß"],"9022":["Pearl light grey","Perlhellgrau"],"9023":["Pearl dark grey","Perldunkelgrau"]};
		const RAW_RAL_COLORS = `
			1000:#CDBA88 1001:#D0B084 1002:#D2AA6D 1003:#F9A900 1004:#E49E00 1005:#CB8F00 1006:#E19000 1007:#E88C00 1011:#AF8050 1012:#DDAF28 1013:#E3D9C7 1014:#DDC49B 1015:#E6D2B5 1016:#F1DD39 1017:#F6A951 1018:#FACA31 1019:#A48F7A 1020:#A08F65 1021:#F6B600 1023:#F7B500 1024:#BA8F4C 1026:#FFFF00 1027:#A77F0F 1028:#FF9C00 1032:#E2A300 1033:#F99A1D 1034:#EB9C52 1035:#8F8370 1036:#806440 1037:#F09200
			2000:#DA6E00 2001:#BA481C 2002:#BF3922 2003:#F67829 2004:#E25304 2005:#FF4D08 2007:#FFB200 2008:#EC6B22 2009:#DE5308 2010:#D05D29 2011:#E26E0F 2012:#D5654E 2013:#923E25 2017:#FC5500
			3000:#A72920 3001:#9B2423 3002:#9B2321 3003:#861A22 3004:#6B1C23 3005:#59191F 3007:#3E2022 3009:#6D342D 3011:#782423 3012:#C5856D 3013:#972E25 3014:#CB7375 3015:#D8A0A6 3016:#A63D30 3017:#CA555D 3018:#C63F4A 3020:#BB1F11 3022:#CF6955 3024:#FF2D21 3026:#FF2A1C 3027:#AB273C 3028:#CC2C24 3031:#A63437 3032:#701D24 3033:#A53A2E
			4001:#816183 4002:#8D3C4B 4003:#C4618C 4004:#651E38 4005:#76689A 4006:#903373 4007:#47243C 4008:#844C82 4009:#9D8692 4010:#BB4077 4011:#6E6387 4012:#6A6B7F
			5000:#304F6E 5001:#0E4C64 5002:#00387A 5003:#1F3855 5004:#191E28 5005:#005387 5007:#376B8C 5008:#2B3A44 5009:#215F78 5010:#004F7C 5011:#1A2B3C 5012:#0089B6 5013:#193153 5014:#637D96 5015:#007CAF 5017:#005B8C 5018:#048B8C 5019:#005E83 5020:#00414B 5021:#007577 5022:#222D5A 5023:#41698C 5024:#6093AC 5025:#20697C 5026:#0F3052
			6000:#3C7460 6001:#366735 6002:#325928 6003:#50533C 6004:#024442 6005:#114232 6006:#3C392E 6007:#2C3222 6008:#36342A 6009:#27352A 6010:#4D6F39 6011:#6B7C59 6012:#2F3D3A 6013:#7C765A 6014:#474135 6015:#3D3D36 6016:#00694C 6017:#587F40 6018:#60993B 6019:#B9CEAC 6020:#37422F 6021:#8A9977 6022:#3A3327 6024:#008351 6025:#5E6E3B 6026:#005F4E 6027:#7EBAB5 6028:#315442 6029:#006F3D 6032:#237F52 6033:#45877F 6034:#7AADAC 6035:#194D25 6036:#04574B 6037:#008B29 6038:#00B51B 6039:#B3C43E
			7000:#7A888E 7001:#8C979C 7002:#817863 7003:#797669 7004:#9A9B9B 7005:#6B6E6B 7006:#766A5E 7008:#745F3D 7009:#5D6058 7010:#585C56 7011:#52595D 7012:#575D5E 7013:#575044 7015:#4F5358 7016:#383E42 7021:#2F3234 7022:#4C4A44 7023:#808076 7024:#45494E 7026:#374345 7030:#928E85 7031:#5B686D 7032:#B5B0A1 7033:#7F8274 7034:#92886F 7035:#C5C7C4 7036:#979392 7037:#7A7B7A 7038:#B0B0A9 7039:#6B665E 7040:#989EA1 7042:#8E9291 7043:#4F5250 7044:#B7B3A8 7045:#8D9295 7046:#7E868A 7047:#C8C8C7 7048:#817B73
			8000:#89693F 8001:#9D622B 8002:#794D3E 8003:#7E4B27 8004:#8D4931 8007:#70462B 8008:#724A25 8011:#5A3827 8012:#66332B 8014:#4A3526 8015:#5E2F26 8016:#4C2B20 8017:#442F29 8019:#3D3635 8022:#1A1719 8023:#A45729 8024:#795038 8025:#755847 8028:#513A2A 8029:#7F4031
			9001:#E9E0D2 9002:#D6D5CB 9003:#ECECE7 9004:#2B2B2C 9005:#0E0E10 9006:#A1A1A0 9007:#868581 9010:#F1EDE1 9011:#27292B 9012:#F8F2E1 9016:#F1F1EA 9017:#29292A 9018:#C8CBC4 9022:#858583 9023:#787B7A
		`.trim().split(/\s+/).map((entry) => {
			const [code, hex] = entry.split(':');
			const names = RAL_NAMES_MAP[code];
			return { 
				name: `RAL ${code}`, 
				...(names && { description: `${names[0]} / ${names[1]}` }),
				hex 
			};
		});
		// License: not stated by source. Source: https://hues.page/pantone-colors?set=coated
		const RAW_PANTONE_COATED_COLORS = `
			100 C=#F6EB64|101 C=#F6EB4C|102 C=#FAE30C|103 C=#C4A906|104 C=#AE9706|105 C=#8B7B29|106 C=#F8E74A|107 C=#FBE227|108 C=#FFDD12|109 C=#FED206|110 C=#D9AC09|111 C=#A98A06|112 C=#9C8416|113 C=#F7DF52|114 C=#FADF42|115 C=#FBDA25|116 C=#FECD0A|117 C=#CA9704|118 C=#AC8503|119 C=#887524|120 C=#FCDD66|121 C=#FBD95A|122 C=#FDD143|123 C=#FDC52E|124 C=#E9A905|125 C=#B58504|126 C=#997615|127 C=#F4DF6E|128 C=#F2D54F|129 C=#F0CE3F|130 C=#F0AA07|131 C=#CB8A05|132 C=#A07304|133 C=#6A571B|134 C=#FED473|135 C=#FFC85A|136 C=#FFC041|137 C=#FCA405|138 C=#DD7C04|139 C=#AD6C05|140 C=#72531E|141 C=#F1C95F|142 C=#F0BE4A|143 C=#F1B638|144 C=#ED8D0A|145 C=#CE8005|146 C=#A86F15|147 C=#725E2C|148 C=#FCCB8B|149 C=#FFC27E|150 C=#FEB35B|151 C=#FE8206|152 C=#E47205|153 C=#BE6B18|154 C=#995A1B|155 C=#EECF9F|156 C=#EBBE7D|157 C=#EBA356|158 C=#E97824|159 C=#CB6118|160 C=#A0561D|161 C=#613E21|162 C=#FFC0A3|163 C=#FC9D6E|164 C=#FE8043|165 C=#FF6A23|166 C=#E25208|167 C=#BD531E|168 C=#743B1E|169 C=#FDB3AA|170 C=#FF8776|171 C=#FF5E3B|172 C=#FA4819|173 C=#CE4721|174 C=#953822|175 C=#6A342A|176 C=#FEB1BD|177 C=#FD818D|178 C=#FF5A5E|179 C=#E03D33|
			180 C=#BC3B36|181 C=#7F312E|182 C=#F9BBCD|183 C=#FC9CB3|184 C=#F35274|185 C=#E4092D|186 C=#CA1630|187 C=#A61C30|188 C=#762430|189 C=#F6A3BB|190 C=#F5769A|191 C=#EE416F|192 C=#E20C48|193 C=#C0143F|194 C=#9A2743|195 C=#792F41|196 C=#EDC8CE|197 C=#E59CAE|198 C=#DF4963|199 C=#D60534|200 C=#B90C2F|201 C=#9D2537|202 C=#862935|203 C=#EBB4CC|204 C=#E580A8|205 C=#DE477C|206 C=#CD0339|207 C=#A40134|208 C=#862042|209 C=#70283F|210 C=#F7A1CA|211 C=#F37FB6|212 C=#EF509A|213 C=#E31F7A|214 C=#CE186C|215 C=#A91759|216 C=#7A2146|217 C=#E7BDD9|218 C=#E56FB3|219 C=#D81E83|220 C=#A50551|221 C=#900547|222 C=#691D44|223 C=#EE98D0|224 C=#EA6FBD|225 C=#DF1F96|226 C=#CC056E|227 C=#A90260|228 C=#8A1059|229 C=#662146|230 C=#F4A6D7|231 C=#F179C9|232 C=#E73FAC|233 C=#C5087F|234 C=#A20469|235 C=#830B56|236 C=#F1A7DD|237 C=#EA87D0|238 C=#E25EC0|239 C=#DA40B2|240 C=#C42C9C|241 C=#AD1784|242 C=#7F2360|243 C=#E7B8E3|244 C=#E59BDD|245 C=#DC80D4|246 C=#C627B3|247 C=#B91BA4|248 C=#A31C92|249 C=#822A6E|250 C=#E8BBE6|251 C=#DB9BDF|252 C=#C964CF|253 C=#AB1FAC|254 C=#961E96|255 C=#71246C|256 C=#D4BFDF|257 C=#C6A2D1|258 C=#8C489B|259 C=#6C1F78|
			260 C=#642767|261 C=#5C2A60|262 C=#4F294F|263 C=#D5C6E8|264 C=#BFA6E2|265 C=#8F65CE|266 C=#723CBD|267 C=#5E259E|268 C=#562E86|269 C=#502F6F|270 C=#B1B3DE|271 C=#9597D4|272 C=#7273C2|273 C=#24135F|274 C=#201652|275 C=#20184A|276 C=#211C36|277 C=#A8CBE9|278 C=#89B9EA|279 C=#3D91E0|280 C=#002169|281 C=#00215D|282 C=#021E43|283 C=#91C2EB|284 C=#6BADE5|285 C=#0073CF|286 C=#0032A1|287 C=#003087|288 C=#002E74|289 C=#0A2340|290 C=#B6DAEE|291 C=#9ACBEA|292 C=#67B4EA|293 C=#053EA7|294 C=#00306D|295 C=#002956|296 C=#031C2D|297 C=#6EC5E8|298 C=#3EB6E7|299 C=#00A2E0|300 C=#005DB7|301 C=#004C88|302 C=#003B5C|303 C=#002A39|304 C=#98DAE8|305 C=#57CBEA|306 C=#00B6E2|307 C=#006CA8|308 C=#00577C|309 C=#003B49|310 C=#63D1E3|311 C=#00C3DF|312 C=#00A8CD|313 C=#0193BD|314 C=#007FA5|315 C=#006880|316 C=#004852|317 C=#B0E4E5|318 C=#85DBDF|319 C=#2ACDD5|320 C=#009CA8|321 C=#008E97|322 C=#007579|323 C=#005F62|324 C=#9ADBD7|325 C=#64CCCB|326 C=#00B2AB|327 C=#008777|328 C=#007368|329 C=#006860|330 C=#00534B|331 C=#A4E7DB|332 C=#8AE2D0|333 C=#39DBC2|334 C=#009977|335 C=#007A5F|336 C=#006750|337 C=#8CD5BC|338 C=#6CCDB2|339 C=#00B48A|
			340 C=#009760|341 C=#007B55|342 C=#006748|343 C=#115941|344 C=#A0DCB5|345 C=#91D5AD|346 C=#70CB99|347 C=#009B46|348 C=#00843D|349 C=#006A39|350 C=#2B5434|351 C=#A2E6BB|352 C=#8EE3B2|353 C=#7DE0A6|354 C=#00B344|355 C=#00983B|356 C=#007C36|357 C=#205834|358 C=#ACDC92|359 C=#A0D885|360 C=#6DC14A|361 C=#41B12C|362 C=#529F32|363 C=#4A8E2C|364 C=#487629|365 C=#C1E28B|366 C=#B5DE7B|367 C=#A3D55F|368 C=#77BD23|369 C=#64A610|370 C=#628D1D|371 C=#526222|372 C=#D2EC8F|373 C=#CDEA82|374 C=#C4E66D|375 C=#94D601|376 C=#85BE07|377 C=#789904|378 C=#58631E|379 C=#E0E669|380 C=#DBE444|381 C=#CDDE11|382 C=#C2D60A|383 C=#A4AC07|384 C=#939205|385 C=#777123|386 C=#E8EB6C|387 C=#E3EA38|388 C=#DFE828|389 C=#D0E10F|390 C=#B5BD07|391 C=#9C960B|392 C=#827B07|393 C=#F0EC76|394 C=#EDEB3C|395 C=#E9E81E|396 C=#DFE008|397 C=#BFBA0B|398 C=#ACA306|399 C=#9F9107|400 C=#C4C1B8|401 C=#AEABA2|402 C=#9D9890|403 C=#8B857C|404 C=#766E64|405 C=#686259|406 C=#C4BDB9|407 C=#B0A6A1|408 C=#968C87|409 C=#857A75|410 C=#756764|411 C=#5D524D|412 C=#383130|413 C=#B8BDB4|414 C=#A6AA9F|415 C=#919588|416 C=#7D8074|417 C=#63675D|418 C=#52534A|419 C=#1F2221|
			420 C=#C6CAC7|421 C=#B0B4B1|422 C=#9BA2A4|423 C=#868D8F|424 C=#707272|425 C=#515959|426 C=#25282B|427 C=#CED2D5|428 C=#C0C8CC|429 C=#A1AAAE|430 C=#7D8890|431 C=#5A6871|432 C=#31404A|433 C=#1B252F|434 C=#CEC4C7|435 C=#BFB3B6|436 C=#AA999E|437 C=#7B656B|438 C=#584446|439 C=#443536|440 C=#382E2E|441 C=#BCC6C3|442 C=#A3ADAD|443 C=#929D9E|444 C=#6E7C7E|445 C=#4E5659|446 C=#3D4442|447 C=#363A37|448 C=#4A412B|449 C=#514529|450 C=#5A4C25|451 C=#9B9461|452 C=#AFA97E|453 C=#BBBA97|454 C=#C9C8AA|455 C=#685B25|456 C=#9F8D2B|457 C=#B89E1F|458 C=#D9C659|459 C=#DCCD64|460 C=#E4D980|461 C=#E6DE97|462 C=#5E462E|463 C=#724F28|464 C=#8A5A2B|465 C=#B9985D|466 C=#C5AA77|467 C=#D1BB8C|468 C=#DACAA3|469 C=#673F22|470 C=#A55B2C|471 C=#B56227|472 C=#E39D6D|473 C=#EFBF9B|474 C=#EFC6A8|475 C=#F2D1B4|476 C=#4E352A|477 C=#5F3B2B|478 C=#70412A|479 C=#A97F65|480 C=#C2A993|481 C=#D3BDAB|482 C=#DCC8B8|483 C=#643026|484 C=#993225|485 C=#D8281B|486 C=#E6927B|487 C=#EBA897|488 C=#EBBBAB|489 C=#E9C4B2|490 C=#5B2A2B|491 C=#7E3136|492 C=#8E3237|493 C=#DD869B|494 C=#E8A3B2|495 C=#F1BFCB|496 C=#F0C7CE|497 C=#51302E|498 C=#683935|499 C=#793E3A|
			500 C=#C68793|501 C=#DAA5AF|502 C=#E6BBC3|503 C=#E9C6C8|504 C=#582B34|505 C=#6F2E41|506 C=#823550|507 C=#D493AC|508 C=#E2A9BC|509 C=#E6B3C4|510 C=#E9BDCC|511 C=#622D51|512 C=#83327A|513 C=#933490|514 C=#D38BC8|515 C=#E3AED9|516 C=#E5BDDE|517 C=#EAC7E1|518 C=#4B304A|519 C=#58315F|520 C=#63306D|521 C=#A47EB2|522 C=#B99CC7|523 C=#C7B2D1|524 C=#D6C3DA|525 C=#562E61|526 C=#6F2F8A|527 C=#8033A8|528 C=#B37FD2|529 C=#C8A3DF|530 C=#D6BAE6|531 C=#E0C7E6|532 C=#1B202A|533 C=#1F2A44|534 C=#18365D|535 C=#8DA0BC|536 C=#A2B2CA|537 C=#BAC9D7|538 C=#C4D1DC|539 C=#00273D|540 C=#003157|541 C=#003C70|542 C=#7AB0D5|543 C=#A2CAE5|544 C=#BCD6E8|545 C=#C4DBE8|546 C=#052A32|547 C=#00323D|548 C=#003D4E|549 C=#69A4B9|550 C=#8CB8C9|551 C=#A2C8D3|552 C=#B8D4DD|553 C=#274633|554 C=#1B5D43|555 C=#257352|556 C=#6CA187|557 C=#84AF9C|558 C=#99BFAC|559 C=#AAC8B7|560 C=#1D3D35|561 C=#00594E|562 C=#007164|563 C=#6CBCB0|564 C=#83C9BC|565 C=#A0D4CA|566 C=#B7DCD4|567 C=#154035|568 C=#006B5D|569 C=#00826F|570 C=#69CAB9|571 C=#99DCD0|572 C=#A3E1D5|573 C=#B3E4D9|574 C=#4D5C31|575 C=#65823A|576 C=#799E4C|577 C=#A7C582|578 C=#B7CE98|579 C=#BBD09D|
			581 C=#625D21|582 C=#8E8C16|583 C=#B7C015|584 C=#D2D859|585 C=#DCDF73|586 C=#DEE27A|587 C=#E2E48D|600 C=#EFEB9E|601 C=#ECE891|602 C=#EEE97C|603 C=#EBDF4E|604 C=#E9D928|605 C=#E2CC04|606 C=#CDB508|607 C=#EAE59C|608 C=#E7DF87|609 C=#E7DF7A|610 C=#E4D658|611 C=#D6C829|612 C=#C3B109|613 C=#B39D0B|614 C=#DBD69B|615 C=#D6D090|616 C=#CEC886|617 C=#C1B762|618 C=#AB9F3F|619 C=#9F912D|620 C=#8A7C1C|621 C=#CEE1D9|622 C=#B5CCC4|623 C=#9ABAAF|624 C=#769F90|625 C=#4F8173|626 C=#255C4D|627 C=#12312D|628 C=#B8DEE6|629 C=#9AD3DF|630 C=#77C5D5|631 C=#3DB2CA|632 C=#0094B3|633 C=#007597|634 C=#005F84|635 C=#A4DBE9|636 C=#89D6E8|637 C=#4AC3E0|638 C=#00B0D9|639 C=#0095C7|640 C=#0083BC|641 C=#0067A1|642 C=#CFDCE7|643 C=#C6D7E5|644 C=#9CB7D2|645 C=#7CA3C7|646 C=#5B89B4|647 C=#1F6193|648 C=#002F60|649 C=#D8E1E9|650 C=#CBD9E6|651 C=#A6BBD6|652 C=#7C9CBF|653 C=#2F6296|654 C=#003B70|655 C=#002655|656 C=#DEE7ED|657 C=#C5D7EB|658 C=#B0CAE8|659 C=#79A4DB|660 C=#3B80CB|661 C=#003596|662 C=#001A71|663 C=#E4E1E8|664 C=#E0DBE4|665 C=#C6BED2|666 C=#A193B3|667 C=#796991|668 C=#604C7A|669 C=#3D2A56|670 C=#E9D4E2|671 C=#E7BDD9|672 C=#DFA0CA|
			673 C=#D786B9|674 C=#C4579A|675 C=#AD2775|676 C=#930251|677 C=#E4CFDA|678 C=#E2C7D9|679 C=#DDBED2|680 C=#C997B7|681 C=#AD6C95|682 C=#964777|683 C=#7C2957|684 C=#E3C7D5|685 C=#DDB6CB|686 C=#CEA1B9|687 C=#BC86A5|688 C=#A7648C|689 C=#883C68|690 C=#612143|691 C=#E7CED1|692 C=#E1BDC3|693 C=#D5A3AC|694 C=#C38490|695 C=#B46B7C|696 C=#994959|697 C=#883C47|698 C=#F3D5D9|699 C=#F2C2CE|700 C=#EFABB8|701 C=#E5869A|702 C=#D05D75|703 C=#B53B4C|704 C=#9D2D31|705 C=#F4DCE1|706 C=#F4CDD6|707 C=#F5B4C6|708 C=#F792A8|709 C=#EF627C|710 C=#E14155|711 C=#CA2D30|712 C=#FCCA9E|713 C=#FDBE89|714 C=#FBAB63|715 C=#F58C31|716 C=#E97808|717 C=#D55F06|718 C=#BC4F01|719 C=#EDC7A4|720 C=#E6B78C|721 C=#DDA46F|722 C=#C68343|723 C=#B26927|724 C=#934D12|725 C=#7E411A|726 C=#DFC0A1|727 C=#D7B58F|728 C=#CDA279|729 C=#B28050|730 C=#9C652D|731 C=#774212|732 C=#603411|801 C=#009BCD|802 C=#43D730|803 C=#FEE907|804 C=#FEAA50|805 C=#FD7377|806 C=#FC40B5|807 C=#E928C1|808 C=#00B697|809 C=#E2E72D|810 C=#FED536|811 C=#FC8F6D|812 C=#FE61A4|813 C=#FA48C4|814 C=#896BD6|871 C=#837650|872 C=#83724D|873 C=#856E4B|874 C=#8A704E|875 C=#86664F|876 C=#8B644E|
			877 C=#8B8F91|901 C=#00AAD9|902 C=#8EEA73|903 C=#FFF36E|904 C=#FFCE8B|905 C=#FC9DA8|906 C=#FE7DD7|907 C=#F169DB|908 C=#00B0DD|909 C=#A8EF8D|910 C=#FCF38D|911 C=#FCDAA4|912 C=#FFADB8|913 C=#FC92DC|914 C=#F582E2|915 C=#00BCE4|916 C=#B8EEA4|917 C=#F6F4A4|918 C=#FEE0B5|919 C=#FFC1C9|920 C=#FDADE4|921 C=#F6A3E6|922 C=#08C1A6|923 C=#EBF26A|924 C=#FFE774|925 C=#FCAC94|926 C=#FE86BD|927 C=#FC78DB|928 C=#9779DC|929 C=#27C9B0|930 C=#EEF488|931 C=#FFEA86|932 C=#FFBBA6|933 C=#FF9DCC|934 C=#FA8EE1|935 C=#A992E1|936 C=#6CD6C6|937 C=#EFF6A8|938 C=#FBEEA7|939 C=#FECFBE|940 C=#FEB7DE|941 C=#FAAAE8|942 C=#BFAEE8|1205 C=#F7E18F|1215 C=#FCD875|1225 C=#FFC846|1235 C=#FDB921|1245 C=#C59118|1255 C=#AC8421|1265 C=#876B27|1345 C=#FBD087|1355 C=#FFC770|1365 C=#FCB44B|1375 C=#FE9E20|1385 C=#D47804|1395 C=#976018|1405 C=#6E4E20|1485 C=#FEAE64|1495 C=#FD911F|1505 C=#FC6801|1525 C=#B74803|1535 C=#92450E|1545 C=#643919|1555 C=#FDB992|1565 C=#FEA06B|1575 C=#FF8033|1585 C=#FF6B16|1595 C=#D8611A|1605 C=#A65624|1615 C=#8C4923|1625 C=#FDA48B|1635 C=#FD8E6F|1645 C=#FD6B3F|1655 C=#FB4E03|1665 C=#DC4508|1675 C=#AA441F|1685 C=#813A1E|1765 C=#FDA5B5|1767 C=#FAAEBF|1775 C=#FE8EA3|
			1777 C=#FA637E|1785 C=#F74760|1787 C=#F2364D|1788 C=#EB2738|1795 C=#D22732|1797 C=#CA353D|1805 C=#AF2930|1807 C=#A4373C|1815 C=#7B252A|1817 C=#643337|1895 C=#F6B7D0|1905 C=#F49BBB|1915 C=#EF4E81|1925 C=#DE024E|1935 C=#C3013E|1945 C=#A50E3E|1955 C=#8B173B|2001 C=#F5E599|2002 C=#F7E27C|2003 C=#F8E268|2004 C=#F9DD7C|2005 C=#FBD882|2006 C=#E9BD51|2007 C=#DEA629|2008 C=#EDC270|2009 C=#EDB662|2010 C=#FEB00E|2011 C=#EB9B34|2012 C=#EE9604|2013 C=#FE9A05|2014 C=#B67000|2015 C=#F8CFAA|2016 C=#FEB674|2017 C=#F7AD6F|2018 C=#FE7705|2019 C=#D76D05|2020 C=#BC5503|2021 C=#9D4A18|2022 C=#F8AA8E|2023 C=#FA9471|2024 C=#F87F58|2025 C=#FE8B3E|2026 C=#F3633D|2027 C=#EB5340|2028 C=#EA3705|2029 C=#F08280|2030 C=#DA7975|2031 C=#D56A66|2032 C=#CF5B57|2033 C=#C64845|2034 C=#E43E3D|2035 C=#D60C1C|2036 C=#F8BFD7|2037 C=#F196C9|2038 C=#ED5FA2|2039 C=#E53A88|2040 C=#DA145C|2041 C=#A02350|2042 C=#6F293F|2043 C=#E9C5D3|2044 C=#E492B6|2045 C=#DB74A1|2046 C=#CD578A|2047 C=#A64570|2048 C=#963B64|2049 C=#842D4E|2050 C=#EDD6E7|2051 C=#DBC2D1|2052 C=#C6A0B7|2053 C=#B07F9D|2054 C=#9D718B|2055 C=#8F5E7A|2056 C=#7D4966|2057 C=#CF94B9|2058 C=#B986AE|2059 C=#B77CA2|2060 C=#C86CA9|2061 C=#AC5389|2062 C=#B3468E|2063 C=#A5317D|
			2064 C=#DFA3D6|2065 C=#DCA8DC|2066 C=#D18FD4|2067 C=#BE6AC2|2068 C=#B051B7|2069 C=#A33BAA|2070 C=#8D1A96|2071 C=#C7B4DF|2072 C=#B797D4|2073 C=#AF96D5|2074 C=#946AC0|2075 C=#8967BE|2076 C=#845AB6|2077 C=#6A3FA3|2078 C=#B49FBC|2079 C=#997CA4|2080 C=#9774AB|2081 C=#855E9B|2082 C=#774D92|2083 C=#9460C8|2084 C=#7F36B3|2085 C=#DBCCE6|2086 C=#A08CCD|2087 C=#9B7DD6|2088 C=#815CC7|2089 C=#6F48BC|2090 C=#6438B5|2091 C=#4A12A0|2092 C=#B5ABD7|2093 C=#A79BC5|2094 C=#8C80AE|2095 C=#7765B2|2096 C=#644FA4|2097 C=#6345BD|2098 C=#4724AA|2099 C=#B1A2C9|2100 C=#A091CB|2101 C=#8974D0|2102 C=#6458B0|2103 C=#574BA9|2104 C=#49379B|2105 C=#38217E|2106 C=#AFB6CE|2107 C=#8E98BA|2108 C=#7780A9|2109 C=#666E9A|2110 C=#5A618E|2111 C=#434E7E|2112 C=#331F67|2113 C=#A4AFE4|2114 C=#7F8CC6|2115 C=#6E79BC|2116 C=#5D69B2|2117 C=#42499C|2118 C=#333579|2119 C=#2A2E64|2120 C=#BCCAE9|2121 C=#8BABD9|2122 C=#9BAEE4|2123 C=#7793DC|2124 C=#6E7CD5|2125 C=#4F61C8|2126 C=#2B3AB2|2127 C=#B8C8E0|2128 C=#97B6E6|2129 C=#5C8DDC|2130 C=#5477D3|2131 C=#345ABF|2132 C=#0057C2|2133 C=#1858A7|2134 C=#90A4CE|2135 C=#748CC0|2136 C=#8195B8|2137 C=#6A80A9|2138 C=#637693|2139 C=#496895|2140 C=#365482|2141 C=#8ABCE7|2142 C=#7FADE4|2143 C=#3E87CB|
			2144 C=#0067B8|2145 C=#004FA9|2146 C=#003791|2147 C=#002678|2148 C=#5F92B3|2149 C=#4B82AA|2150 C=#33749D|2151 C=#246BA3|2152 C=#176591|2153 C=#00577E|2154 C=#004783|2155 C=#9CB7CC|2156 C=#89A7C3|2157 C=#7495B3|2158 C=#5B80A5|2159 C=#4C779C|2160 C=#3F6A92|2161 C=#265981|2162 C=#9EA7B4|2163 C=#859CAF|2164 C=#7C94A9|2165 C=#678298|2166 C=#55738D|2167 C=#506E88|2168 C=#204A5D|2169 C=#7FAFD2|2170 C=#5E9BC6|2171 C=#48A1E1|2172 C=#137CD2|2173 C=#0083D4|2174 C=#0176CE|2175 C=#006AC6|2176 C=#A4B6C2|2177 C=#7EA1AE|2178 C=#698F9D|2179 C=#507B8C|2180 C=#3D6D7E|2181 C=#295C6B|2182 C=#154B5D|2183 C=#0193BD|2184 C=#0083D4|2185 C=#0076A6|2186 C=#004987|2187 C=#004677|2188 C=#00426A|2189 C=#00334A|2190 C=#55B7E6|2191 C=#00A2E2|2192 C=#008FDA|2193 C=#008FDA|2194 C=#0086D7|2195 C=#0077CE|2196 C=#0068AF|2197 C=#70D3E8|2198 C=#45CAE4|2199 C=#00BADC|2200 C=#00A8C6|2201 C=#00ADD6|2202 C=#03A5DF|2203 C=#0088AF|2204 C=#ABCDD7|2205 C=#87B2C4|2206 C=#759FB3|2207 C=#659BB2|2208 C=#5389A3|2209 C=#4A87A0|2210 C=#004F73|2211 C=#6D9BA6|2212 C=#4E8592|2213 C=#31717B|2214 C=#2D6F7A|2215 C=#2C5664|2216 C=#2C4E5A|2217 C=#003C42|2218 C=#72B0BE|2219 C=#59A4B4|2220 C=#4597A8|2221 C=#288B9E|2222 C=#168398|2223 C=#00768D|
			2224 C=#006B83|2225 C=#76D6E3|2226 C=#3DCBDA|2227 C=#57BDCA|2228 C=#00A6BF|2229 C=#009DB7|2230 C=#008CA2|2231 C=#007C92|2232 C=#70B1B5|2233 C=#58A8B0|2234 C=#4CA0A7|2235 C=#25959E|2236 C=#27919E|2237 C=#00858E|2238 C=#006976|2239 C=#00D1B7|2240 C=#00C2A2|2241 C=#59A395|2242 C=#00A578|2243 C=#00967B|2244 C=#17816F|2245 C=#008655|2246 C=#A7D7BE|2247 C=#75C099|2248 C=#70B78F|2249 C=#5BAB82|2250 C=#00B275|2251 C=#00AC6E|2252 C=#00A74C|2253 C=#BDEBCA|2254 C=#AADEB2|2255 C=#86D296|2256 C=#53C372|2257 C=#00AD50|2258 C=#008523|2259 C=#007124|2260 C=#B3CEAD|2261 C=#99B992|2262 C=#8AAC89|2263 C=#73976F|2264 C=#6A9761|2265 C=#5A7E51|2266 C=#335627|2267 C=#98E098|2268 C=#75D97D|2269 C=#7CCB6D|2270 C=#26C84D|2271 C=#00BA33|2272 C=#009918|2273 C=#1E7227|2274 C=#CDDDB2|2275 C=#C3DD96|2276 C=#89A84E|2277 C=#56961F|2278 C=#518122|2279 C=#5C7E2A|2280 C=#4B6920|2281 C=#D8EA9E|2282 C=#C5E896|2283 C=#A6E262|2284 C=#B4D780|2285 C=#92D94B|2286 C=#79CA06|2287 C=#5BC507|2288 C=#C9E47B|2289 C=#C5DA7B|2290 C=#AADC20|2291 C=#A6D60F|2292 C=#92C913|2293 C=#8BC404|2294 C=#76AA01|2295 C=#E0EC8A|2296 C=#D5E966|2297 C=#BEDE16|2298 C=#B4DC57|2299 C=#A3D335|2300 C=#A7C341|2301 C=#90AE1B|2302 C=#AFB965|2303 C=#9EB357|
			2304 C=#9FAD4E|2305 C=#9DA708|2306 C=#808D25|2307 C=#696F14|2308 C=#5D551E|2309 C=#E6CDB4|2310 C=#D7BFA8|2311 C=#CAA786|2312 C=#B59B82|2313 C=#C29468|2314 C=#A97545|2315 C=#914A12|2316 C=#BA9A7B|2317 C=#B4875E|2318 C=#A27449|2319 C=#8B5D31|2320 C=#714925|2321 C=#6D5139|2322 C=#4D3625|2323 C=#B4B199|2324 C=#B3A485|2325 C=#9F9175|2326 C=#8B7D60|2327 C=#817959|2328 C=#78684B|2329 C=#66573B|2330 C=#CDCCC8|2331 C=#ADA7A7|2332 C=#8A8985|2333 C=#726F6C|2334 C=#6A6462|2335 C=#5D4F47|2336 C=#4E4B48|2337 C=#F7C1B9|2338 C=#DEA59E|2339 C=#ED9593|2340 C=#CC6F77|2341 C=#B36D70|2342 C=#B35B65|2343 C=#A65667|2344 C=#EF7F6F|2345 C=#FD6F6A|2346 C=#FE5A6B|2347 C=#E10502|2348 C=#E3544E|2349 C=#CA3806|2350 C=#AE231B|2351 C=#BB7BB3|2352 C=#B466A7|2353 C=#BE4FA6|2354 C=#92508E|2355 C=#86067B|2356 C=#700362|2357 C=#611445|2358 C=#AAA4AF|2359 C=#7E7386|2360 C=#797B91|2361 C=#6E708D|2362 C=#6B6B84|2363 C=#615E76|2364 C=#655B6D|2365 C=#EBBAE2|2366 C=#686CCE|2367 C=#4E4CB1|2368 C=#4C49BF|2369 C=#3B40B7|2370 C=#2F2A95|2371 C=#31088E|2372 C=#261E78|2373 C=#7083A0|2374 C=#4C6080|2375 C=#E178CE|2376 C=#4D5B72|2377 C=#2D556F|2378 C=#374A68|2379 C=#3A4558|2380 C=#27334A|2381 C=#5D94DE|2382 C=#0089D8|2383 C=#2276B1|
			2384 C=#0061A0|2385 C=#D23AB3|2386 C=#2469C4|2387 C=#0663C9|2388 C=#0050B4|2389 C=#4DA0C9|2390 C=#017BAB|2391 C=#0080A7|2392 C=#086785|2393 C=#0091CB|2394 C=#008BCD|2395 C=#C404A0|2396 C=#009AB4|2397 C=#00B6BF|2398 C=#00BAB6|2399 C=#00ACA0|2400 C=#00B096|2401 C=#31A79A|2402 C=#009E86|2403 C=#008A7C|2404 C=#A3B99D|2405 C=#AF038E|2406 C=#809D87|2407 C=#6B8F76|2408 C=#467B55|2409 C=#4C654A|2410 C=#435B3F|2411 C=#1B4323|2412 C=#45D698|2413 C=#32B891|2414 C=#00BD81|2415 C=#9F037F|2416 C=#00B276|2417 C=#209C6B|2418 C=#00873F|2419 C=#007D5B|2420 C=#00C560|2421 C=#2AB603|2422 C=#00A82D|2423 C=#00AB19|2424 C=#259E01|2425 C=#810566|2426 C=#008E16|2427 C=#00601F|2428 C=#DD892E|2429 C=#C25E1D|2430 C=#D6A27A|2431 C=#DF9356|2432 C=#DC8C59|2433 C=#DA7B50|2434 C=#E37A60|2435 C=#C0705B|2436 C=#B4543E|2437 C=#F4C0A2|2438 C=#E1A184|2439 C=#C38774|2440 C=#B5938C|2441 C=#A56E5E|2442 C=#9F6157|2443 C=#8D3A21|2444 C=#DCA59C|2445 C=#DB898E|2446 C=#CF878E|2447 C=#AF6F78|2448 C=#DA6254|2449 C=#462428|2450 C=#D74688|2451 C=#B54371|2452 C=#C33971|2453 C=#B998C6|2454 C=#237EA3|2455 C=#92BFB5|2456 C=#2A9C8A|2457 C=#8BAA99|2458 C=#679883|2459 C=#54AE93|2460 C=#69B0AB|2461 C=#249693|2462 C=#598E85|2463 C=#5A7571|
			2464 C=#77BE70|2465 C=#1E6F31|2466 C=#26504D|2467 C=#B5916C|2468 C=#976A4C|2469 C=#8E573B|2470 C=#997F61|2471 C=#A48878|2472 C=#60422C|2473 C=#C2B9BD|2474 C=#AEA098|2475 C=#A18882|2476 C=#816D6C|2477 C=#705857|2478 C=#4A363C|2479 C=#3F3530|2562 C=#D5AAE6|2563 C=#C9A4D7|2567 C=#C2A2DC|2572 C=#C58BDB|2573 C=#B986CF|2577 C=#A97CCC|2582 C=#AB51C9|2583 C=#9F5EB4|2587 C=#8046AF|2592 C=#9827B5|2593 C=#84339C|2597 C=#5B098B|2602 C=#841B9E|2603 C=#702483|2607 C=#4E0779|2612 C=#752583|2613 C=#662077|2617 C=#430A66|2622 C=#633266|2623 C=#5E2168|2627 C=#3B1154|2635 C=#C3B5E2|2645 C=#AA97DC|2655 C=#9577D4|2665 C=#7C56C6|2685 C=#300273|2695 C=#2C1A49|2705 C=#A6A7E4|2706 C=#CCD5EB|2707 C=#C1D7EE|2708 C=#B5CCEB|2715 C=#8883D7|2716 C=#9EADE3|2717 C=#A7C7F0|2718 C=#5987DA|2725 C=#645BC7|2726 C=#435DC8|2727 C=#2F81E3|2728 C=#0048BA|2735 C=#2B008B|2736 C=#1B25AD|2738 C=#00058D|2745 C=#250070|2746 C=#171D8F|2747 C=#001A72|2748 C=#001A74|2755 C=#220D63|2756 C=#11206E|2757 C=#001F63|2758 C=#001F63|2765 C=#1E1647|2766 C=#101C4E|2767 C=#0F294C|2768 C=#081E4B|2905 C=#8AC7E8|2915 C=#61B5E6|2925 C=#009CDE|2935 C=#0057B6|2945 C=#004D96|2955 C=#003764|2965 C=#00253D|2975 C=#97D6EB|2985 C=#59C4E8|2995 C=#00A9E0|
			3005 C=#0078C9|3015 C=#00629B|3025 C=#004F73|3035 C=#003F54|3105 C=#63D1DF|3115 C=#00C1D5|3125 C=#00ACC7|3135 C=#008FAA|3145 C=#00798C|3155 C=#006473|3165 C=#005059|3242 C=#6DDBD7|3245 C=#7AE1D3|3248 C=#6BCDB8|3252 C=#20D2CA|3255 C=#25D5C6|3258 C=#47C4B3|3262 C=#00C1B4|3265 C=#00C7B2|3268 C=#00AA8F|3272 C=#00A39A|3275 C=#00B39A|3278 C=#009C77|3282 C=#008779|3285 C=#009580|3288 C=#008265|3292 C=#005B52|3295 C=#007763|3298 C=#006C53|3302 C=#004C46|3305 C=#004E42|3308 C=#00473A|3375 C=#79E2C0|3385 C=#45D8AE|3395 C=#00C388|3405 C=#00AF67|3415 C=#00784A|3425 C=#006242|3435 C=#114634|3500 C=#006D32|3501 C=#49AD0A|3506 C=#1061AD|3507 C=#AFD00B|3508 C=#5B7830|3514 C=#F6B805|3515 C=#5F017C|3516 C=#DB3613|3517 C=#C00518|3519 C=#E1A6AE|3520 C=#B07AC3|3522 C=#008A33|3523 C=#712E34|3524 C=#2F2953|3526 C=#7B959E|3527 C=#D1419D|3529 C=#19A725|3533 C=#66DAC7|3534 C=#00B2A1|3535 C=#3D0385|3536 C=#007633|3537 C=#00481E|3538 C=#0096D6|3539 C=#3C9C2E|3541 C=#00939E|3542 C=#2F127C|3543 C=#A28FD2|3544 C=#DFB8A9|3545 C=#00BCE2|3546 C=#CD091D|3547 C=#C59118|3551 C=#00A5C7|3553 C=#006EB5|3555 C=#51217B|3556 C=#EC3B33|3557 C=#007D81|3558 C=#8F9CD3|3559 C=#8E52A9|3560 C=#00A398|3561 C=#77C40B|3564 C=#ED6A04|
			3566 C=#462B73|3568 C=#F0CADC|3570 C=#B2D706|3572 C=#FD9DA3|3574 C=#5A4680|3575 C=#9372C3|3577 C=#8BB9DF|3581 C=#1F326E|3582 C=#D174A8|3583 C=#4F1F83|3584 C=#2C3F80|3588 C=#FF9429|3590 C=#3B58A1|3591 C=#00257D|3593 C=#996EB6|3595 C=#EFBED6|3596 C=#DDBB8D|3597 C=#1A3776|3599 C=#D7C186|3935 C=#F2EC61|3945 C=#F1E607|3955 C=#EEDF0D|3965 C=#EDDC0F|3975 C=#B9A606|3985 C=#9A8804|3995 C=#675B21|4001 C=#EADD9F|4002 C=#DDC783|4003 C=#D3C99A|4004 C=#C9B779|4005 C=#C0AF7D|4006 C=#B9A371|4007 C=#AC965F|4008 C=#F3B126|4009 C=#EE9D4A|4010 C=#E66B13|4011 C=#E0784F|4012 C=#E8723E|4013 C=#CA6C29|4014 C=#B76949|4015 C=#D2C865|4016 C=#D5C13D|4017 C=#DFB941|4018 C=#D0B349|4019 C=#C1A94E|4020 C=#BDA00B|4021 C=#AE9336|4022 C=#CFB57F|4023 C=#D2B56A|4024 C=#D1AD67|4025 C=#D4A149|4026 C=#BC8C3E|4027 C=#8E6421|4028 C=#7F5F2A|4029 C=#E7CDA4|4030 C=#F0CAAE|4031 C=#E9CBBB|4032 C=#F4CBC0|4033 C=#F5BBAA|4034 C=#C89574|4035 C=#C59674|4036 C=#BF9A97|4037 C=#B37D78|4038 C=#B17369|4039 C=#AD6960|4040 C=#976C67|4041 C=#7E5D57|4042 C=#775D53|4043 C=#DEC4AD|4044 C=#C3A18A|4045 C=#B89683|4046 C=#AF9681|4047 C=#AB8D76|4048 C=#A2826A|4049 C=#958370|4050 C=#D8AC96|4051 C=#DE8979|4052 C=#D88878|4053 C=#CE7D6B|4054 C=#A8543E|
			4055 C=#A55547|4056 C=#845047|4057 C=#E1675D|4058 C=#E44C56|4059 C=#C23142|4060 C=#BD3843|4061 C=#BC6460|4062 C=#A64546|4063 C=#9A4235|4064 C=#E9B3BA|4065 C=#E2AEB1|4066 C=#E8A09B|4067 C=#E7A09F|4068 C=#E59195|4069 C=#C75161|4070 C=#B33C51|4071 C=#CE8A9F|4072 C=#DF7C9B|4073 C=#C74873|4074 C=#7D1C4B|4075 C=#813651|4076 C=#81435A|4077 C=#824756|4078 C=#E5C2D6|4079 C=#CDA9C4|4080 C=#CEAFCC|4081 C=#AE8FA9|4082 C=#A5658F|4083 C=#865B93|4084 C=#6E3D61|4085 C=#C7B9AF|4086 C=#BBA6A8|4087 C=#B59E97|4088 C=#A68A81|4089 C=#A18C88|4090 C=#8F7369|4091 C=#7A5F5E|4092 C=#C9A8B5|4093 C=#AE9195|4094 C=#916977|4095 C=#885B6B|4096 C=#774A4E|4097 C=#724D51|4098 C=#65463E|4099 C=#AA8484|4100 C=#7D4F50|4101 C=#622429|4102 C=#551D25|4103 C=#50242F|4104 C=#533C3E|4105 C=#653F34|4106 C=#C4AAB3|4107 C=#AA91A4|4108 C=#A38697|4109 C=#9E798B|4110 C=#8B6F82|4111 C=#7D586C|4112 C=#8A6D73|4113 C=#A28E92|4114 C=#9B8D93|4115 C=#927F82|4116 C=#988484|4117 C=#716475|4118 C=#443A4E|4119 C=#3E3944|4120 C=#B7ABD2|4121 C=#9A8DB7|4122 C=#776CB2|4123 C=#A5A8BC|4124 C=#8F92B1|4125 C=#5D5C77|4126 C=#4F4064|4127 C=#7D8096|4128 C=#6C7284|4129 C=#677080|4130 C=#515A6D|4131 C=#464B5C|4132 C=#3A3A4A|4133 C=#3A3B47|4134 C=#A0A3B0|
			4135 C=#78859C|4136 C=#616F81|4137 C=#475F77|4138 C=#4B6173|4139 C=#4D5B6D|4140 C=#363C47|4141 C=#4663A2|4142 C=#3C4F81|4143 C=#41546F|4144 C=#393B5C|4145 C=#2F334F|4146 C=#1A1E37|4147 C=#262242|4148 C=#6096B1|4149 C=#89AAC6|4150 C=#4F7DB9|4151 C=#0068AF|4152 C=#0B5295|4153 C=#164D89|4154 C=#0B4276|4155 C=#BAC9CE|4156 C=#97C0CC|4157 C=#64AEC3|4158 C=#347E96|4159 C=#005683|4160 C=#014961|4161 C=#2E4B59|4162 C=#A7D3C5|4163 C=#8ECAB9|4164 C=#148074|4165 C=#1B6A61|4166 C=#3F7773|4167 C=#2F655E|4168 C=#214645|4169 C=#B4C8C1|4170 C=#A3BEBC|4171 C=#9BB9B8|4172 C=#81B2AB|4173 C=#82C5C1|4174 C=#82C2C2|4175 C=#91BBC3|4176 C=#C5CFC2|4177 C=#B8BDAE|4178 C=#A6AE99|4179 C=#95A681|4180 C=#8E9A80|4181 C=#728771|4182 C=#697966|4183 C=#B7C1B6|4184 C=#99AA9E|4185 C=#87A49B|4186 C=#678E89|4187 C=#657C7A|4188 C=#405C5B|4189 C=#1A4B53|4190 C=#A7B4A5|4191 C=#92A59C|4192 C=#839587|4193 C=#60685B|4194 C=#556462|4195 C=#636667|4196 C=#44555A|4197 C=#8A9D91|4198 C=#697E72|4199 C=#586A5F|4200 C=#596C63|4201 C=#4F695E|4202 C=#384E47|4203 C=#2B4840|4204 C=#BFD2A9|4205 C=#A6C187|4206 C=#8EAF82|4207 C=#7BA279|4208 C=#3B7054|4209 C=#38594D|4210 C=#2F5044|4211 C=#CFDA96|4212 C=#86AC41|4213 C=#688F35|4214 C=#5B7A56|
			4215 C=#517040|4216 C=#3C5724|4217 C=#495E23|4218 C=#AEB69F|4219 C=#A4AB98|4220 C=#878B79|4221 C=#7B7E62|4222 C=#737663|4223 C=#616853|4224 C=#3E4A38|4225 C=#8B8371|4226 C=#848267|4227 C=#696952|4228 C=#58553E|4229 C=#5C5D4B|4230 C=#59544D|4231 C=#635E50|4232 C=#D1CE0A|4233 C=#BFBE08|4234 C=#BAC15C|4235 C=#AFB17E|4236 C=#C0BF6D|4237 C=#ABA563|4238 C=#8C8B53|4239 C=#C7C4B3|4240 C=#C8BDA4|4241 C=#BAAC89|4242 C=#877850|4243 C=#836B50|4244 C=#7D6A51|4245 C=#5A5141|4246 C=#CAC4A9|4247 C=#D1C1AA|4248 C=#D5C4A9|4249 C=#C2AD8C|4250 C=#BAA989|4251 C=#B7A37A|4252 C=#B6A385|4253 C=#B9A58D|4254 C=#BD9972|4255 C=#AC9878|4256 C=#AA9173|4257 C=#927D6E|4258 C=#6D5D59|4259 C=#2F2923|4260 C=#CDA992|4261 C=#9E6F47|4262 C=#A7714F|4263 C=#AC6F4C|4264 C=#AC7355|4265 C=#9A644A|4266 C=#9B603C|4267 C=#C0B0A3|4268 C=#B2A08E|4269 C=#A99278|4270 C=#958771|4271 C=#8E7B6C|4272 C=#7F6B61|4273 C=#4F4746|4274 C=#B0B7BB|4275 C=#ABAFAC|4276 C=#9C9EA1|4277 C=#8D8A91|4278 C=#7E7E84|4279 C=#5A5358|4280 C=#242A37|4281 C=#B0B0B0|4282 C=#ADAAAB|4283 C=#A7A2A3|4284 C=#716B75|4285 C=#68616A|4286 C=#5D545E|4287 C=#454142|4288 C=#B6BEB6|4289 C=#989898|4290 C=#8F8A8B|4291 C=#736E6E|4292 C=#726E71|4293 C=#635C65|4294 C=#545156|
			4485 C=#5F4D26|4495 C=#8A7832|4505 C=#978444|4515 C=#B3A56B|4525 C=#C7B885|4535 C=#CDC495|4545 C=#D5CCA0|4625 C=#4F2B1C|4635 C=#956038|4645 C=#AA7B5B|4655 C=#BE9577|4665 C=#CBA688|4675 C=#DABEA8|4685 C=#E0C7AE|4695 C=#593329|4705 C=#7C4D3C|4715 C=#956A57|4725 C=#AF8B79|4735 C=#BFA293|4745 C=#C9B4A7|4755 C=#D5C3B6|4975 C=#3F2123|4985 C=#884D53|4995 C=#9A626B|5005 C=#AF7E84|5015 C=#CCA3A9|5025 C=#DCB8BC|5035 C=#DEC3C4|5115 C=#4E2B45|5125 C=#673D5F|5135 C=#7C5473|5145 C=#9A7693|5155 C=#BDA4B6|5165 C=#D2C2D0|5175 C=#D7C8D2|5185 C=#493242|5195 C=#65435B|5205 C=#84637B|5215 C=#AB95A6|5225 C=#C4B0BE|5235 C=#D0BFC8|5245 C=#D9CBD3|5255 C=#1D1B35|5265 C=#3F395F|5275 C=#575477|5285 C=#8C89A6|5295 C=#B2B2C6|5305 C=#C5C5D3|5315 C=#D6D7DF|5395 C=#071E2C|5405 C=#4F758C|5415 C=#597F96|5425 C=#7898AC|5435 C=#A7BCCB|5445 C=#B4CAD5|5455 C=#BFCFD9|5463 C=#06282D|5467 C=#17332F|5473 C=#085F66|5477 C=#3E5D58|5483 C=#4B858E|5487 C=#5E7A77|5493 C=#7EA8AC|5497 C=#809896|5503 C=#95B7BD|5507 C=#9BB0AD|5513 C=#A9C7CA|5517 C=#B2C2BE|5523 C=#B7D1D1|5527 C=#BACAC6|5535 C=#183129|5545 C=#41695D|5555 C=#5C7E71|5565 C=#7B9D92|5575 C=#91ACA2|5585 C=#A7BEB3|5595 C=#BECDC1|5605 C=#22372C|5615 C=#5D7563|5625 C=#6E8472|
			5635 C=#92A597|5645 C=#A1B2A4|5655 C=#B1BFB2|5665 C=#B8C4B7|5743 C=#3E4828|5747 C=#3E451F|5753 C=#5B683A|5757 C=#6F732F|5763 C=#737B4D|5767 C=#8A904C|5773 C=#869066|5777 C=#9FA469|5783 C=#A1AA85|5787 C=#B7BC8C|5793 C=#B2B996|5797 C=#C5CA9F|5803 C=#C1C7A7|5807 C=#CED2AC|5815 C=#545123|5825 C=#85803C|5835 C=#A19A59|5845 C=#AFAA6F|5855 C=#BEBB86|5865 C=#CBC897|5875 C=#D0CE9E|6001 C=#E6D387|6002 C=#E9CB76|6003 C=#DFB950|6004 C=#DEAE37|6005 C=#DCA721|6006 C=#CE991F|6007 C=#B87A2B|6008 C=#BC9D7C|6009 C=#AE8D65|6010 C=#A27F56|6011 C=#9C7749|6012 C=#866032|6013 C=#785028|6014 C=#67512E|6015 C=#EEB48A|6016 C=#F59D63|6017 C=#F9924B|6018 C=#F58334|6019 C=#EC6B0F|6020 C=#E15905|6021 C=#D85B1B|6022 C=#F1C0B6|6023 C=#EBB4A2|6024 C=#E39785|6025 C=#DA836D|6026 C=#D4755C|6027 C=#C2623F|6028 C=#B75C3F|6029 C=#D1B1B2|6030 C=#C59F9B|6031 C=#B78F87|6032 C=#B0837A|6033 C=#A8786B|6034 C=#A06C5C|6035 C=#945F4E|6036 C=#BC8F9A|6037 C=#AC7880|6038 C=#A06670|6039 C=#94565E|6040 C=#864649|6041 C=#7B3C3E|6042 C=#612D30|6043 C=#F291A1|6044 C=#EF8692|6045 C=#EB7B87|6046 C=#E56C73|6047 C=#D14F49|6048 C=#D04F50|6049 C=#BE4632|6050 C=#FAA8D1|6051 C=#FA85AF|6052 C=#E87197|6053 C=#F6608B|6054 C=#DC5682|6055 C=#D14468|
			6056 C=#C93B5B|6057 C=#D25FA5|6058 C=#C94D94|6059 C=#C24389|6060 C=#BD3D81|6061 C=#B43478|6062 C=#B33170|6063 C=#A22E60|6064 C=#CFAFCA|6065 C=#C89CB4|6066 C=#C090A9|6067 C=#B4829E|6068 C=#AB7792|6069 C=#9A647E|6070 C=#9A647E|6071 C=#93789B|6072 C=#745377|6073 C=#654568|6074 C=#614060|6075 C=#563855|6076 C=#482B44|6077 C=#3A2936|6078 C=#BE94D1|6079 C=#B27EC3|6080 C=#A16AB3|6081 C=#9C60AE|6082 C=#8E509C|6083 C=#803F8E|6084 C=#743781|6085 C=#C7CEED|6086 C=#ABB6DB|6087 C=#9EA8D0|6088 C=#8C97C7|6089 C=#7B8AC3|6090 C=#6A75AE|6091 C=#52619D|6092 C=#8B90C8|6093 C=#8188C4|6094 C=#767AB9|6095 C=#6D73B6|6096 C=#5C60A7|6097 C=#4B529B|6098 C=#40458E|6099 C=#8CA7DF|6100 C=#7891CB|6101 C=#6581C5|6102 C=#5B77B8|6103 C=#3B5397|6104 C=#203C8B|6105 C=#243983|6106 C=#B3BFD6|6107 C=#A5B5D0|6108 C=#8DA3C0|6109 C=#758EB0|6110 C=#6F89AA|6111 C=#5F7A9C|6112 C=#395D80|6113 C=#6A889A|6114 C=#648092|6115 C=#577483|6116 C=#496878|6117 C=#43606F|6118 C=#31464D|6119 C=#2D3E44|6120 C=#37A4D6|6121 C=#069DD1|6122 C=#008BC6|6123 C=#0086C2|6124 C=#007DBA|6125 C=#0075AC|6126 C=#005E9E|6127 C=#5DB2CD|6128 C=#32A4BE|6129 C=#0094B1|6130 C=#0086A0|6131 C=#02738C|6132 C=#007B9B|6133 C=#006582|6134 C=#7ECBD5|6135 C=#71BAC3|
			6136 C=#47A7AD|6137 C=#339DA0|6138 C=#009195|6139 C=#008689|6140 C=#007D7F|6141 C=#83CFC7|6142 C=#62C1AF|6143 C=#19AF94|6144 C=#00A582|6145 C=#009670|6146 C=#008B61|6147 C=#008054|6148 C=#D2E2EF|6149 C=#BCD6DE|6150 C=#A0C9C9|6151 C=#7EB9B8|6152 C=#5FA295|6153 C=#458B78|6154 C=#22785C|6155 C=#6EA697|6156 C=#5A9882|6157 C=#468C71|6158 C=#318061|6159 C=#0D7156|6160 C=#0D5E41|6161 C=#134B38|6162 C=#3AAC7C|6163 C=#00A36C|6164 C=#00A068|6165 C=#009556|6166 C=#008C4A|6167 C=#00763B|6168 C=#017843|6169 C=#71BB7F|6170 C=#66B075|6171 C=#59A663|6172 C=#4F955A|6173 C=#2B8842|6174 C=#287F3F|6175 C=#31723F|6176 C=#9AC2A7|6177 C=#84B091|6178 C=#6FA57C|6179 C=#5A966A|6180 C=#48895B|6181 C=#3F8251|6182 C=#337543|6183 C=#788874|6184 C=#6E816A|6185 C=#62755B|6186 C=#54664C|6187 C=#4E5E45|6188 C=#43523A|6189 C=#2D3D31|6190 C=#E3EDBD|6191 C=#E3EAA9|6192 C=#D1E27B|6193 C=#C6D843|6194 C=#B4CB0F|6195 C=#97B308|6196 C=#94B109|6197 C=#D7DBD6|6198 C=#C6CBC1|6199 C=#B9BDAC|6200 C=#B4B8A3|6201 C=#9FA389|6202 C=#93997B|6203 C=#8E9070|6204 C=#A6A393|6205 C=#96917A|6206 C=#8E8970|6207 C=#878169|6208 C=#776F54|6209 C=#696349|6210 C=#5E5A3E|6211 C=#8A959C|6212 C=#7B858C|6213 C=#71787E|6214 C=#6A7174|6215 C=#5E676A|
			6216 C=#505354|6217 C=#464A47|6218 C=#949FAE|6219 C=#80919E|6220 C=#76838F|6221 C=#6A7984|6222 C=#606F7A|6223 C=#4E5E6A|6224 C=#44555F|7401 C=#F4E5A7|7402 C=#EBD99B|7403 C=#EDD586|7404 C=#F5DC41|7405 C=#F2CE11|7406 C=#EFC305|7407 C=#C9A253|7408 C=#F4BD01|7409 C=#EFB325|7410 C=#FCAE77|7411 C=#E7A95F|7412 C=#D18235|7413 C=#DA8533|7414 C=#C16D1B|7415 C=#E4BAAA|7416 C=#E46A54|7417 C=#DE4E39|7418 C=#CA545B|7419 C=#B04B5B|7420 C=#9D2343|7421 C=#661E33|7422 C=#F4CDD4|7423 C=#E06388|7424 C=#E24787|7425 C=#B32555|7426 C=#A3163F|7427 C=#971E2F|7428 C=#6B2D40|7429 C=#E2BCCD|7430 C=#DBA7BE|7431 C=#C880A0|7432 C=#B45D7F|7433 C=#A63C65|7434 C=#993458|7435 C=#882854|7436 C=#ECDBE9|7437 C=#CCB0D1|7438 C=#D39FD8|7439 C=#B088B8|7440 C=#A278A8|7441 C=#9D5CC0|7442 C=#943EBE|7443 C=#DCDCEA|7444 C=#B7B9DE|7445 C=#A7A2C5|7446 C=#8885C9|7447 C=#5B4778|7448 C=#49384B|7449 C=#41283C|7450 C=#BBC4DA|7451 C=#87ABE4|7452 C=#7E94DD|7453 C=#7BA7E0|7454 C=#5C8FB4|7455 C=#365DAF|7456 C=#5E70B4|7457 C=#B9DEE8|7458 C=#71B2CA|7459 C=#3D97B3|7460 C=#0086BF|7461 C=#007DBA|7462 C=#00548D|7463 C=#002B4A|7464 C=#9FD1C9|7465 C=#41C2AE|7466 C=#00B0B9|7467 C=#00A4AE|7468 C=#00749A|7469 C=#005F86|7470 C=#005B72|7471 C=#7BDDD4|
			7472 C=#5BB8B2|7473 C=#209A8B|7474 C=#027781|7475 C=#467B7D|7476 C=#055258|7477 C=#224D5A|7478 C=#9CE4C0|7479 C=#1CD07D|7480 C=#00BE6F|7481 C=#00B652|7482 C=#009E4E|7483 C=#265D39|7484 C=#00573D|7485 C=#CFDFBD|7486 C=#BAE396|7487 C=#8DDD67|7488 C=#79D74E|7489 C=#72A94F|7490 C=#6E9A4B|7491 C=#7A8740|7492 C=#BFCD81|7493 C=#B9C693|7494 C=#9BAE89|7495 C=#8E993E|7496 C=#77881F|7497 C=#787258|7498 C=#5A6238|7499 C=#EEE6B1|7500 C=#DED1A8|7501 C=#D7C89E|7502 C=#CEB98B|7503 C=#A79B69|7504 C=#937A5E|7505 C=#826142|7506 C=#EDDBB3|7507 C=#FCD29B|7508 C=#E1BA82|7509 C=#D5A463|7510 C=#C4893E|7511 C=#B67829|7512 C=#A5641C|7513 C=#E1B7A9|7514 C=#D4A387|7515 C=#C38B69|7516 C=#99562C|7517 C=#864420|7518 C=#6E5048|7519 C=#5E4C3F|7520 C=#EABFB2|7521 C=#BF9B83|7522 C=#B36B55|7523 C=#AB5D5A|7524 C=#A5554A|7525 C=#98694E|7526 C=#89381B|7527 C=#D4D2C4|7528 C=#C3BAAF|7529 C=#B3AA9D|7530 C=#A19482|7531 C=#776855|7532 C=#625240|7533 C=#473829|7534 C=#CECCBF|7535 C=#B5B19C|7536 C=#A5A08B|7537 C=#A8ADA4|7538 C=#929B8F|7539 C=#8F928B|7540 C=#4A4E54|7541 C=#D8E1E3|7542 C=#A4BDC3|7543 C=#98A5AF|7544 C=#758695|7545 C=#405565|7546 C=#223746|7547 C=#111F2B|7548 C=#FCC605|7549 C=#FDB501|7550 C=#D09002|7551 C=#B37E02|
			7552 C=#72531E|7553 C=#594623|7554 C=#4B3D2A|7555 C=#D1A019|7556 C=#B78B22|7557 C=#9D7C23|7558 C=#947026|7559 C=#8F6B2C|7560 C=#7C6430|7561 C=#6C5F37|7562 C=#BC9B61|7563 C=#D59A2F|7564 C=#DB8A08|7565 C=#CB7826|7566 C=#AC6435|7567 C=#875430|7568 C=#765035|7569 C=#D78829|7570 C=#D3852E|7571 C=#C77F34|7572 C=#B67334|7573 C=#A7672C|7574 C=#9C6837|7575 C=#835E32|7576 C=#DB8851|7577 C=#DF7E3D|7578 C=#DC6D32|7579 C=#DA592A|7580 C=#BE5231|7581 C=#874B34|7582 C=#664939|7583 C=#C3622D|7584 C=#BA5A28|7585 C=#AE5E37|7586 C=#9C5330|7587 C=#924D2F|7588 C=#7A4E35|7589 C=#5B4739|7590 C=#D2B69E|7591 C=#BF7E59|7592 C=#B25633|7593 C=#9B412C|7594 C=#7D3C2F|7595 C=#693D2F|7596 C=#5C3C31|7597 C=#D24326|7598 C=#BD482B|7599 C=#B03D26|7600 C=#8D3E2C|7601 C=#82422C|7602 C=#7A4B33|7603 C=#674231|7604 C=#E5D7D6|7605 C=#E0BBB4|7606 C=#D5958C|7607 C=#C26E62|7608 C=#A2493D|7609 C=#823D34|7610 C=#683533|7611 C=#DDBCB2|7612 C=#C99A8F|7613 C=#BB8A7E|7614 C=#A58076|7615 C=#866864|7616 C=#694E4D|7617 C=#583D3F|7618 C=#C46E4F|7619 C=#BD4D36|7620 C=#B7342E|7621 C=#AC252A|7622 C=#92282D|7623 C=#8A2B2C|7624 C=#80302E|7625 C=#DF533F|7626 C=#C63527|7627 C=#A72D2C|7628 C=#9D2D2C|7629 C=#6E3535|7630 C=#613130|7631 C=#572C2E|
			7632 C=#D5C9CC|7633 C=#C2A3A8|7634 C=#BF6884|7635 C=#C53864|7636 C=#BB204B|7637 C=#923149|7638 C=#7C2D40|7639 C=#926D74|7640 C=#924056|7641 C=#8C2C49|7642 C=#732F4B|7643 C=#663046|7644 C=#582E42|7645 C=#502B3B|7646 C=#A36F88|7647 C=#A83E71|7648 C=#992167|7649 C=#891B61|7650 C=#722259|7651 C=#682B5C|7652 C=#5D2851|7653 C=#948796|7654 C=#9F779D|7655 C=#9F5A93|7656 C=#8C3A7E|7657 C=#6D2B61|7658 C=#6A3664|7659 C=#5E3854|7660 C=#9993A6|7661 C=#8E6F97|7662 C=#794282|7663 C=#6A317A|7664 C=#65357A|7665 C=#603670|7666 C=#5B4E62|7667 C=#6B7DA2|7668 C=#6670A3|7669 C=#61609C|7670 C=#555394|7671 C=#50488B|7672 C=#4C4084|7673 C=#505486|7674 C=#858DB5|7675 C=#7D81AD|7676 C=#7365A0|7677 C=#6E5293|7678 C=#65478E|7679 C=#543D82|7680 C=#513078|7681 C=#8FA8CB|7682 C=#6586B7|7683 C=#406DAA|7684 C=#335D9C|7685 C=#295699|7686 C=#135091|7687 C=#19438E|7688 C=#4098C9|7689 C=#2691C3|7690 C=#0076A9|7691 C=#006298|7692 C=#005688|7693 C=#004978|7694 C=#00426A|7695 C=#7AA8BD|7696 C=#6499AE|7697 C=#4D87A0|7698 C=#40748E|7699 C=#316783|7700 C=#115C7C|7701 C=#005777|7702 C=#46A8C5|7703 C=#009CBD|7704 C=#0085AC|7705 C=#006F95|7706 C=#006A90|7707 C=#02627E|7708 C=#00566E|7709 C=#62B3BC|7710 C=#00A7B6|7711 C=#0298A9|
			7712 C=#00849C|7713 C=#007F8C|7714 C=#027781|7715 C=#00646C|7716 C=#00978F|7717 C=#00867E|7718 C=#007875|7719 C=#006E6A|7720 C=#00635B|7721 C=#005D5E|7722 C=#005352|7723 C=#50A686|7724 C=#00976D|7725 C=#008654|7726 C=#007B4C|7727 C=#007046|7728 C=#006744|7729 C=#005945|7730 C=#499661|7731 C=#228849|7732 C=#007B41|7733 C=#007041|7734 C=#256242|7735 C=#35583C|7736 C=#365442|7737 C=#69A53A|7738 C=#48A342|7739 C=#309C45|7740 C=#398F3F|7741 C=#418841|7742 C=#48783F|7743 C=#446A3E|7744 C=#B8BC17|7745 C=#ACAD26|7746 C=#979A31|7747 C=#878E32|7748 C=#7B8035|7749 C=#717237|7750 C=#636637|7751 C=#C9B54B|7752 C=#CDB125|7753 C=#BEA01F|7754 C=#9E862B|7755 C=#86762F|7756 C=#706534|7757 C=#675E35|7758 C=#D2C209|7759 C=#C3B100|7760 C=#90842C|7761 C=#74713A|7762 C=#5C643A|7763 C=#585C3C|7764 C=#525435|7765 C=#BBB326|7766 C=#B4AB20|7767 C=#A99C2D|7768 C=#8E7D35|7769 C=#6F6236|7770 C=#625939|7771 C=#4D4934|8001 C=#8B8B8B|8002 C=#8A827B|8003 C=#8A7F75|8004 C=#877A68|8005 C=#86745E|8006 C=#867056|8020 C=#99887A|8021 C=#A08273|8022 C=#A87559|8023 C=#A96543|8024 C=#AB5B2F|8025 C=#A55224|8040 C=#94908D|8041 C=#9A847D|8042 C=#9D7C71|8043 C=#A36F62|8044 C=#A35F49|8045 C=#A05940|8060 C=#988791|8061 C=#9B7B84|
			8062 C=#9E6E7B|8063 C=#A3606D|8064 C=#9F5B63|8065 C=#9C5556|8080 C=#948796|8081 C=#9A7290|8082 C=#9B628A|8083 C=#9E4E85|8084 C=#A43B75|8085 C=#A12E64|8100 C=#927D97|8101 C=#926E94|8102 C=#936193|8103 C=#904D8E|8104 C=#94387C|8105 C=#8F2E6B|8120 C=#8F8999|8121 C=#8E7E99|8122 C=#896D94|8123 C=#885A93|8124 C=#8B4D85|8125 C=#854577|8140 C=#877D98|8141 C=#7E7196|8142 C=#79609A|8143 C=#724F97|8144 C=#734E82|8145 C=#6E4677|8160 C=#8A8B99|8161 C=#7D8099|8162 C=#67639A|8163 C=#5E569D|8164 C=#594B92|8165 C=#554389|8180 C=#84909A|8181 C=#68829F|8182 C=#50729E|8183 C=#3862A1|8184 C=#235A95|8185 C=#234D83|8200 C=#76909D|8201 C=#67899B|8202 C=#5183A0|8203 C=#2C7AA2|8204 C=#38758C|8205 C=#346E81|8220 C=#728E9A|8221 C=#618A9D|8222 C=#4788A0|8223 C=#2082A1|8224 C=#00768E|8225 C=#006B7E|8240 C=#849397|8241 C=#648D97|8242 C=#4F8D9B|8243 C=#29889C|8244 C=#387F85|8245 C=#347B7A|8260 C=#789094|8261 C=#678D92|8262 C=#4F888C|8263 C=#2D8485|8264 C=#267976|8265 C=#136D63|8280 C=#7D9695|8281 C=#709593|8282 C=#5B9692|8283 C=#3D978D|8284 C=#528F7D|8285 C=#498B71|8300 C=#82988D|8301 C=#749685|8302 C=#66967C|8303 C=#549671|8304 C=#5F8E68|8305 C=#578459|8320 C=#8B968F|8321 C=#809777|8322 C=#7A996C|8323 C=#6C9A5C|
			8324 C=#759557|8325 C=#708C4A|8340 C=#8F967E|8341 C=#8B9871|8342 C=#8D9C61|8343 C=#869B4F|8344 C=#859537|8345 C=#858F25|8360 C=#93997B|8361 C=#969969|8362 C=#9C9B58|8363 C=#A49D43|8364 C=#A09442|8365 C=#9F8D34|8380 C=#949487|8381 C=#959178|8382 C=#9B906A|8383 C=#A38E5D|8384 C=#A5833F|8385 C=#A37C34|8400 C=#868686|8401 C=#7D7F7D|8402 C=#6F6F6F|8403 C=#5F5E5D|8404 C=#534F4B|8405 C=#4C4541|8420 C=#8F8D90|8421 C=#828183|8422 C=#747170|8423 C=#65605F|8424 C=#635451|8425 C=#5C4C47|8440 C=#988486|8441 C=#9E7B7A|8442 C=#A36D6F|8443 C=#A96361|8444 C=#AC544B|8445 C=#AB4C42|8460 C=#8D8A91|8461 C=#857C86|8462 C=#81737E|8463 C=#786573|8464 C=#714C5D|8465 C=#704A55|8480 C=#416677|8481 C=#4E6077|8482 C=#2D556F|8483 C=#0F4469|8484 C=#1B527D|8485 C=#265E8D|8500 C=#738280|8501 C=#58796B|8502 C=#436168|8503 C=#2A3C43|8504 C=#2D4E5D|8505 C=#355865|8520 C=#77755B|8521 C=#4F5444|8522 C=#3D4A40|8523 C=#2D3D36|8524 C=#304949|8525 C=#375053|8540 C=#834B52|8541 C=#6D4147|8542 C=#623038|8543 C=#5B3043|8544 C=#613A54|8545 C=#613E58|8560 C=#784B3B|8561 C=#764444|8562 C=#713B43|8563 C=#71433E|8564 C=#754C49|8565 C=#754F52|8580 C=#956C3E|8581 C=#835A32|8582 C=#7B532B|8583 C=#6C441D|8584 C=#6B4828|8585 C=#6E4D32|
			8600 C=#5A5654|8601 C=#4B4542|8602 C=#3C3B3E|8603 C=#2D303C|8604 C=#323A4A|8605 C=#364454|8620 C=#745C40|8621 C=#614C38|8622 C=#4F4232|8623 C=#413A32|8624 C=#413D36|8625 C=#46413C|8640 C=#9C7C2F|8641 C=#A88624|8642 C=#AA890D|8643 C=#AC8901|8644 C=#AA9118|8645 C=#A4932B|8660 C=#8F7A32|8661 C=#877D1F|8662 C=#85811B|8663 C=#7F8712|8664 C=#858F25|8665 C=#849239|8680 C=#78733C|8681 C=#777B33|8682 C=#6B812E|8683 C=#608726|8684 C=#5D8734|8685 C=#5F8D41|8700 C=#70754E|8701 C=#657941|8702 C=#587F41|8703 C=#40803E|8704 C=#45874E|8705 C=#4A8C5A|8720 C=#4D6D56|8721 C=#537556|8722 C=#397355|8723 C=#1B815F|8724 C=#29896E|8725 C=#2E8E78|8740 C=#42685E|8741 C=#2B6955|8742 C=#2E6B60|8743 C=#006B69|8744 C=#007277|8745 C=#027781|8760 C=#1F6362|8761 C=#005F69|8762 C=#265C67|8763 C=#00536C|8764 C=#005F7D|8765 C=#156687|8780 C=#3B3A5F|8781 C=#36425E|8782 C=#303772|8783 C=#1A366D|8784 C=#26447D|8785 C=#2C4E88|8800 C=#58375A|8801 C=#523861|8802 C=#442B64|8803 C=#4D2A62|8804 C=#53356F|8805 C=#553E7A|8820 C=#863F5D|8821 C=#812E5D|8822 C=#6B3566|8823 C=#602664|8824 C=#663577|8825 C=#663880|8840 C=#8F3E56|8841 C=#8D2F56|8842 C=#8D1F5B|8843 C=#7F1B5F|8844 C=#822A6E|8845 C=#7D3876|8860 C=#954541|8861 C=#913D48|
			8862 C=#952E49|8863 C=#951F40|8864 C=#912A51|8865 C=#8F375F|8880 C=#934F4E|8881 C=#9A4454|8882 C=#A6365E|8883 C=#A93742|8884 C=#A23E4C|8885 C=#A04456|8900 C=#A2533A|8901 C=#B7513E|8902 C=#B5524F|8903 C=#BB474A|8904 C=#B94E58|8905 C=#B3525D|8920 C=#A05D42|8921 C=#B05329|8922 C=#B55010|8923 C=#B84C22|8924 C=#B4502E|8925 C=#AE5438|8940 C=#A4642E|8941 C=#A75E1D|8942 C=#AE5A0C|8943 C=#BB5A05|8944 C=#B55E16|8945 C=#AF622D|8960 C=#9C702F|8961 C=#A5681E|8962 C=#AC6D04|8963 C=#B46404|8964 C=#AE671F|8965 C=#A96E31|9020 C=#ECEDC8|9021 C=#F0EAE7|9022 C=#EDE6EA|9023 C=#E9E3EB|9040 C=#DBEBEF|9041 C=#DFEBE6|9042 C=#E3EAE6|9043 C=#E5E6DF|9044 C=#C6E3E2|9045 C=#C8DFDD|9060 C=#EFEFD8|9061 C=#F1E9EB|9062 C=#E3EDEB|9063 C=#E7F0EA|9064 C=#F0F2E1|9080 C=#E2E3DD|9081 C=#DFDCD5|9082 C=#CFCCC3|9083 C=#CAC9C0|9084 C=#ABA89F|9100 C=#E6E9E2|9101 C=#E0E3DD|9102 C=#D7DBD6|9103 C=#D4D8D3|9120 C=#F1F0B9|9121 C=#F1F1B1|9122 C=#E5E5BA|9123 C=#DBD8B9|9140 C=#F2EFCD|9141 C=#F2EFC5|9142 C=#E6E4C6|9143 C=#E4E0C5|9160 C=#F1E4BF|9161 C=#E7DCBA|9162 C=#E1D9C3|9163 C=#D6CEB8|9180 C=#F4E6CF|9181 C=#F2E3C9|9182 C=#EADECB|9183 C=#E4D8C7|9184 C=#ECE5D0|9185 C=#EAE1CF|9186 C=#DED3C3|9200 C=#F4E2CE|9201 C=#F3E3CC|9202 C=#EBDDCD|
			9203 C=#E3D5C4|9220 C=#F1DFCE|9221 C=#EAD6C5|9222 C=#E5D4C8|9223 C=#DED2C7|9224 C=#F1EADD|9225 C=#EFE7D9|9226 C=#EBE4DA|9240 C=#F2E5E1|9241 C=#ECDCD8|9242 C=#E7D6CF|9243 C=#DECEC8|9244 C=#F1E9E3|9260 C=#F2DEDB|9261 C=#EED7D5|9262 C=#E7D6D4|9263 C=#E3D0CB|9280 C=#F2E1E2|9281 C=#F1DEDF|9282 C=#EEDBDC|9283 C=#E8D9D9|9284 C=#F7C8CF|9285 C=#EFEAE5|9286 C=#F6E0E0|9300 C=#F4DDE3|9301 C=#ECDBE2|9302 C=#E7CED5|9303 C=#E6D2D7|9320 C=#F0DDE8|9321 C=#E9D4E0|9322 C=#E8D1DF|9323 C=#E1CCD7|9324 C=#F0C9E6|9340 C=#E6DDE9|9341 C=#E0D7E5|9342 C=#DDD4E3|9343 C=#DDD0E2|9344 C=#D1B7E6|9345 C=#EDEAEB|9360 C=#DCD8EB|9361 C=#DDD4E8|9362 C=#DAD5E4|9363 C=#D1C9DD|9380 C=#DEE3EE|9381 C=#D1DBEB|9382 C=#C9D2E8|9383 C=#CFD5E3|9384 C=#D9E0ED|9385 C=#CDD5E1|9400 C=#D4E2ED|9401 C=#D4E2EF|9402 C=#D4E2E9|9403 C=#CBD9E6|9420 C=#D2E2EF|9421 C=#CDE0EA|9422 C=#C9DAE6|9423 C=#BFD2DD|9424 C=#C1E3E8|9440 C=#BEE0EA|9441 C=#BDE0EC|9442 C=#BBDDE8|9443 C=#B9D7E0|9460 C=#D4EDF1|9461 C=#BBE1E7|9462 C=#B6DCE1|9463 C=#BBDADF|9464 C=#9CDCED|9480 C=#C6EAE9|9481 C=#C5EAEB|9482 C=#C1E3E8|9483 C=#C3DCDA|9500 C=#BCE8E8|9501 C=#B7DFDC|9502 C=#C9E2E0|9503 C=#C9DFDB|9504 C=#C3D9D8|9520 C=#D7F1E8|9521 C=#D2E7E2|9522 C=#D5E7E0|9523 C=#D4E3DD|
			9524 C=#AFECDF|9525 C=#E6F1E6|9540 C=#DDF0E5|9541 C=#DDECE4|9542 C=#CCDBCD|9543 C=#C5D6C8|9544 C=#E5F2DC|9560 C=#DFEFDD|9561 C=#D5E7D3|9562 C=#D7E3D0|9563 C=#D2DDCC|9580 C=#E2F0CE|9581 C=#E0E8D0|9582 C=#D8DCC9|9583 C=#CDD5BC|9584 C=#DAE3CC|9585 C=#D6DCC7|9600 C=#E4ECC9|9601 C=#E3E8CC|9602 C=#D9DCBF|9603 C=#D8D8C2|10101 C=#D4D4D4|10102 C=#C2C8C6|10103 C=#B9BCBB|10104 C=#ADB1B4|10105 C=#ABAEB0|10106 C=#ABAB77|10107 C=#ACAC63|10108 C=#AEAC51|10109 C=#B0AB3F|10110 C=#B6AA27|10111 C=#C0B208|10112 C=#A9AB89|10113 C=#AAA86F|10114 C=#ABA85D|10115 C=#B1A74D|10116 C=#B5A638|10117 C=#B9A521|10118 C=#ACA46E|10119 C=#B2A25D|10120 C=#B59E4B|10121 C=#B79A36|10122 C=#C09724|10123 C=#C79405|10124 C=#ACA377|10125 C=#A99E64|10126 C=#A99751|10127 C=#AC9345|10128 C=#B38D34|10129 C=#B98628|10130 C=#AF9071|10131 C=#AF855D|10132 C=#B07E4E|10133 C=#AA713B|10134 C=#A86A31|10135 C=#A46021|10136 C=#AB9B88|10137 C=#AE9075|10138 C=#AC8260|10139 C=#A8794E|10140 C=#A97142|10141 C=#A16634|10142 C=#B58E6C|10143 C=#B9855A|10144 C=#BD7B49|10145 C=#C3743A|10146 C=#C46B29|10147 C=#C86318|10148 C=#B8877B|10149 C=#BA7B6C|10150 C=#BD6D58|10151 C=#BE6448|10152 C=#C45C39|10153 C=#C8532C|10154 C=#AD9691|10155 C=#B0877C|10156 C=#B0776D|10157 C=#AE695B|10158 C=#AE5C4E|10159 C=#B15143|
			10160 C=#B77D8F|10161 C=#BA7083|10162 C=#BD6176|10163 C=#BC5465|10164 C=#C04C59|10165 C=#C6414A|10166 C=#B27B95|10167 C=#B26B8B|10168 C=#B55D7D|10169 C=#B24C71|10170 C=#B44065|10171 C=#B73057|10172 C=#A47D9D|10173 C=#A46D96|10174 C=#A5608C|10175 C=#A25184|10176 C=#A7437A|10177 C=#AB3371|10178 C=#AF8BA5|10179 C=#AE7C9E|10180 C=#AD7198|10181 C=#AE6490|10182 C=#AF5589|10183 C=#B54680|10184 C=#AB90AB|10185 C=#AB84A8|10186 C=#AB75A1|10187 C=#AC689D|10188 C=#B05C99|10189 C=#B04D93|10190 C=#9D96A0|10191 C=#958794|10192 C=#8D7987|10193 C=#836B7B|10194 C=#765B6F|10195 C=#6D4E60|10196 C=#A290A8|10197 C=#A17E9E|10198 C=#9D6C96|10199 C=#965C8B|10200 C=#984E85|10201 C=#93407A|10202 C=#9C80A2|10203 C=#956C95|10204 C=#8E608D|10205 C=#865183|10206 C=#83467D|10207 C=#7B3572|10208 C=#A18CA9|10209 C=#9C7BA4|10210 C=#966E9F|10211 C=#93609B|10212 C=#905597|10213 C=#874490|10214 C=#907CA5|10215 C=#856DA4|10216 C=#795F9F|10217 C=#6E4D97|10218 C=#633E92|10219 C=#562D89|10220 C=#9993AB|10221 C=#9287A6|10222 C=#887BA2|10223 C=#806FA2|10224 C=#7A639E|10225 C=#71579A|10226 C=#9693AD|10227 C=#8B89A7|10228 C=#867FA6|10229 C=#7972A2|10230 C=#6F679E|10231 C=#62599B|10232 C=#8281A3|10233 C=#74749C|10234 C=#686395|10235 C=#5B568F|10236 C=#524888|10237 C=#544E8C|10238 C=#878AA9|10239 C=#7B7EAC|
			10240 C=#696FA5|10241 C=#5D61A0|10242 C=#50539E|10243 C=#434697|10244 C=#6C86AA|10245 C=#5B79A8|10246 C=#4669A4|10247 C=#375C9D|10248 C=#274F9A|10249 C=#184195|10250 C=#8F9DAF|10251 C=#8192AD|10252 C=#6F85AB|10253 C=#647AA9|10254 C=#526EA6|10255 C=#4260A3|10256 C=#7A94AC|10257 C=#6C89AC|10258 C=#5A80AC|10259 C=#4A76A8|10260 C=#3B6BA9|10261 C=#215EA6|10262 C=#8A9CA5|10263 C=#768C9A|10264 C=#617E91|10265 C=#517286|10266 C=#41657E|10267 C=#2F5A71|10268 C=#7399AD|10269 C=#5C90AD|10270 C=#4C89AE|10271 C=#307FAA|10272 C=#0378AC|10273 C=#006CAA|10274 C=#73A0AF|10275 C=#5D9AB0|10276 C=#4493AE|10277 C=#178EAD|10278 C=#0088AF|10279 C=#0084B3|10280 C=#7A9FA6|10281 C=#6596A1|10282 C=#50909C|10283 C=#3B8A98|10284 C=#12818F|10285 C=#00798A|10286 C=#77A3A7|10287 C=#65A0A5|10288 C=#499EA5|10289 C=#2A9AA1|10290 C=#00969D|10291 C=#009196|10292 C=#7DA9A5|10293 C=#69A7A0|10294 C=#55A39A|10295 C=#37A193|10296 C=#00A18E|10297 C=#009E88|10298 C=#84A389|10299 C=#749D7B|10300 C=#659A71|10301 C=#549764|10302 C=#409157|10303 C=#208B4C|10304 C=#8BA584|10305 C=#7FA274|10306 C=#729F67|10307 C=#63985A|10308 C=#53954F|10309 C=#409240|10310 C=#95A195|10311 C=#859582|10312 C=#788F77|10313 C=#6B8267|10314 C=#5E7959|10315 C=#526F50|10316 C=#95A980|10317 C=#8DA96E|10318 C=#80A65F|10319 C=#78A551|
			10320 C=#6DA744|10321 C=#5EA432|10322 C=#A4AD78|10323 C=#9CA962|10324 C=#9BAA54|10325 C=#95A942|10326 C=#8FA730|10327 C=#8BAC1C|10328 C=#969F7C|10329 C=#8B986B|10330 C=#808E5A|10331 C=#78874F|10332 C=#6D8042|10333 C=#627635|10334 C=#9B9985|10335 C=#939276|10336 C=#8C8765|10337 C=#837C58|10338 C=#7A754B|10339 C=#716B3C|10340 C=#9F957F|10341 C=#9B8F71|10342 C=#93855E|10343 C=#8A7A51|10344 C=#847242|10345 C=#7A6835|10346 C=#A6967E|10347 C=#9E8B6B|10348 C=#9B825E|10349 C=#947A4E|10350 C=#8E7243|10351 C=#876A37|10352 C=#A99F90|10353 C=#A59378|10354 C=#A38A66|10355 C=#9F8157|10356 C=#987949|10357 C=#916D3C|10358 C=#A3907B|10359 C=#9D886A|10360 C=#987C5B|10361 C=#8E714C|10362 C=#83643D|10363 C=#7A5A31|10364 C=#A89888|10365 C=#A4886F|10366 C=#A07C5C|10367 C=#99714D|10368 C=#93653F|10369 C=#8B5932|10370 C=#A29A92|10371 C=#96897A|10372 C=#907E6D|10373 C=#846D5B|10374 C=#78604F|10375 C=#6F5742|10376 C=#938983|10377 C=#897C74|10378 C=#806E63|10379 C=#786459|10380 C=#6D5B4D|10381 C=#5F4C3F|10382 C=#948F92|10383 C=#837D80|10384 C=#766D71|10385 C=#675F62|10386 C=#575152|10387 C=#4B4244|10388 C=#8B9296|10389 C=#788085|10390 C=#697176|10391 C=#5B6267|10392 C=#4C5359|10393 C=#41484D|10394 C=#7D7C7A|10395 C=#6E6D6A|10396 C=#5F5B59|10397 C=#504D4A|10398 C=#423F3D|10399 C=#353533|
			10401 C=#CA8A24|10402 C=#BF8E4F|10403 C=#A98855|10404 C=#AB916B|10405 C=#AD9874|10406 C=#B39D7D|10407 C=#B2A183|10408 C=#B19279|10409 C=#A37661|10410 C=#9E6C68|10411 C=#B58480|10413 C=#C34B4D|10414 C=#BB275C|10415 C=#B04145|10416 C=#A92A2F|10417 C=#AF3035|10418 C=#8B3535|10419 C=#BB8085|10420 C=#AD7B8A|10421 C=#9F4673|10422 C=#853467|10423 C=#8D4C83|10424 C=#6F2769|10425 C=#3A5093|10426 C=#344677|10427 C=#243E7F|10428 C=#473A86|10429 C=#432D70|10430 C=#3E2F61|10431 C=#82A0AB|10432 C=#5C7C8B|10433 C=#007599|10434 C=#005F84|10435 C=#717883|10436 C=#676E74|10437 C=#4C735E|10438 C=#4F9769|10439 C=#42957C|10440 C=#008890|10441 C=#006774|10442 C=#3A5D62|10443 C=#B4897D|10444 C=#987A77|10445 C=#987D7A|10446 C=#9B8A87|10447 C=#8B7E7E|10448 C=#948F91|10449 C=#B4BAB5|10450 C=#ACAEAE|10451 C=#737573|10452 C=#636667|10453 C=#545B5E|10454 C=#4B4B4B|Black 2 C=#312E20|Black 3 C=#202821|Black 4 C=#31281F|Black 5 C=#3E2B2E|Black 6 C=#0F191F|Black 7 C=#3D3B35|Black C=#2C2927|Blue 072 C=#08079F|Bright Red C=#F73B24|Cool Gray 1 C=#D8DADA|Cool Gray 2 C=#D0D2D0|Cool Gray 3 C=#C8CAC7|Cool Gray 4 C=#BBBBBB|Cool Gray 5 C=#B1B4B3|Cool Gray 6 C=#A5A9AC|Cool Gray 7 C=#95999C|Cool Gray 8 C=#888C8F|Cool Gray 9 C=#73787C|Cool Gray 10 C=#60676A|Cool Gray 11 C=#52585C|Dark Blue C=#00259D|Green C=#00AB84|Medium Purple C=#4C008D|Orange 021 C=#FD5306|Pink C=#D62898|Process Blue C=#0085C9|Purple C=#B829B9|
			Red 032 C=#EF3542|Reflex Blue C=#00168A|Rhodamine Red C=#DF0498|Rubine Red C=#CE0959|Violet C=#41059A|Warm Gray 1 C=#D9D3CD|Warm Gray 2 C=#C9C3BA|Warm Gray 3 C=#BEB8AF|Warm Gray 4 C=#B3ADA5|Warm Gray 5 C=#ABA59D|Warm Gray 6 C=#A49C95|Warm Gray 7 C=#958D84|Warm Gray 8 C=#8C8279|Warm Gray 9 C=#81786E|Warm Gray 10 C=#766E64|Warm Gray 11 C=#6C6158|Warm Red C=#F7433A|Yellow 012 C=#FCD601|Yellow C=#FDDE06
		`.trim().split('|').map((entry) => {
			const [code, hex] = entry.trim().split('=');
			return { name: `Pantone ${code}`, hex };
		});
		window.EXTRA_COLOR_SCHEMES = {
			material: RAW_MATERIAL_COLORS,
			bootstrap: RAW_BOOTSTRAP_COLORS,
			spectrum: RAW_SPECTRUM_COLORS,
			x11: window.RAW_X11_COLORS,
			opencolor: RAW_OPEN_COLOR_COLORS,
			ral: RAW_RAL_COLORS,
			pantone: RAW_PANTONE_COATED_COLORS,
		};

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
		const COLOR_SCHEMES = {
			web: RAW_WEB_COLORS,
			tailwind: RAW_TAILWIND_COLORS,
			...window.EXTRA_COLOR_SCHEMES,
		};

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
					const colors = COLOR_SCHEMES[this.colorScheme];
					if (!colors) {
						throw new Error(`Unknown color scheme: ${this.colorScheme}`);
					}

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
							...(entry.description && { description: entry.description }),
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
						<h1 class="mt-3 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Find nearest colors from a hex value</h1>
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
								<option value="material">Google Material Design (classic)</option>
								<option value="bootstrap">Bootstrap (v5.3.9)</option>
								<option value="spectrum">Adobe Spectrum 2 (Light)</option>
								<option value="x11">X11 Colors</option>
								<option value="opencolor">Open Color (v1.9.1)</option>
								<option value="ral">RAL Classic (216 HEX approximations)</option>
								<option value="pantone">Pantone Solid Coated (3,219 HEX approximations)</option>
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

				<p x-show="colorScheme === 'material'" x-cloak class="mt-4 text-sm leading-6 text-slate-600">
					Uses the classic fixed Material palette shown by <a href="https://materialui.co/colors" class="font-medium text-accent underline">Material UI Colors v6.4.0</a>;
					this is not the newer Material 3 dynamic color system.
				</p>

				<p x-show="colorScheme === 'bootstrap'" x-cloak class="mt-4 text-sm leading-6 text-slate-600">
					Uses <a href="https://getbootstrap.com/docs/5.3/customize/color/" class="font-medium text-accent underline">Bootstrap 5.3.9</a> palette variables:
					official Sass-generated 100–900 tints/shades, gray steps, white, and black.
				</p>

				<p x-show="colorScheme === 'spectrum'" x-cloak class="mt-4 text-sm leading-6 text-slate-600">
					Uses the Light color tokens in <a href="https://www.npmjs.com/package/@spectrum-css/tokens/v/16.0.2" class="font-medium text-accent underline">Adobe Spectrum CSS tokens v16.0.2</a>.
				</p>

				<p x-show="colorScheme === 'x11'" x-cloak class="mt-4 text-sm leading-6 text-slate-600">
					Uses the <a href="https://www.x.org/releases/individual/app/rgb-1.1.1.tar.gz" class="font-medium text-accent underline">X.Org rgb 1.1.1 dataset</a>;
					names with identical RGB values are grouped. License attribution is included inline with the dataset.
				</p>

				<p x-show="colorScheme === 'opencolor'" x-cloak class="mt-4 text-sm leading-6 text-slate-600">
					Uses <a href="https://github.com/yeun/open-color" class="font-medium text-accent underline">Open Color v1.9.1</a>.
				</p>

				<p x-show="colorScheme === 'ral'" x-cloak class="mt-4 text-sm leading-6 text-slate-600">
					Uses all 216 code/HEX conversions from <a href="https://usemuro.com/de/ral-to-rgb-hex-converter" class="font-medium text-accent underline">Muro</a>.
					These are screen approximations, published tables can differ, and fluorescent shades cannot be represented faithfully; verify critical matches against physical samples.
				</p>

				<p x-show="colorScheme === 'pantone'" x-cloak class="mt-4 text-sm leading-6 text-slate-600">
					Uses the 3,219 Solid Coated entries from <a href="https://hues.page/pantone-colors?set=coated" class="font-medium text-accent underline">Hues</a>.
					HEX values are sRGB approximations of physical samples; Hues is not affiliated with or endorsed by Pantone. Verify critical matches against a current physical guide.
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
												<template x-if="!!row.description">
													<p class="text-xs text-slate-400" x-text="row.description"></p>
												</template>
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
