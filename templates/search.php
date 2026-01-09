<?php
$options = amortez_WSH()->option();
$allowed_html = wp_kses_allowed_html();
$search_image    = $options->get( 'search_image' );
$search_image    = amortez_set( $search_image, 'url', AMORTEZ_URI . 'assets/images/search.jpg' );

?>
<section class="search_area_df">
<div class="container">		 
		<div class="row clearfix">			
			
			<div class="col-md-6 col-sm-12 col-xs-12">
			<div class="search_tx_box">
		<!-- search Title -->	
			<?php if($options->get('search_page_title' ) ): ?>
		
				<h1 class="search_title">
				<?php echo wp_kses( $options->get( 'search_page_title'), $allowed_html ); ?>
				
				</h1>
				<?php else : ?>
				<h1 class="search_title">
				<?php esc_html_e( 'Oops! Search not Found', 'amortez' ); ?>
				</h1>
			<?php endif; ?>	
		<!-- search Text -->		
				<?php if($options->get('search_page_text' ) ): ?>
				
				<div class="search_text">	
				<?php echo(wp_kses($options->get('search_page_text' ), $allowed_html )) ?>
				</div>
			<?php else : ?>
				<div class="search_text">	
				<p><?php esc_html_e( '1. Check the Spelling ', 'amortez' ); ?>
				</p>
				<p><?php esc_html_e( '2. Check the Caps Lock', 'amortez' ); ?>
				</p>      
				<p><?php esc_html_e( '3. Press Enter correctly or Press F5', 'amortez' ); ?>
				</p> 
				</div>
			<?php endif; ?>	
		<!--  Search form -->
	 
				<?php echo get_search_form(); ?>
	
		<!--  Back to Home -->
	
		  	
			<div class="btn-box  search">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="theme-btn btn-five"><?php esc_html_e( 'Back To Home', 'amortez' ); ?><i class="icon-3"></i></a>
				</div>
			
			</div>
			</div>
			
			<div class="col-md-6 col-sm-12 col-xs-12">
				<div class="searcg_img">
			
				<img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/search.jpg');?>" alt="<?php esc_attr_e('Image', 'amortez');?>">
				  
				</div>
			</div>
	</div>
</div>
</section>	
