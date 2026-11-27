<?php
/**
 * Схема Тропы Кудеяра (встроенный SVG, без фото и внешних файлов).
 * Основа — карта-схема маршрута из санатория. Масштаба нет: расстояния условные.
 * Номера 1–6 совпадают с «Ключевыми точками» на карте и со списком на странице (sz_leisure_trail), буквы А–В — остальные места по пути.
 */
defined( 'ABSPATH' ) || exit;

function sz_trail_map() {
	ob_start();
	?>
<svg class="tmap__svg" viewBox="0 0 900 620" role="img" aria-labelledby="tmap-t tmap-d" xmlns="http://www.w3.org/2000/svg">
<title id="tmap-t">Схема Тропы Кудеяра</title>
<desc id="tmap-d">Схема без масштаба. От беседки санатория (1) тропа ведёт к Синь-камню (3) и к усадьбе Олениных (4). Оттуда расходятся ветки к Кривцу на изломе Оки (2), к Красной горе (6), к Готическому домику (5), к памятнику, к пруду Олениных с липовой аллеей и к пруду.</desc>
<rect class="tm-land" x="0" y="0" width="900" height="620" rx="26" fill="#FBF3DB"/>
<path d="M360,0 C450,115 640,175 900,238 L900,108 C780,92 650,58 540,0 Z" fill="#BFE0F2"/>
<path d="M392,0 C480,98 650,150 900,205" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="3" stroke-dasharray="22 16" stroke-linecap="round"/>
<text x="712" y="170" transform="rotate(14 712 170)" class="tm-river" fill="#134B75">р. Ока</text>
<ellipse cx="82" cy="508" rx="62" ry="32" fill="#BFE0F2"/>
<ellipse cx="738" cy="482" rx="66" ry="34" fill="#BFE0F2"/>
<path d="M782,296 L826,238 L850,266 L882,296 Z" fill="#D2674A"/><path d="M826,238 L838,254 L818,262 Z" fill="#E98F6F"/>
<g transform="translate(52 330) scale(1.1)" fill="#9FCDB1"><path d="M0 -34 L13 -10 L5 -10 L16 12 L-16 12 L-5 -10 L-13 -10 Z"/><rect x="-2.5" y="12" width="5" height="8" fill="#8DB89E"/></g>
<g transform="translate(92 352) scale(0.95)" fill="#9FCDB1"><path d="M0 -34 L13 -10 L5 -10 L16 12 L-16 12 L-5 -10 L-13 -10 Z"/><rect x="-2.5" y="12" width="5" height="8" fill="#8DB89E"/></g>
<g transform="translate(60 388) scale(1.0)" fill="#9FCDB1"><path d="M0 -34 L13 -10 L5 -10 L16 12 L-16 12 L-5 -10 L-13 -10 Z"/><rect x="-2.5" y="12" width="5" height="8" fill="#8DB89E"/></g>
<g transform="translate(130 396) scale(0.8)" fill="#9FCDB1"><path d="M0 -34 L13 -10 L5 -10 L16 12 L-16 12 L-5 -10 L-13 -10 Z"/><rect x="-2.5" y="12" width="5" height="8" fill="#8DB89E"/></g>
<g transform="translate(840 420) scale(1.0)" fill="#9FCDB1"><path d="M0 -34 L13 -10 L5 -10 L16 12 L-16 12 L-5 -10 L-13 -10 Z"/><rect x="-2.5" y="12" width="5" height="8" fill="#8DB89E"/></g>
<g transform="translate(872 452) scale(0.85)" fill="#9FCDB1"><path d="M0 -34 L13 -10 L5 -10 L16 12 L-16 12 L-5 -10 L-13 -10 Z"/><rect x="-2.5" y="12" width="5" height="8" fill="#8DB89E"/></g>
<g transform="translate(826 462) scale(0.9)" fill="#9FCDB1"><path d="M0 -34 L13 -10 L5 -10 L16 12 L-16 12 L-5 -10 L-13 -10 Z"/><rect x="-2.5" y="12" width="5" height="8" fill="#8DB89E"/></g>
<g transform="translate(300 500) scale(0.8)" fill="#9FCDB1"><path d="M0 -34 L13 -10 L5 -10 L16 12 L-16 12 L-5 -10 L-13 -10 Z"/><rect x="-2.5" y="12" width="5" height="8" fill="#8DB89E"/></g>
<g transform="translate(580 420) scale(0.0)" fill="#9FCDB1"><path d="M0 -34 L13 -10 L5 -10 L16 12 L-16 12 L-5 -10 L-13 -10 Z"/><rect x="-2.5" y="12" width="5" height="8" fill="#8DB89E"/></g>
<g class="tm-place"><path d="M30,40 l20,-16 l20,16 v20 h-40z" fill="#E7D9AE"/><text x="82" y="52" class="tm-lbl tm-lbl--sm" fill="#6B5B2E">с. Телебукино</text></g>
<g class="tm-place"><path d="M420,548 l16,-14 l16,14 v22 h-32z M456,556 l14,-12 l14,12 v14 h-28z" fill="#E7D9AE"/><text x="498" y="566" class="tm-lbl tm-lbl--sm" fill="#6B5B2E">п. Крутоярский</text></g>
<path d="M130,144 C 175,135 215,175 236,210" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-dasharray="0.1 14" stroke-opacity=".9"/>
<path d="M130,144 C 175,135 215,175 236,210" fill="none" stroke="#0A5A3A" stroke-width="5.5" stroke-linecap="round" stroke-dasharray="0.1 14"/>
<path d="M260,242 C 290,250 380,285 420,310" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-dasharray="0.1 14" stroke-opacity=".9"/>
<path d="M260,242 C 290,250 380,285 420,310" fill="none" stroke="#0A5A3A" stroke-width="5.5" stroke-linecap="round" stroke-dasharray="0.1 14"/>
<path d="M520,226 C 505,250 460,275 444,306" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-dasharray="0.1 14" stroke-opacity=".9"/>
<path d="M520,226 C 505,250 460,275 444,306" fill="none" stroke="#0A5A3A" stroke-width="5.5" stroke-linecap="round" stroke-dasharray="0.1 14"/>
<path d="M460,314 C 480,270 540,230 610,236 C 670,242 715,258 703,274" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-dasharray="0.1 14" stroke-opacity=".9"/>
<path d="M460,314 C 480,270 540,230 610,236 C 670,242 715,258 703,274" fill="none" stroke="#0A5A3A" stroke-width="5.5" stroke-linecap="round" stroke-dasharray="0.1 14"/>
<path d="M414,340 C 390,334 350,342 338,348" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-dasharray="0.1 14" stroke-opacity=".9"/>
<path d="M414,340 C 390,334 350,342 338,348" fill="none" stroke="#0A5A3A" stroke-width="5.5" stroke-linecap="round" stroke-dasharray="0.1 14"/>
<path d="M298,376 C 290,390 260,410 242,410" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-dasharray="0.1 14" stroke-opacity=".9"/>
<path d="M298,376 C 290,390 260,410 242,410" fill="none" stroke="#0A5A3A" stroke-width="5.5" stroke-linecap="round" stroke-dasharray="0.1 14"/>
<path d="M216,448 C 200,470 150,490 130,504" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-dasharray="0.1 14" stroke-opacity=".9"/>
<path d="M216,448 C 200,470 150,490 130,504" fill="none" stroke="#0A5A3A" stroke-width="5.5" stroke-linecap="round" stroke-dasharray="0.1 14"/>
<path d="M444,358 C 440,410 540,452 698,472" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-dasharray="0.1 14" stroke-opacity=".9"/>
<path d="M444,358 C 440,410 540,452 698,472" fill="none" stroke="#0A5A3A" stroke-width="5.5" stroke-linecap="round" stroke-dasharray="0.1 14"/>
<text class="tm-lbl" x="168" y="114" text-anchor="start" font-weight="600"><tspan x="168" dy="0">Санаторий</tspan><tspan x="168" dy="27">«Касимовские Зори»</tspan></text>
<text class="tm-lbl" x="482" y="196" text-anchor="end"><tspan x="482" dy="0">Кривец</tspan><tspan x="482" dy="27">на изломе Оки</tspan></text>
<text class="tm-lbl" x="200" y="244" text-anchor="end"><tspan x="200" dy="0">Синь-камень</tspan></text>
<text class="tm-lbl" x="476" y="336" text-anchor="start"><tspan x="476" dy="0">Усадьба</tspan><tspan x="476" dy="27">Олениных</tspan></text>
<text class="tm-lbl" x="278" y="338" text-anchor="end"><tspan x="278" dy="0">Готический</tspan><tspan x="278" dy="27">домик</tspan></text>
<text class="tm-lbl" x="730" y="340" text-anchor="middle"><tspan x="730" dy="0">Красная гора</tspan></text>
<text class="tm-lbl" x="200" y="440" text-anchor="end"><tspan x="200" dy="0">Памятник</tspan></text>
<text class="tm-lbl" x="42" y="576" text-anchor="start"><tspan x="42" dy="0">Пруд Олениных</tspan><tspan x="42" dy="27">и липовая аллея</tspan></text>
<text class="tm-lbl" x="722" y="544" text-anchor="middle"><tspan x="722" dy="0">Пруд</tspan></text>
<g class="tm-pin"><circle cx="130" cy="118" r="26" fill="#FFC21A" stroke="#fff" stroke-width="5"/><text x="130" y="128" text-anchor="middle" class="tm-num">1</text></g>
<g class="tm-pin"><circle cx="520" cy="200" r="26" fill="#FFC21A" stroke="#fff" stroke-width="5"/><text x="520" y="210" text-anchor="middle" class="tm-num">2</text></g>
<g class="tm-pin"><circle cx="236" cy="236" r="26" fill="#FFC21A" stroke="#fff" stroke-width="5"/><text x="236" y="246" text-anchor="middle" class="tm-num">3</text></g>
<g class="tm-pin"><circle cx="440" cy="332" r="26" fill="#FFC21A" stroke="#fff" stroke-width="5"/><text x="440" y="342" text-anchor="middle" class="tm-num">4</text></g>
<g class="tm-pin"><circle cx="312" cy="352" r="26" fill="#FFC21A" stroke="#fff" stroke-width="5"/><text x="312" y="362" text-anchor="middle" class="tm-num">5</text></g>
<g class="tm-pin"><circle cx="730" cy="278" r="26" fill="#FFC21A" stroke="#fff" stroke-width="5"/><text x="730" y="288" text-anchor="middle" class="tm-num">6</text></g>
<g class="tm-pin"><circle cx="232" cy="432" r="20" fill="#D3EFDF" stroke="#0A7246" stroke-width="3.5"/><text x="232" y="440" text-anchor="middle" class="tm-let">А</text></g>
<g class="tm-pin"><circle cx="112" cy="520" r="20" fill="#D3EFDF" stroke="#0A7246" stroke-width="3.5"/><text x="112" y="528" text-anchor="middle" class="tm-let">Б</text></g>
<g class="tm-pin"><circle cx="722" cy="474" r="20" fill="#D3EFDF" stroke="#0A7246" stroke-width="3.5"/><text x="722" y="482" text-anchor="middle" class="tm-let">В</text></g>
</svg>
	<?php
	return ob_get_clean();
}
