<?php


/** Set ABSPATH for execution */
define( 'ABSPATH', dirname(dirname(__FILE__)) . '/' );
define( 'WPINC', 'wp-includes' );


/**
 * @ignore
 */
function add_filter() {}

/**
 * @ignore
 */
function esc_attr($str) {return $str;}

/**
 * @ignore
 */
function apply_filters() {}

/**
 * @ignore
 */
function get_option() {}

/**
 * @ignore
 */
function is_lighttpd_before_150() {}

/**
 * @ignore
 */
function add_action() {}

/**
 * @ignore
 */
function did_action() {}

/**
 * @ignore
 */
function do_action_ref_array() {}

/**
 * @ignore
 */
function get_bloginfo() {}

/**
 * @ignore
 */
function is_admin() {return true;}

/**
 * @ignore
 */
function site_url() {}

/**
 * @ignore
 */
function admin_url() {}

/**
 * @ignore
 */
function home_url() {}

/**
 * @ignore
 */
function includes_url() {}

/**
 * @ignore
 */
function wp_guess_url() {}

if ( ! function_exists( 'json_encode' ) ) :
/**
 * @ignore
 */
function json_encode() {}
endif;



/* Convert hexdec color string to rgb(a) string */
 
function hex2rgba($color, $opacity = false) {
 
	$default = 'rgb(0,0,0)';
 
	//Return default if no color provided
	if(empty($color))
          return $default; 
 
	//Sanitize $color if "#" is provided 
        if ($color[0] == '#' ) {
        	$color = substr( $color, 1 );
        }
 
        //Check if color has 6 or 3 characters and get values
        if (strlen($color) == 6) {
                $hex = array( $color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5] );
        } elseif ( strlen( $color ) == 3 ) {
                $hex = array( $color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2] );
        } else {
                return $default;
        }
 
        //Convert hexadec to rgb
        $rgb =  array_map('hexdec', $hex);
 
        //Check if opacity is set(rgba or rgb)
        if($opacity){
        	if(abs($opacity) > 1)
        		$opacity = 1.0;
        	$output = 'rgba('.implode(",",$rgb).','.$opacity.')';
        } else {
        	$output = 'rgb('.implode(",",$rgb).')';
        }
 
        //Return rgb(a) color string
        return $output;
}

$color = $_GET['main_color'];

ob_start(); ?>
/*========== Color ====================*/

.main-menu .navigation > li.current > a,
.main-menu .navigation > li:hover > a,
.main-menu .navigation > li > ul > li > a:hover,
.main-menu .navigation > li > .megamenu li > a:hover,
.main-menu .navigation > li > ul > li > ul > li > a:hover,
.main-header .support-box h3 a:hover,
.content_block_1 .content-box .inner-box .single-item:hover .icon-box,
.project-block-one .inner-box .text h3 a:hover,
.counter-block-one .inner-box:hover .icon-box,
.award-block-one .inner-box .image-box .text h3 a:hover,
.news-block-one .inner-box .lower-content .post-info li i,
.theme-btn.btn-five i,
.content_block_5 .content-box .inner-box .single-item:hover .icon-box,
.chooseus-block-one .inner-box .icon-box,
.apartment-section .inner-content .single-item .overlay-content h2,
.apartment-section .inner-content .single-item .overlay-content .link a:hover,
.project-planning .tabs-content .content-box h2 i,
.categories-widget-two .inner-box ul li.active a,
.categories-widget-two .inner-box ul li.active a:before,
.categories-widget-two .inner-box ul li a:hover,
.wp-block-search .wp-block-search__button,
.widget ul li a:hover,
.blog-sidebar .post-widget .post h5 a:hover,
.blog-sidebar .post-widget .post .post-info li a:hover,
.news-block-two .inner-box .lower-content .post-info li a:hover,
.news-block-two .inner-box .lower-content .post-info li i,
.news-block-two .inner-box .lower-content h2 a:hover,
blockquote:after,
.blog-details-content .comment-box .comment .reply-btn i,
.blog-details-content .comment-box .comment .reply-btn:hover,
.contact-style-three .info-inner .info-list li i

{
	color:#<?php echo esc_attr( $color ); ?>!important;
}

/*==============================================
   Theme Background Css
===============================================*/

.main-header .support-box .icon-box,
.theme-btn.btn-one:before,
.theme-btn.btn-two:before,
.banner-section .banner-social li a:hover,
.bg_yellow,
.project-block-one .inner-box .image-box:before,
.project-block-one .inner-box .text h3 a:before,
.skills-section .inner-content .single-item:before,
.award-block-one .inner-box .image-box .text:before,
.service-block-one .inner-box .image-box:after,
.testimonial-section .owl-theme .owl-dots .owl-dot.active span, .testimonial-section .owl-theme .owl-dots .owl-dot span:hover,
.theme-btn.btn-five:before, .theme-btn.btn-three:before, .theme-btn.btn-four:before,
.scroll-top:hover,
.banner-section.style-three .content-box .icon-box:before,
.banner-section.style-three .content-box .icon-box:after,
.project-block-three .inner-box .image-box:before,
.project-block-three .inner-box .lower-content .text:before,
.cta-section .right-column .content-box,
.apartment-section .inner-content .single-item .overlay-content h2:before,
.testimonial-style-two .owl-theme .owl-dots .owl-dot.active span, .testimonial-style-two .owl-theme .owl-dots .owl-dot span:hover,
.bread-crumb li a:after,
.project-planning .tab-btns li:before,
.news-block-two .inner-box .image-box .post-date

{
	background: #<?php echo esc_attr( $color ); ?>!important;
	background-color:#<?php echo esc_attr( $color ); ?>!important;
}


/*==============================================
   Theme Border Color Css
===============================================*/


.post-social-link ul li a:hover,
.theme-btn.btn-two:hover,
.default-form .form-group input:focus, .default-form .form-group textarea:focus

{
    border-color: #<?php echo esc_attr( $color ); ?>!important;  
}

/*==============================================
   RGB
===============================================*/

.video-galler-outer-bg:before {
    background-color: <?php echo esc_attr( hex2rgba($color, 0.9));?>!important;
}
.main-slider .content h3:before{
    background: <?php echo esc_attr( hex2rgba($color, 0.4));?>!important;
}




<?php 

$out = ob_get_clean();
$expires_offset = 31536000; // 1 year
header('Content-Type: text/css; charset=UTF-8');
header('Expires: ' . gmdate( "D, d M Y H:i:s", time() + $expires_offset ) . ' GMT');
header("Cache-Control: public, max-age=$expires_offset");
header('Vary: Accept-Encoding'); // Handle proxies
header('Content-Encoding: gzip');

echo gzencode($out);
exit;