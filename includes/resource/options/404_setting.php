<?php

return array(
	'title'      => esc_html__( '404 Page Settings', 'amortez' ),
	'id'         => '404_setting',
	'desc'       => '',
	'subsection' => true,
	'fields'     => array(
		array(
			'id'      => '404_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( '404 Source Type', 'amortez' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'amortez' ),
				'e' => esc_html__( 'Elementor', 'amortez' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => '404_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'amortez' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
			],
			'required' => [ '404_source_type', '=', 'e' ],
		),
		array(
			'id'       => '404_default_st',
			'type'     => 'section',
			'title'    => esc_html__( '404 Default', 'amortez' ),
			'indent'   => true,
			'required' => [ '404_source_type', '=', 'd' ],
		),
		array(
			'id'      => '404_page_banner',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Banner', 'amortez' ),
			'desc'    => esc_html__( 'Enable to show banner on blog', 'amortez' ),
			'default' => true,
		),
		array(
			'id'       => '404_banner_title',
			'type'     => 'text',
			'title'    => esc_html__( 'Banner Section Title', 'amortez' ),
			'desc'     => esc_html__( 'Enter the title to show in banner section', 'amortez' ),
			'required' => array( '404_page_banner', '=', true ),
		),
		array(
			'id'       => '404_page_breadcrumb',
			'type'     => 'raw',
			'content'  => "<div style='background-color:#c33328;color:white;padding:20px;'>" . esc_html__( 'Use Yoast SEO plugin for breadcrumb.', 'amortez' ) . "</div>",
			'required' => array( '404_page_banner', '=', true ),
		),
		array(
			'id'       => '404_page_background',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Banner Image', 'amortez' ),
			'desc'     => esc_html__( 'Insert background image for banner', 'amortez' ),
			'required' => array( '404_page_banner', '=', true ),
		),

		array(
			'id'    => '404_title',
			'type'  => 'text',
			'title' => esc_html__( '404', 'amortez' ),
			'desc'  => esc_html__( 'Enter 404', 'amortez' ),

		),
		array(
			'id'    => '404_page_title',
			'type'  => 'text',
			'title' => esc_html__( '404 Title', 'amortez' ),
			'desc'  => esc_html__( 'Enter 404 section title that you want to show', 'amortez' ),

		),
		array(
			'id'    => '404_page_text',
			'type'  => 'textarea',
			'title' => esc_html__( '404 Page Description', 'amortez' ),
			'desc'  => esc_html__( 'Enter 404 page description that you want to show.', 'amortez' ),

		),
		/*array(
			'id'    => '404_page_form',
			'type'  => 'switch',
			'title' => esc_html__( 'Show Search Form', 'amortez' ),
			'desc'  => esc_html__( 'Enable to show search form on 404 page', 'amortez' ),
			'default'  => true,
		),*/
		array(
			'id'    => 'back_home_btn',
			'type'  => 'switch',
			'title' => esc_html__( 'Show Button', 'amortez' ),
			'desc'  => esc_html__( 'Enable to show back to home button.', 'amortez' ),
			'default'  => true,
		),
		array(
			'id'       => 'back_home_btn_label',
			'type'     => 'text',
			'title'    => esc_html__( 'Button Label', 'amortez' ),
			'desc'     => esc_html__( 'Enter back to home button label that you want to show.', 'amortez' ),
			'default'  => esc_html__( 'Back To Home Page', 'amortez' ),
			'required' => array( 'back_home_btn', '=', true ),
		),
		
		

		array(
			'id'     => '404_post_settings_end',
			'type'   => 'section',
			'indent' => false,
		),

	),
);





