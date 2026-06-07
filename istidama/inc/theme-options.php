<?php
/**
 * لوحة التحكم الخاصة بالقالب (Theme Options).
 *
 * @package Istidama
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * كود تفعيل القالب — يجب إدخاله لتشغيل لوحة التحكم.
 */
if ( ! defined( 'ISTIDAMA_ACTIVATION_CODE' ) ) {
	define( 'ISTIDAMA_ACTIVATION_CODE', 'd3db0c56-4eb4-4f73-8089-d241c96293d5' );
}

/**
 * معلومات المطوّر.
 */
function istidama_developer_info() {
	return array(
		'name'    => 'LEA FOX',
		'email'   => 'info@leafoxcloud.com',
		'website' => 'http://leafoxcloud.com',
		'phone'   => '----------------',
		'version' => ISTIDAMA_VERSION,
	);
}

/**
 * المفتاح الذي تُخزَّن تحته كل الخيارات.
 */
function istidama_option_key() {
	return 'istidama_options';
}

/**
 * هل تم تفعيل القالب؟
 */
function istidama_is_activated() {
	return ( get_option( 'istidama_activated' ) === ISTIDAMA_ACTIVATION_CODE );
}

/**
 * معالجة طلب التفعيل / إلغاء التفعيل.
 */
function istidama_handle_activation() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// تفعيل.
	if ( isset( $_POST['istidama_activate_submit'] ) ) {
		check_admin_referer( 'istidama_activate', 'istidama_activate_nonce' );
		$code = isset( $_POST['istidama_activation_code'] ) ? sanitize_text_field( wp_unslash( $_POST['istidama_activation_code'] ) ) : '';

		if ( hash_equals( ISTIDAMA_ACTIVATION_CODE, $code ) ) {
			update_option( 'istidama_activated', ISTIDAMA_ACTIVATION_CODE );
			add_settings_error( 'istidama_activation', 'activated', __( 'تم تفعيل القالب بنجاح! يمكنك الآن استخدام لوحة التحكم.', 'istidama' ), 'success' );
		} else {
			add_settings_error( 'istidama_activation', 'invalid', __( 'كود التفعيل غير صحيح. تأكد من الكود وحاول مرة أخرى.', 'istidama' ), 'error' );
		}
	}

	// إلغاء التفعيل.
	if ( isset( $_POST['istidama_deactivate_submit'] ) ) {
		check_admin_referer( 'istidama_deactivate', 'istidama_deactivate_nonce' );
		delete_option( 'istidama_activated' );
		add_settings_error( 'istidama_activation', 'deactivated', __( 'تم إلغاء تفعيل القالب.', 'istidama' ), 'warning' );
	}
}
add_action( 'admin_init', 'istidama_handle_activation' );

/**
 * معالجة أدوات الاستيراد / التصدير / إعادة الضبط.
 */
