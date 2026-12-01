<?php
/* Template Name: Special Layout*/

     get_header();
       
          echo $_SERVER['SERVER_NAME'];
       
          if ($_SERVER['REQUEST_METHOD'] == 'POST') {

              echo '<pre>';
              print_r($_POST);
              echo '</pre>';

          }

       
      //  if (isset($_GET['contact_name']))
      //    {
      //    echo $_GET['contact_name'];
      //   }

       get_template_part('contact-form');


       if(have_posts())
        
            {
                   while(have_posts())
                 {
                           the_post();
                        
                            echo "<h2 style='color: blue; font-size: 30px' > i am for special layout</h2>";
                            the_content();
                   
                  }
            }
        else{
                echo " No Content Found";
            }

    get_footer();
 ?>