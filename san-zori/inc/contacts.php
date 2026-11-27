<?php
/**
 * Контакты и карта: ссылка на Яндекс Карты и встроенная карта организации.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Адрес для поиска на карте и в навигаторе (без индекса). */
function sz_map_query() {
	return 'Рязанская область, Касимовский муниципальный округ, село Телебукино, 7Е';
}

/** Ссылка «открыть в Яндекс Картах» — откроется поиск по адресу, в приложении предложит маршрут. */
function sz_map_link() {
	return 'https://yandex.ru/maps/?text=' . rawurlencode( sz_map_query() );
}

/** Встроенная карта организации. Номер организации (oid) задаётся в «Настроить → Контакты»; пусто — карты нет. */
function sz_map_embed( $height = 420 ) {
	$oid = preg_replace( '/\D/', '', sz_mod( 'sz_map_oid', '29901253222' ) );
	if ( '' === $oid ) {
		return '';
	}
	$src = 'https://yandex.ru/map-widget/v1/?ol=biz&oid=' . $oid;
	return '<div class="map-wrap"><iframe src="' . esc_url( $src ) . '" title="Санаторий «Касимовские Зори» на карте" width="100%" height="' . (int) $height . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="border:0;display:block"></iframe></div>';
}
