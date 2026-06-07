<?php
/**
 * قسم أهداف التنمية المستدامة الـ17.
 *
 * @package Istidama
 */

$goals = function_exists( 'istidama_sdg_goals' ) ? istidama_sdg_goals() : array();
?>
<section class="goals-section section" id="goals">
	<div class="container">
		<div class="section-head">
			<span class="section-eyebrow"><?php esc_html_e( 'التزامنا العالمي', 'istidama' ); ?></span>
			<h2 class="section-title"><?php echo esc_html( istidama_get_option( 'goals_title' ) ); ?></h2>
			<p class="section-lead"><?php echo esc_html( istidama_get_option( 'goals_subtitle' ) ); ?></p>
		</div>
		<div class="goals-grid">
			<?php
			foreach ( $goals as $goal ) :
				$link  = istidama_get_option( 'goal_link_' . $goal[0] );
				$style = 'style="--goal-color:' . esc_attr( $goal[2] ) . ';"';
				if ( $link ) :
					?>
					<a class="goal-card goal-card-link" <?php echo $style; // phpcs:ignore ?> href="<?php echo esc_url( $link ); ?>">
						<span class="goal-number"><?php echo esc_html( $goal[0] ); ?></span>
						<span class="goal-title"><?php echo esc_html( $goal[1] ); ?></span>
						<span class="goal-arrow"><?php echo istidama_icon( 'arrow', 18 ); ?></span>
					</a>
					<?php
				else :
					?>
					<div class="goal-card" <?php echo $style; // phpcs:ignore ?>>
						<span class="goal-number"><?php echo esc_html( $goal[0] ); ?></span>
						<span class="goal-title"><?php echo esc_html( $goal[1] ); ?></span>
					</div>
					<?php
				endif;
			endforeach;
			?>
		</div>
	</div>
</section>
