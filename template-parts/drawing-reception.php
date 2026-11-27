<?php
/**
 * Hero figure: front elevation of a fluted walnut reception desk, drawn as
 * an inline SVG shop drawing (crisp at any density, ~6 KB, no image request).
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;
?>
<svg class="nb-drawing" viewBox="0 0 1200 560" role="img" aria-labelledby="nb-drawing-title" focusable="false">
	<title id="nb-drawing-title"><?php esc_html_e( 'Front elevation of a fluted walnut reception desk with a stone top, steel plinth and pendant lights, with dimension lines and material callouts.', 'northbridge' ); ?></title>
	<defs>
		<pattern id="nb-flute" width="16" height="10" patternUnits="userSpaceOnUse">
			<rect width="16" height="10" fill="#7A4C27"/>
			<rect width="3" height="10" fill="#A87444"/>
			<rect x="12" width="4" height="10" fill="#4E2F16"/>
		</pattern>
		<pattern id="nb-wall" width="28" height="10" patternUnits="userSpaceOnUse">
			<line x1="0.5" y1="0" x2="0.5" y2="10" stroke="#181715" stroke-opacity=".14"/>
		</pattern>
		<pattern id="nb-hatch" width="10" height="10" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
			<line x1="0" y1="0" x2="0" y2="10" stroke="#181715" stroke-opacity=".45"/>
		</pattern>
		<filter id="nb-grain" x="0" y="0" width="100%" height="100%">
			<feTurbulence type="fractalNoise" baseFrequency="0.5 0.006" numOctaves="3" seed="7"/>
			<feColorMatrix type="matrix" values="0 0 0 0 0.10 0 0 0 0 0.05 0 0 0 0 0.02 0 0 0 1.4 -0.5"/>
		</filter>
	</defs>

	<!-- Slatted wall behind -->
	<rect x="300" y="30" width="780" height="458" fill="url(#nb-wall)"/>
	<line x1="300" y1="30" x2="1080" y2="30" stroke="#181715" stroke-opacity=".35"/>

	<!-- Pendants -->
	<g stroke="#181715">
		<line x1="560" y1="30" x2="560" y2="118"/>
		<line x1="730" y1="30" x2="730" y2="118"/>
		<line x1="900" y1="30" x2="900" y2="118"/>
	</g>
	<g fill="#8B5A2B" stroke="#181715">
		<path d="M540 118h40l-6 44h-28z"/>
		<path d="M710 118h40l-6 44h-28z"/>
		<path d="M880 118h40l-6 44h-28z"/>
	</g>

	<!-- Transaction ledge -->
	<rect x="440" y="214" width="580" height="14" fill="#F4F1EA" stroke="#181715"/>
	<line x1="470" y1="228" x2="470" y2="252" stroke="#181715"/>
	<line x1="990" y1="228" x2="990" y2="252" stroke="#181715"/>

	<!-- Stone top -->
	<rect x="400" y="252" width="660" height="24" fill="#E9E3D7" stroke="#181715"/>
	<path d="M410 262c60-6 120 8 190 0s150-6 220 2 160-4 230-2" stroke="#181715" stroke-opacity=".3" fill="none"/>

	<!-- Fluted walnut body -->
	<rect x="420" y="276" width="620" height="192" fill="url(#nb-flute)"/>
	<rect x="420" y="276" width="620" height="192" filter="url(#nb-grain)"/>
	<rect x="420" y="276" width="620" height="192" fill="none" stroke="#181715"/>

	<!-- Steel plinth -->
	<rect x="444" y="468" width="572" height="20" fill="#181715"/>

	<!-- Floor -->
	<line x1="40" y1="488" x2="1180" y2="488" stroke="#181715" stroke-width="1.5"/>
	<rect x="40" y="489" width="1140" height="12" fill="url(#nb-hatch)"/>

	<!-- Section callout -->
	<circle cx="1040" cy="300" r="30" fill="none" stroke="#8B5A2B" stroke-dasharray="4 4"/>
	<line x1="1052" y1="272" x2="1074" y2="190" stroke="#8B5A2B"/>
	<circle cx="1080" cy="168" r="22" fill="#F4F1EA" stroke="#181715"/>
	<line x1="1058" y1="168" x2="1102" y2="168" stroke="#181715"/>
	<text x="1080" y="163" text-anchor="middle" class="nb-drawing__t">2</text>
	<text x="1080" y="182" text-anchor="middle" class="nb-drawing__t">A5.1</text>

	<!-- Dimensions -->
	<g stroke="#181715" stroke-width=".9">
		<line x1="400" y1="530" x2="1060" y2="530"/>
		<line x1="400" y1="518" x2="400" y2="542"/><line x1="1060" y1="518" x2="1060" y2="542"/>
		<line x1="393" y1="537" x2="407" y2="523"/><line x1="1053" y1="537" x2="1067" y2="523"/>
		<line x1="1112" y1="252" x2="1112" y2="488"/>
		<line x1="1100" y1="252" x2="1124" y2="252"/><line x1="1100" y1="488" x2="1124" y2="488"/>
		<line x1="1105" y1="259" x2="1119" y2="245"/><line x1="1105" y1="495" x2="1119" y2="481"/>
		<line x1="1152" y1="214" x2="1152" y2="488"/>
		<line x1="1140" y1="214" x2="1164" y2="214"/>
		<line x1="1145" y1="221" x2="1159" y2="207"/><line x1="1145" y1="495" x2="1159" y2="481"/>
		<line x1="1020" y1="214" x2="1140" y2="214" stroke-dasharray="2 4" stroke-opacity=".5"/>
		<line x1="1060" y1="252" x2="1100" y2="252" stroke-dasharray="2 4" stroke-opacity=".5"/>
	</g>
	<rect x="694" y="520" width="72" height="20" fill="#F4F1EA"/>
	<text x="730" y="535" text-anchor="middle" class="nb-drawing__t">14′-6″</text>
	<rect x="1103" y="320" width="18" height="100" fill="#F4F1EA"/>
	<text transform="translate(1117 370) rotate(-90)" text-anchor="middle" class="nb-drawing__t">3′-6″ A.F.F.</text>
	<rect x="1143" y="320" width="18" height="60" fill="#F4F1EA"/>
	<text transform="translate(1157 350) rotate(-90)" text-anchor="middle" class="nb-drawing__t">4′-0″</text>

	<!-- Callouts -->
	<g class="nb-drawing__callout">
		<line x1="250" y1="96" x2="540" y2="136" stroke="#181715" stroke-width=".8"/>
		<circle cx="60" cy="92" r="11" fill="#181715"/><text x="60" y="96" text-anchor="middle" class="nb-drawing__t nb-drawing__t--inv">A</text>
		<text x="82" y="88" class="nb-drawing__t">BRONZE PENDANT,</text>
		<text x="82" y="104" class="nb-drawing__t">SPUN, 3 @ 6′-0″ O.C.</text>

		<line x1="250" y1="250" x2="400" y2="262" stroke="#181715" stroke-width=".8"/>
		<circle cx="60" cy="246" r="11" fill="#181715"/><text x="60" y="250" text-anchor="middle" class="nb-drawing__t nb-drawing__t--inv">B</text>
		<text x="82" y="242" class="nb-drawing__t">HONED CALACATTA,</text>
		<text x="82" y="258" class="nb-drawing__t">1¼″ EASED EDGE</text>

		<line x1="250" y1="374" x2="470" y2="374" stroke="#181715" stroke-width=".8"/>
		<circle cx="60" cy="370" r="11" fill="#181715"/><text x="60" y="374" text-anchor="middle" class="nb-drawing__t nb-drawing__t--inv">C</text>
		<text x="82" y="366" class="nb-drawing__t">RIFT WALNUT FLUTES,</text>
		<text x="82" y="382" class="nb-drawing__t">⅝″ O.C., OIL FINISH</text>

		<line x1="250" y1="456" x2="460" y2="478" stroke="#181715" stroke-width=".8"/>
		<circle cx="60" cy="452" r="11" fill="#181715"/><text x="60" y="456" text-anchor="middle" class="nb-drawing__t nb-drawing__t--inv">D</text>
		<text x="82" y="448" class="nb-drawing__t">BLACKENED STEEL</text>
		<text x="82" y="464" class="nb-drawing__t">PLINTH, 3″ RECESS</text>
	</g>
</svg>
