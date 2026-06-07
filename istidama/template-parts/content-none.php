<?php
/**
 * عند عدم وجود محتوى.
 *
 * @package Istidama
 */
?>
<section class="no-results">
	<h2><?php esc_html_e( 'لا توجد نتائج', 'istidama' ); ?></h2>
	<p><?php esc_html_e( 'عذراً، لم نعثر على ما تبحث عنه. جرّب البحث بكلمات أخرى.', 'istidama' ); ?></p>
	<?php get_search_form(); ?>
</section>
