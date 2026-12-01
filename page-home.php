<?php

     get_header();
     echo  "<h1 style='color: red; font-size: 40px; text-align: center;'>Learning Custom Theme Development</h1>";
       
       if(have_posts())
        
            {
                    while(have_posts())
                        {
                          
                          the_post();
                               the_content();

                }

            }

            else{
                echo " No Content Found";
            }

            get_footer();
 ?>