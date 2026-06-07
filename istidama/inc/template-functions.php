<?php
/**
 * دوال مساعدة للقوالب.
 *
 * @package Istidama
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * قائمة أهداف التنمية المستدامة الـ17 (رقم، اسم، لون).
 */
function istidama_sdg_goals() {
	return array(
		array( 1, 'القضاء على الفقر', '#e5243b' ),
		array( 2, 'القضاء التام على الجوع', '#dda63a' ),
		array( 3, 'الصحة الجيدة والرفاه', '#4c9f38' ),
		array( 4, 'التعليم الجيد', '#c5192d' ),
		array( 5, 'المساواة بين الجنسين', '#ff3a21' ),
		array( 6, 'المياه النظيفة', '#26bde2' ),
		array( 7, 'طاقة نظيفة ومتجددة', '#fcc30b' ),
		array( 8, 'العمل اللائق ونمو الاقتصاد', '#a21942' ),
		array( 9, 'الصناعة والابتكار', '#fd6925' ),
		array( 10, 'الحد من أوجه عدم المساواة', '#dd1367' ),
		array( 11, 'مدن ومجتمعات مستدامة', '#fd9d24' ),
		array( 12, 'الاستهلاك المسؤول', '#bf8b2e' ),
		array( 13, 'العمل المناخي', '#3f7e44' ),
		array( 14, 'الحياة تحت الماء', '#0a97d9' ),
		array( 15, 'الحياة في البر', '#56c02b' ),
		array( 16, 'السلام والعدل', '#00689d' ),
		array( 17, 'عقد الشراكات', '#19486a' ),
	);
}

/**
 * حساب وقت القراءة التقريبي للمقالة (بالدقائق).
 */
function istidama_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = max( 1, str_word_count( wp_strip_all_tags( $content ) ) );
	// العربية أكثف، نعتمد ~180 كلمة/دقيقة.
	$minutes = (int) ceil( $words / 180 );
	return max( 1, $minutes );
}

/**
 * عرض قسم المقالات ذات الصلة (نفس التصنيف).
 */
