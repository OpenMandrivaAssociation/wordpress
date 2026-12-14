<?php
/**
 * Plugin Name: Schwiizertüütsch and Rumantsch Grischun
 * Description: Adds the locally installed gsw_CH and rm_CH catalogs to the language picker. Machine-assisted translations, not human-reviewed. This is not de_CH and not roh.
 *
 * @package WordPress
 */

add_filter(
	'wp_available_translations',
	static function ( $translations ) {
		if ( ! is_array( $translations ) ) {
			return $translations;
		}

		$local = array(
			'gsw_CH' => array(
				'language'     => 'gsw_CH',
				'version'      => '',
				'updated'      => '',
				'english_name' => 'Swiss German',
				'native_name'  => 'Schwiizertüütsch',
				'package'      => '',
				'iso'          => array( 'gsw' ),
				'strings'      => array(
					'continue' => 'Wyter',
				),
			),
			'rm_CH'  => array(
				'language'     => 'rm_CH',
				'version'      => '',
				'updated'      => '',
				'english_name' => 'Romansh Grischun',
				'native_name'  => 'Rumantsch Grischun',
				'package'      => '',
				'iso'          => array( 'rm' ),
				'strings'      => array(
					'continue' => 'Vinavant',
				),
			),
		);

		foreach ( $local as $code => $language ) {
			if ( ! isset( $translations[ $code ] ) ) {
				$translations[ $code ] = $language;
			}
		}

		return $translations;
	}
);
