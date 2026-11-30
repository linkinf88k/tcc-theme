<?php
/**
 * Admin list for classes (Lịch khai giảng, PLAN.md 4.1): start date / time / seats / mode columns,
 * sorted by start date (soonest first), and two views "Sắp khai giảng" / "Đã khai giảng".
 * Past classes stay published: the site already hides them (start date >= today in every query),
 * so nothing has to be unpublished by hand or by cron, and the history stays in admin.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'manage_lop_hoc_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $key => $label ) {
			if ( 'date' === $key ) {
				continue; // Publish date means nothing for a class; the start date replaces it.
			}
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['tcc_start'] = __( 'Khai giảng', 'tcc' );
				$new['tcc_time']  = __( 'Lịch học', 'tcc' );
				$new['tcc_seats'] = __( 'Số chỗ còn', 'tcc' );
				$new['tcc_mode']  = __( 'Hình thức', 'tcc' );
			}
		}
		return $new;
	}
);

add_action(
	'manage_lop_hoc_posts_custom_column',
	function ( $col, $post_id ) {
		switch ( $col ) {
			case 'tcc_start':
				$date = DateTime::createFromFormat( 'Ymd', (string) get_post_meta( $post_id, 'class_start_date', true ) );
				if ( ! $date ) {
					echo '<span style="color:#b32d2e">' . esc_html__( 'Chưa có ngày', 'tcc' ) . '</span>';
					break;
				}
				echo esc_html( $date->format( 'd/m/Y' ) );
				if ( $date->format( 'Ymd' ) < wp_date( 'Ymd' ) ) {
					echo '<br><small style="color:#787c82">' . esc_html__( 'Đã khai giảng (ẩn trên web)', 'tcc' ) . '</small>';
				}
				break;
			case 'tcc_time':
				echo esc_html( get_post_meta( $post_id, 'class_time', true ) );
				break;
			case 'tcc_seats':
				$seats = (int) get_post_meta( $post_id, 'class_seats', true );
				echo $seats > 0 ? esc_html( $seats ) : '<b style="color:#b32d2e">' . esc_html__( 'Hết chỗ', 'tcc' ) . '</b>';
				break;
			case 'tcc_mode':
				echo esc_html( ucfirst( (string) get_post_meta( $post_id, 'class_mode', true ) ) );
				break;
		}
	},
	10,
	2
);

add_filter(
	'manage_edit-lop_hoc_sortable_columns',
	function ( $cols ) {
		$cols['tcc_start'] = 'tcc_start';
		$cols['tcc_seats'] = 'tcc_seats';
		return $cols;
	}
);

// Views above the list: "Sắp khai giảng (n)" / "Đã khai giảng (n)".
add_filter(
	'views_edit-lop_hoc',
	function ( $views ) {
		global $wpdb;
		$today   = wp_date( 'Ymd' );
		$current = isset( $_GET['tcc_when'] ) ? sanitize_key( $_GET['tcc_when'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$rows = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT SUM(m.meta_value >= %s) AS upcoming, SUM(m.meta_value < %s) AS past
				FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = 'class_start_date' AND m.meta_value <> ''
				WHERE p.post_type = 'lop_hoc' AND p.post_status NOT IN ('trash', 'auto-draft')",
				$today,
				$today
			)
		);
		foreach ( array(
			'upcoming' => __( 'Sắp khai giảng', 'tcc' ),
			'past'     => __( 'Đã khai giảng', 'tcc' ),
		) as $key => $label ) {
			$views[ 'tcc_' . $key ] = sprintf(
				'<a href="%s"%s>%s <span class="count">(%d)</span></a>',
				esc_url( admin_url( 'edit.php?post_type=lop_hoc&tcc_when=' . $key ) ),
				$current === $key ? ' class="current" aria-current="page"' : '',
				esc_html( $label ),
				(int) ( $rows ? $rows->$key : 0 )
			);
		}
		return $views;
	}
);

add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || 'lop_hoc' !== $query->get( 'post_type' ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification, WordPress.DB.SlowDBQuery
		$when    = isset( $_GET['tcc_when'] ) ? sanitize_key( $_GET['tcc_when'] ) : '';
		$orderby = $query->get( 'orderby' );
		if ( in_array( $when, array( 'upcoming', 'past' ), true ) ) {
			$query->set(
				'meta_query',
				array(
					array(
						'key'     => 'class_start_date',
						'value'   => wp_date( 'Ymd' ),
						'compare' => 'upcoming' === $when ? '>=' : '<',
					),
				)
			);
		}
		if ( 'tcc_seats' === $orderby ) {
			$query->set( 'meta_key', 'class_seats' );
			$query->set( 'orderby', 'meta_value_num' );
		} elseif ( 'tcc_start' === $orderby || ! $orderby ) {
			// Default: soonest start first (newest first in the "Đã khai giảng" view).
			$query->set( 'meta_key', 'class_start_date' );
			$query->set( 'orderby', 'meta_value' );
			if ( ! $query->get( 'order' ) || ! isset( $_GET['order'] ) ) {
				$query->set( 'order', 'past' === $when ? 'DESC' : 'ASC' );
			}
		}
		// phpcs:enable
	}
);
