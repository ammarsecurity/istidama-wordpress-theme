<?php
/**
 * بطاقة مشروع في الأرشيف.
 *
 * @package Istidama
 */

$status   = get_post_meta( get_the_ID(), '_istidama_status', true );
$progress = get_post_meta( get_the_ID(), '_istidama_progress', true );
$location = get_post_meta( get_the_ID(), '_istidama_location', true );
$map      = array( 'ongoing' => 'جارٍ', 'completed' => 'منجز', 'planned' => 'مخطط له' );
?>
<article class="project-card">
	<div class="project-thumb">
		<?php if ( has_post_thumbnail() ) : ?>
			<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'istidama-card' ); ?></a>
		<?php else : ?>
			<div class="project-noimg"><?php echo istidama_icon( 'leaf', 48 ); ?></div>
		<?php endif; ?>
		<?php if ( $status && isset( $map[ $status ] ) ) : ?>
			<span class="project-status status-<?php echo esc_attr( $status ); ?>"><?php echo esc_html( $map[ $status ] ); ?></span>
		<?php endif; ?>
	</div>
	<div class="project-body">
		<?php if ( $location ) : ?>
			<span class="project-loc"><?php echo istidama_icon( 'pin', 16 ); ?> <?php echo esc_html( $location ); ?></span>
		<?php endif; ?>
		<h3 class="project-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="project-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
		<?php if ( $progress ) : ?>
			<div class="project-progress">
				<div class="progress-bar"><span style="width:<?php echo esc_attr( $progress ); ?>%;"></span></div>
				<span class="progress-val"><?php echo esc_html( $progress ); ?>%</span>
			</div>
		<?php endif; ?>
		<a class="project-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'تفاصيل المشروع', 'istidama' ); ?> <?php echo istidama_icon( 'arrow', 16 ); ?></a>
	</div>
</article>
