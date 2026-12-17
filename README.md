##Event App
## Kaydence Norris

#To run this project you must set up you config folder for the database outside of the project folder. You then need to create a file to hold you database host, username, and password. That needs to live outside your project in htdocs You have to put the path to the config file somewhere in your app to be able to connect to your database. 

# You also must run the Event.sql script to create the database. Go into localhost/phpmyadmin. There will be a "sql" button that you can click. It will take you to a text editor. Copy and paste the file into the text editor and then hit go at the bottom. Alternatively you could go to the import tab at the top and choose the sql file from there.


# I completed option B the CSV file creation and sorting.
#To test it go into the seeRegistrations page an at the top there is a dropdown of every event. Choose a option and hit the sort button. After you hit the sort button a download button will show up, and you can click that to automatically download the CSV.