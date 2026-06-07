<?php
/**
 * أنواع المحتوى المخصصة: المشاريع والفريق.
 *
 * @package Istidama
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * تسجيل نوع المحتوى: المشاريع.
 */
function istidama_register_projects() {
	$labels = array(
		'name'               => __( 'المشاريع', 'istidama' ),
		'singular_name'      => __( 'مشروع', 'istidama' ),
		'add_new'            => __( 'إضافة مشروع', 'istidama' ),
		'add_new_item'       => __( 'إضافة مشروع جديد', 'istidama' ),
		'edit_item'          => __( 'تعديل المشروع', 'istidama' ),
		'new_item'           => __( 'مشروع جديد', 'istidama' ),
		'view_item'          => __( 'عرض المشروع', 'istidama' ),
		'search_items'       => __( 'بحث في المشاريع', 'istidama' ),
		'not_found'          => __( 'لا توجد مشاريع', 'istidama' ),
		'menu_name'          => __( 'المشاريع', 'istidama' ),
	);

	register_post_type( 'istidama_project', array(
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-portfolio',
		'menu_position'=> 25,
		'rewrite'      => array( 'slug' => 'projects' ),
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
	) );

	register_taxonomy( 'project_category', 'istidama_project', array(
		'labels'       => array(
			'name'          => __( 'تصنيفات المشاريع', 'istidama' ),
			'singular_name' => __( 'تصنيف', 'istidama' ),
		),
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'project-category' ),
	) );
}
add_action( 'init', 'istidama_register_projects' );

/**
 * تسجيل نوع المحتوى: الفريق.
 */
function istidama_register_team() {
	$labels = array(
		'name'          => __( 'فريق العمل', 'istidama' ),
		'singular_name' => __( 'عضو', 'istidama' ),
		'add_new'       => __( 'إضافة عضو', 'istidama' ),
		'add_new_item'  => __( 'إضافة عضو جديد', 'istidama' ),
		'edit_item'     => __( 'تعديل العضو', 'istidama' ),
		'menu_name'     => __( 'فريق العمل', 'istidama' ),
	);

	register_post_type( 'istidama_team', array(
		'labels'      => $labels,
		'public'      => true,
		'has_archive' => false,
		'menu_icon'   => 'dashicons-groups',
		'menu_position' => 26,
		'rewrite'     => array( 'slug' => 'team' ),
		'supports'    => array( 'title', 'editor', 'thumbnail' ),
		'show_in_rest'=> true,
	) );
}
add_action( 'init', 'istidama_register_team' );

/**
 * صناديق الحقول المخصصة.
 */
