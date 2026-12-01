<?php

get_header();

if (have_posts()) : ?>

        <h2> Serach Results for : <?php the_search_query(); ?></h2>
	<?php while (have_posts()) : the_post(); 
	get_template_part('content');
	?>
	
	
	<?php endwhile;
	echo paginate_links();
	
	else :
		echo '<p>No content found</p>';
	
	endif;
	
get_footer();

?>