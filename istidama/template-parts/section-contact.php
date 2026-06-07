<?php
/**
 * قسم التواصل.
 *
 * @package Istidama
 */
?>
<section class="contact-section section" id="contact">
	<div class="container contact-grid">
		<div class="contact-info">
			<span class="section-eyebrow"><?php esc_html_e( 'نحن هنا من أجلك', 'istidama' ); ?></span>
			<h2 class="section-title"><?php echo esc_html( istidama_get_option( 'contact_title' ) ); ?></h2>
			<p class="section-lead"><?php esc_html_e( 'هل لديك سؤال أو ترغب في التعاون معنا؟ تواصل معنا وسنرد عليك في أقرب وقت.', 'istidama' ); ?></p>

			<ul class="contact-list">
				<?php if ( istidama_get_option( 'contact_address' ) ) : ?>
					<li><span class="ci-icon"><?php echo istidama_icon( 'pin', 22 ); ?></span><div><strong><?php esc_html_e( 'العنوان', 'istidama' ); ?></strong><span><?php echo esc_html( istidama_get_option( 'contact_address' ) ); ?></span></div></li>
				<?php endif; ?>
				<?php if ( istidama_get_option( 'contact_phone' ) ) : ?>
					<li><span class="ci-icon"><?php echo istidama_icon( 'phone', 22 ); ?></span><div><strong><?php esc_html_e( 'الهاتف', 'istidama' ); ?></strong><a href="tel:<?php echo esc_attr( istidama_get_option( 'contact_phone' ) ); ?>"><?php echo esc_html( istidama_get_option( 'contact_phone' ) ); ?></a></div></li>
				<?php endif; ?>
				<?php if ( istidama_get_option( 'contact_email' ) ) : ?>
					<li><span class="ci-icon"><?php echo istidama_icon( 'mail', 22 ); ?></span><div><strong><?php esc_html_e( 'البريد', 'istidama' ); ?></strong><a href="mailto:<?php echo esc_attr( istidama_get_option( 'contact_email' ) ); ?>"><?php echo esc_html( istidama_get_option( 'contact_email' ) ); ?></a></div></li>
				<?php endif; ?>
			</ul>

			<?php istidama_social_links(); ?>
		</div>

		<div class="contact-form-wrap">
			<?php
			// إذا كان Contact Form 7 مفعّلاً يمكن استخدام شورت كود، وإلا نموذج بسيط.
			if ( shortcode_exists( 'contact-form-7' ) && istidama_get_option( 'cf7_shortcode' ) ) {
				echo do_shortcode( istidama_get_option( 'cf7_shortcode' ) );
			} else {
				?>
				<form class="contact-form" method="post" action="">
					<div class="form-row">
						<input type="text" name="name" placeholder="<?php esc_attr_e( 'الاسم الكامل', 'istidama' ); ?>" required />
						<input type="email" name="email" placeholder="<?php esc_attr_e( 'البريد الإلكتروني', 'istidama' ); ?>" required />
					</div>
					<input type="text" name="subject" placeholder="<?php esc_attr_e( 'الموضوع', 'istidama' ); ?>" />
					<textarea name="message" rows="5" placeholder="<?php esc_attr_e( 'رسالتك...', 'istidama' ); ?>" required></textarea>
					<button type="submit" class="btn btn-accent"><?php esc_html_e( 'إرسال الرسالة', 'istidama' ); ?></button>
				</form>
				<?php
			}
			?>
		</div>
	</div>

	<?php if ( istidama_get_option( 'contact_map' ) ) : ?>
		<div class="contact-map"><?php echo istidama_get_option( 'contact_map' ); ?></div>
	<?php endif; ?>
</section>
