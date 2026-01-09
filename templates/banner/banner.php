<?php
/**
 * Banner Template
 *
 * @package    WordPress
 * @subpackage Tona Theme
 * @author     Tona Theme
 * @version    1.0
 */

if ( $data->get( 'enable_banner' ) AND $data->get( 'banner_type' ) == 'e' AND ! empty( $data->get( 'banner_elementor' ) ) ) {
	echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'banner_elementor' ) );

	return false;
}

?>


<?php if ( $data->get( 'enable_banner' ) ) : ?>
<section class="page-title p_relative pt_250 pb_170 centred">
<?php if ( $data->get( 'banner' ) ) : ?>
<div class="bg-layer parallax-bg" data-parallax='{"y": 100}' style="background-image: url(<?php echo esc_url( $data->get( 'banner' ) ); ?>);"></div>
<?php else : ?>
<div class="bg-layer parallax-bg" data-parallax='{"y": 100}' style="background-image: url(<?php echo esc_url(get_template_directory_uri().'/assets/images/breadcrumb/breadcrumb-1.jpg');?>);"></div>
<?php endif; ?>
	<div class="bg-layer p_absolute r_100 t_0" style="background-image: url(<?php echo esc_url(get_template_directory_uri().'/assets/images/background/page-title.png');?>);"></div>
	<div class="large-container">
		<div class="content-box p_relative d_block z_5">
			<div class="title mb_25">
				<h1 class="d_block fs_68 lh_76 color_white fw_exbold"><?php if( $data->get( 'title' ) ) echo wp_kses( $data->get( 'title' ), true ); else( wp_title( '' ) ); ?></h1>
			</div>
			<ul class="bread-crumb clearfix">
				<?php echo amortez_the_breadcrumb(); ?>
			</ul>
		</div>
	</div>
</section>

<?php endif; ?>