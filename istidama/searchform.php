<?php
/**
 * Search form.
 *
 * @package Istidama
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="s"><?php esc_html_e( 'بحث', 'istidama' ); ?></label>
	<input type="search" id="s" class="search-field" placeholder="<?php esc_attr_e( 'ابحث هنا...', 'istidama' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
	<button type="submit" class="search-submit"><?php echo istidama_icon( 'arrow', 18 ); ?></button>
</form>
