<?php
/**
 * بطاقة مقال في الأرشيف/المدونة.
 *
 * @package Istidama
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card-thumb" href="<?php the_permalink(); ?>">
			<?php the_post_thumbnail( 'istidama-card' ); ?>
		</a>
	<?php endif; ?>
	<div class="post-card-body">
		<?php istidama_post_meta(); ?>
		<h2 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<div class="post-card-excerpt"><?php the_excerpt(); ?></div>
		<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المزيد', 'istidama' ); ?> <?php echo istidama_icon( 'arrow', 16 ); ?></a>
	</div>
</article>