function istidama_related_posts() {
	$cats = wp_get_post_categories( get_the_ID() );
	if ( empty( $cats ) ) {
		return;
	}

	$related = new WP_Query( array(
		'category__in'        => $cats,
		'post__not_in'        => array( get_the_ID() ),
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );

	if ( ! $related->have_posts() ) {
		wp_reset_postdata();
		return;
	}
	?>
	<section class="related-posts">
		<div class="container">
			<h2 class="related-title"><?php esc_html_e( 'مقالات ذات صلة', 'istidama' ); ?></h2>
			<div class="blog-grid">
				<?php
				while ( $related->have_posts() ) :
					$related->the_post();
					?>
					<article class="blog-card">
						<a class="blog-thumb" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'istidama-card' ); ?>
							<?php else : ?>
								<div class="blog-noimg"><?php echo istidama_icon( 'leaf', 42 ); ?></div>
							<?php endif; ?>
						</a>
						<div class="blog-body">
							<div class="blog-meta"><span><?php echo istidama_icon( 'calendar', 15 ); ?> <?php echo esc_html( get_the_date() ); ?></span></div>
							<h3 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<a class="blog-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المزيد', 'istidama' ); ?> <?php echo istidama_icon( 'arrow', 16 ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * عرض عناصر التنقل للمقالات.
 */
function istidama_posts_navigation() {
	the_posts_pagination( array(
		'mid_size'  => 2,
		'prev_text' => __( '« السابق', 'istidama' ),
		'next_text' => __( 'التالي »', 'istidama' ),
	) );
}

/**
 * عرض معلومات المقال (التاريخ والكاتب).
 */
function istidama_post_meta() {
	printf(
		'<div class="post-meta"><span class="meta-date"><i class="ico-calendar"></i> %1$s</span><span class="meta-author"><i class="ico-user"></i> %2$s</span><span class="meta-cat"><i class="ico-tag"></i> %3$s</span></div>',
		esc_html( get_the_date() ),
		esc_html( get_the_author() ),
		get_the_category_list( '، ' )
	);
}

/**
 * إرجاع أيقونة SVG حسب الاسم.
 */
function istidama_icon( $name, $size = 24 ) {
	$icons = array(
		'leaf'    => '<path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>',
		'globe'   => '<path d="M12 2a10 10 0 100 20 10 10 0 000-20zm6.93 6h-2.95a15.65 15.65 0 00-1.38-3.56A8.03 8.03 0 0118.92 8zM12 4c.83 1.2 1.48 2.53 1.91 4h-3.82c.43-1.47 1.08-2.8 1.91-4zM4.26 14a7.96 7.96 0 010-4h3.38a16.6 16.6 0 000 4H4.26zm.81 2h2.95c.32 1.25.78 2.45 1.38 3.56A7.99 7.99 0 015.07 16zm2.95-8H5.07a7.99 7.99 0 014.33-3.56A15.65 15.65 0 008.02 8zM12 20c-.83-1.2-1.48-2.53-1.91-4h3.82A15.65 15.65 0 0112 20zm2.34-6H9.66a14.7 14.7 0 010-4h4.68a14.7 14.7 0 010 4zm.25 5.56c.6-1.11 1.06-2.31 1.38-3.56h2.95a8.03 8.03 0 01-4.33 3.56zM16.36 14a16.6 16.6 0 000-4h3.38a7.96 7.96 0 010 4h-3.38z"/>',
		'recycle' => '<path d="M5.77 7.15L7.2 4.78l1.03-1.71c.39-.65 1.33-.65 1.72 0l1.48 2.46-1.23 2.06-1.49-2.48-3 5h2.62v2H3.18l2.59-4.96zm14.66 8.7l-1.43 2.37-1.03 1.71c-.39.65-1.33.65-1.72 0l-1.48-2.46 1.23-2.06 1.49 2.48 3-5h-2.62v-2h5.13l-2.59 4.96-.01.01zM12 22l-3-3 3-3v2h4v2h-4v2z"/>',
		'water'   => '<path d="M12 2.69l5.66 5.66a8 8 0 11-11.31 0L12 2.69zm0 2.82L7.76 9.76a6 6 0 108.48 0L12 5.51z"/>',
		'sun'     => '<path d="M12 7a5 5 0 100 10 5 5 0 000-10zm0-5l2 3h-4l2-3zm0 17l2 3h-4l2-3zM2 12l3-2v4l-3-2zm17 0l3-2v4l-3-2zM4.93 4.93l3.54.71-2.83 2.83-.71-3.54zm12.02 12.02l3.54.71-.71 3.54-2.83-2.83-.71-3.54zM19.07 4.93l-.71 3.54-2.83-2.83 3.54-.71zM4.93 19.07l.71-3.54 2.83 2.83-3.54.71z"/>',
		'heart'   => '<path d="M12 21l-1.45-1.32C5.4 14.85 2 11.79 2 8.05 2 5.5 4 3.5 6.5 3.5c1.74 0 3.41.81 4.5 2.09C12.09 4.31 13.76 3.5 15.5 3.5 18 3.5 20 5.5 20 8.05c0 3.74-3.4 6.8-8.55 11.63L12 21z"/>',
		'phone'   => '<path d="M6.62 10.79a15.46 15.46 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24 11.36 11.36 0 003.57.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.45.57 3.57a1 1 0 01-.25 1.02l-2.2 2.2z"/>',
		'mail'    => '<path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zm0 2v.01L12 11l8-4.99V6H4zm16 12V8.24l-8 5-8-5V18h16z"/>',
		'pin'     => '<path d="M12 2a7 7 0 00-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 00-7-7zm0 9.5A2.5 2.5 0 1112 6.5a2.5 2.5 0 010 5z"/>',
		'arrow'   => '<path d="M14 5l-1.41 1.41L16.17 10H4v2h12.17l-3.58 3.59L14 17l6-6z"/>',
		'target'  => '<path d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 18a8 8 0 110-16 8 8 0 010 16zm0-12a4 4 0 100 8 4 4 0 000-8zm0 6a2 2 0 110-4 2 2 0 010 4z"/>',
		'calendar'=> '<path d="M7 2v2H5a2 2 0 00-2 2v13a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2h-2V2h-2v2H9V2H7zM5 9h14v10H5V9z"/>',
		'user'    => '<path d="M12 12a5 5 0 100-10 5 5 0 000 10zm0 2c-4.42 0-8 2.69-8 6v2h16v-2c0-3.31-3.58-6-8-6z"/>',
		'tag'     => '<path d="M21.41 11.58l-9-9A2 2 0 0011 2H4a2 2 0 00-2 2v7a2 2 0 00.59 1.42l9 9a2 2 0 002.82 0l7-7a2 2 0 000-2.84zM6.5 8A1.5 1.5 0 118 6.5 1.5 1.5 0 016.5 8z"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="istidama-icon icon-%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">%3$s</svg>',
		esc_attr( $name ),
		intval( $size ),
		$icons[ $name ]
	);
}

/**
 * طباعة روابط التواصل الاجتماعي.
 */
function istidama_social_links() {
	$networks = array(
		'social_facebook'  => array( 'Facebook', 'M13 3h4a1 1 0 011 1v3h-3v2h3l-.5 3H15v8h-3v-8H9v-3h3V6.5A3.5 3.5 0 0115.5 3H13z' ),
		'social_twitter'   => array( 'Twitter', 'M22 5.8a8.5 8.5 0 01-2.4.7 4.2 4.2 0 001.8-2.3c-.8.5-1.7.8-2.6 1a4.1 4.1 0 00-7 3.7A11.6 11.6 0 013.4 4.6a4.1 4.1 0 001.3 5.5c-.7 0-1.3-.2-1.9-.5v.1c0 2 1.4 3.6 3.3 4a4 4 0 01-1.9.1 4.1 4.1 0 003.8 2.9A8.3 8.3 0 012 18.6a11.6 11.6 0 006.3 1.8c7.5 0 11.6-6.2 11.6-11.6v-.5c.8-.6 1.5-1.3 2.1-2.1z' ),
		'social_instagram' => array( 'Instagram', 'M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.3 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1 .4 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1 .4-2.2.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.3-2.2-.4-.6-.2-1-.5-1.4-.9-.4-.4-.7-.8-.9-1.4-.2-.4-.4-1-.4-2.2C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1-.4 2.2-.4C8.4 2.2 8.8 2.2 12 2.2zm0 3.2A6.6 6.6 0 1018.6 12 6.6 6.6 0 0012 5.4zm0 10.9A4.3 4.3 0 1116.3 12 4.3 4.3 0 0112 16.3zm6.8-11.1a1.5 1.5 0 11-1.5-1.5 1.5 1.5 0 011.5 1.5z' ),
		'social_linkedin'  => array( 'LinkedIn', 'M6.94 5a2 2 0 11-4 0 2 2 0 014 0zM3.2 8.6h3.5V21H3.2V8.6zm5.7 0h3.4v1.7h.05a3.7 3.7 0 013.3-1.8c3.6 0 4.25 2.4 4.25 5.4V21h-3.5v-5.5c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9V21H8.9V8.6z' ),
		'social_youtube'   => array( 'YouTube', 'M23 7.5a3 3 0 00-2.1-2.1C19 5 12 5 12 5s-7 0-8.9.4A3 3 0 001 7.5 31 31 0 001 12a31 31 0 00.1 4.5 3 3 0 002.1 2.1C5 19 12 19 12 19s7 0 8.9-.4a3 3 0 002.1-2.1A31 31 0 0023 12a31 31 0 00-.1-4.5zM10 15V9l5 3-5 3z' ),
	);

	echo '<div class="social-links">';
	foreach ( $networks as $key => $data ) {
		$url = istidama_get_option( $key );
		if ( $url ) {
			printf(
				'<a href="%1$s" target="_blank" rel="noopener" aria-label="%2$s"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="%3$s"/></svg></a>',
				esc_url( $url ),
				esc_attr( $data[0] ),
				$data[1]
			);
		}
	}
	echo '</div>';
}

/**
 * إرجاع رابط صفحة المقالات (المدونة).
 *
 * يبحث بالترتيب: صفحة المقالات في إعدادات القراءة، ثم صفحة بقالب «صفحة المقالات»،
 * وأخيراً رابط احتياطي.
 */
function istidama_blog_url() {
	// 1) صفحة المقالات المحددة في الإعدادات > القراءة.
	$page_for_posts = get_option( 'page_for_posts' );
	if ( $page_for_posts ) {
		return get_permalink( $page_for_posts );
	}

	// 2) صفحة تستخدم قالب «صفحة المقالات».
	$blog_page = istidama_get_blog_template_page();
	if ( $blog_page ) {
		return get_permalink( $blog_page );
	}

	// 3) رابط احتياطي.
	return home_url( '/?post_type=post' );
}

/**
 * إرجاع معرف الصفحة التي تستخدم قالب صفحة المقالات (إن وُجدت).
 */
function istidama_get_blog_template_page() {
	$pages = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'meta_key'       => '_wp_page_template',
		'meta_value'     => 'template-blog.php',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	) );
	return ! empty( $pages ) ? (int) $pages[0] : 0;
}

