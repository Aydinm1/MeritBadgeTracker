# Merit Badge Tracker
#### Video Demo:  https://www.youtube.com/watch?v=VTHYqiBqCKw
#### Description:

My project is a tracker where you can add merit badges and track the date and status in one spot. It also provides the nessecary requirments as well as the badge image and if it's eagle required or not.
All the mentioned information comes from a database where each badge is stored with an Id, Name, Eagle Required, Link, and IMG. When you first open up the site, you are greeted with a sign up and login screen.
I use a database called Users to save the email, password in a hashed form, first and last name, and the boy scout rank. Upon logging in, there is a blank table with no rows yet. On the right hand side is a
button which says Add to Tracker! and a select field with all 135 merit badges in there. I created this using google sheets to save the time of manually typing all of those out. I take the value of the select
which is the same as the badge's id and the id of the user and run a query to collec all the information about that badge and then I create a row to my table and plug it all with information on that single click.
I also store that badge id to the user so that if you close the page and come back later or someone else logs in, your data will be saved and still be there once you relogin. There is also a status section
on each of the tables with a status section where you can click one of the three buttons that say not started, in progress, and completed and saves this to the database where the user's progress is stored.
At the end, there is also a delete button incase you accidently add a merit badge, or decide you don't want to complete it anymore.

This was a very fun project which I enjoyed thoroughly and took me a bit of time to sort out many details and a lot of youtube watching :) I hope you enjoy!