<?php
/**
 * Page template.
 *
 * @package Istidama
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="page-hero">
		<div class="container">
			<h1 class="page-hero-title"><?php the_title(); ?></h1>
		</div>
	</div>

	<div class="container content-area">
		<main class="site-main">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="single-thumb"><?php the_post_thumbnail( 'istidama-wide' ); ?></div>
				<?php endif; ?>
				<div class="single-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</main>
	</div>
	<?php
endwhile;

get_footer();
