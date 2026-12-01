<article class="post <?php if ( has_post_thumbnail() ) { ?>has-thumbnail <?php } ?>">

			<div class="post-thumbnail">
			 <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('small-thumbnail'); ?></a>
		    </div> 

		        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		        <p class="post-info">
                <?php the_time('F j, Y '); ?>
                | by
                <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
                    <?php the_author(); ?>
                </a>
                | Posted in  <?php the_category(', '); ?> </p>

	         	<p><?php the_excerpt(); ?>
				<a href="<?php the_permalink(); ?>">
                 Read more &raquo;
                </a></p>
	
</article>

 <!-- <?php echo $args['names'];
 echo $args['ages']; ?> -->