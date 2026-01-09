<?php

return array(
	'title'  => esc_html__( 'Blog Page Settings', 'amortez' ),
	'id'     => 'blog_setting',
	'desc'   => '',
	'icon'   => 'el el-indent-left',
	'fields' => array(
		array(
			'id'      => 'blog_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( 'Blog Source Type', 'amortez' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'amortez' ),
				'e' => esc_html__( 'Elementor', 'amortez' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => 'blog_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'amortez' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
				'posts_per_page'=> -1,
			],
			'required' => [ 'blog_source_type', '=', 'e' ],
		),

		array(
			'id'       => 'blog_default_st',
			'type'     => 'section',
			'title'    => esc_html__( 'Blog Default', 'amortez' ),
			'indent'   => true,
			'required' => [ 'blog_source_type', '=', 'd' ],
		),
/*
		array(
			'id'      => 'blog_page_banner',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Banner', 'amortez' ),
			'desc'    => esc_html__( 'Enable to show banner on blog', 'amortez' ),
			'default' => true,
		),
		
		array(
			'id'       => 'blog_banner_title',
			'type'     => 'text',
			'title'    => esc_html__( 'Banner Section Title', 'amortez' ),
			'desc'     => esc_html__( 'Enter the title to show in banner section', 'amortez' ),
			'required' => array( 'blog_page_banner', '=', true ),
		),
		array(
			'id'       => 'blog_page_breadcrumb',
			'type'     => 'raw',
			'content'  => "<div style='background-color:#c33328;color:white;padding:20px;'>" . esc_html__( 'Use Yoast SEO plugin for breadcrumb.', 'amortez' ) . "</div>",
			'required' => array( 'blog_page_banner', '=', true ),
		),
		array(
			'id'       => 'blog_page_background',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Image', 'amortez' ),
			'desc'     => esc_html__( 'Insert background image for banner', 'amortez' ),
			'default'  => array(
				'url' => AMORTEZ_URI . 'assets/images/top-title-bg.jpg',
			),
			'required' => array( 'blog_page_banner', '=', true ),
		),

		array(
			'id'       => 'blog_sidebar_layout',
			'type'     => 'image_select',
			'title'    => esc_html__( 'Layout', 'amortez' ),
			'subtitle' => esc_html__( 'Select main content and sidebar alignment.', 'amortez' ),
			'options'  => array(

				'left'  => array(
					'alt' => esc_html__( '2 Column Left', 'amortez' ),
					'img' => get_template_directory_uri() . '/assets/images/redux/2cl.png',
				),
				'full'  => array(
					'alt' => esc_html__( '1 Column', 'amortez' ),
					'img' => get_template_directory_uri() . '/assets/images/redux/1col.png',
				),
				'right' => array(
					'alt' => esc_html__( '2 Column Right', 'amortez' ),
					'img' => get_template_directory_uri() . '/assets/images/redux/2cr.png',
				),
			),

			'default' => 'right',
		),

		array(
			'id'       => 'blog_page_sidebar',
			'type'     => 'select',
			'title'    => esc_html__( 'Sidebar', 'amortez' ),
			'desc'     => esc_html__( 'Select sidebar to show at blog listing page', 'amortez' ),
			'required' => array(
				array( 'blog_sidebar_layout', '=', array( 'left', 'right' ) ),
			),
			'options'  => amortez_get_sidebars(),
		),
*/	
		
		
		array(
			'id'      => 'blog_post_date',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Post Date', 'amortez' ),
			'desc'    => esc_html__( 'Enable to show post data on posts listing', 'amortez' ),
			'default' => false,
		),
		array(
			'id'      => 'blog_post_author',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Author', 'amortez' ),
			'desc'    => esc_html__( 'Enable to show author on posts listing', 'amortez' ),
			'default' => false,
		),
		array(
			'id'      => 'blog_post_catgory',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Post Category', 'amortez' ),
			'desc'    => esc_html__( 'Enable to show post comments on posts listing', 'amortez' ),
			'default' => false,
		),
		
			array(
			'id'      => 'blog_post_comment',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Comment', 'amortez' ),
			'desc'    => esc_html__( 'Enable to show Comment Number', 'amortez' ),
			'default' => false,
		),
		array(
			'id'      => 'blog_post_readmore',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Blog Read More', 'amortez' ),
			'desc'    => esc_html__( 'Enable to show post data on posts listing', 'amortez' ),
			'default' => true,
		),
		array(
		    'id'       => 'blog_post_readmoretext',
		    'type'     => 'text',
		    'title'    => esc_html__( 'Read More Text', 'amortez' ),
		    'desc'     => esc_html__( 'Enter Read More Text to Show.', 'amortez' ),
			'default'  => esc_html__( 'Read More', 'amortez' ),
	    ),
		
		array(
			'id'       => 'blog_default_ed',
			'type'     => 'section',
			'indent'   => false,
			'required' => [ 'blog_source_type', '=', 'd' ],
		),
	),
);





