# Story-Planet
A library of stories users can add and read.

This is a school project and only meant to be viewed by peers of the same tech campus I am from (ROC Midden Nederland). To get access to Story Planet on your own pc or laptop, you must manually download the files and keep them in the same folder, otherwise it will not work. The JPG image included in the map must be included as well.

To load Story Planet, you must use XAMPP Control Panel and use APACHE. You must then load the folder where the files of codes of Story Planet are in using APACHE (it may differ per device). Once the folder is loaded through the localhost XAMPP and APACHE makes (you must click on "Admin" on Apache for this), you must then import the database to properly load Story Planet. Failure to do so, will not give you access to Story Planet.

If MySQL in the XAMPP control panel is on, click on its "Admin", and PHPMyAdmin will open. Import the database by either clicking on "Import", or copying the entire code inside of the story_planet.sql file, and pasting it in the SQL tab at the top. If there are no grammar or syntax issues, PHPMyAdmin will fully execute the command, and you will get the database needed to load Story Planet.

The password of the Admin as well as every new registered user, is censored with a hash, but the password itself does work. To get access to the Admin account, you must log in as "AdminOne", with its password being "AdminOne1". Unlike regular users, who will only be able to add and read stories, the Admin has access to an admin panel in the index page (overview), and is capable of deleting users and stories, as well as edit stories.

To make a new story (either as an admin or user), you must click on "add story" in the main overview page, and you will see a screen with "title", "genre", "rating" etc. You are NOT allowed to keep these empty. If you've added sufficient words, you are able to add the story and it will be added in the database, thus displayed in the main page. You are also redirected and you are able to read it.

Lastly: ONLY normal registered users are ONLY allowed to add and view stories. To edit and delete them, you must be an admin. An admin cannot make another user an admin.
