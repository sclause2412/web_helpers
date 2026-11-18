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
		window.EXTRA_COLOR_SCHEMES = {
			material: RAW_MATERIAL_COLORS,
			bootstrap: RAW_BOOTSTRAP_COLORS,
			spectrum: RAW_SPECTRUM_COLORS,
			x11: window.RAW_X11_COLORS,
			opencolor: RAW_OPEN_COLOR_COLORS,
			ral: RAW_RAL_COLORS,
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

				<p class="mt-4 text-xs leading-5 text-slate-500">
					Pantone Solid Coated remains omitted because an official public RGB/HEX dataset could not be verified; no third-party approximation is used.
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
