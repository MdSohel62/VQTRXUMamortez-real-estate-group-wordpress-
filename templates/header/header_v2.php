<?php
$options = amortez_WSH()->option(); 
$allowed_html = wp_kses_allowed_html( 'post' );

//Logo Settings
$image_logo = $options->get( 'image_normal_logo' );
$logo_dimension = $options->get( 'normal_logo_dimension' );

$image_logo2 = $options->get( 'image_normal_logo2' );
$logo_dimension2 = $options->get( 'normal_logo_dimension2' );

$image_logo3 = $options->get( 'image_normal_logo3' );
$logo_dimension3 = $options->get( 'normal_logo_dimension3' );

$logo_type = '';
$logo_text = '';
$logo_typography = '';
?>

<!-- main header -->
<header class="main-header header-style-two">
	<?php if( $options->get( 'top_header_show_v2')):?>	
	<!-- header-top -->
	<div class="header-top">
		<div class="large-container">
			<div class="top-inner clearfix">
				<div class="left-column pull-left">
					<ul class="info clearfix">
						<?php if( $options->get( 'phone_v2')):?>	
						<li><i class="fas fa-phone"></i><?php echo wp_kses( $options->get( 'phone_title_v2'), $allowed_html ); ?> <a href="tel:<?php echo wp_kses( $options->get( 'copyright_text'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'phone_v2'), $allowed_html ); ?></a></li>
						<?php endif; ?>
						<?php if( $options->get( 'email_address')):?>
						<li><i class="fas fa-envelope"></i><?php echo wp_kses( $options->get( 'email_title'), $allowed_html ); ?> <a href="<?php echo wp_kses( $options->get( 'email_link_v2'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'email_address'), $allowed_html ); ?></a></li>
						<?php endif; ?>
					</ul>
				</div>
				<?php if( $options->get( 'header_social_show_v1' ) ):?>
				<div class="right-column pull-right">
			                <?php echo wp_kses( $options->get( 'social_profile'), $allowed_html ); ?>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php endif; ?>
	<!-- header-lower -->
	<div class="header-lower">
		<div class="large-container">
			<div class="inner-container clearfix">
				<div class="logo-box pull-left">
					<figure class="logo">
						<?php echo amortez_logo( $logo_type, $image_logo2, $logo_dimension2, $logo_text, $logo_typography ); ?>
					</figure>
				</div>
				<div class="menu-area clearfix pull-right">
					<!--Mobile Navigation Toggler-->
					<div class="mobile-nav-toggler">
						<i class="icon-bar"></i>
						<i class="icon-bar"></i>
						<i class="icon-bar"></i>
					</div>
					<nav class="main-menu navbar-expand-md navbar-light">
						<div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
							<ul class="navigation clearfix">
								<?php wp_nav_menu( array( 'theme_location' => 'main_menu', 'container_id' => 'navbarSupportedContent',
								'container_class'=>'collapse navbar-collapse sub-menu-bar',
								'menu_class'=>'nav navbar-nav',
								'fallback_cb'=>false, 
								'add_li_class'  => 'nav-item',
								'items_wrap' => '%3$s', 
								'container'=>false,
								'depth'=>'3',
								'walker'=> new Bootstrap_walker()  
								) ); ?>
							</ul>
						</div>
					</nav>
					
					<ul class="nav-right clearfix pull-left">
						<?php if( $options->get( 'header_search_show_v2' ) ):?>
						<li class="search-box-outer">
							<div class="dropdown">
								<button class="search-box-btn" type="button" id="dropdownMenu3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fal fa-search"></i></button>
								<div class="dropdown-menu search-panel" aria-labelledby="dropdownMenu3">
									<div class="form-container">
										<form method="post" action="blog.html">
											<div class="form-group">
												<input type="search" name="search-field" value="" placeholder="<?php echo wp_kses( $options->get( 'search_text_v2'), $allowed_html ); ?>" required="">
												<button type="submit" class="search-btn"><span class="fas fa-search"></span></button>
											</div>
										</form>
									</div>
								</div>
							</div>
						</li>
						<?php endif; ?>
						<?php if( $options->get( 'button_show_v2' ) ):?>
						<?php if( $options->get( 'button_v2' ) ):?>
						<li class="btn-box">
							<a href="<?php echo wp_kses( $options->get( 'button_link_v2'), $allowed_html ); ?>" class="theme-btn btn-three"><?php echo wp_kses( $options->get( 'button_v2'), $allowed_html ); ?><i class="icon-3"></i></a>
						</li>
						<?php endif; ?>
						<?php endif; ?>
					</ul>
					
				</div>
			</div>
		</div>
	</div>

	<!--sticky Header-->
	<div class="sticky-header">
		<div class="large-container">
			<div class="outer-box">
				<div class="logo-box">
					<figure class="logo">
						<?php echo amortez_logo( $logo_type, $image_logo2, $logo_dimension2, $logo_text, $logo_typography ); ?>
					</figure>
				</div>
				<div class="menu-area clearfix">
					<nav class="main-menu clearfix">
						<!--Keep This Empty / Menu will come through Javascript-->
					</nav>
				</div>
				<?php if( $options->get( 'phone_v1')):?>		
				<div class="nav-right">
					<div class="support-box">
						<div class="icon-box"><i class="far fa-phone"></i></div>
						<span><?php echo wp_kses( $options->get( 'phone_title_v1'), $allowed_html ); ?></span>
						<h3><a href="tel:<?php echo wp_kses( $options->get( 'phone_link_v1'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'phone_v1'), $allowed_html ); ?></a></h3>
					</div>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</header>
