# File-Based Login System in PHP

This project is a **File-Based Login System** developed using **PHP, HTML, and CSS**
The application includes a **Signup page**, **Login page**, **Dashboard**, and **Logout functionality**, with a **professional UI theme** similar to real-world web applications.

---

## Project Overview

The system allows users to:
- Create an account using a signup form
- Log in using stored credentials
- Access a protected dashboard after successful login
- Log out securely using session destruction

All user data is stored in a **single text file**, and authentication is performed by **reading and matching file records**.

---

## Features

- Signup form with **5 input fields**
- File-based user data storage
- User data stored using **append mode**
- Login authentication by reading text file
- Session-based access control
- Protected dashboard page
- Logout functionality
- Professional and clean UI theme
- No database usage

---

## Signup Form Fields

The signup form includes the following fields:
1. Full Name  
2. Email Address  
3. Username  
4. Password  
5. Phone Number

User data is stored in the following format inside the text file:
name|email|username|password|phone


---

## Authentication Process

- User registers through the signup page
- User data is saved in `users.txt`
- During login, PHP reads the text file line by line
- Username and password are matched
- On successful match:
  - PHP session is created
  - User is redirected to the dashboard
- If credentials do not match, an error message is displayed

---

## Dashboard

- The dashboard is accessible **only after login**
- Session validation is used to protect the page
- Displays logged-in user information
- Includes logout option to end the session

---

---

### Conclusion

This project successfully demonstrates a **file-based authentication system in PHP** using text files and sessions.  
It fulfills all the requirements and reflects a **real-world styled login system** without using a database.

---