function istidama_add_meta_boxes() {
	add_meta_box(
		'istidama_project_details',
		__( 'تفاصيل المشروع', 'istidama' ),
		'istidama_project_meta_box',
		'istidama_project',
		'normal',
		'high'
	);
	add_meta_box(
		'istidama_team_details',
		__( 'بيانات العضو', 'istidama' ),
		'istidama_team_meta_box',
		'istidama_team',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'istidama_add_meta_boxes' );

/**
 * محتوى صندوق تفاصيل المشروع.
 */
function istidama_project_meta_box( $post ) {
	wp_nonce_field( 'istidama_save_meta', 'istidama_meta_nonce' );
	$location = get_post_meta( $post->ID, '_istidama_location', true );
	$year     = get_post_meta( $post->ID, '_istidama_year', true );
	$status   = get_post_meta( $post->ID, '_istidama_status', true );
	$progress = get_post_meta( $post->ID, '_istidama_progress', true );
	?>
	<div class="istidama-metabox">
		<p>
			<label><strong><?php esc_html_e( 'الموقع', 'istidama' ); ?></strong></label>
			<input type="text" name="istidama_location" value="<?php echo esc_attr( $location ); ?>" class="widefat" />
		</p>
		<p>
			<label><strong><?php esc_html_e( 'السنة', 'istidama' ); ?></strong></label>
			<input type="text" name="istidama_year" value="<?php echo esc_attr( $year ); ?>" class="widefat" />
		</p>
		<p>
			<label><strong><?php esc_html_e( 'الحالة', 'istidama' ); ?></strong></label>
			<select name="istidama_status" class="widefat">
				<option value="ongoing" <?php selected( $status, 'ongoing' ); ?>><?php esc_html_e( 'جارٍ', 'istidama' ); ?></option>
				<option value="completed" <?php selected( $status, 'completed' ); ?>><?php esc_html_e( 'منجز', 'istidama' ); ?></option>
				<option value="planned" <?php selected( $status, 'planned' ); ?>><?php esc_html_e( 'مخطط له', 'istidama' ); ?></option>
			</select>
		</p>
		<p>
			<label><strong><?php esc_html_e( 'نسبة الإنجاز (%)', 'istidama' ); ?></strong></label>
			<input type="number" min="0" max="100" name="istidama_progress" value="<?php echo esc_attr( $progress ); ?>" class="widefat" />
		</p>
	</div>
	<?php
}

/**
 * محتوى صندوق بيانات العضو.
 */
function istidama_team_meta_box( $post ) {
	wp_nonce_field( 'istidama_save_meta', 'istidama_meta_nonce' );
	$role     = get_post_meta( $post->ID, '_istidama_role', true );
	$linkedin = get_post_meta( $post->ID, '_istidama_linkedin', true );
	$twitter  = get_post_meta( $post->ID, '_istidama_twitter', true );
	?>
	<div class="istidama-metabox">
		<p>
			<label><strong><?php esc_html_e( 'المنصب', 'istidama' ); ?></strong></label>
			<input type="text" name="istidama_role" value="<?php echo esc_attr( $role ); ?>" class="widefat" />
		</p>
		<p>
			<label><strong>LinkedIn</strong></label>
			<input type="url" name="istidama_linkedin" value="<?php echo esc_attr( $linkedin ); ?>" class="widefat" />
		</p>
		<p>
			<label><strong>X / Twitter</strong></label>
			<input type="url" name="istidama_twitter" value="<?php echo esc_attr( $twitter ); ?>" class="widefat" />
		</p>
	</div>
	<?php
}

/**
 * حفظ الحقول المخصصة.
 */
function istidama_save_meta( $post_id ) {
	if ( ! isset( $_POST['istidama_meta_nonce'] ) || ! wp_verify_nonce( $_POST['istidama_meta_nonce'], 'istidama_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'istidama_location' => '_istidama_location',
		'istidama_year'     => '_istidama_year',
		'istidama_status'   => '_istidama_status',
		'istidama_progress' => '_istidama_progress',
		'istidama_role'     => '_istidama_role',
		'istidama_linkedin' => '_istidama_linkedin',
		'istidama_twitter'  => '_istidama_twitter',
	);

	foreach ( $fields as $field => $meta_key ) {
		if ( isset( $_POST[ $field ] ) ) {
			$value = $_POST[ $field ];
			if ( false !== strpos( $field, 'linkedin' ) || false !== strpos( $field, 'twitter' ) ) {
				$value = esc_url_raw( $value );
			} else {
				$value = sanitize_text_field( $value );
			}
			update_post_meta( $post_id, $meta_key, $value );
		}
	}
}
add_action( 'save_post', 'istidama_save_meta' );

/**
 * أعمدة مخصصة في قائمة المشاريع.
 */
function istidama_project_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['istidama_status']   = __( 'الحالة', 'istidama' );
			$new['istidama_progress'] = __( 'الإنجاز', 'istidama' );
		}
	}
	return $new;
}
add_filter( 'manage_istidama_project_posts_columns', 'istidama_project_columns' );

function istidama_project_column_content( $column, $post_id ) {
	if ( 'istidama_status' === $column ) {
		$status = get_post_meta( $post_id, '_istidama_status', true );
		$map    = array( 'ongoing' => 'جارٍ', 'completed' => 'منجز', 'planned' => 'مخطط له' );
		echo esc_html( isset( $map[ $status ] ) ? $map[ $status ] : '—' );
	}
	if ( 'istidama_progress' === $column ) {
		$p = get_post_meta( $post_id, '_istidama_progress', true );
		echo $p ? esc_html( $p . '%' ) : '—';
	}
}
add_action( 'manage_istidama_project_posts_custom_column', 'istidama_project_column_content', 10, 2 );

/**
 * تفريغ الروابط الدائمة عند التفعيل.
 */
function istidama_flush_rewrites() {
	istidama_register_projects();
	istidama_register_team();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'istidama_flush_rewrites' );
