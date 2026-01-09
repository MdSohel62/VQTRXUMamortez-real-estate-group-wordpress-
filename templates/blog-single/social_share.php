<?php 

$options = amortez_WSH()->option();
$allowed_html = wp_kses_allowed_html(); ?>


<div class="post-share-option clearfix">
	<?php if($options->get('single_post_tag' ) ): ?>
	<ul class="tags-list clearfix pull-left">
		<li><?php the_tags(' ', '  ', ''); ?></li>
	</ul>
	<?php endif; ?>
	<?php if($options->get('single_post_share' ) ): ?>	
	<?php if ( $options->get( 'single_social_share' ) && $options->get( 'single_post_share' ) ) : ?>
	<ul class="social-links clearfix pull-right">
		<?php foreach ( $options->get( 'single_social_share' ) as $k => $v ) {
			if ( $v == '' ) {
				continue;
			} ?>
			<?php do_action('amortez_social_share_output', $k ); ?>
		<?php } ?>
	</ul>
	<?php endif; ?>
	 <?php endif; ?>
</div>