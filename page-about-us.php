<?php

get_header();
?>

     <?php if (have_posts()) :
	while (have_posts()) : the_post(); ?>
	
	<article class="post page">
<!-- 		
		<?php
		
		if ( has_children() OR $post->post_parent > 0 ) { ?>
			
			<nav class="site-nav children-links clearfix">

				<span class="parent-link"><a href="<?php echo get_the_permalink(get_top_ancestor_id()); ?>"><?php echo get_the_title(get_top_ancestor_id()); ?></a></span>

				<ul>
					<?php

					$args = array(
						'child_of' => get_top_ancestor_id(),
						'title_li' => ''
					);

					?>

					<?php wp_list_pages($args); ?>
				</ul>
			</nav>
			
		<?php } ?> -->
	
		<h2><?php the_title(); ?></h2>
		<?php the_content(); ?>
		</article>
		
		<?php endwhile;
		
		else :
			echo '<p>No content found</p>';
		
		endif;?>

		<hr>

		<h2>Recent Blog Posts</h2>
		<?php

		// $our_current_page= get_query_var('paged'); 

		$query_post= new WP_Query(array(
			// 'category_name'=> '	Installing Themes,	WordPress Dashboard',
			'posts_per_page'=> 3,
			'paged'=>get_query_var('paged'),

		));

		

		if($query_post->have_posts()):
			while($query_post->have_posts()):
				$query_post->the_post();
				?>
				<li><a href="<?php the_permalink(); ?> "> <?php the_title(); ?> </a></li>
				<?php endwhile; 

		echo paginate_links(array(
			'total'=>$query_post->max_num_pages
		));
				else :
			echo '<p>No content found123</p>';
		
		endif;?>


<?php
get_footer();

?>