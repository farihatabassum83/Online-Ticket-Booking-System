# Online Bus Ticket Booking System

## Project Overview
This is a web-based Online Bus Ticket Booking System developed using PHP and MySQL.
The system allows users to search buses, book tickets, and view bookings.
Admin users can manage bus information through a secure admin panel.

---

## Features
- User Registration and Login
- Role-based Access (Admin / User)
- Search buses by route and date
- Ticket booking with seat availability check
- Cash on Counter payment system
- Admin panel for bus management (CRUD)
- Secure password hashing and prepared SQL statements

---

## Technologies Used
- Frontend: HTML, CSS
- Backend: PHP
- Database: MySQL
- Server: XAMPP (Apache + MySQL)

---

## Database Setup
1. Open phpMyAdmin
2. Create a database named:
   bus_booking
3. Run the provided SQL script to create tables:
   - users
   - buses
   - bookings

---

## How to Run the Project (Step-by-Step)

### Step 1: Install Requirements
- Install XAMPP
- Start Apache and MySQL from XAMPP Control Panel

### Step 2: Project Setup
1. Copy the project folder into:
   C:\xampp\htdocs\
2. Rename the folder if needed (e.g. Bus ticket)

### Step 3: Database Configuration
1. Open:
   config/db.php
2. Make sure database credentials are correct:
   - Host: localhost
   - User: root
   - Password: (empty)
   - Database: bus_booking

### Step 4: Run the Project
1. Open a browser
2. Go to:
   http://localhost/Bus%20ticket/
3. Register a new user
4. Change user role to admin (via phpMyAdmin) if needed
5. Login and use the system

---

## Admin Access
- Admin can add, edit, and delete buses
- Admin panel URL:
  http://localhost/Bus%20ticket/admin/buses.php

---

## User Access
- Users can search buses, book tickets, and view bookings
- My Tickets page:
  http://localhost/Bus%20ticket/users/my_tickets.php

---

## Payment Method
- Cash on Counter (No online payment gateway used)

---

## Security Measures
- Password hashing using password_hash()
- Prepared SQL statements to prevent SQL Injection
- Session-based authentication
- Role-based access control

---

## Author
Student Name: Fariha Tabassum  
Student ID: 2023000000083
Course:CSE372.2
