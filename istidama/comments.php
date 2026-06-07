<?php
/**
 * Comments template.
 *
 * @package Istidama
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h3 class="comments-title">
			<?php
			$count = get_comments_number();
			printf( esc_html( _n( '%s تعليق', '%s تعليقات', $count, 'istidama' ) ), number_format_i18n( $count ) );
			?>
		</h3>
		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
				'avatar_size'=> 50,
			) );
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'        => __( 'أضف تعليقاً', 'istidama' ),
		'label_submit'       => __( 'إرسال التعليق', 'istidama' ),
		'class_submit'       => 'btn btn-primary',
	) );
	?>
</div>
