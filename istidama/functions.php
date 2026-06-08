<?php
/**
 * Istidama Theme Functions
 *
 * @package Istidama
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ISTIDAMA_VERSION', '1.0.1' );
define( 'ISTIDAMA_DIR', get_template_directory() );
define( 'ISTIDAMA_URI', get_template_directory_uri() );

/**
 * إرجاع رقم نسخة للملف بناءً على تاريخ تعديله (لكسر الكاش تلقائياً).
 *
 * @param string $relative_path المسار النسبي داخل القالب.
 * @return string
 */
function istidama_asset_ver( $relative_path ) {
	$file = ISTIDAMA_DIR . '/' . ltrim( $relative_path, '/' );
	$base = file_exists( $file ) ? (string) filemtime( $file ) : ISTIDAMA_VERSION;
	$buster = get_option( 'istidama_cache_buster' );
	return $buster ? $base . '.' . $buster : $base;
}

/**
 * إعداد الثيم والدعم الأساسي.
 */
function istidama_setup() {
	load_theme_textdomain( 'istidama', ISTIDAMA_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus( array(
		'primary' => __( 'القائمة الرئيسية', 'istidama' ),
		'footer'  => __( 'قائمة الفوتر', 'istidama' ),
	) );

	// أحجام صور مخصصة للمشاريع والأخبار.
	add_image_size( 'istidama-card', 600, 420, true );
	add_image_size( 'istidama-wide', 1200, 600, true );
}
add_action( 'after_setup_theme', 'istidama_setup' );

/**
 * عرض المحتوى.
 */
function istidama_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'istidama_content_width', 1200 );
}
add_action( 'after_setup_theme', 'istidama_content_width', 0 );

/**
 * مناطق الودجت.
 */
