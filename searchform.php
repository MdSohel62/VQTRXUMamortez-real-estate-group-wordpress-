<?php
/**
 * Search Form template
 *
 * @package AMORTEZ
 * @author template_path
 * @version 1.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Restricted' );
}
?>

<div class="blog-sidebar">
	<div class="sidebar-widget sidebar-search">
		<div class="widget-title">
			<h3>Search Blog</h3>
		</div>
		<div class="form-inner">
			<form  method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<div class="form-group">
					<input type="search" name="s" placeholder="<?php echo esc_attr__( 'Keyword...', 'amortez' ); ?>" required="">
					<button type="submit"><i class="icon-28"></i></button>
				</div>
			</form>
		</div>
	</div>
</div>