<?php
$options = amortez_WSH()->option();
$allowed_html = wp_kses_allowed_html();

/**
 * Blog Content Template
 *
 * @package    WordPress
 * @subpackage AMORTEZ
 * @author     Tona Theme
 * @version    1.0
 */

if ( class_exists( 'Amortez_Resizer' ) ) {
	$img_obj = new Amortez_Resizer();
} else {
	$img_obj = array();
}
$allowed_tags = wp_kses_allowed_html('post');
global $post;
?>
<div <?php post_class(); ?>>


	<div class="news-block-two wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
		<div class="inner-box">
			<div class="image-box">
				<figure class="image">
					<a href="<?php echo esc_url(get_permalink(get_the_id()));?>">
						<?php the_post_thumbnail(); ?>
					</a>
				</figure>
				<?php if($options->get('blog_post_date' ) ): ?>	
				<span class="post-date"><a href="<?php echo get_day_link( get_the_time( 'Y' ), get_the_time( 'm' ), get_the_time( 'd' ) ); ?>"><?php echo get_the_date(); ?></a></span>
				<?php endif; ?>
			</div>
			<div class="lower-content">
				<?php if($options->get('blog_post_author' ) ): ?>
				<ul class="post-info clearfix">
					
					<li class="admin">
						<?php echo get_avatar(get_the_author_meta('ID'), 35); ?>
						<a href="<?php echo esc_url(get_author_posts_url( get_the_author_meta('ID') )); ?>"><?php the_author(); ?></a>
					</li>
					<?php endif; ?>
					<?php if($options->get('blog_post_catgory' ) ): ?>
					<li>
						<i class="fal fa-folder"></i>
						<?php the_category(', '); ?>
					</li>
					<?php endif; ?>
					<?php if($options->get('blog_post_comment' ) ): ?>
					<li>
						<i class="fal fa-comments"></i>
						<?php comments_number(); ?>
					</li>
					
				</ul>
				<?php endif; ?>
				<h2><a href="<?php echo esc_url( the_permalink( get_the_id() ) );?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
				
				
				
				<?php if($options->get('blog_post_readmore' ) ): ?>						
				<?php if($options->get('blog_post_readmoretext' ) ): ?>	


				<div class="btn-box">
					<a href="<?php echo esc_url(get_permalink(get_the_id()));?>" class="theme-btn btn-five"><?php echo wp_kses( $options->get( 'blog_post_readmoretext'), $allowed_html ); ?><i class="icon-3"></i></a>
				</div>

				<?php else: ?>		
						
				<div class="btn-box">
					<a href="<?php echo esc_url(get_permalink(get_the_id()));?>" class="theme-btn btn-five"><?php esc_html_e('Read More', 'xoven');?><i class="icon-3"></i></a>
				</div>
				<?php endif; ?>	
				<?php endif;?>
				
			</div>
		</div>
	</div>

    
</div>