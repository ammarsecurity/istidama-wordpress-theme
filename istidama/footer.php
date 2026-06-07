<?php
/**
 * Footer template.
 *
 * @package Istidama
 */
?>
	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="footer-main">
			<div class="container footer-grid">
				<div class="footer-col footer-about">
					<?php
					$footer_logo_id = istidama_get_option( 'footer_logo_id' );
					$logo_id        = $footer_logo_id ? $footer_logo_id : istidama_get_option( 'logo_id' );
					if ( $logo_id ) {
						printf( '<img src="%s" alt="%s" class="footer-logo" />', esc_url( wp_get_attachment_image_url( $logo_id, 'full' ) ), esc_attr( get_bloginfo( 'name' ) ) );
					} else {
						echo '<div class="footer-brand">' . istidama_icon( 'leaf', 28 ) . '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span></div>';
					}
					?>
					<p><?php echo esc_html( istidama_get_option( 'footer_about' ) ); ?></p>
					<?php istidama_social_links(); ?>
				</div>

				<div class="footer-col">
					<h4 class="widget-title"><?php esc_html_e( 'روابط سريعة', 'istidama' ); ?></h4>
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-menu', 'depth' => 1 ) );
					} else {
						echo '<ul class="footer-menu">';
						echo '<li><a href="#about">' . esc_html__( 'من نحن', 'istidama' ) . '</a></li>';
						echo '<li><a href="#goals">' . esc_html__( 'الأهداف', 'istidama' ) . '</a></li>';
						echo '<li><a href="#projects">' . esc_html__( 'المشاريع', 'istidama' ) . '</a></li>';
						echo '<li><a href="#contact">' . esc_html__( 'تواصل معنا', 'istidama' ) . '</a></li>';
						echo '</ul>';
					}
					?>
				</div>

				<div class="footer-col">
					<h4 class="widget-title"><?php esc_html_e( 'تواصل معنا', 'istidama' ); ?></h4>
					<ul class="footer-contact">
						<?php if ( istidama_get_option( 'contact_address' ) ) : ?>
							<li><?php echo istidama_icon( 'pin', 18 ); ?> <?php echo esc_html( istidama_get_option( 'contact_address' ) ); ?></li>
						<?php endif; ?>
						<?php if ( istidama_get_option( 'contact_phone' ) ) : ?>
							<li><?php echo istidama_icon( 'phone', 18 ); ?> <a href="tel:<?php echo esc_attr( istidama_get_option( 'contact_phone' ) ); ?>"><?php echo esc_html( istidama_get_option( 'contact_phone' ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( istidama_get_option( 'contact_email' ) ) : ?>
							<li><?php echo istidama_icon( 'mail', 18 ); ?> <a href="mailto:<?php echo esc_attr( istidama_get_option( 'contact_email' ) ); ?>"><?php echo esc_html( istidama_get_option( 'contact_email' ) ); ?></a></li>
						<?php endif; ?>
					</ul>
				</div>

				<div class="footer-col">
					<h4 class="widget-title"><?php esc_html_e( 'النشرة البريدية', 'istidama' ); ?></h4>
					<p><?php esc_html_e( 'اشترك ليصلك كل جديد عن مبادراتنا.', 'istidama' ); ?></p>
					<form class="footer-newsletter" onsubmit="return false;">
						<input type="email" placeholder="<?php esc_attr_e( 'بريدك الإلكتروني', 'istidama' ); ?>" required />
						<button type="submit"><?php echo istidama_icon( 'arrow', 18 ); ?></button>
					</form>
				</div>
			</div>
		</div>

		<div class="footer-bottom">
			<div class="container">
				<p><?php echo esc_html( istidama_get_option( 'footer_copyright' ) ); ?></p>
			</div>
		</div>
	</footer>

</div><!-- #page -->

<?php if ( istidama_get_option( 'enable_back_to_top' ) ) : ?>
	<button class="back-to-top" aria-label="<?php esc_attr_e( 'العودة للأعلى', 'istidama' ); ?>"><?php echo istidama_icon( 'arrow', 20 ); ?></button>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
