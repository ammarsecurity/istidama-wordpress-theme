<?php
/**
 * Search results template.
 *
 * @package Istidama
 */

get_header();
?>

<div class="page-hero">
	<div class="container">
		<h1 class="page-hero-title">
			<?php printf( esc_html__( 'نتائج البحث عن: %s', 'istidama' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?>
		</h1>
	</div>
</div>

<div class="container content-area with-sidebar">
	<main class="site-main">
		<?php if ( have_posts() ) : ?>
			<div class="posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', get_post_type() );
				endwhile;
				?>
			</div>
			<?php istidama_posts_navigation(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
