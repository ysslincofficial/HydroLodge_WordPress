# Overview
Hydro Lodge WordPress is the website and content-management component of Hydro Lodge, providing a platform for organizing, managing and publishing project information and resources.

## Purpose

The platform supports Hydro Lodge's contribution to regional growth and development through:
Publishing growing, food production and related information.
Organizing educational materials, practical guidance and community resources.
Making knowledge and resources more accessible to households, businesses and communities.

## Relationship to Other Projects

Hydro Lodge WordPress is part of the Physical pillar of YSSL Inc.. It connects with the separate WordPress Database repository and the Hydro Lodge Server, providing a content foundation for future integration with the App.

## Repository Contents

Supporting development is organized across the following repositories:
- [Hydro Lodge](https://github.com/ysslincofficial/Hydro-Lodge): Central project overview and development information.
- [Hydro Lodge Server](https://github.com/ysslincofficial/Hydrolodge-Server): Backend services and application data management.
- [Hydro Lodge General](https://github.com/ysslincofficial/Hydrolodge-General-Repo): Technical references and draft API schema.
- [Hydro Lodge WordPress Database](https://github.com/ysslincofficial/Hydrolodge-WordPress-Database): WordPress database table-storage files.
- [Hydro Lodge Sensor](https://github.com/ysslincofficial/Hydro-Lodge-Sensor): Experimental EIT measurement and reconstruction.

## Setup and Running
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

## Development Status
The repository contains WordPress 6.9.4 and standard themes and plugins. Database-storage files are maintained separately. The Server has WordPress REST API endpoints, while the App's article screens still use sample content. The components are not yet fully integrated.

## Development Direction

Development aims to connect WordPress content with the Server and App, supporting access to growing knowledge, educational materials and practical resources as part of a wider regional resource system.

## Licensing

Original Hydro Lodge materials owned by or authorized for licensing by YSSL Inc. are governed by the [Hydro Lodge MIT License](https://github.com/ysslincofficial/Hydro-Lodge-App/blob/main/LICENSE). WordPress is distributed under the GNU General Public License (GPL). Third-party themes, plugins and other materials remain subject to their respective licenses and terms.

## Support

Support helps advance the development of Hydro Lodge, including its website, content resources and connections with other project components.

[Support YSSL Inc. on GitHub Sponsors](https://github.com/sponsors/ysslincofficial) or contact [hi@yoursweetspot.life](mailto:hi@yoursweetspot.life).
