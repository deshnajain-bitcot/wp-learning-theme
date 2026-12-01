<?php

get_header(); ?>
	
	

			<?php if (have_posts()) :
				while (have_posts()) : the_post();
                
				get_template_part('content', get_post_format());

				endwhile;

				// previous_posts_link();
				// next_posts_link();
				
				// echo paginate_links();

				
				 posts_nav_link(' | ', 'Next Posts', 'Previous Posts');
				 echo "<br> <br>Hello";
				 echo esc_html__('Welcome to my website', 'learningwordpress');
			


				else :
					echo '<p>No content found2</p>';

				endif;
				?>

	
	<?php get_footer();

?>