/**
 * إنشاء صفحة «المقالات» تلقائياً وربطها بقالب المقالات (مرة واحدة).
 */
function istidama_ensure_blog_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	// إذا كانت صفحة المقالات محددة في الإعدادات، لا داعي لإنشاء شيء.
	if ( get_option( 'page_for_posts' ) ) {
		return;
	}
	// إذا تم الإنشاء سابقاً أو توجد صفحة بالقالب، توقف.
	if ( get_option( 'istidama_blog_page_done' ) || istidama_get_blog_template_page() ) {
		update_option( 'istidama_blog_page_done', 1 );
		return;
	}

	$page_id = wp_insert_post( array(
		'post_title'   => __( 'المقالات', 'istidama' ),
		'post_status'  => 'publish',
		'post_type'    => 'page',
		'post_content' => '',
	) );

	if ( $page_id && ! is_wp_error( $page_id ) ) {
		update_post_meta( $page_id, '_wp_page_template', 'template-blog.php' );
	}
	update_option( 'istidama_blog_page_done', 1 );
}
add_action( 'admin_init', 'istidama_ensure_blog_page' );

/**
 * هل القائمة المخصصة من اللوحة مفعّلة وبها عناصر؟
 */
function istidama_has_custom_menu() {
	$items = istidama_get_option( 'custom_menu_items' );
	return ( istidama_get_option( 'custom_menu_enable' ) && is_array( $items ) && ! empty( $items ) );
}

