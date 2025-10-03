# 🏕️ Merit Badge Tracker

**Video Demo:** [Watch on YouTube](https://www.youtube.com/watch?v=VTHYqiBqCKw)  

A full-stack web application for **Boy Scouts to track their merit badges** in one central place. Instead of scattered papers, spreadsheets, and documents, this app provides a **clean, persistent tracker** that saves progress across sessions and accounts.  

---

## 📖 Project Overview

As a Scout working toward rank advancement, I realized how messy and disorganized merit badge tracking could get. This project was built to solve that problem.  
The **Merit Badge Tracker** allows scouts worldwide to:

- Register and log in with a secure account  
- Add any of the **135 official merit badges** to their tracker  
- View badge requirements, Eagle-required status, and badge images  
- Track progress (Not Started → In Progress → Completed)  
- Save progress across sessions tied to their account  
- Delete badges from their tracker at any time  

---

## 🚀 Features

- **User Authentication**
  - Secure signup with first name, last name, email, password (hashed), and rank  
  - Login with credentials validated against the database  

- **Badge Tracker Table**
  - Displays badge name, Eagle-required status, requirements, and progress status  
  - Supports live updates and persistence through the database  
  - Option to delete badges from a user’s personal tracker  

- **Badge Database**
  - All 135 badges preloaded into a `Badges` table  
  - Populated using a Google Sheets concatenate function to save time  

- **Progress Tracking**
  - Each badge has three possible states: **Not Started, In Progress, Completed**  
  - Updates stored per user in the `Data` table  

---

## 🏗️ Tech Stack

- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP  
- **Database:** MySQL  
- **Additional Tools:** Google Sheets (for badge list generation)  

---

## 📂 Database Design

The app uses **three core tables**:  

1. **Users**
   - `id` (primary key)  
   - `first_name`, `last_name`, `email`, `password_hash`, `rank`  

2. **Badges**
   - `badge_id` (primary key)  
   - `badge_name`, `eagle_required`, `requirements`  

3. **Data** (tracks user progress)
   - `user_id` (foreign key → Users.id)  
   - `badge_id` (foreign key → Badges.badge_id)  
   - `status` (Not Started / In Progress / Completed)  

---

## ⚙️ How It Works

1. **Signup/Login**  
   - On the homepage, users can create an account. Passwords are hashed before being saved to the `Users` table.  
   - Returning users log in with email + password, validated against stored credentials.  

2. **Adding a Badge**  
   - A dropdown menu lists all 135 badges.  
   - Selecting a badge and clicking *Add to Tracker!* inserts it into the user’s personal table.  
   - A query fetches all badge details (`WHERE badge_id = selected_id`) and displays them in the table.  

3. **Tracking Progress**  
   - Each badge row includes status buttons: *Not Started*, *In Progress*, *Completed*.  
   - Clicking updates the user’s record in the `Data` table, tied to their `user_id`.  

4. **Deleting a Badge**  
   - Users can remove a badge from their personal tracker without affecting the global `Badges` database.  
   - A delete query removes only the row where `badge_id = selected_id AND user_id = current_user`.  

---

## 🧠 Lessons Learned

- First exposure to **PHP + MySQL integration**  
- Learned to design relational databases and write SQL queries for **CRUD operations**  
- Implemented **password hashing** for user security  
- Automated repetitive data entry (135 badges) using **Google Sheets concatenation**  
- Gained experience building a **practical tool from a real personal need**  

---

Built by **Aydin Merchant** as a CS50 Final Project.  
Inspired by my own journey as a Boy Scout — created to help Scouts everywhere track their merit badge progress in a clean and reliable way.  
