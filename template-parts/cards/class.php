<?php
/**
 * One class in the schedule (.e-class). Date is stored as Ymd (SCF date picker "Return format: Ymd").
 * Full class (0 seats): "Hết chỗ" in the meta and a disabled "Đăng ký" button (PLAN.md D6).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_date   = DateTime::createFromFormat( 'Ymd', (string) tcc_field( 'class_start_date' ) );
$tcc_campus = get_the_terms( get_the_ID(), 'co_so' ); // Uses the term cache primed by the query.
$tcc_campus = ( ! is_wp_error( $tcc_campus ) && $tcc_campus ) ? $tcc_campus[0] : null;
$tcc_mode   = tcc_field( 'class_mode', null, 'offline' );
$tcc_seats  = (int) tcc_field( 'class_seats', null, 0 );
?>
<article class="e-class" data-row data-campus="<?php echo esc_attr( $tcc_campus ? $tcc_campus->slug : '' ); ?>" data-mode="<?php echo esc_attr( $tcc_mode ); ?>"><div class="e-date"><b><?php echo esc_html( $tcc_date ? $tcc_date->format( 'd' ) : '--' ); ?></b><small><?php echo esc_html( $tcc_date ? 'TH ' . $tcc_date->format( 'm' ) : '' ); ?></small></div><div><h3><?php the_title(); ?></h3><div class="e-meta"><span><?php echo tcc_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( tcc_field( 'class_time' ) ); ?></span><span><?php echo tcc_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( ( $tcc_campus ? $tcc_campus->name : '' ) . ' · ' . ucfirst( $tcc_mode ) ); ?></span><?php if ( $tcc_seats > 0 ) : ?><span class="e-seat"><?php echo esc_html( sprintf( /* translators: %d: seats left. */ __( 'Còn %d chỗ', 'tcc' ), $tcc_seats ) ); ?></span><?php else : ?><span class="e-seat"><?php esc_html_e( 'Hết chỗ', 'tcc' ); ?></span><?php endif; ?></div></div><?php if ( $tcc_seats > 0 ) : ?><a class="btn btn-line btn-sm" href="#dang-ky"><?php esc_html_e( 'Đăng ký', 'tcc' ); ?></a><?php else : ?><span class="btn btn-line btn-sm is-full" aria-disabled="true"><?php esc_html_e( 'Đăng ký', 'tcc' ); ?></span><?php endif; ?></article>