/**
 * عرض القائمة المخصصة المبنية من لوحة التحكم.
 */
function istidama_render_custom_menu() {
	$items = istidama_get_option( 'custom_menu_items' );
	if ( ! is_array( $items ) ) {
		return;
	}

	echo '<ul id="primary-menu" class="menu">';
	foreach ( $items as $item ) {
		$label = isset( $item['label'] ) ? $item['label'] : '';
		if ( '' === $label ) {
			continue;
		}

		if ( isset( $item['type'] ) && 'page' === $item['type'] && ! empty( $item['page'] ) ) {
			$url = get_permalink( (int) $item['page'] );
		} else {
			$url = isset( $item['url'] ) ? $item['url'] : '#';
		}

		$target = ! empty( $item['target'] ) ? ' target="_blank" rel="noopener"' : '';
		printf(
			'<li class="menu-item"><a href="%1$s"%2$s>%3$s</a></li>',
			esc_url( $url ),
			$target, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html( $label )
		);
	}

	// رابط المقالات التلقائي.
	if ( istidama_get_option( 'menu_show_blog' ) ) {
		printf(
			'<li class="menu-item menu-item-blog"><a href="%1$s">%2$s</a></li>',
			esc_url( istidama_blog_url() ),
			esc_html( istidama_get_option( 'menu_blog_label' ) )
		);
	}
	echo '</ul>';
}

/**
 * قائمة افتراضية إذا لم يُنشئ المستخدم قائمة.
 */
function istidama_default_menu() {
	echo '<ul id="primary-menu" class="menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'istidama' ) . '</a></li>';
	echo '<li><a href="#about">' . esc_html__( 'من نحن', 'istidama' ) . '</a></li>';
	echo '<li><a href="#goals">' . esc_html__( 'الأهداف', 'istidama' ) . '</a></li>';
	echo '<li><a href="#projects">' . esc_html__( 'المشاريع', 'istidama' ) . '</a></li>';
	if ( istidama_get_option( 'menu_show_blog' ) ) {
		echo '<li><a href="' . esc_url( istidama_blog_url() ) . '">' . esc_html( istidama_get_option( 'menu_blog_label' ) ) . '</a></li>';
	}
	echo '<li><a href="#contact">' . esc_html__( 'تواصل معنا', 'istidama' ) . '</a></li>';
	echo '</ul>';
}

/**
 * إضافة رابط المقالات تلقائياً لقائمة المستخدم في الموقع الرئيسي.
 */
function istidama_add_blog_to_menu( $items, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location && istidama_get_option( 'menu_show_blog' ) ) {
		$label  = esc_html( istidama_get_option( 'menu_blog_label' ) );
		$url    = esc_url( istidama_blog_url() );
		$items .= '<li class="menu-item menu-item-blog"><a href="' . $url . '">' . $label . '</a></li>';
	}
	return $items;
}
add_filter( 'wp_nav_menu_items', 'istidama_add_blog_to_menu', 10, 2 );

/**
 * زر بتصميم القالب.
 */
function istidama_button( $text, $url, $style = 'primary' ) {
	if ( empty( $text ) || empty( $url ) ) {
		return '';
	}
	return sprintf(
		'<a class="btn btn-%1$s" href="%2$s">%3$s</a>',
		esc_attr( $style ),
		esc_url( $url ),
		esc_html( $text )
	);
}