function istidama_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'الشريط الجانبي', 'istidama' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'يظهر في صفحات المدونة والمقالات.', 'istidama' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar( array(
			'name'          => sprintf( __( 'عمود الفوتر %d', 'istidama' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => __( 'منطقة ودجت في الفوتر.', 'istidama' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		) );
	}
}
add_action( 'widgets_init', 'istidama_widgets_init' );

/**
 * تحميل ملفات الستايل والسكربت في الواجهة.
 */
function istidama_scripts() {
	// تحميل الخط المختار من Google Fonts.
	$font     = istidama_get_option( 'font_family', 'Cairo' );
	$font_url = 'https://fonts.googleapis.com/css2?family=' . rawurlencode( $font ) . ':wght@300;400;600;700;800;900&display=swap';
	$font_url = str_replace( '%20', '+', $font_url );
	wp_enqueue_style( 'istidama-fonts', esc_url_raw( $font_url ), array(), null );

	wp_enqueue_style( 'istidama-main', ISTIDAMA_URI . '/assets/css/main.css', array(), istidama_asset_ver( 'assets/css/main.css' ) );

	if ( is_rtl() ) {
		wp_enqueue_style( 'istidama-rtl', ISTIDAMA_URI . '/assets/css/rtl.css', array( 'istidama-main' ), istidama_asset_ver( 'assets/css/rtl.css' ) );
	}

	// أحجام الشعارات.
	$logo_height        = absint( istidama_get_option( 'logo_height', 56 ) );
	$footer_logo_height = absint( istidama_get_option( 'footer_logo_height', 50 ) );
	$logo_height        = $logo_height ? $logo_height : 56;
	$footer_logo_height = $footer_logo_height ? $footer_logo_height : 50;
	$base_size          = absint( istidama_get_option( 'base_font_size', 16 ) );
	$base_size          = $base_size ? $base_size : 16;

	// متغيرات الألوان والخطوط من لوحة التحكم.
	$vars = array(
		'--istidama-primary'        => istidama_get_option( 'primary_color', '#1b7f5a' ),
		'--istidama-secondary'      => istidama_get_option( 'secondary_color', '#0e5c8a' ),
		'--istidama-accent'         => istidama_get_option( 'accent_color', '#f2a93b' ),
		'--istidama-dark'           => istidama_get_option( 'dark_color', '#0d2b22' ),
		'--istidama-text'           => istidama_get_option( 'text_color', '#2b3a35' ),
		'--istidama-dark-heading'   => istidama_get_option( 'heading_color', '#0d2b22' ),
		'--istidama-muted'          => istidama_get_option( 'muted_color', '#6b7c76' ),
		'--istidama-link'           => istidama_get_option( 'link_color', '#1b7f5a' ),
		'--istidama-link-hover'     => istidama_get_option( 'link_hover_color', '#f2a93b' ),
		'--istidama-hero-text'      => istidama_get_option( 'hero_text_color', '#ffffff' ),
		'--istidama-footer-text'    => istidama_get_option( 'footer_text_color', '#9fbcb1' ),
		'--istidama-footer-head'    => istidama_get_option( 'footer_head_color', '#ffffff' ),
		'--istidama-heading-weight' => istidama_get_option( 'heading_weight', '800' ),
		'--istidama-font'           => "'" . $font . "', system-ui, sans-serif",
		'--istidama-base-size'      => $base_size . 'px',
	);

	$root = '';
	foreach ( $vars as $name => $val ) {
		$root .= $name . ':' . $val . ';';
	}

	// لون العناوين يحتاج متغيراً منفصلاً يطبّق على --istidama-dark للعناوين فقط؟ نستخدم heading_color مباشرة.
	$custom_css  = ':root{' . $root . '}';
	$custom_css .= 'h1,h2,h3,h4,h5,h6{color:' . sanitize_hex_color( istidama_get_option( 'heading_color', '#0d2b22' ) ) . ';}';
	$custom_css .= '.custom-logo{max-height:' . $logo_height . 'px;}.footer-logo{max-height:' . $footer_logo_height . 'px;}';

	// تنسيقات شبكات الأقسام الأساسية (inline لضمان عملها حتى مع وجود كاش على ملف CSS).
	$custom_css .= '.blog-grid,.projects-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;}';
	$custom_css .= '.posts-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:28px;}';
	$custom_css .= '.goals-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:16px;}';
	$custom_css .= '.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;}';
	$custom_css .= '@media(max-width:992px){.blog-grid,.projects-grid{grid-template-columns:repeat(2,1fr);}.stats-grid{grid-template-columns:repeat(2,1fr);}}';
	$custom_css .= '@media(max-width:768px){.blog-grid,.projects-grid,.posts-grid{grid-template-columns:1fr;}}';
	$custom_css .= '@media(max-width:480px){.stats-grid{grid-template-columns:1fr;}.goals-grid{grid-template-columns:repeat(2,1fr);}}';

	$user_css = istidama_get_option( 'custom_css', '' );
	if ( $user_css ) {
		$custom_css .= wp_strip_all_tags( $user_css );
	}

	wp_add_inline_style( 'istidama-main', $custom_css );

	wp_enqueue_script( 'istidama-main', ISTIDAMA_URI . '/assets/js/main.js', array(), istidama_asset_ver( 'assets/js/main.js' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'istidama_scripts' );

/**
 * تحميل ملفات اللوحة الخلفية.
 */
function istidama_admin_scripts( $hook ) {
	wp_enqueue_style( 'istidama-admin', ISTIDAMA_URI . '/assets/css/admin.css', array(), istidama_asset_ver( 'assets/css/admin.css' ) );
	if ( false !== strpos( $hook, 'istidama-options' ) ) {
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_media();
		wp_enqueue_script( 'istidama-admin', ISTIDAMA_URI . '/assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), istidama_asset_ver( 'assets/js/admin.js' ), true );
	}
}
add_action( 'admin_enqueue_scripts', 'istidama_admin_scripts' );

/**
 * تضمين ملفات الثيم.
 */
require_once ISTIDAMA_DIR . '/inc/theme-options.php';
require_once ISTIDAMA_DIR . '/inc/custom-post-types.php';
require_once ISTIDAMA_DIR . '/inc/template-functions.php';

/**
 * طباعة كود الهيدر (Analytics) قبل إغلاق head.
 */
function istidama_print_header_code() {
	$code = istidama_get_option( 'header_code', '' );
	if ( $code ) {
		echo $code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- كود مدير موثوق.
	}
	// تعطيل تثبيت الهيدر عند الحاجة.
	if ( ! istidama_get_option( 'sticky_header' ) ) {
		echo '<style>.site-header{position:static;}</style>';
	}
}
add_action( 'wp_head', 'istidama_print_header_code', 99 );

/**
 * طباعة كود الفوتر قبل إغلاق body.
 */
function istidama_print_footer_code() {
	$code = istidama_get_option( 'footer_code', '' );
	if ( $code ) {
		echo $code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- كود مدير موثوق.
	}
}
add_action( 'wp_footer', 'istidama_print_footer_code', 99 );

/**
 * شاشة التحميل (Preloader) عند بداية الصفحة.
 */
function istidama_preloader() {
	if ( ! istidama_get_option( 'enable_preloader' ) ) {
		return;
	}
	echo '<div class="istidama-preloader"><div class="istidama-spinner">' . istidama_icon( 'leaf', 40 ) . '</div></div>';
}
add_action( 'wp_body_open', 'istidama_preloader' );

/**
 * عناصر عائمة: زر واتساب وشريط الكوكيز.
 */
function istidama_floating_elements() {
	// زر واتساب.
	if ( istidama_get_option( 'enable_whatsapp' ) && istidama_get_option( 'whatsapp_number' ) ) {
		$number = preg_replace( '/[^0-9]/', '', istidama_get_option( 'whatsapp_number' ) );
		$text   = rawurlencode( istidama_get_option( 'whatsapp_text', '' ) );
		printf(
			'<a class="istidama-whatsapp" href="https://wa.me/%1$s?text=%2$s" target="_blank" rel="noopener" aria-label="WhatsApp"><svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg></a>',
			esc_attr( $number ),
			$text
		);
	}

	// شريط الكوكيز.
	if ( istidama_get_option( 'enable_cookie' ) ) {
		printf(
			'<div class="istidama-cookie" id="istidamaCookie"><p>%1$s</p><button type="button" class="cookie-accept">%2$s</button></div>',
			esc_html( istidama_get_option( 'cookie_text', '' ) ),
			esc_html__( 'موافق', 'istidama' )
		);
	}
}
add_action( 'wp_footer', 'istidama_floating_elements' );

/**
 * وضع الصيانة — يظهر للزوار غير المسجّلين كمديرين فقط.
 */
function istidama_maintenance_mode() {
	if ( ! istidama_get_option( 'maintenance_mode' ) ) {
		return;
	}
	if ( current_user_can( 'manage_options' ) || is_admin() ) {
		return;
	}
	$msg  = istidama_get_option( 'maintenance_msg', '' );
	$name = get_bloginfo( 'name' );
	header( 'HTTP/1.1 503 Service Temporarily Unavailable' );
	header( 'Retry-After: 3600' );
	?>
	<!DOCTYPE html>
	<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title><?php echo esc_html( $name ); ?> — <?php esc_html_e( 'تحت الصيانة', 'istidama' ); ?></title>
		<style>
			body{margin:0;font-family:'Segoe UI',Tahoma,sans-serif;background:linear-gradient(135deg,#1b7f5a,#0e5c8a);color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;direction:rtl;}
			.mnt{max-width:560px;padding:40px;}
			.mnt-icon{width:90px;height:90px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:44px;}
			.mnt h1{font-size:30px;margin:0 0 16px;}
			.mnt p{font-size:18px;opacity:.92;line-height:1.8;}
		</style>
	</head>
	<body>
		<div class="mnt">
			<div class="mnt-icon">&#9881;</div>
			<h1><?php echo esc_html( $name ); ?></h1>
			<p><?php echo esc_html( $msg ); ?></p>
		</div>
	</body>
	</html>
	<?php
	exit;
}
add_action( 'template_redirect', 'istidama_maintenance_mode' );

/**
 * عدد كلمات المقتطف.
 */
function istidama_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'istidama_excerpt_length' );

function istidama_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'istidama_excerpt_more' );

/**
 * إضافة كلاس body للصفحة الرئيسية.
 */
function istidama_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'istidama-front';
	}
	return $classes;
}
add_filter( 'body_class', 'istidama_body_classes' );
