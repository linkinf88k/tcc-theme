<?php
/**
 * Free-trial leads from the register form (template-parts/register.php).
 *
 * - Each submission is saved as a private "dang_ky" post (admin menu "Đăng ký học thử")
 *   and emailed to the Customizer address (fallback: admin email).
 * - assets/js/theme.js sends the form with fetch to admin-ajax.php (JSON answer);
 *   without JS the form posts to admin-post.php and is redirected back with ?tcc_lead=ok|error.
 * - Spam: honeypot field, signed timestamp (min. 3 s to fill), 5 submissions / 10 min per IP.
 *   No nonce on purpose: the form is public and cached pages would serve expired nonces.
 * - Hook "tcc_lead_saved" ( $post_id, $data ) for CRM / tracking later.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

const TCC_LEAD_MIN_SECONDS = 3;
const TCC_LEAD_RATE_LIMIT  = 5;
const TCC_LEAD_RATE_WINDOW = 600;

add_action(
	'init',
	function () {
		register_post_type(
			'dang_ky',
			array(
				'labels'          => array(
					'name'          => __( 'Đăng ký học thử', 'tcc' ),
					'singular_name' => __( 'Đăng ký học thử', 'tcc' ),
					'edit_item'     => __( 'Chi tiết đăng ký', 'tcc' ),
					'search_items'  => __( 'Tìm đăng ký', 'tcc' ),
					'not_found'     => __( 'Chưa có đăng ký nào.', 'tcc' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_icon'       => 'dashicons-groups',
				'menu_position'   => 25,
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ), // Leads come only from the form.
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Lead fields: meta key => [ admin label, POST name ].
 */
function tcc_lead_fields() {
	return array(
		'lead_phone'  => array( __( 'Số điện thoại', 'tcc' ), 'phone' ),
		'lead_goal'   => array( __( 'Mục tiêu', 'tcc' ), 'goal' ),
		'lead_level'  => array( __( 'Trình độ', 'tcc' ), 'level' ),
		'lead_campus' => array( __( 'Cơ sở', 'tcc' ), 'campus' ),
		'lead_doc'    => array( __( 'Tài liệu muốn nhận', 'tcc' ), 'tcc_doc' ),
		'lead_source' => array( __( 'Trang gửi', 'tcc' ), 'tcc_source' ),
	);
}

/**
 * Hidden "started at" value: timestamp + signature, so bots cannot fake an older start.
 */
function tcc_lead_stamp() {
	$t = time();
	return $t . '.' . substr( wp_hash( 'tcc_lead|' . $t ), 0, 16 );
}

/**
 * Normalise a Vietnamese phone number, or return '' when invalid.
 * Accepts 0xxxxxxxxx(x), +84xxxxxxxxx(x), 84xxxxxxxxx(x) with spaces, dots or dashes.
 *
 * @param string $raw Raw input.
 */
function tcc_lead_phone( $raw ) {
	$phone = preg_replace( '~[\s.\-()]~', '', (string) $raw );
	if ( ! preg_match( '~^(?:\+?84|0)(\d{9,10})$~', $phone, $m ) ) {
		return '';
	}
	return '0' . $m[1];
}

/**
 * Validate and save one submission.
 *
 * @param array $in Raw POST data (unslashed).
 * @return array [ 'ok' => bool, 'code' => string ].
 */
