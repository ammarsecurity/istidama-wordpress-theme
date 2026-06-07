<?php
/**
 * Archive template (categories, projects archive, etc).
 *
 * @package Istidama
 */

get_header();
$is_project = is_post_type_archive( 'istidama_project' );
?>

<div class="page-hero">
	<div class="container">
		<h1 class="page-hero-title"><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<div class="archive-desc">', '</div>' ); ?>
	</div>
</div>

<div class="container content-area <?php echo $is_project ? '' : 'with-sidebar'; ?>">
	<main class="site-main">
		<?php if ( have_posts() ) : ?>
			<div class="<?php echo $is_project ? 'projects-grid' : 'posts-grid'; ?>">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( $is_project ) {
						get_template_part( 'template-parts/content', 'project' );
					} else {
						get_template_part( 'template-parts/content', get_post_type() );
					}
				endwhile;
				?>
			</div>
			<?php istidama_posts_navigation(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</main>

	<?php if ( ! $is_project ) { get_sidebar(); } ?>
</div>

<?php
get_footer();
