<?php
/**
* Single Post Content Template
*
* @package    WordPress
* @subpackage AMORTEZ
* @author     Tona Theme
* @version    1.0
*/
?>
<?php global $wp_query;

$options = amortez_WSH()->option();
$allowed_html = wp_kses_allowed_html();

$page_id = ( $wp_query->is_posts_page ) ? $wp_query->queried_object->ID : get_the_ID();

$gallery = get_post_meta( $page_id, 'amortez_gallery_images', true );

$video = get_post_meta( $page_id, 'amortez_video_url', true );


$audio_type = get_post_meta( $page_id, 'amortez_audio_type', true );

?>

<div class="blog-details-content">
	<div class="news-block-two">
		<div class="inner-box">
			<div class="image-box">
				<figure class="image">
					<?php if($options->get('single_post_thumb' ) ): ?>		
						<?php the_post_thumbnail(); ?>
					<?php endif; ?>	
				</figure>
			<?php if($options->get('single_post_cat' ) ): ?>	
				<span class="post-date"><?php the_category(', '); ?></span>
			<?php endif; ?>
			</div>
			<div class="lower-content">
				<ul class="post-info clearfix">
					<?php if($options->get('single_post_author' ) ): ?>	
					<li class="admin">
						<?php echo get_avatar(get_the_author_meta('ID'), 35); ?>
						<a href="<?php echo esc_url(get_author_posts_url( get_the_author_meta('ID') )); ?>"><?php the_author(); ?></a>
					</li>
					<?php endif; ?>
					<?php if($options->get('single_post_date' ) ): ?>	
					<li>
						<i class="fal fa-calendar"></i>
						<a href="<?php echo get_day_link( get_the_time( 'Y' ), get_the_time( 'm' ), get_the_time( 'd' ) ); ?>"><?php echo get_the_date(); ?></a>
					</li>
					<?php endif; ?>
					<?php if($options->get('single_post_comments' ) ): ?>
					<li>
						<i class="fal fa-comments"></i>
						<?php comments_number(); ?>
					</li>
					<?php endif; ?>
				</ul>
				
				<div class="text">
					<?php the_content(); ?>
					<div class="clearfix"></div>
					<?php wp_link_pages(array('before'=>'<div class="paginate_links">'.esc_html__('Pages: ', 'amortez'), 'after' => '</div>', 'link_before'=>'', 'link_after'=>'')); ?>
				</div>
				
			</div>
		</div>
	</div>
	
	<?php amortez_template_load( 'templates/blog-single/social_share.php', compact( 'options', 'data' ) ); ?>
	
	<?php comments_template(); ?> 
	
</div>