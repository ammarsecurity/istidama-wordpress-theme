<?php
/**
 * 404 template.
 *
 * @package Istidama
 */

get_header();
?>

<div class="container error-404-wrap">
	<div class="error-404">
		<span class="error-code">404</span>
		<h1><?php esc_html_e( 'الصفحة غير موجودة', 'istidama' ); ?></h1>
		<p><?php esc_html_e( 'عذراً، الصفحة التي تبحث عنها غير متوفرة أو تم نقلها.', 'istidama' ); ?></p>
		<?php get_search_form(); ?>
		<?php echo istidama_button( __( 'العودة للرئيسية', 'istidama' ), home_url( '/' ), 'primary' ); ?>
	</div>
</div>

<?php
get_footer();
