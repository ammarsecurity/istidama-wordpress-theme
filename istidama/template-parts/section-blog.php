<?php
/**
 * قسم المقالات في الصفحة الرئيسية.
 *
 * @package Istidama
 */

$count    = absint( istidama_get_option( 'blog_count' ) );
$count    = $count ? $count : 3;
$category = absint( istidama_get_option( 'blog_category' ) );

$args = array(
	'post_type'           => 'post',
	'posts_per_page'      => $count,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
);
if ( $category ) {
	$args['cat'] = $category;
}

$blog = new WP_Query( $args );
?>
<section class="blog-section section" id="blog">
	<div class="container">
		<div class="section-head">
			<span class="section-eyebrow"><?php esc_html_e( 'المدونة', 'istidama' ); ?></span>
			<h2 class="section-title"><?php echo esc_html( istidama_get_option( 'blog_title' ) ); ?></h2>
			<p class="section-lead"><?php echo esc_html( istidama_get_option( 'blog_subtitle' ) ); ?></p>
		</div>

		<?php if ( $blog->have_posts() ) : ?>
			<div class="blog-grid">
				<?php
				while ( $blog->have_posts() ) :
					$blog->the_post();
					?>
					<article class="blog-card">
						<a class="blog-thumb" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'istidama-card' ); ?>
							<?php else : ?>
								<div class="blog-noimg"><?php echo istidama_icon( 'leaf', 42 ); ?></div>
							<?php endif; ?>
							<?php
							$cats = get_the_category();
							if ( ! empty( $cats ) ) :
								?>
								<span class="blog-cat"><?php echo esc_html( $cats[0]->name ); ?></span>
							<?php endif; ?>
						</a>
						<div class="blog-body">
							<div class="blog-meta">
								<span><?php echo istidama_icon( 'calendar', 15 ); ?> <?php echo esc_html( get_the_date() ); ?></span>
								<span><?php echo istidama_icon( 'user', 15 ); ?> <?php echo esc_html( get_the_author() ); ?></span>
							</div>
							<h3 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="blog-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
							<a class="blog-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المزيد', 'istidama' ); ?> <?php echo istidama_icon( 'arrow', 16 ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>

			<div class="blog-more">
				<?php echo istidama_button( istidama_get_option( 'blog_btn_text' ), istidama_blog_url(), 'primary' ); ?>
			</div>
		<?php else : ?>
			<p class="no-projects"><?php esc_html_e( 'لا توجد مقالات بعد. أضِف مقالاتك من لوحة التحكم > المقالات.', 'istidama' ); ?></p>
		<?php endif; ?>
	</div>
</section>
