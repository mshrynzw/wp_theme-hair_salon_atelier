<?php
/**
 * カスタマイザー: rem 数値 +「デフォルトに戻す」ボタン。
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

/**
 * gap（rem）入力用カスタムコントロール。
 */
class Atelier_Customize_Gap_Rem_Control extends WP_Customize_Control {
	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'atelier_gap_rem';

	/**
	 * デフォルト値（rem）。
	 *
	 * @var float
	 */
	public $default_rem = 0.5;

	/**
	 * Enqueue control scripts and styles.
	 */
	public function enqueue() {
		$controls_js_path = get_theme_file_path( '/assets/js/customize-controls.js' );
		if ( file_exists( $controls_js_path ) ) {
			wp_enqueue_script(
				'atelier-customize-controls',
				get_theme_file_uri( '/assets/js/customize-controls.js' ),
				array( 'jquery', 'customize-controls' ),
				(string) filemtime( $controls_js_path ),
				true
			);
		}

		$controls_css_path = get_theme_file_path( '/assets/css/customize-controls.css' );
		if ( file_exists( $controls_css_path ) ) {
			wp_enqueue_style(
				'atelier-customize-controls',
				get_theme_file_uri( '/assets/css/customize-controls.css' ),
				array( 'customize-controls' ),
				(string) filemtime( $controls_css_path )
			);
		}
	}

	/**
	 * Render control markup.
	 */
	public function render_content() {
		$input_id      = '_customize-input-' . $this->id;
		$default_value = is_numeric( $this->default_rem ) ? (float) $this->default_rem : 0.5;
		?>
		<?php if ( $this->label ) : ?>
			<label for="<?php echo esc_attr( $input_id ); ?>" class="customize-control-title">
				<?php echo esc_html( $this->label ); ?>
			</label>
		<?php endif; ?>
		<?php if ( $this->description ) : ?>
			<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<?php endif; ?>
		<div class="atelier-gap-rem-control__row">
			<input
				id="<?php echo esc_attr( $input_id ); ?>"
				type="number"
				value="<?php echo esc_attr( (string) $this->value() ); ?>"
				<?php $this->input_attrs(); ?>
				<?php $this->link(); ?>
			/>
			<button
				type="button"
				class="button button-secondary atelier-gap-rem-control__reset"
				data-default="<?php echo esc_attr( (string) $default_value ); ?>"
			>
				<?php esc_html_e( 'デフォルトに戻す', 'hair-salon-atelier' ); ?>
			</button>
		</div>
		<?php
	}
}