function tcc_lead_process( $in ) {
	// Honeypot: humans never see this field. Pretend success so bots do not retry.
	if ( ! empty( $in['website'] ) ) {
		return array( 'ok' => true, 'code' => 'spam' );
	}

	// Signed start time: missing / forged / too fast = bot.
	list( $t, $sig ) = array_pad( explode( '.', (string) ( $in['tcc_t'] ?? '' ), 2 ), 2, '' );
	if ( ! ctype_digit( $t ) || ! hash_equals( substr( wp_hash( 'tcc_lead|' . $t ), 0, 16 ), $sig ) || time() - (int) $t < TCC_LEAD_MIN_SECONDS ) {
		return array( 'ok' => false, 'code' => 'blocked' );
	}

	// Rate limit per IP (the IP itself is not stored).
	$key  = 'tcc_lead_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$hits = (int) get_transient( $key );
	if ( $hits >= TCC_LEAD_RATE_LIMIT ) {
		return array( 'ok' => false, 'code' => 'rate' );
	}

	$name  = mb_substr( sanitize_text_field( $in['name'] ?? '' ), 0, 100 );
	$phone = tcc_lead_phone( $in['phone'] ?? '' );
	if ( '' === $name || '' === $phone ) {
		return array( 'ok' => false, 'code' => 'invalid' );
	}

	// Select values must be one of the options set in the Customizer.
	$data = array( 'name' => $name, 'lead_phone' => $phone );
	foreach ( array( 'lead_goal' => 'goal', 'lead_level' => 'level', 'lead_campus' => 'campus' ) as $meta => $post_key ) {
		$allowed       = array_filter( array_map( 'trim', explode( "\n", (string) tcc_mod( 'register', "{$post_key}_options" ) ) ), 'strlen' );
		$value         = sanitize_text_field( $in[ $post_key ] ?? '' );
		$data[ $meta ] = in_array( $value, $allowed, true ) ? $value : '';
	}
	$data['lead_doc']    = mb_substr( sanitize_text_field( $in['tcc_doc'] ?? '' ), 0, 200 );
	$source              = esc_url_raw( $in['tcc_source'] ?? '' );
	$data['lead_source'] = ( $source && wp_parse_url( $source, PHP_URL_HOST ) === wp_parse_url( home_url(), PHP_URL_HOST ) ) ? $source : '';

	$id = wp_insert_post(
		array(
			'post_type'   => 'dang_ky',
			'post_status' => 'private',
			'post_title'  => $name . ' – ' . $phone,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return array( 'ok' => false, 'code' => 'save' );
	}
	foreach ( tcc_lead_fields() as $meta => $field ) {
		update_post_meta( $id, $meta, $data[ $meta ] );
	}
	set_transient( $key, $hits + 1, TCC_LEAD_RATE_WINDOW );

	tcc_lead_notify( $id, $data );
	do_action( 'tcc_lead_saved', $id, $data );

	return array( 'ok' => true, 'code' => 'ok' );
}

/**
 * Email the team. A failed email does not fail the submission (the lead is saved).
 *
 * @param int   $id   Lead post ID.
 * @param array $data Saved data.
 */
function tcc_lead_notify( $id, $data ) {
	$to = tcc_mod( 'register', 'notify_email' );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );

	$lines = array( __( 'Họ và tên', 'tcc' ) . ': ' . $data['name'] );
	foreach ( tcc_lead_fields() as $meta => $field ) {
		if ( '' !== $data[ $meta ] ) {
			$lines[] = $field[0] . ': ' . $data[ $meta ];
		}
	}
	$lines[] = '';
	$lines[] = __( 'Xem trong quản trị:', 'tcc' ) . ' ' . admin_url( 'post.php?post=' . $id . '&action=edit' );

	wp_mail(
		$to,
		/* translators: 1: name, 2: phone. */
		sprintf( __( '[TCC] Đăng ký học thử: %1$s – %2$s', 'tcc' ), $data['name'], $data['lead_phone'] ),
		implode( "\n", $lines )
	);
}

/**
 * Form endpoint: JSON for fetch (admin-ajax.php), redirect for no-JS posts (admin-post.php).
 */
function tcc_lead_endpoint() {
	$result = tcc_lead_process( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification -- public form, see file header.

	if ( wp_doing_ajax() ) {
		if ( $result['ok'] ) {
			wp_send_json_success();
		}
		wp_send_json_error( array( 'code' => $result['code'] ), 'rate' === $result['code'] ? 429 : 400 );
	}

	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'tcc_lead', $result['ok'] ? 'ok' : 'error', remove_query_arg( 'tcc_lead', strtok( $back, '#' ) ) ) . '#dang-ky' );
	exit;
}
foreach ( array( 'wp_ajax_tcc_lead', 'wp_ajax_nopriv_tcc_lead', 'admin_post_tcc_lead', 'admin_post_nopriv_tcc_lead' ) as $tcc_hook ) {
	add_action( $tcc_hook, 'tcc_lead_endpoint' );
}

/*
 * Admin list: columns, read-only details box.
 */
add_filter(
	'manage_dang_ky_posts_columns',
	function ( $cols ) {
		$new = array(
			'cb'    => $cols['cb'],
			'title' => __( 'Họ tên – SĐT', 'tcc' ),
		);
		foreach ( array( 'lead_goal', 'lead_level', 'lead_campus', 'lead_doc', 'lead_source' ) as $meta ) {
			$new[ $meta ] = tcc_lead_fields()[ $meta ][0];
		}
		$new['date'] = __( 'Thời gian', 'tcc' );
		return $new;
	}
);
add_action(
	'manage_dang_ky_posts_custom_column',
	function ( $col, $id ) {
		$value = get_post_meta( $id, $col, true );
		if ( 'lead_source' === $col && $value ) {
			printf( '<a href="%s" target="_blank" rel="noopener">%s</a>', esc_url( $value ), esc_html( wp_parse_url( $value, PHP_URL_PATH ) ) );
			return;
		}
		echo esc_html( $value );
	},
	10,
	2
);
add_action(
	'add_meta_boxes_dang_ky',
	function () {
		add_meta_box(
			'tcc_lead',
			__( 'Thông tin đăng ký', 'tcc' ),
			function ( $post ) {
				echo '<table class="form-table" role="presentation">';
				foreach ( tcc_lead_fields() as $meta => $field ) {
					$value = get_post_meta( $post->ID, $meta, true );
					if ( 'lead_phone' === $meta ) {
						$value = sprintf( '<a href="tel:%1$s">%1$s</a>', esc_attr( $value ) );
					} elseif ( 'lead_source' === $meta && $value ) {
						$value = sprintf( '<a href="%1$s" target="_blank" rel="noopener">%2$s</a>', esc_url( $value ), esc_html( $value ) );
					} else {
						$value = esc_html( $value );
					}
					printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $field[0] ), $value ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
				}
				echo '</table>';
			},
			'dang_ky',
			'normal',
			'high'
		);
	}
);
