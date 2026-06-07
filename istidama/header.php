<?php
/**
 * Header template.
 *
 * @package Istidama
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'تخطّ إلى المحتوى', 'istidama' ); ?></a>

<div id="page" class="site">

	<!-- الشريط العلوي -->
	<div class="topbar">
		<div class="container topbar-inner">
			<div class="topbar-contact">
				<?php if ( istidama_get_option( 'topbar_email' ) ) : ?>
					<a href="mailto:<?php echo esc_attr( istidama_get_option( 'topbar_email' ) ); ?>"><?php echo istidama_icon( 'mail', 16 ); ?> <?php echo esc_html( istidama_get_option( 'topbar_email' ) ); ?></a>
				<?php endif; ?>
				<?php if ( istidama_get_option( 'topbar_phone' ) ) : ?>
					<a href="tel:<?php echo esc_attr( istidama_get_option( 'topbar_phone' ) ); ?>"><?php echo istidama_icon( 'phone', 16 ); ?> <?php echo esc_html( istidama_get_option( 'topbar_phone' ) ); ?></a>
				<?php endif; ?>
			</div>
			<div class="topbar-social">
				<?php istidama_social_links(); ?>
			</div>
		</div>
	</div>

	<!-- الهيدر -->
	<header id="masthead" class="site-header">
		<div class="container header-inner">
			<div class="site-branding">
				<?php
				$logo_id = istidama_get_option( 'logo_id' );
				if ( $logo_id ) {
					$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
					printf(
						'<a href="%1$s" class="custom-logo-link"><img src="%2$s" alt="%3$s" class="custom-logo" /></a>',
						esc_url( home_url( '/' ) ),
						esc_url( $logo_url ),
						esc_attr( get_bloginfo( 'name' ) )
					);
				} else {
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-title-link">
						<?php echo istidama_icon( 'leaf', 32 ); ?>
						<span class="site-title"><?php bloginfo( 'name' ); ?></span>
					</a>
					<?php
				}
				?>
			</div>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'istidama' ); ?>">
				<?php
				if ( istidama_has_custom_menu() ) {
					istidama_render_custom_menu();
				} else {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => 'istidama_default_menu',
					) );
				}
				?>
			</nav>

			<div class="header-cta">
				<?php echo istidama_button( __( 'تبرّع الآن', 'istidama' ), '#contact', 'accent' ); ?>
			</div>

			<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
				<span class="bar"></span>
				<span class="bar"></span>
				<span class="bar"></span>
			</button>
		</div>
	</header>

	<div id="content" class="site-content">
