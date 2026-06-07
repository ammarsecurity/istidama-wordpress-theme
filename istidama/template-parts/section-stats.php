<?php
/**
 * قسم الإحصائيات (عدّادات متحركة).
 *
 * @package Istidama
 */

$stats = array(
	array( istidama_get_option( 'stat1_number' ), istidama_get_option( 'stat1_label' ), 'target' ),
	array( istidama_get_option( 'stat2_number' ), istidama_get_option( 'stat2_label' ), 'heart' ),
	array( istidama_get_option( 'stat3_number' ), istidama_get_option( 'stat3_label' ), 'globe' ),
	array( istidama_get_option( 'stat4_number' ), istidama_get_option( 'stat4_label' ), 'sun' ),
);
?>
<section class="stats-section" id="stats">
	<div class="container stats-grid">
		<?php foreach ( $stats as $stat ) : ?>
			<div class="stat-card">
				<span class="stat-icon"><?php echo istidama_icon( $stat[2], 32 ); ?></span>
				<span class="stat-number" data-count="<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $stat[0] ) ); ?>"><?php echo esc_html( $stat[0] ); ?></span>
				<span class="stat-label"><?php echo esc_html( $stat[1] ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
</section>
