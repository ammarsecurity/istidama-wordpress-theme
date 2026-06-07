<?php
/**
 * Main template (blog / fallback).
 *
 * @package Istidama
 */

get_header();
?>

<div class="page-hero">
	<div class="container">
		<h1 class="page-hero-title"><?php single_post_title( '', true ); ?><?php if ( is_home() && ! is_front_page() ) { single_post_title(); } elseif ( ! is_singular() ) { echo esc_html__( 'المدونة', 'istidama' ); } ?></h1>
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
