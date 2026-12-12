<?php
/**
 * Custom Hero Elementor Widget.
 *
 * @package Custom_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Custom_Theme_Hero_Widget
 */
class Custom_Theme_Hero_Widget extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'custom-hero';
	}

	/**
	 * Get widget title.
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Custom Hero', 'custom-theme' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-hero-slider';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return array( 'custom-theme-widgets' );
	}

	/**
	 * Get widget keywords.
	 *
	 * @return array Widget keywords.
	 */
	public function get_keywords() {
		return array( 'hero', 'heading', 'banner', 'custom-theme' );
	}

	/**
	 * Register widget controls.
	 */
	protected function _register_controls() {

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Style', 'custom-theme' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Heading Color', 'custom-theme' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2c3e50',
				'selectors' => array(
					'{{WRAPPER}} .custom-hero__heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Heading Typography', 'custom-theme' ),
				'selector' => '{{WRAPPER}} .custom-hero__heading',
			)
		);

		$this->add_control(
			'subheading_color',
			array(
				'label'     => esc_html__( 'Subheading Color', 'custom-theme' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#7f8c8d',
				'selectors' => array(
					'{{WRAPPER}} .custom-hero__subheading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'subheading_typography',
				'label'    => esc_html__( 'Subheading Typography', 'custom-theme' ),
				'selector' => '{{WRAPPER}} .custom-hero__subheading',
			)
		);

		$this->add_control(
			'button_background_color',
			array(
				'label'     => esc_html__( 'Button Background Color', 'custom-theme' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#3498db',
				'selectors' => array(
					'{{WRAPPER}} .custom-hero__button' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_text_color',
			array(
				'label'     => esc_html__( 'Button Text Color', 'custom-theme' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .custom-hero__button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'button_border',
				'label'    => esc_html__( 'Button Border', 'custom-theme' ),
				'selector' => '{{WRAPPER}} .custom-hero__button',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'button_box_shadow',
				'label'    => esc_html__( 'Button Box Shadow', 'custom-theme' ),
				'selector' => '{{WRAPPER}} .custom-hero__button',
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'custom-theme' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'default'    => array(
					'top'    => 60,
					'right'  => 20,
					'bottom' => 60,
					'left'   => 20,
				),
				'selectors'  => array(
					'{{WRAPPER}} .custom-hero' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'margin',
			array(
				'label'      => esc_html__( 'Margin', 'custom-theme' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'default'    => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
				),
				'selectors'  => array(
					'{{WRAPPER}} .custom-hero' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'custom-theme' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'custom-theme' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Welcome to Our Site', 'custom-theme' ),
				'placeholder' => esc_html__( 'Enter heading text', 'custom-theme' ),
			)
		);

		$this->add_control(
			'subheading',
			array(
				'label'       => esc_html__( 'Subheading', 'custom-theme' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Build something amazing with our custom theme.', 'custom-theme' ),
				'placeholder' => esc_html__( 'Enter subheading text', 'custom-theme' ),
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'       => esc_html__( 'Button Text', 'custom-theme' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Get Started', 'custom-theme' ),
				'placeholder' => esc_html__( 'Enter button text', 'custom-theme' ),
			)
		);

		$this->add_control(
			'button_url',
			array(
				'label'       => esc_html__( 'Button URL', 'custom-theme' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://example.com', 'custom-theme' ),
				'show_label'  => false,
			)
		);

		$this->add_control(
			'alignment',
			array(
				'label'   => esc_html__( 'Alignment', 'custom-theme' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'center',
				'options' => array(
					'left'   => esc_html__( 'Left', 'custom-theme' ),
					'center' => esc_html__( 'Center', 'custom-theme' ),
					'right'  => esc_html__( 'Right', 'custom-theme' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output on the frontend.
	 */
		protected function render() {
			$settings = $this->get_settings_for_display();

			$heading     = ! empty( $settings['heading'] )     ? wp_kses_post( $settings['heading'] )     : '';
			$subheading  = ! empty( $settings['subheading'] )  ? wp_kses_post( $settings['subheading'] )  : '';
			$button_text = ! empty( $settings['button_text'] ) ? esc_html( $settings['button_text'] )    : esc_html__( 'Get Started', 'custom-theme' );
			$button_url  = ! empty( $settings['button_url']['url'] ) ? esc_url( $settings['button_url']['url'] ) : '';
			$alignment   = ! empty( $settings['alignment'] ) ? esc_attr( $settings['alignment'] ) : 'center';

			$button_html = '';
			if ( $button_url ) {
				$button_html = sprintf(
					'<a href="%s" class="custom-hero__button">%s</a>',
					esc_url( $button_url ),
					esc_html( $button_text )
				);
			}

			?>
			<section class="custom-hero custom-hero--align-<?php echo esc_attr( $alignment ); ?>">
				<div class="custom-hero__container">
					<?php if ( $heading ) : ?>
						<h2 class="custom-hero__heading"><?php echo $heading; // phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped ?></h2>
					<?php endif; ?>

					<?php if ( $subheading ) : ?>
						<p class="custom-hero__subheading"><?php echo $subheading; // phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>

					<?php echo $button_html; // phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped ?>
				</div>
			</section>
			<?php
		}

		/**
		 * Render widget output for the editor (live preview).
		 */
		protected function _content_template() {
			?>
			<#
			var view = {
				heading:      settings.heading      || '<?php echo esc_js( esc_html__( 'Welcome to Our Site', 'custom-theme' ) ); ?>',
				subheading:   settings.subheading   || '<?php echo esc_js( esc_html__( 'Build something amazing with our custom theme.', 'custom-theme' ) ); ?>',
				buttonText:   settings.buttonText   || '<?php echo esc_js( esc_html__( 'Get Started', 'custom-theme' ) ); ?>',
				buttonUrl:    settings.buttonUrl    || '',
				alignment:    settings.alignment    || 'center',
				buttonHtml:   ''
			};

			if ( view.buttonUrl ) {
				view.buttonHtml = '<a href="' + view.buttonUrl + '" class="custom-hero__button">' + view.buttonText + '</a>';
			}
			#>
			<section class="custom-hero custom-hero--align-{{ settings.alignment }}">
				<div class="custom-hero__container">
					<# if ( view.heading ) { #>
						<h2 class="custom-hero__heading">{{{ view.heading }}}</h2>
					<# } #>

					<# if ( view.subheading ) { #>
						<p class="custom-hero__subheading">{{{ view.subheading }}}</p>
					<# } #>

					{!! view.buttonHtml !!}
				</div>
			</section>
			<?php
		}
	}