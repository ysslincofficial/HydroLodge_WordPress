# HydroLodge_WordPress

WP Setup Instructions:
* https://www.youtube.com/watch?v=Rq1rMGITRrc 
* In order to run, need to have WP files locally in: xampp/htdocs
* Then open XAMPP and run Apache and MySQL Server
* Make a DB in phpMyAdmin titled ‘wordpress’
* Then go to ‘localhost/wordpress’
* The first time it may ask you to set up the database. Enter the following info:
    * Database Name: wordpress
    * Username: root
    * Password: [blank]
    * Database Host: localhost
    * Table Prefix: wp_
    * Click ‘Submit’
* It may ask you to copy a block of text and paste it into file called wp-config.php
    * If that file is not in /htdocs/wordpress create it and paste the block of text in file
    * Then try to setup the database again
* Then login with website credentials:
    * Username: hydrolodge
    * Password: yoursweetspotlife
    * To access front-end: localhost/wordpress
    * To access dashboard: localhost/wp-admin
