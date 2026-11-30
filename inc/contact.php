<?php
/**
 * Contact details in one place (PLAN.md 1.3).
 *
 * - Hotline, email, chat and social links: Customizer section "Thông tin liên hệ" (tcc_contact()).
 * - Campuses: terms of taxonomy co_so with SCF fields (acf-json group "Cơ sở"), read with tcc_campuses().
 *   Admin: Lịch khai giảng › Cơ sở. Slugs cs1 / cs2 / online stay fixed (schedule filter, "online" layout).
 * Used by footer.php (campuses, socials, floating buttons), template-parts/register.php and the Liên hệ page.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site-wide contact value: hotline | email | zalo_url | messenger_url | facebook_url | tiktok_url.
 * Empty string means "hide it everywhere".
 *
 * @param string $key Field key.
 */
function tcc_contact( $key ) {
	return (string) tcc_mod( 'contact', $key );
}

/**
 * "tel:" link for a phone number as typed ("0900 000 001" -> "tel:0900000001").
 *
 * @param string $phone Phone number.
 */
function tcc_tel( $phone ) {
	return 'tel:' . preg_replace( '~[^0-9+]~', '', (string) $phone );
}

/**
 * Field of a term: SCF when active, term meta otherwise.
 *
 * @param WP_Term $term Term.
 * @param string  $name Field name.
 */
function tcc_term_field( $term, $name ) {
	$value = function_exists( 'get_field' ) ? get_field( $name, $term ) : get_term_meta( $term->term_id, $name, true );
	return ( null === $value || false === $value ) ? '' : $value;
}

/**
 * All campuses, ordered by slug (same order as the schedule filter).
 * An offline campus without its own phone shows the hotline; a campus without its own email shows the site email.
 *
 * @return array[] Each: slug, name, address, phone, email, hours, map, image (attachment ID), online (bool).
 */
function tcc_campuses() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'co_so',
			'hide_empty' => false,
			'orderby'    => 'slug',
		)
	);
	$list  = array();
	foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
		$online = 'online' === $term->slug;
		$phone  = (string) tcc_term_field( $term, 'campus_phone' );
		$email  = (string) tcc_term_field( $term, 'campus_email' );
		$title  = (string) tcc_term_field( $term, 'campus_title' );
		$list[] = array(
			'slug'    => $term->slug,
			'name'    => '' !== $title ? $title : $term->name,
			'address' => (string) tcc_term_field( $term, 'campus_address' ),
			'phone'   => ( '' === $phone && ! $online ) ? tcc_contact( 'hotline' ) : $phone,
			'email'   => '' !== $email ? $email : tcc_contact( 'email' ),
			'hours'   => (string) tcc_term_field( $term, 'campus_hours' ),
			'map'     => (string) tcc_term_field( $term, 'campus_map_url' ),
			'image'   => (int) tcc_term_field( $term, 'campus_image' ),
			'online'  => $online,
		);
	}
	return $list;
}

/**
 * Demo E values for the campus fields (by term slug). SCF field keys from acf-json/group_7c4a1e9b2d035.json.
 */
function tcc_campus_defaults() {
	return array(
		'cs1'    => array(
			'campus_address' => 'Địa chỉ cơ sở (cập nhật sau)',
			'campus_hours'   => 'T2 – CN · 8:00 – 21:30',
			'campus_map_url' => '#',
		),
		'cs2'    => array(
			'campus_address' => 'Địa chỉ cơ sở (cập nhật sau)',
			'campus_phone'   => '0900 000 002',
			'campus_hours'   => 'T2 – CN · 8:00 – 21:30',
			'campus_map_url' => '#',
		),
		'online' => array(
			'campus_title'   => 'Học online',
			'campus_address' => 'Lớp trực tuyến qua Zoom / Google Meet',
			'campus_hours'   => 'Khung giờ tối và cuối tuần',
		),
	);
}

/**
 * Fill the Demo E values into campuses that have no campus field yet (never overwrites).
 * Called by the demo importer and once on existing sites.
 *
 * @return int Number of campuses filled.
 */
function tcc_seed_campuses() {
	$keys = array(
		'campus_title'   => 'field_7c4a1e9b2d101',
		'campus_address' => 'field_7c4a1e9b2d102',
		'campus_phone'   => 'field_7c4a1e9b2d103',
		'campus_hours'   => 'field_7c4a1e9b2d105',
		'campus_map_url' => 'field_7c4a1e9b2d106',
	);
	$count = 0;
	foreach ( tcc_campus_defaults() as $slug => $values ) {
		$term = get_term_by( 'slug', $slug, 'co_so' );
		if ( ! $term ) {
			continue;
		}
		$has_any = false;
		foreach ( array_keys( $keys ) as $name ) {
			if ( '' !== (string) get_term_meta( $term->term_id, $name, true ) ) {
				$has_any = true;
			}
		}
		if ( $has_any ) {
			continue;
		}
		foreach ( $values as $name => $value ) {
			if ( function_exists( 'update_field' ) ) {
				update_field( $keys[ $name ], $value, $term );
			} else {
				update_term_meta( $term->term_id, $name, $value );
			}
		}
		++$count;
	}
	return $count;
}

// Existing sites: copy the Demo E campus values once, so the footer and Liên hệ page look the same as before.
add_action(
	'init',
	function () {
		if ( get_option( 'tcc_campuses_seeded' ) ) {
			return;
		}
		tcc_seed_campuses();
		update_option( 'tcc_campuses_seeded', 1, false );
	},
	20
);
