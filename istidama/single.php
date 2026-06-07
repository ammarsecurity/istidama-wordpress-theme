<?php
/**
 * Single post / project / team template.
 *
 * @package Istidama
 */

get_header();

while ( have_posts() ) :
	the_post();
	$is_project = ( 'istidama_project' === get_post_type() );

	/* ============================================================
	 * المشاريع: تبقى بتصميمها الخاص.
	 * ============================================================ */
	if ( $is_project ) :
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
					<?php
					$location = get_post_meta( get_the_ID(), '_istidama_location', true );
					$year     = get_post_meta( get_the_ID(), '_istidama_year', true );
					$status   = get_post_meta( get_the_ID(), '_istidama_status', true );
					$progress = get_post_meta( get_the_ID(), '_istidama_progress', true );
					$map      = array( 'ongoing' => 'جارٍ', 'completed' => 'منجز', 'planned' => 'مخطط له' );
					?>
					<div class="project-meta-grid">
						<?php if ( $location ) : ?><div class="pm-item"><?php echo istidama_icon( 'pin', 22 ); ?><span><?php esc_html_e( 'الموقع', 'istidama' ); ?></span><strong><?php echo esc_html( $location ); ?></strong></div><?php endif; ?>
						<?php if ( $year ) : ?><div class="pm-item"><?php echo istidama_icon( 'sun', 22 ); ?><span><?php esc_html_e( 'السنة', 'istidama' ); ?></span><strong><?php echo esc_html( $year ); ?></strong></div><?php endif; ?>
						<?php if ( $status && isset( $map[ $status ] ) ) : ?><div class="pm-item"><?php echo istidama_icon( 'target', 22 ); ?><span><?php esc_html_e( 'الحالة', 'istidama' ); ?></span><strong><?php echo esc_html( $map[ $status ] ); ?></strong></div><?php endif; ?>
						<?php if ( $progress ) : ?><div class="pm-item"><?php echo istidama_icon( 'recycle', 22 ); ?><span><?php esc_html_e( 'الإنجاز', 'istidama' ); ?></span><strong><?php echo esc_html( $progress ); ?>%</strong></div><?php endif; ?>
					</div>
					<div class="single-content"><?php the_content(); ?></div>
				</article>
			</main>
		</div>
		<?php
		continue;
	endif;

	/* ============================================================
	 * المقالات: تصميم احترافي جديد.
	 * ============================================================ */
	$categories = get_the_category();
	$reading    = istidama_reading_time();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>

		<!-- مقدمة المقالة -->
		<header class="post-hero">
			<div class="container post-hero-inner">
				<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'مسار التنقل', 'istidama' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'istidama' ); ?></a>
					<span>/</span>
					<a href="<?php echo esc_url( istidama_blog_url() ); ?>"><?php esc_html_e( 'المقالات', 'istidama' ); ?></a>
					<?php if ( ! empty( $categories ) ) : ?>
						<span>/</span>
						<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
					<?php endif; ?>
				</nav>

				<?php if ( ! empty( $categories ) ) : ?>
					<div class="post-hero-cats">
						<?php foreach ( $categories as $cat ) : ?>
							<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="post-cat-badge"><?php echo esc_html( $cat->name ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<h1 class="post-hero-title"><?php the_title(); ?></h1>

				<div class="post-hero-meta">
					<span class="pm-author">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 44 ); ?>
						<span class="pm-author-name"><?php the_author(); ?></span>
					</span>
					<span class="pm-dot"></span>
					<span><?php echo istidama_icon( 'calendar', 16 ); ?> <?php echo esc_html( get_the_date() ); ?></span>
					<span class="pm-dot"></span>
					<span><?php echo istidama_icon( 'recycle', 16 ); ?> <?php printf( esc_html__( '%d دقيقة قراءة', 'istidama' ), $reading ); ?></span>
					<?php if ( comments_open() || get_comments_number() ) : ?>
						<span class="pm-dot"></span>
						<span><?php echo istidama_icon( 'user', 16 ); ?> <?php echo esc_html( get_comments_number() ); ?> <?php esc_html_e( 'تعليق', 'istidama' ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container">
				<figure class="post-featured"><?php the_post_thumbnail( 'istidama-wide' ); ?></figure>
			</div>
		<?php endif; ?>

		<!-- جسم المقالة -->
		<div class="container post-body-wrap">
			<div class="post-body">
				<div class="single-content">
					<?php
					the_content();
					wp_link_pages( array(
						'before' => '<div class="page-links">' . __( 'صفحات:', 'istidama' ),
						'after'  => '</div>',
					) );
					?>
				</div>

				<?php the_tags( '<div class="post-tags">', '', '</div>' ); ?>

				<!-- أزرار المشاركة -->
				<div class="post-share">
					<span class="share-label"><?php esc_html_e( 'شارك المقالة:', 'istidama' ); ?></span>
					<?php
					$url   = rawurlencode( get_permalink() );
					$title = rawurlencode( get_the_title() );
					?>
					<a class="share-btn share-fb" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; ?>" aria-label="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M13 3h4a1 1 0 011 1v3h-3v2h3l-.5 3H15v8h-3v-8H9v-3h3V6.5A3.5 3.5 0 0115.5 3H13z"/></svg></a>
					<a class="share-btn share-tw" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url=<?php echo $url; ?>&text=<?php echo $title; ?>" aria-label="Twitter"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22 5.8a8.5 8.5 0 01-2.4.7 4.2 4.2 0 001.8-2.3c-.8.5-1.7.8-2.6 1a4.1 4.1 0 00-7 3.7A11.6 11.6 0 013.4 4.6a4.1 4.1 0 001.3 5.5c-.7 0-1.3-.2-1.9-.5v.1c0 2 1.4 3.6 3.3 4a4 4 0 01-1.9.1 4.1 4.1 0 003.8 2.9A8.3 8.3 0 012 18.6a11.6 11.6 0 006.3 1.8c7.5 0 11.6-6.2 11.6-11.6v-.5c.8-.6 1.5-1.3 2.1-2.1z"/></svg></a>
					<a class="share-btn share-wa" target="_blank" rel="noopener" href="https://wa.me/?text=<?php echo $title; ?>%20<?php echo $url; ?>" aria-label="WhatsApp"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163a11.867 11.867 0 01-1.587-5.946C.16 5.335 5.495 0 12.05 0a11.817 11.817 0 018.413 3.488 11.824 11.824 0 013.48 8.414c-.003 6.557-5.338 11.892-11.893 11.892a11.9 11.9 0 01-5.688-1.448L.057 24zM6.6 20.193c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884a9.86 9.86 0 001.51 5.26l-.999 3.648 3.728-.979z"/></svg></a>
					<a class="share-btn share-ln" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $url; ?>" aria-label="LinkedIn"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6.94 5a2 2 0 11-4 0 2 2 0 014 0zM3.2 8.6h3.5V21H3.2V8.6zm5.7 0h3.4v1.7h.05a3.7 3.7 0 013.3-1.8c3.6 0 4.25 2.4 4.25 5.4V21h-3.5v-5.5c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9V21H8.9V8.6z"/></svg></a>
				</div>

				<!-- صندوق الكاتب -->
				<div class="author-box">
					<div class="author-avatar"><?php echo get_avatar( get_the_author_meta( 'ID' ), 80 ); ?></div>
					<div class="author-info">
						<span class="author-eyebrow"><?php esc_html_e( 'كتبه', 'istidama' ); ?></span>
						<h3 class="author-name"><?php the_author(); ?></h3>
						<?php if ( get_the_author_meta( 'description' ) ) : ?>
							<p class="author-bio"><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<!-- التنقل بين المقالات -->
				<nav class="post-nav">
					<?php
					$prev = get_previous_post();
					$next = get_next_post();
					?>
					<?php if ( $prev ) : ?>
						<a class="post-nav-link prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>">
							<span class="pn-dir"><?php echo istidama_icon( 'arrow', 16 ); ?> <?php esc_html_e( 'السابق', 'istidama' ); ?></span>
							<span class="pn-title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
						</a>
					<?php endif; ?>
					<?php if ( $next ) : ?>
						<a class="post-nav-link next" href="<?php echo esc_url( get_permalink( $next ) ); ?>">
							<span class="pn-dir"><?php esc_html_e( 'التالي', 'istidama' ); ?> <?php echo istidama_icon( 'arrow', 16 ); ?></span>
							<span class="pn-title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
						</a>
					<?php endif; ?>
				</nav>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>

			<?php get_sidebar(); ?>
		</div>

		<!-- مقالات ذات صلة -->
		<?php istidama_related_posts(); ?>

	</article>
	<?php
endwhile;

get_footer();