function istidama_handle_tools() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// تصدير.
	if ( isset( $_GET['istidama_export'], $_GET['istidama_export_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['istidama_export_nonce'] ) ), 'istidama_export' ) ) {
		$options = get_option( istidama_option_key(), istidama_default_options() );
		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=istidama-settings-' . gmdate( 'Y-m-d' ) . '.json' );
		echo wp_json_encode( $options, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );
		exit;
	}

	// استيراد.
	if ( isset( $_POST['istidama_import_submit'] ) ) {
		check_admin_referer( 'istidama_import', 'istidama_import_nonce' );
		$raw  = isset( $_POST['istidama_import_data'] ) ? wp_unslash( $_POST['istidama_import_data'] ) : '';
		$data = json_decode( $raw, true );
		if ( is_array( $data ) ) {
			$clean = istidama_sanitize_options( $data );
			update_option( istidama_option_key(), $clean );
			add_settings_error( 'istidama_tools', 'imported', __( 'تم استيراد الإعدادات بنجاح.', 'istidama' ), 'success' );
		} else {
			add_settings_error( 'istidama_tools', 'import_failed', __( 'فشل الاستيراد: البيانات غير صالحة.', 'istidama' ), 'error' );
		}
	}

	// إعادة ضبط (عبر رابط آمن بـ nonce).
	if ( isset( $_GET['istidama_reset'], $_GET['istidama_reset_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['istidama_reset_nonce'] ) ), 'istidama_reset' ) ) {
		update_option( istidama_option_key(), istidama_default_options() );
		add_settings_error( 'istidama_tools', 'reset', __( 'تمت إعادة ضبط الإعدادات للقيم الافتراضية.', 'istidama' ), 'success' );
	}

	// مسح الكاش (عبر رابط آمن بـ nonce).
	if ( isset( $_GET['istidama_clearcache'], $_GET['istidama_clearcache_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['istidama_clearcache_nonce'] ) ), 'istidama_clearcache' ) ) {
		istidama_clear_cache();
		add_settings_error( 'istidama_tools', 'cache_cleared', __( 'تم مسح الكاش وتحديث ملفات التصميم بنجاح.', 'istidama' ), 'success' );
	}
}
add_action( 'admin_init', 'istidama_handle_tools' );

/**
 * مسح الكاش: تجديد نسخ الأصول + كاش وردبريس + أشهر إضافات الكاش.
 */
function istidama_clear_cache() {
	// تجديد رقم نسخة كل ملفات CSS/JS لكسر كاش المتصفح.
	update_option( 'istidama_cache_buster', time() );

	// كاش وردبريس (object cache).
	if ( function_exists( 'wp_cache_flush' ) ) {
		wp_cache_flush();
	}

	// WP Rocket.
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}
	// W3 Total Cache.
	if ( function_exists( 'w3tc_flush_all' ) ) {
		w3tc_flush_all();
	}
	// WP Super Cache.
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
	// LiteSpeed Cache.
	if ( has_action( 'litespeed_purge_all' ) || class_exists( 'LiteSpeed\\Core' ) ) {
		do_action( 'litespeed_purge_all' );
	}
	// Autoptimize.
	if ( class_exists( 'autoptimizeCache' ) && method_exists( 'autoptimizeCache', 'clearall' ) ) {
		autoptimizeCache::clearall();
	}
	// SG Optimizer (SiteGround).
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
	}
}

/**
 * القيم الافتراضية لكل الخيارات.
 */
function istidama_default_options() {
	$defaults = array(
		// عام.
		'logo_id'            => 0,
		'logo_height'        => 56,
		'site_tagline'       => 'نحو مستقبل أكثر استدامة',
		'topbar_email'       => 'info@istidama.org',
		'topbar_phone'       => '+966 11 234 5678',

		// الألوان.
		'primary_color'      => '#1b7f5a',
		'secondary_color'    => '#0e5c8a',
		'accent_color'       => '#f2a93b',
		'dark_color'         => '#0d2b22',

		// ألوان النصوص.
		'heading_color'      => '#0d2b22',
		'text_color'         => '#2b3a35',
		'muted_color'        => '#6b7c76',
		'link_color'         => '#1b7f5a',
		'link_hover_color'   => '#f2a93b',
		'hero_text_color'    => '#ffffff',
		'footer_text_color'  => '#9fbcb1',
		'footer_head_color'  => '#ffffff',

		// الخطوط.
		'font_family'        => 'Cairo',
		'base_font_size'     => 16,
		'heading_weight'     => '800',

		// مميزات متقدمة.
		'enable_back_to_top' => 1,
		'enable_preloader'   => 0,
		'enable_whatsapp'    => 0,
		'whatsapp_number'    => '',
		'whatsapp_text'      => 'مرحباً، أرغب في الاستفسار',
		'sticky_header'      => 1,
		'enable_cookie'      => 0,
		'cookie_text'        => 'نستخدم ملفات تعريف الارتباط لتحسين تجربتك. بالاستمرار فأنت توافق على ذلك.',
		'maintenance_mode'   => 0,
		'maintenance_msg'    => 'الموقع قيد الصيانة حالياً. نعتذر عن الإزعاج وسنعود قريباً.',
		'custom_css'         => '',
		'header_code'        => '',
		'footer_code'        => '',

		// قسم الهيرو.
		'hero_enable'        => 1,
		'hero_title'         => 'معاً نبني تنمية مستدامة',
		'hero_subtitle'      => 'نعمل على حماية البيئة وتمكين المجتمعات وتحقيق التوازن بين النمو الاقتصادي والمسؤولية البيئية للأجيال القادمة.',
		'hero_btn1_text'     => 'تعرّف علينا',
		'hero_btn1_url'      => '#about',
		'hero_btn2_text'     => 'مشاريعنا',
		'hero_btn2_url'      => '#projects',
		'hero_image_id'      => 0,

		// نبذة.
		'about_enable'       => 1,
		'about_title'        => 'من نحن',
		'about_text'         => 'منظمة رائدة في مجال التنمية المستدامة، نسعى لإحداث أثر إيجابي ودائم في المجتمع والبيئة من خلال مبادرات مبتكرة وشراكات فاعلة.',
		'about_image_id'     => 0,
		'about_feature_1'    => 'حماية الموارد الطبيعية',
		'about_feature_2'    => 'تمكين المجتمعات المحلية',
		'about_feature_3'    => 'الطاقة النظيفة والمتجددة',
		'about_feature_4'    => 'الاقتصاد الدائري',

		// إحصائيات.
		'stats_enable'       => 1,
		'stat1_number'       => '120',
		'stat1_label'        => 'مشروع منجز',
		'stat2_number'       => '45000',
		'stat2_label'        => 'مستفيد',
		'stat3_number'       => '30',
		'stat3_label'        => 'شريك استراتيجي',
		'stat4_number'       => '15',
		'stat4_label'        => 'عاماً من العطاء',

		// الأهداف.
		'goals_enable'       => 1,
		'goals_title'        => 'أهداف التنمية المستدامة',
		'goals_subtitle'     => 'نلتزم بتحقيق أهداف الأمم المتحدة للتنمية المستدامة 2030',

		// المشاريع.
		'projects_enable'    => 1,
		'projects_title'     => 'أحدث مشاريعنا',
		'projects_subtitle'  => 'مبادرات ملموسة تصنع فرقاً حقيقياً',
		'projects_count'     => 6,

		// المقالات.
		'blog_enable'        => 1,
		'blog_title'         => 'أحدث المقالات',
		'blog_subtitle'      => 'آخر الأخبار والمستجدات حول التنمية المستدامة',
		'blog_count'         => 3,
		'blog_category'      => 0,
		'blog_btn_text'      => 'كل المقالات',

		// القائمة.
		'menu_show_blog'     => 1,
		'menu_blog_label'    => 'المقالات',
		'custom_menu_enable' => 0,
		'custom_menu_items'  => array(),

		// تواصل.
		'contact_enable'     => 1,
		'contact_title'      => 'تواصل معنا',
		'contact_address'    => 'الرياض، المملكة العربية السعودية',
		'contact_email'      => 'info@istidama.org',
		'contact_phone'      => '+966 11 234 5678',
		'contact_map'        => '',

		// السوشيال.
		'social_facebook'    => '',
		'social_twitter'     => '',
		'social_instagram'   => '',
		'social_linkedin'    => '',
		'social_youtube'     => '',

		// الفوتر.
		'footer_logo_id'     => 0,
		'footer_logo_height' => 50,
		'footer_about'       => 'منظمة التنمية المستدامة - نعمل من أجل مستقبل أفضل وأكثر استدامة للجميع.',
		'footer_copyright'   => '© 2026 منظمة التنمية المستدامة. جميع الحقوق محفوظة.',
	);

	// روابط مخصصة لكل هدف من أهداف التنمية المستدامة الـ17.
	for ( $i = 1; $i <= 17; $i++ ) {
		$defaults[ 'goal_link_' . $i ] = '';
	}

	return $defaults;
}

/**
 * إرجاع قيمة خيار محدد.
 */
function istidama_get_option( $key, $fallback = '' ) {
	$options  = get_option( istidama_option_key(), array() );
	$defaults = istidama_default_options();

	if ( isset( $options[ $key ] ) && '' !== $options[ $key ] ) {
		return $options[ $key ];
	}
	if ( isset( $defaults[ $key ] ) ) {
		return $defaults[ $key ];
	}
	return $fallback;
}

/**
 * إضافة صفحة اللوحة للقائمة الجانبية.
 */
function istidama_add_options_page() {
	add_menu_page(
		__( 'إعدادات قالب الاستدامة', 'istidama' ),
		__( 'إعدادات القالب', 'istidama' ),
		'manage_options',
		'istidama-options',
		'istidama_render_options_page',
		'dashicons-admin-customizer',
		61
	);
}
add_action( 'admin_menu', 'istidama_add_options_page' );

/**
 * تسجيل الإعدادات.
 */
function istidama_register_settings() {
	register_setting(
		'istidama_options_group',
		istidama_option_key(),
		array(
			'sanitize_callback' => 'istidama_sanitize_options',
			'default'           => istidama_default_options(),
		)
	);
}
add_action( 'admin_init', 'istidama_register_settings' );

/**
 * تنظيف وحفظ المدخلات.
 */
function istidama_sanitize_options( $input ) {
	$output   = array();
	$defaults = istidama_default_options();

	foreach ( $defaults as $key => $default ) {
		if ( ! isset( $input[ $key ] ) ) {
			// خانات الاختيار غير المرسلة تساوي 0.
			$output[ $key ] = ( in_array( $key, istidama_checkbox_fields(), true ) ) ? 0 : $default;
			continue;
		}

		$value = $input[ $key ];

		if ( in_array( $key, istidama_checkbox_fields(), true ) ) {
			$output[ $key ] = 1;
		} elseif ( 'custom_menu_items' === $key ) {
			$output[ $key ] = istidama_sanitize_menu_items( $value );
		} elseif ( in_array( $key, array( 'header_code', 'footer_code' ), true ) ) {
			// أكواد التتبع: تُحفظ كما هي (المدير موثوق).
			$output[ $key ] = trim( $value );
		} elseif ( 'custom_css' === $key ) {
			$output[ $key ] = wp_strip_all_tags( $value );
		} elseif ( false !== strpos( $key, '_color' ) ) {
			$output[ $key ] = sanitize_hex_color( $value );
		} elseif ( false !== strpos( $key, '_id' ) || in_array( $key, array( 'blog_category', 'blog_count', 'projects_count', 'logo_height', 'footer_logo_height', 'base_font_size' ), true ) ) {
			$output[ $key ] = absint( $value );
		} elseif ( false !== strpos( $key, '_url' ) || 0 === strpos( $key, 'goal_link_' ) || istidama_is_url_field( $key ) ) {
			$output[ $key ] = esc_url_raw( $value );
		} elseif ( in_array( $key, array( 'about_text', 'footer_about', 'hero_subtitle', 'maintenance_msg', 'cookie_text', 'whatsapp_text' ), true ) ) {
			$output[ $key ] = sanitize_textarea_field( $value );
		} elseif ( 'contact_map' === $key ) {
			$output[ $key ] = wp_kses( $value, array(
				'iframe' => array(
					'src'             => array(),
					'width'           => array(),
					'height'          => array(),
					'style'           => array(),
					'allowfullscreen' => array(),
					'loading'         => array(),
					'referrerpolicy'  => array(),
				),
			) );
		} else {
			$output[ $key ] = sanitize_text_field( $value );
		}
	}

	return $output;
}

/**
 * تنظيف عناصر القائمة المخصصة (repeater).
 */
function istidama_sanitize_menu_items( $items ) {
	$clean = array();
	if ( ! is_array( $items ) ) {
		return $clean;
	}
	foreach ( $items as $item ) {
		$label = isset( $item['label'] ) ? sanitize_text_field( $item['label'] ) : '';
		if ( '' === $label ) {
			continue; // تجاهل العناصر بدون عنوان.
		}
		$type = ( isset( $item['type'] ) && 'page' === $item['type'] ) ? 'page' : 'custom';
		$clean[] = array(
			'label'  => $label,
			'type'   => $type,
			'page'   => isset( $item['page'] ) ? absint( $item['page'] ) : 0,
			'url'    => isset( $item['url'] ) ? esc_url_raw( $item['url'] ) : '',
			'target' => ( isset( $item['target'] ) && $item['target'] ) ? 1 : 0,
		);
	}
	return $clean;
}

/**
 * حقول خانات الاختيار.
 */
function istidama_checkbox_fields() {
	return array( 'hero_enable', 'about_enable', 'stats_enable', 'goals_enable', 'projects_enable', 'blog_enable', 'contact_enable', 'menu_show_blog', 'custom_menu_enable', 'enable_back_to_top', 'enable_preloader', 'enable_whatsapp', 'sticky_header', 'enable_cookie', 'maintenance_mode' );
}

/**
 * هل الحقل رابط؟
 */
function istidama_is_url_field( $key ) {
	return ( 0 === strpos( $key, 'social_' ) );
}

/**
 * مساعد لطباعة حقل نصي.
 */
function istidama_field_text( $key, $label, $desc = '', $type = 'text' ) {
	$value = istidama_get_option( $key );
	printf(
		'<div class="istd-field"><label for="%1$s">%2$s</label><input type="%5$s" id="%1$s" name="%6$s[%1$s]" value="%3$s" class="regular-text" />%4$s</div>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( $value ),
		$desc ? '<p class="istd-desc">' . esc_html( $desc ) . '</p>' : '',
		esc_attr( $type ),
		esc_attr( istidama_option_key() )
	);
}

/**
 * مساعد لطباعة حقل نص طويل.
 */
function istidama_field_textarea( $key, $label, $desc = '' ) {
	$value = istidama_get_option( $key );
	printf(
		'<div class="istd-field"><label for="%1$s">%2$s</label><textarea id="%1$s" name="%5$s[%1$s]" rows="4" class="large-text">%3$s</textarea>%4$s</div>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_textarea( $value ),
		$desc ? '<p class="istd-desc">' . esc_html( $desc ) . '</p>' : '',
		esc_attr( istidama_option_key() )
	);
}

/**
 * مساعد لطباعة خانة اختيار (تفعيل/تعطيل).
 */
function istidama_field_checkbox( $key, $label, $desc = '' ) {
	$value = istidama_get_option( $key );
	printf(
		'<div class="istd-field istd-toggle"><label class="istd-switch"><input type="checkbox" id="%1$s" name="%5$s[%1$s]" value="1" %3$s /><span class="istd-slider"></span></label><span class="istd-toggle-label">%2$s</span>%4$s</div>',
		esc_attr( $key ),
		esc_html( $label ),
		checked( 1, $value, false ),
		$desc ? '<p class="istd-desc">' . esc_html( $desc ) . '</p>' : '',
		esc_attr( istidama_option_key() )
	);
}

/**
 * مساعد لطباعة قائمة منسدلة بتصنيفات المقالات.
 */
function istidama_field_category( $key, $label, $desc = '' ) {
	$value      = absint( istidama_get_option( $key ) );
	$categories = get_categories( array( 'hide_empty' => false ) );
	?>
	<div class="istd-field">
		<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<select id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( istidama_option_key() ); ?>[<?php echo esc_attr( $key ); ?>]">
			<option value="0" <?php selected( 0, $value ); ?>><?php esc_html_e( 'كل التصنيفات', 'istidama' ); ?></option>
			<?php foreach ( $categories as $cat ) : ?>
				<option value="<?php echo esc_attr( $cat->term_id ); ?>" <?php selected( $cat->term_id, $value ); ?>>
					<?php echo esc_html( $cat->name . ' (' . $cat->count . ')' ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<?php if ( $desc ) : ?><p class="istd-desc"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
	</div>
	<?php
}

/**
 * مساعد لطباعة قائمة منسدلة عامة.
 */
function istidama_field_select( $key, $label, $choices, $desc = '' ) {
	$value = istidama_get_option( $key );
	?>
	<div class="istd-field">
		<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<select id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( istidama_option_key() ); ?>[<?php echo esc_attr( $key ); ?>]">
			<?php foreach ( $choices as $val => $text ) : ?>
				<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $val, $value ); ?>><?php echo esc_html( $text ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php if ( $desc ) : ?><p class="istd-desc"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
	</div>
	<?php
}

/**
 * قائمة الخطوط العربية المتاحة.
 */
function istidama_font_choices() {
	return array(
		'Cairo'             => 'Cairo (كايرو)',
		'Tajawal'           => 'Tajawal (تجوال)',
		'Almarai'           => 'Almarai (المراعي)',
		'Changa'            => 'Changa (شنغا)',
		'El Messiri'        => 'El Messiri (المسيري)',
		'Noto Kufi Arabic'  => 'Noto Kufi Arabic (كوفي)',
		'Amiri'             => 'Amiri (أميري)',
		'Reem Kufi'         => 'Reem Kufi (ريم كوفي)',
		'IBM Plex Sans Arabic' => 'IBM Plex Sans Arabic',
	);
}

/**
 * مساعد لطباعة منتقي اللون.
 */
function istidama_field_color( $key, $label, $desc = '' ) {
	$value = istidama_get_option( $key );
	printf(
		'<div class="istd-field"><label for="%1$s">%2$s</label><input type="text" id="%1$s" name="%5$s[%1$s]" value="%3$s" class="istd-color-picker" data-default-color="%3$s" />%4$s</div>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( $value ),
		$desc ? '<p class="istd-desc">' . esc_html( $desc ) . '</p>' : '',
		esc_attr( istidama_option_key() )
	);
}

/**
 * مساعد لطباعة منتقي صورة من مكتبة الوسائط.
 */
function istidama_field_media( $key, $label, $desc = '' ) {
	$value = absint( istidama_get_option( $key ) );
	$img   = $value ? wp_get_attachment_image_url( $value, 'medium' ) : '';
	?>
	<div class="istd-field istd-media-field">
		<label><?php echo esc_html( $label ); ?></label>
		<div class="istd-media-preview <?php echo $img ? 'has-image' : ''; ?>">
			<img src="<?php echo esc_url( $img ); ?>" alt="" />
		</div>
		<input type="hidden" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( istidama_option_key() ); ?>[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" />
		<div class="istd-media-buttons">
			<button type="button" class="button istd-media-upload"><?php esc_html_e( 'اختر صورة', 'istidama' ); ?></button>
			<button type="button" class="button istd-media-remove"><?php esc_html_e( 'إزالة', 'istidama' ); ?></button>
		</div>
		<?php if ( $desc ) : ?><p class="istd-desc"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
	</div>
	<?php
}

/**
 * تنبيه في لوحة الأدمن إذا لم يُفعّل القالب.
 */
function istidama_activation_notice() {
	if ( istidama_is_activated() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && false !== strpos( $screen->id, 'istidama-options' ) ) {
		return;
	}
	$url = admin_url( 'admin.php?page=istidama-options' );
	printf(
		'<div class="notice notice-warning"><p><strong>%1$s</strong> %2$s <a href="%3$s" class="button button-small">%4$s</a></p></div>',
		esc_html__( 'قالب الاستدامة:', 'istidama' ),
		esc_html__( 'لوحة التحكم مقفلة. فعّل القالب بإدخال كود التفعيل لاستخدام كل الخصائص.', 'istidama' ),
		esc_url( $url ),
		esc_html__( 'تفعيل الآن', 'istidama' )
	);
}
add_action( 'admin_notices', 'istidama_activation_notice' );

/**
 * طباعة صف واحد من منشئ القائمة.
 *
 * @param int   $index رقم الصف.
 * @param array $item  بيانات العنصر.
 * @param array $pages قائمة الصفحات.
 */
function istidama_menu_item_row( $index, $item, $pages ) {
	$key    = istidama_option_key();
	$label  = isset( $item['label'] ) ? $item['label'] : '';
	$type   = isset( $item['type'] ) ? $item['type'] : 'page';
	$page   = isset( $item['page'] ) ? (int) $item['page'] : 0;
	$url    = isset( $item['url'] ) ? $item['url'] : '';
	$target = ! empty( $item['target'] );
	?>
	<div class="istd-menu-row" data-index="<?php echo esc_attr( $index ); ?>">
		<span class="istd-menu-handle dashicons dashicons-menu"></span>
		<input type="text" class="istd-menu-label" placeholder="<?php esc_attr_e( 'اسم العنصر', 'istidama' ); ?>" value="<?php echo esc_attr( $label ); ?>" name="<?php echo esc_attr( $key ); ?>[custom_menu_items][<?php echo esc_attr( $index ); ?>][label]" />
		<select class="istd-menu-type" name="<?php echo esc_attr( $key ); ?>[custom_menu_items][<?php echo esc_attr( $index ); ?>][type]">
			<option value="page" <?php selected( $type, 'page' ); ?>><?php esc_html_e( 'صفحة', 'istidama' ); ?></option>
			<option value="custom" <?php selected( $type, 'custom' ); ?>><?php esc_html_e( 'رابط مخصص', 'istidama' ); ?></option>
		</select>
		<select class="istd-menu-page" name="<?php echo esc_attr( $key ); ?>[custom_menu_items][<?php echo esc_attr( $index ); ?>][page]" <?php echo ( 'page' !== $type ) ? 'style="display:none"' : ''; ?>>
			<option value="0"><?php esc_html_e( '— اختر صفحة —', 'istidama' ); ?></option>
			<?php foreach ( $pages as $p ) : ?>
				<option value="<?php echo esc_attr( $p->ID ); ?>" <?php selected( $page, $p->ID ); ?>><?php echo esc_html( $p->post_title ); ?></option>
			<?php endforeach; ?>
		</select>
		<input type="text" class="istd-menu-url" placeholder="https://..." value="<?php echo esc_attr( $url ); ?>" name="<?php echo esc_attr( $key ); ?>[custom_menu_items][<?php echo esc_attr( $index ); ?>][url]" <?php echo ( 'custom' !== $type ) ? 'style="display:none"' : ''; ?> />
		<label class="istd-menu-target"><input type="checkbox" value="1" <?php checked( $target ); ?> name="<?php echo esc_attr( $key ); ?>[custom_menu_items][<?php echo esc_attr( $index ); ?>][target]" /> <?php esc_html_e( 'نافذة جديدة', 'istidama' ); ?></label>
		<button type="button" class="istd-menu-remove dashicons dashicons-trash" title="<?php esc_attr_e( 'حذف', 'istidama' ); ?>"></button>
	</div>
	<?php
}

/**
 * عرض منشئ القائمة المخصصة (repeater).
 */
function istidama_render_menu_builder() {
	$pages = get_pages( array( 'sort_column' => 'menu_order,post_title', 'post_status' => 'publish' ) );
	$items = istidama_get_option( 'custom_menu_items' );
	if ( ! is_array( $items ) ) {
		$items = array();
	}
	?>
	<style>
		.istd-menu-builder{margin-bottom:10px;}
		.istd-menu-rows{margin:14px 0;}
		.istd-menu-row{display:flex;align-items:center;gap:8px;background:#f6f8f7;border:1px solid #e3ece8;border-radius:10px;padding:10px;margin-bottom:10px;flex-wrap:wrap;}
		.istd-menu-handle{color:#9aa6a1;cursor:move;}
		.istd-menu-row input[type=text],.istd-menu-row select{padding:8px 10px;border:1.5px solid #dcdcde;border-radius:8px;font-size:13px;}
		.istd-menu-label{flex:1;min-width:140px;}
		.istd-menu-url{flex:1;min-width:160px;}
		.istd-menu-target{font-size:12px;color:#50575e;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;}
		.istd-menu-remove{background:#fff;border:1px solid #f3c2c2;color:#b32d2e;border-radius:8px;cursor:pointer;width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;}
		.istd-menu-remove:hover{background:#b32d2e;color:#fff;}
		.istd-menu-empty{color:#787c82;font-size:13px;padding:14px;text-align:center;background:#f6f8f7;border-radius:10px;border:1px dashed #cbd6d1;}
	</style>

	<div class="istd-menu-builder">
		<?php istidama_field_checkbox( 'custom_menu_enable', __( 'استخدام هذه القائمة في الموقع (بدلاً من قائمة وردبريس)', 'istidama' ) ); ?>
		<p class="istd-desc"><?php esc_html_e( 'أضِف عناصر القائمة: اختر صفحة من موقعك أو ضع رابطاً مخصصاً.', 'istidama' ); ?></p>

		<div class="istd-menu-rows" id="istdMenuRows">
			<?php
			if ( empty( $items ) ) {
				echo '<div class="istd-menu-empty">' . esc_html__( 'لا توجد عناصر بعد. اضغط "إضافة عنصر".', 'istidama' ) . '</div>';
			} else {
				foreach ( $items as $i => $item ) {
					istidama_menu_item_row( $i, $item, $pages );
				}
			}
			?>
		</div>

		<button type="button" class="button" id="istdMenuAdd"><span class="dashicons dashicons-plus-alt2" style="margin-top:4px"></span> <?php esc_html_e( 'إضافة عنصر', 'istidama' ); ?></button>

		<!-- قالب الصف للنسخ بواسطة JS -->
		<script type="text/html" id="istdMenuTemplate">
			<?php istidama_menu_item_row( '__INDEX__', array( 'type' => 'page' ), $pages ); ?>
		</script>
	</div>
	<?php
}

/**
 * عرض شاشة التفعيل عندما يكون القالب غير مفعّل.
 */
function istidama_render_activation_screen() {
	$dev = istidama_developer_info();
	?>
	<style>
		.istd-activation-wrap{max-width:620px;margin:60px auto;}
		.istd-activation-card{background:#fff;border-radius:18px;padding:48px 40px;text-align:center;box-shadow:0 20px 60px rgba(13,43,34,.15);border-top:5px solid #1b7f5a;}
		.istd-activation-icon{width:84px;height:84px;margin:0 auto 20px;border-radius:50%;background:linear-gradient(135deg,#1b7f5a,#0e5c8a);display:flex;align-items:center;justify-content:center;}
		.istd-activation-icon .dashicons{color:#fff;font-size:40px;width:40px;height:40px;}
		.istd-activation-card h1{font-size:24px;margin:0 0 10px;color:#0d2b22;}
		.istd-activation-lead{color:#6b7c76;font-size:15px;margin-bottom:28px;}
		.istd-activation-form{display:flex;flex-direction:column;gap:12px;max-width:420px;margin:0 auto 28px;text-align:start;}
		.istd-activation-form label{font-weight:600;color:#1d2327;}
		.istd-activation-form input{padding:14px 16px;border:1.5px solid #dcdcde;border-radius:10px;font-size:15px;text-align:center;letter-spacing:1px;font-family:monospace;}
		.istd-activation-form input:focus{border-color:#1b7f5a;box-shadow:0 0 0 1px #1b7f5a;outline:none;}
		.istd-activation-form .button-hero{background:#1b7f5a!important;border-color:#1b7f5a!important;color:#fff!important;border-radius:10px!important;text-align:center;height:auto;padding:12px;font-size:15px;}
		.istd-activation-form .button-hero:hover{background:#0d2b22!important;}
		.istd-dev-box{background:#f4f8f6;border-radius:12px;padding:20px;margin-top:10px;}
		.istd-dev-title{display:block;font-weight:700;color:#0d2b22;margin-bottom:12px;font-size:13px;}
		.istd-dev-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:13px;}
		.istd-dev-grid a,.istd-dev-grid span{color:#50575e;display:inline-flex;align-items:center;gap:6px;justify-content:center;text-decoration:none;}
		.istd-dev-grid .dashicons{color:#1b7f5a;font-size:18px;width:18px;height:18px;}
		@media(max-width:600px){.istd-dev-grid{grid-template-columns:1fr;}}
	</style>
	<div class="wrap istd-wrap istd-activation-wrap">
		<?php settings_errors( 'istidama_activation' ); ?>
		<div class="istd-activation-card">
			<div class="istd-activation-icon">
				<span class="dashicons dashicons-lock"></span>
			</div>
			<h1><?php esc_html_e( 'تفعيل قالب التنمية المستدامة', 'istidama' ); ?></h1>
			<p class="istd-activation-lead"><?php esc_html_e( 'لوحة التحكم مقفلة. الرجاء إدخال كود التفعيل الخاص بك لفتح كل خصائص القالب.', 'istidama' ); ?></p>

			<form method="post" action="" class="istd-activation-form">
				<?php wp_nonce_field( 'istidama_activate', 'istidama_activate_nonce' ); ?>
				<label for="istidama_activation_code"><?php esc_html_e( 'كود التفعيل', 'istidama' ); ?></label>
				<input type="text" id="istidama_activation_code" name="istidama_activation_code" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx" autocomplete="off" required />
				<button type="submit" name="istidama_activate_submit" class="button button-primary button-hero"><?php esc_html_e( 'تفعيل القالب', 'istidama' ); ?></button>
			</form>

			<div class="istd-dev-box">
				<span class="istd-dev-title"><?php esc_html_e( 'للحصول على كود التفعيل تواصل مع المطوّر', 'istidama' ); ?></span>
				<div class="istd-dev-grid">
					<span><span class="dashicons dashicons-businessperson"></span> <?php echo esc_html( $dev['name'] ); ?></span>
					<a href="mailto:<?php echo esc_attr( $dev['email'] ); ?>"><span class="dashicons dashicons-email"></span> <?php echo esc_html( $dev['email'] ); ?></a>
					<a href="<?php echo esc_url( $dev['website'] ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-admin-site"></span> <?php echo esc_html( $dev['website'] ); ?></a>
					<span><span class="dashicons dashicons-phone"></span> <?php echo esc_html( $dev['phone'] ); ?></span>
				</div>
			</div>
		</div>
	</div>
	<?php
}

/**
 * بطاقة معلومات المطوّر داخل اللوحة.
 */
function istidama_render_developer_card() {
	$dev = istidama_developer_info();
	?>
	<style>
		.istd-developer-card{margin-top:24px;background:linear-gradient(135deg,#0d2b22,#134c3a);color:#cfe3da;border-radius:14px;padding:18px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;}
		.istd-developer-info{display:flex;align-items:center;gap:14px;}
		.istd-developer-info .dashicons{font-size:34px;width:34px;height:34px;color:#f2a93b;}
		.istd-developer-info strong{display:block;color:#fff;font-size:15px;}
		.istd-developer-info span{font-size:13px;}
		.istd-developer-links{display:flex;align-items:center;gap:10px;}
		.istd-developer-links a{width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.1);color:#fff;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;}
		.istd-developer-links a:hover{background:#f2a93b;color:#2b1f00;}
		.istd-developer-links .dashicons{font-size:18px;width:18px;height:18px;}
		.istd-deactivate-form{margin:0;}
		.istd-deactivate-btn{background:transparent;border:1px solid rgba(255,255,255,.3);color:#cfe3da;border-radius:8px;padding:8px 16px;cursor:pointer;font-size:13px;transition:.2s;}
		.istd-deactivate-btn:hover{background:rgba(255,0,0,.15);border-color:rgba(255,120,120,.6);color:#fff;}
		@media(max-width:600px){.istd-developer-card{flex-direction:column;align-items:stretch;text-align:center;}.istd-developer-links{justify-content:center;}}
	</style>
	<div class="istd-developer-card">
		<div class="istd-developer-info">
			<span class="dashicons dashicons-superhero"></span>
			<div>
				<strong><?php esc_html_e( 'تطوير وتصميم', 'istidama' ); ?></strong>
				<span><?php echo esc_html( $dev['name'] ); ?> — <?php esc_html_e( 'الإصدار', 'istidama' ); ?> <?php echo esc_html( $dev['version'] ); ?></span>
			</div>
		</div>
		<div class="istd-developer-links">
			<a href="mailto:<?php echo esc_attr( $dev['email'] ); ?>"><span class="dashicons dashicons-email"></span></a>
			<a href="<?php echo esc_url( $dev['website'] ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-admin-site"></span></a>
			<form method="post" action="" class="istd-deactivate-form" onsubmit="return confirm('<?php echo esc_js( __( 'هل تريد إلغاء تفعيل القالب؟', 'istidama' ) ); ?>');">
				<?php wp_nonce_field( 'istidama_deactivate', 'istidama_deactivate_nonce' ); ?>
				<button type="submit" name="istidama_deactivate_submit" class="istd-deactivate-btn"><?php esc_html_e( 'إلغاء التفعيل', 'istidama' ); ?></button>
			</form>
		</div>
	</div>
	<?php
}

/**
 * عرض صفحة اللوحة.
 */
function istidama_render_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// بوابة التفعيل: لا تعمل اللوحة إلا بعد إدخال الكود.
	if ( ! istidama_is_activated() ) {
		istidama_render_activation_screen();
		return;
	}

	$tabs = array(
		'general'  => array( 'إعدادات عامة', 'dashicons-admin-generic' ),
		'colors'   => array( 'الألوان', 'dashicons-art' ),
		'text'     => array( 'ألوان النصوص', 'dashicons-editor-textcolor' ),
		'typo'     => array( 'الخطوط', 'dashicons-editor-spellcheck' ),
		'hero'     => array( 'القسم الرئيسي', 'dashicons-cover-image' ),
		'about'    => array( 'من نحن', 'dashicons-groups' ),
		'stats'    => array( 'الإحصائيات', 'dashicons-chart-bar' ),
		'goals'    => array( 'الأهداف', 'dashicons-awards' ),
		'projects' => array( 'المشاريع', 'dashicons-portfolio' ),
		'blog'     => array( 'المقالات', 'dashicons-admin-post' ),
		'menu'     => array( 'القائمة', 'dashicons-menu' ),
		'contact'  => array( 'التواصل', 'dashicons-email' ),
		'social'   => array( 'السوشيال ميديا', 'dashicons-share' ),
		'footer'   => array( 'الفوتر', 'dashicons-align-center' ),
		'features' => array( 'مميزات متقدمة', 'dashicons-superhero' ),
		'tools'    => array( 'الأدوات', 'dashicons-admin-tools' ),
	);
	?>
	<div class="wrap istd-wrap">
		<div class="istd-header">
			<div class="istd-header-brand">
				<span class="dashicons dashicons-admin-customizer"></span>
				<div>
					<h1><?php esc_html_e( 'إعدادات قالب التنمية المستدامة', 'istidama' ); ?></h1>
					<p><?php esc_html_e( 'تحكّم كامل في محتوى وألوان موقعك من مكان واحد.', 'istidama' ); ?></p>
				</div>
			</div>
		</div>

		<?php settings_errors(); ?>

		<form method="post" action="options.php" class="istd-form">
			<?php settings_fields( 'istidama_options_group' ); ?>

			<div class="istd-layout">
				<ul class="istd-tabs">
					<?php foreach ( $tabs as $id => $tab ) : ?>
						<li>
							<a href="#tab-<?php echo esc_attr( $id ); ?>" class="istd-tab-link" data-tab="<?php echo esc_attr( $id ); ?>">
								<span class="dashicons <?php echo esc_attr( $tab[1] ); ?>"></span>
								<?php echo esc_html( $tab[0] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="istd-panels">

					<!-- عام -->
					<div class="istd-panel" id="tab-general">
						<h2><?php esc_html_e( 'إعدادات عامة', 'istidama' ); ?></h2>
						<?php
						istidama_field_media( 'logo_id', __( 'شعار الموقع', 'istidama' ), __( 'يظهر في الهيدر. الحجم المقترح 240×80.', 'istidama' ) );
						istidama_field_text( 'logo_height', __( 'ارتفاع شعار الهيدر (بكسل)', 'istidama' ), __( 'يتحكم في حجم الشعار داخل شريط التنقل. الافتراضي 56.', 'istidama' ), 'number' );
						istidama_field_text( 'site_tagline', __( 'الوصف المختصر', 'istidama' ) );
						istidama_field_text( 'topbar_email', __( 'البريد (الشريط العلوي)', 'istidama' ) );
						istidama_field_text( 'topbar_phone', __( 'الهاتف (الشريط العلوي)', 'istidama' ) );
						?>
					</div>

					<!-- الألوان -->
					<div class="istd-panel" id="tab-colors">
						<h2><?php esc_html_e( 'ألوان القالب', 'istidama' ); ?></h2>
						<?php
						istidama_field_color( 'primary_color', __( 'اللون الأساسي', 'istidama' ), __( 'الأخضر — يمثل الاستدامة والبيئة.', 'istidama' ) );
						istidama_field_color( 'secondary_color', __( 'اللون الثانوي', 'istidama' ), __( 'الأزرق — يمثل المياه والثقة.', 'istidama' ) );
						istidama_field_color( 'accent_color', __( 'لون التمييز', 'istidama' ), __( 'يُستخدم للأزرار والعناصر المميزة.', 'istidama' ) );
						istidama_field_color( 'dark_color', __( 'اللون الداكن', 'istidama' ), __( 'خلفيات الإحصائيات والفوتر.', 'istidama' ) );
						?>
					</div>

					<!-- ألوان النصوص -->
					<div class="istd-panel" id="tab-text">
						<h2><?php esc_html_e( 'ألوان النصوص', 'istidama' ); ?></h2>
						<p class="istd-desc"><?php esc_html_e( 'تحكّم في لون كل نوع نص في القالب.', 'istidama' ); ?></p>
						<div class="istd-row">
							<?php
							istidama_field_color( 'heading_color', __( 'لون العناوين', 'istidama' ) );
							istidama_field_color( 'text_color', __( 'لون النص العادي', 'istidama' ) );
							?>
						</div>
						<div class="istd-row">
							<?php
							istidama_field_color( 'muted_color', __( 'لون النص الباهت/الثانوي', 'istidama' ) );
							istidama_field_color( 'link_color', __( 'لون الروابط', 'istidama' ) );
							?>
						</div>
						<div class="istd-row">
							<?php
							istidama_field_color( 'link_hover_color', __( 'لون الرابط عند المرور', 'istidama' ) );
							istidama_field_color( 'hero_text_color', __( 'لون نص القسم الرئيسي', 'istidama' ) );
							?>
						</div>
						<div class="istd-row">
							<?php
							istidama_field_color( 'footer_text_color', __( 'لون نص الفوتر', 'istidama' ) );
							istidama_field_color( 'footer_head_color', __( 'لون عناوين الفوتر', 'istidama' ) );
							?>
						</div>
					</div>

					<!-- الخطوط -->
					<div class="istd-panel" id="tab-typo">
						<h2><?php esc_html_e( 'الخطوط والطباعة', 'istidama' ); ?></h2>
						<?php
						istidama_field_select( 'font_family', __( 'نوع الخط', 'istidama' ), istidama_font_choices(), __( 'خطوط عربية من Google Fonts.', 'istidama' ) );
						echo '<div class="istd-row">';
						istidama_field_text( 'base_font_size', __( 'حجم الخط الأساسي (بكسل)', 'istidama' ), __( 'الافتراضي 16.', 'istidama' ), 'number' );
						istidama_field_select( 'heading_weight', __( 'سُمك العناوين', 'istidama' ), array(
							'600' => __( 'عادي', 'istidama' ),
							'700' => __( 'عريض', 'istidama' ),
							'800' => __( 'عريض جداً', 'istidama' ),
							'900' => __( 'أسود', 'istidama' ),
						) );
						echo '</div>';
						?>
					</div>

					<!-- الهيرو -->
					<div class="istd-panel" id="tab-hero">
						<h2><?php esc_html_e( 'القسم الرئيسي (Hero)', 'istidama' ); ?></h2>
						<?php
						istidama_field_checkbox( 'hero_enable', __( 'تفعيل القسم', 'istidama' ) );
						istidama_field_text( 'hero_title', __( 'العنوان الرئيسي', 'istidama' ) );
						istidama_field_textarea( 'hero_subtitle', __( 'النص التعريفي', 'istidama' ) );
						istidama_field_media( 'hero_image_id', __( 'صورة الخلفية', 'istidama' ) );
						echo '<div class="istd-row">';
						istidama_field_text( 'hero_btn1_text', __( 'نص الزر الأول', 'istidama' ) );
						istidama_field_text( 'hero_btn1_url', __( 'رابط الزر الأول', 'istidama' ) );
						echo '</div><div class="istd-row">';
						istidama_field_text( 'hero_btn2_text', __( 'نص الزر الثاني', 'istidama' ) );
						istidama_field_text( 'hero_btn2_url', __( 'رابط الزر الثاني', 'istidama' ) );
						echo '</div>';
						?>
					</div>

					<!-- من نحن -->
					<div class="istd-panel" id="tab-about">
						<h2><?php esc_html_e( 'قسم من نحن', 'istidama' ); ?></h2>
						<?php
						istidama_field_checkbox( 'about_enable', __( 'تفعيل القسم', 'istidama' ) );
						istidama_field_text( 'about_title', __( 'العنوان', 'istidama' ) );
						istidama_field_textarea( 'about_text', __( 'النص', 'istidama' ) );
						istidama_field_media( 'about_image_id', __( 'الصورة', 'istidama' ) );
						echo '<div class="istd-row">';
						istidama_field_text( 'about_feature_1', __( 'ميزة 1', 'istidama' ) );
						istidama_field_text( 'about_feature_2', __( 'ميزة 2', 'istidama' ) );
						echo '</div><div class="istd-row">';
						istidama_field_text( 'about_feature_3', __( 'ميزة 3', 'istidama' ) );
						istidama_field_text( 'about_feature_4', __( 'ميزة 4', 'istidama' ) );
						echo '</div>';
						?>
					</div>

					<!-- إحصائيات -->
					<div class="istd-panel" id="tab-stats">
						<h2><?php esc_html_e( 'قسم الإحصائيات', 'istidama' ); ?></h2>
						<?php
						istidama_field_checkbox( 'stats_enable', __( 'تفعيل القسم', 'istidama' ) );
						for ( $i = 1; $i <= 4; $i++ ) {
							echo '<div class="istd-row">';
							istidama_field_text( "stat{$i}_number", sprintf( __( 'الرقم %d', 'istidama' ), $i ) );
							istidama_field_text( "stat{$i}_label", sprintf( __( 'الوصف %d', 'istidama' ), $i ) );
							echo '</div>';
						}
						?>
					</div>

					<!-- الأهداف -->
					<div class="istd-panel" id="tab-goals">
						<h2><?php esc_html_e( 'أهداف التنمية المستدامة', 'istidama' ); ?></h2>
						<?php
						istidama_field_checkbox( 'goals_enable', __( 'تفعيل القسم', 'istidama' ) );
						istidama_field_text( 'goals_title', __( 'العنوان', 'istidama' ) );
						istidama_field_text( 'goals_subtitle', __( 'الوصف', 'istidama' ) );
						?>
						<h3 class="istd-subhead"><?php esc_html_e( 'روابط الأهداف', 'istidama' ); ?></h3>
						<p class="istd-desc"><?php esc_html_e( 'أضِف رابطاً لكل هدف؛ عند النقر على الهدف ينتقل الزائر إليه. اترك الحقل فارغاً لجعل الهدف غير قابل للنقر.', 'istidama' ); ?></p>
						<?php
						$goals_list = function_exists( 'istidama_sdg_goals' ) ? istidama_sdg_goals() : array();
						foreach ( $goals_list as $goal ) {
							/* translators: 1: goal number, 2: goal name. */
							$label = sprintf( __( '%1$d. %2$s', 'istidama' ), $goal[0], $goal[1] );
							istidama_field_text( 'goal_link_' . $goal[0], $label );
						}
						?>
					</div>

					<!-- المشاريع -->
					<div class="istd-panel" id="tab-projects">
						<h2><?php esc_html_e( 'قسم المشاريع', 'istidama' ); ?></h2>
						<?php
						istidama_field_checkbox( 'projects_enable', __( 'تفعيل القسم', 'istidama' ) );
						istidama_field_text( 'projects_title', __( 'العنوان', 'istidama' ) );
						istidama_field_text( 'projects_subtitle', __( 'الوصف', 'istidama' ) );
						istidama_field_text( 'projects_count', __( 'عدد المشاريع المعروضة', 'istidama' ), '', 'number' );
						?>
						<p class="istd-desc"><?php esc_html_e( 'أضِف المشاريع من قائمة "المشاريع" في لوحة التحكم.', 'istidama' ); ?></p>
					</div>

					<!-- المقالات -->
					<div class="istd-panel" id="tab-blog">
						<h2><?php esc_html_e( 'قسم المقالات', 'istidama' ); ?></h2>
						<?php
						istidama_field_checkbox( 'blog_enable', __( 'إظهار قسم المقالات في الرئيسية', 'istidama' ) );
						istidama_field_text( 'blog_title', __( 'العنوان', 'istidama' ) );
						istidama_field_text( 'blog_subtitle', __( 'الوصف', 'istidama' ) );
						echo '<div class="istd-row">';
						istidama_field_text( 'blog_count', __( 'عدد المقالات المعروضة', 'istidama' ), '', 'number' );
						istidama_field_category( 'blog_category', __( 'عرض تصنيف معيّن فقط', 'istidama' ), __( 'اختر "كل التصنيفات" لعرض كل المقالات.', 'istidama' ) );
						echo '</div>';
						istidama_field_text( 'blog_btn_text', __( 'نص زر «كل المقالات»', 'istidama' ) );
						?>
					</div>

					<!-- القائمة -->
					<div class="istd-panel" id="tab-menu">
						<h2><?php esc_html_e( 'إعدادات القائمة الرئيسية', 'istidama' ); ?></h2>

						<?php istidama_render_menu_builder(); ?>

						<h3 class="istd-subhead"><?php esc_html_e( 'رابط المقالات', 'istidama' ); ?></h3>
						<?php
						istidama_field_checkbox( 'menu_show_blog', __( 'إظهار رابط المقالات تلقائياً', 'istidama' ) );
						istidama_field_text( 'menu_blog_label', __( 'اسم رابط المقالات', 'istidama' ) );
						?>

						<h3 class="istd-subhead"><?php esc_html_e( 'القائمة الأصلية في وردبريس', 'istidama' ); ?></h3>
						<p class="istd-desc"><?php esc_html_e( 'لمزيد من التحكم المتقدم (قوائم منسدلة، تصنيفات...) يمكنك استخدام نظام القوائم في وردبريس.', 'istidama' ); ?></p>
						<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button"><?php esc_html_e( 'فتح المظهر > القوائم', 'istidama' ); ?></a>
					</div>

					<!-- التواصل -->
					<div class="istd-panel" id="tab-contact">
						<h2><?php esc_html_e( 'قسم التواصل', 'istidama' ); ?></h2>
						<?php
						istidama_field_checkbox( 'contact_enable', __( 'تفعيل القسم', 'istidama' ) );
						istidama_field_text( 'contact_title', __( 'العنوان', 'istidama' ) );
						istidama_field_text( 'contact_address', __( 'العنوان الجغرافي', 'istidama' ) );
						istidama_field_text( 'contact_email', __( 'البريد الإلكتروني', 'istidama' ) );
						istidama_field_text( 'contact_phone', __( 'رقم الهاتف', 'istidama' ) );
						istidama_field_textarea( 'contact_map', __( 'كود خريطة جوجل (iframe)', 'istidama' ), __( 'الصق كود التضمين من خرائط جوجل.', 'istidama' ) );
						?>
					</div>

					<!-- السوشيال -->
					<div class="istd-panel" id="tab-social">
						<h2><?php esc_html_e( 'روابط التواصل الاجتماعي', 'istidama' ); ?></h2>
						<?php
						istidama_field_text( 'social_facebook', 'Facebook' );
						istidama_field_text( 'social_twitter', 'X / Twitter' );
						istidama_field_text( 'social_instagram', 'Instagram' );
						istidama_field_text( 'social_linkedin', 'LinkedIn' );
						istidama_field_text( 'social_youtube', 'YouTube' );
						?>
					</div>

					<!-- الفوتر -->
					<div class="istd-panel" id="tab-footer">
						<h2><?php esc_html_e( 'إعدادات الفوتر', 'istidama' ); ?></h2>
						<?php
						istidama_field_media( 'footer_logo_id', __( 'شعار الفوتر', 'istidama' ), __( 'شعار مستقل خاص بالفوتر. لو تركته فارغاً سيُستخدم شعار الموقع تلقائياً.', 'istidama' ) );
						istidama_field_text( 'footer_logo_height', __( 'ارتفاع شعار الفوتر (بكسل)', 'istidama' ), __( 'الافتراضي 50.', 'istidama' ), 'number' );
						istidama_field_textarea( 'footer_about', __( 'نبذة الفوتر', 'istidama' ) );
						istidama_field_text( 'footer_copyright', __( 'نص حقوق النشر', 'istidama' ) );
						?>
					</div>

					<!-- مميزات متقدمة -->
					<div class="istd-panel" id="tab-features">
						<h2><?php esc_html_e( 'مميزات متقدمة', 'istidama' ); ?></h2>

						<h3 class="istd-subhead"><?php esc_html_e( 'عناصر الواجهة', 'istidama' ); ?></h3>
						<?php
						istidama_field_checkbox( 'sticky_header', __( 'تثبيت الهيدر عند التمرير', 'istidama' ) );
						istidama_field_checkbox( 'enable_back_to_top', __( 'إظهار زر العودة للأعلى', 'istidama' ) );
						istidama_field_checkbox( 'enable_preloader', __( 'تفعيل شاشة التحميل (Preloader)', 'istidama' ) );
						?>

						<h3 class="istd-subhead"><?php esc_html_e( 'زر واتساب العائم', 'istidama' ); ?></h3>
						<?php
						istidama_field_checkbox( 'enable_whatsapp', __( 'تفعيل زر واتساب', 'istidama' ) );
						echo '<div class="istd-row">';
						istidama_field_text( 'whatsapp_number', __( 'رقم واتساب (بصيغة دولية)', 'istidama' ), __( 'مثال: 9665xxxxxxxx', 'istidama' ) );
						istidama_field_text( 'whatsapp_text', __( 'رسالة افتراضية', 'istidama' ) );
						echo '</div>';
						?>

						<h3 class="istd-subhead"><?php esc_html_e( 'شريط الكوكيز', 'istidama' ); ?></h3>
						<?php
						istidama_field_checkbox( 'enable_cookie', __( 'إظهار إشعار ملفات تعريف الارتباط', 'istidama' ) );
						istidama_field_textarea( 'cookie_text', __( 'نص الإشعار', 'istidama' ) );
						?>

						<h3 class="istd-subhead"><?php esc_html_e( 'وضع الصيانة', 'istidama' ); ?></h3>
						<?php
						istidama_field_checkbox( 'maintenance_mode', __( 'تفعيل وضع الصيانة (يظهر للزوار فقط)', 'istidama' ) );
						istidama_field_textarea( 'maintenance_msg', __( 'رسالة الصيانة', 'istidama' ) );
						?>

						<h3 class="istd-subhead"><?php esc_html_e( 'أكواد وتخصيص', 'istidama' ); ?></h3>
						<?php
						istidama_field_textarea( 'header_code', __( 'كود الهيدر (Analytics / head)', 'istidama' ), __( 'يُطبع قبل إغلاق <head>. مناسب لجوجل أناليتكس.', 'istidama' ) );
						istidama_field_textarea( 'footer_code', __( 'كود الفوتر', 'istidama' ), __( 'يُطبع قبل إغلاق <body>.', 'istidama' ) );
						istidama_field_textarea( 'custom_css', __( 'CSS مخصص', 'istidama' ), __( 'أضف تنسيقاتك الخاصة هنا.', 'istidama' ) );
						?>
					</div>

					<!-- الأدوات -->
					<div class="istd-panel" id="tab-tools">
						<h2><?php esc_html_e( 'أدوات الإعدادات', 'istidama' ); ?></h2>

						<div class="istd-tool-box istd-tool-cache">
							<h3><span class="dashicons dashicons-update" style="margin-top:3px"></span> <?php esc_html_e( 'مسح الكاش', 'istidama' ); ?></h3>
							<p class="istd-desc"><?php esc_html_e( 'يحدّث ملفات التصميم (CSS/JS) فوراً ويمسح كاش وردبريس وإضافات الكاش. استخدمه إذا لم تظهر تعديلاتك على الموقع.', 'istidama' ); ?></p>
							<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=istidama-options&istidama_clearcache=1#tab-tools' ), 'istidama_clearcache', 'istidama_clearcache_nonce' ) ); ?>" class="button button-primary"><?php esc_html_e( 'مسح الكاش الآن', 'istidama' ); ?></a>
						</div>

						<div class="istd-tool-box">
							<h3><?php esc_html_e( 'تصدير الإعدادات', 'istidama' ); ?></h3>
							<p class="istd-desc"><?php esc_html_e( 'احفظ نسخة احتياطية من كل إعدادات القالب كملف.', 'istidama' ); ?></p>
							<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=istidama-options&istidama_export=1' ), 'istidama_export', 'istidama_export_nonce' ) ); ?>" class="button"><?php esc_html_e( 'تنزيل ملف الإعدادات', 'istidama' ); ?></a>
						</div>

						<div class="istd-tool-box">
							<h3><?php esc_html_e( 'استيراد الإعدادات', 'istidama' ); ?></h3>
							<p class="istd-desc"><?php esc_html_e( 'الصق محتوى ملف الإعدادات (JSON) هنا لاستعادتها.', 'istidama' ); ?></p>
							<textarea name="istidama_import_data" form="istdImportForm" rows="5" class="large-text" placeholder='{"primary_color":"#1b7f5a", ...}'></textarea>
							<p><button type="submit" name="istidama_import_submit" form="istdImportForm" class="button"><?php esc_html_e( 'استيراد', 'istidama' ); ?></button></p>
						</div>

						<div class="istd-tool-box istd-tool-danger">
							<h3><?php esc_html_e( 'إعادة الضبط', 'istidama' ); ?></h3>
							<p class="istd-desc"><?php esc_html_e( 'إعادة كل الإعدادات للقيم الافتراضية (لا يؤثر على التفعيل).', 'istidama' ); ?></p>
							<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=istidama-options&istidama_reset=1#tab-tools' ), 'istidama_reset', 'istidama_reset_nonce' ) ); ?>" class="button button-link-delete" onclick="return confirm('<?php echo esc_js( __( 'هل أنت متأكد من إعادة ضبط كل الإعدادات؟', 'istidama' ) ); ?>');"><?php esc_html_e( 'إعادة الضبط للافتراضي', 'istidama' ); ?></a>
						</div>
					</div>

				</div>
			</div>

			<div class="istd-actions">
				<?php submit_button( __( 'حفظ الإعدادات', 'istidama' ), 'primary large', 'submit', false ); ?>
			</div>
		</form>

		<?php // فورم الاستيراد منفصل تماماً عن فورم الإعدادات لتجنّب تداخل النماذج. ?>
		<form id="istdImportForm" method="post" action="">
			<?php wp_nonce_field( 'istidama_import', 'istidama_import_nonce' ); ?>
		</form>

		<?php istidama_render_developer_card(); ?>
	</div>
	<?php
}
