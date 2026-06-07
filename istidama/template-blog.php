<?php
/**
 * Template Name: صفحة المقالات
 *
 * قالب صفحة يعرض كل المقالات بشكل شبكي مع ترقيم الصفحات.
 * يعمل بغض النظر عن إعدادات «القراءة».
 *
 * @package Istidama
 */

get_header();

$paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : ( ( get_query_var( 'page' ) ) ? absint( get_query_var( 'page' ) ) : 1 );

$blog_query = new WP_Query( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 9,
	'paged'          => $paged,
) );
?>

<div class="page-hero">
	<div class="container">
		<h1 class="page-hero-title"><?php the_title(); ?></h1>
	</div>
</div>

<div class="container content-area">
	<main class="site-main">
		<?php if ( $blog_query->have_posts() ) : ?>
			<div class="posts-grid">
				<?php
				while ( $blog_query->have_posts() ) :
					$blog_query->the_post();
					get_template_part( 'template-parts/content' );
				endwhile;
				?>
			</div>

			<?php
			echo '<div class="pagination">';
			echo paginate_links( array(
				'total'     => $blog_query->max_num_pages,
				'current'   => $paged,
				'prev_text' => __( '« السابق', 'istidama' ),
				'next_text' => __( 'التالي »', 'istidama' ),
			) );
			echo '</div>';
			wp_reset_postdata();
			?>
		<?php else : ?>
			<p class="no-projects"><?php esc_html_e( 'لا توجد مقالات منشورة بعد.', 'istidama' ); ?></p>
		<?php endif; ?>
	</main>
</div>

<?php
get_footer();
