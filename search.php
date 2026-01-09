<?php
/**
 * Tag Main File.
 *
 * @package AMORTEZ
 * @author  template_path
 * @version 1.0
 */

get_header();
global $wp_query;
$data  = \AMORTEZ\Includes\Classes\Common::instance()->data( 'search' )->get();
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
$layout = ( $layout ) ? $layout : 'right';
$sidebar = ( $sidebar ) ? $sidebar : 'default-sidebar';
if (is_active_sidebar( $sidebar )) {$layout = 'right';} else{$layout = 'full';}
$class = ( !$layout || $layout == 'full' ) ? 'col-xs-12 col-sm-12 col-md-12' : 'col-xl-8 col-lg-7 col-xs-12 col-sm-12';
if ( class_exists( '\Elementor\Plugin' ) AND $data->get( 'tpl-type' ) == 'e' AND $data->get( 'tpl-elementor' ) ) {
	echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'tpl-elementor' ) );
} else {
	?>
	
<?php if ( $data->get( 'enable_banner' ) ) : ?>

<?php if ( $data->get( 'banner' ) ) : ?>
<section class="page-title p_relative pt_250 pb_170 centred" style="background-image: url(<?php echo esc_url( $data->get( 'banner' ) ); ?>);">
<?php else : ?>	
<section class="page-title p_relative pt_250 pb_170 centred" style="background-image: url(<?php echo esc_url(get_template_directory_uri().'/assets/images/breadcrumb/breadcrumb-1.jpg');?>);">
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


 <?php if( have_posts() ) : ?>    
	<section class="sidebar-page-container sec-pad">
		<div class="auto-container">
			<div class="row clearfix">
                
                <!--Sidebar Start-->
                <?php
				if ( $data->get( 'layout' ) == 'left' ) {
					do_action( 'amortez_sidebar', $data );
				}
				?>
				
                <div class="<?php echo esc_attr( $class ); ?> content-side">
                    
                     <div class="blog-list-content">
                    
                        <?php
                            while ( have_posts() ) :
                                the_post();
                                amortez_template_load( 'templates/blog/blog.php', compact( 'data' ) );
                            endwhile;
                            wp_reset_postdata();
                        ?>
                        
                    </div>
                    
                    <!--Pagination-->
                    <div class="styled-pagination pdtop0 clearfix">
                    
						<?php amortez_the_pagination(); ?>
                    </div>
                    
                </div>
                
                <!--Sidebar Start-->
                <?php
				if ( $data->get( 'layout' ) == 'right' ) {
					do_action( 'amortez_sidebar', $data );
				}
				?>
                
            </div>
        </div>
    </section> 

<?php else : ?>  
<?php get_template_part('templates/search'); ?>	
<?php endif; ?>
<?php
}
get_footer();

