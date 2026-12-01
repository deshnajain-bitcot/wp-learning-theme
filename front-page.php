<?php

     get_header();

            if (have_posts()) :
                while (have_posts()) : the_post(); ?>
                
                    <?php the_content(); ?>
                
                <?php endwhile;
                
                else :
                    echo '<p>No content found</p>';
                
                endif; ?>



                <hr>
                <?php
                
                $DashboardPosts =new WP_Query('cat=12,8');

                
                if ($DashboardPosts-> have_posts()) :
                while ($DashboardPosts-> have_posts()) : $DashboardPosts->the_post(); 
                ?>
                
                
                    
                    <h3>  <a href="<?php the_permalink(); ?>"> <?php the_title(); 
                    echo "<br>"; 
                    ?>
                
                </a></h3>
                   
                
                <?php endwhile;
                
                else :
                    echo '<p>No content found</p>';
                
                endif;
                
               wp_reset_postdata(); 
                ?>

                <hr>
               <?php
              
                $myPosts = new WP_Query('p=84');

                if ($myPosts->have_posts()) :
                    while ($myPosts->have_posts()) :
                        $myPosts->the_post();

                        the_title();

                    endwhile;
                endif;

                wp_reset_postdata();
                ?>
                <hr>


                <?php
    // the_title();
                $args = array(
                    'p' => 17,
                    'meta_query' => array(
                        array(
                            'key'     => '_thumbnail_id',
                            'compare' => 'EXISTS'
                        )
                    )
                );

                $myPosts = new WP_Query($args);

                if ($myPosts->have_posts()) :
                    while ($myPosts->have_posts()) :
                        $myPosts->the_post();

                        the_title();
                        the_post_thumbnail('small-thumbnail');
                        echo "<br>";

                    endwhile;
                else :
                    echo "No post or featured image found";
                endif;

                wp_reset_postdata();
// the_title();
                ?>


                <hr>
                <?php

                $args = array(
                    'tag' => 'theme',
                    'tag' => 'wordpress'
                );

                $myPosts = new WP_Query($args);

                if ($myPosts->have_posts()) :
                    while ($myPosts->have_posts()) :
                        $myPosts->the_post();

                        the_title();
                         echo "<br>"; 

                    endwhile;
                endif;

                wp_reset_postdata();

                



    get_footer();

?>