<!-- main-header end -->

<!-- Mobile Menu  -->
<div class="mobile-menu">
	<div class="menu-backdrop"></div>
	<div class="close-btn"><i class="fas fa-times"></i></div>
	
	<nav class="menu-box">
		<div class="nav-logo">
			<?php echo amortez_logo( $logo_type, $image_logo2, $logo_dimension2, $logo_text, $logo_typography ); ?>
		</div>
		<div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
		<div class="contact-info">
			<?php if( $options->get( 'address_title_v1')):?>	
			<h4><?php echo wp_kses( $options->get( 'address_title_v1'), $allowed_html ); ?></h4>
			<?php endif; ?>
			<ul>
				<?php if( $options->get( 'address_v1')):?>	
				<li><?php echo wp_kses( $options->get( 'address_v1'), $allowed_html ); ?></li>
				<?php endif; ?>
				<?php if( $options->get( 'phone_v1')):?>
				<li><a href="tel:<?php echo wp_kses( $options->get( 'phone_link_v1'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'phone_v1'), $allowed_html ); ?></a></li>
				<?php endif; ?>
				<?php if( $options->get( 'email_v1')):?>
				<li><a href="mailto:<?php echo wp_kses( $options->get( 'email_link_v1'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'email_v1'), $allowed_html ); ?></a></li>
				<?php endif; ?>
			</ul>
		</div>
		
		<?php if( $options->get( 'header_social_show_v1')):?>
		<div class="social-links">
			<?php
				$icons = $options->get( 'header_social_v1' );
				if ( ! empty( $icons ) ) :
			?>
			<ul class="clearfix">
				<?php
				foreach ( $icons as $h_icon ) :
				$header_social_icons = json_decode( urldecode( amortez_set( $h_icon, 'data' ) ) );
				if ( amortez_set( $header_social_icons, 'enable' ) == '' ) {
					continue;
				}
				$icon_class = explode( '-', amortez_set( $header_social_icons, 'icon' ) );
				?>
				<li><a href="<?php echo esc_url(amortez_set( $header_social_icons, 'url' )); ?>"><span class="fab <?php echo esc_attr( amortez_set( $header_social_icons, 'icon' ) ); ?>"></span></a></li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	</nav>
</div><!-- End Mobile Menu -->