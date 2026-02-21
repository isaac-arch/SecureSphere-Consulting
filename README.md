# SecureSphere Consulting
Corporate Cybersecurity Consulting Website
Built with PHP, HTML, CSS and JavaScript
No Database Required

--------------------------------------------------

PROJECT OVERVIEW

SecureSphere Consulting is a multi-page corporate cybersecurity consulting website designed for enterprise branding in 2026.

The project simulates a real-world cybersecurity consulting company that provides:

- Security audits
- Threat intelligence
- Compliance advisory
- Penetration testing
- Risk management services
- Enterprise consulting

The website includes an admin dashboard, contact system, and blog system powered by file handling (no database).

--------------------------------------------------

WHY THIS PROJECT IS IMPORTANT

Cybersecurity is one of the highest demand industries globally in 2026.

This project demonstrates:

- Backend logic using PHP
- File handling (without database)
- Multi-page architecture
- Modular structure using includes
- Form processing
- Admin content management
- Enterprise UI structure
- XAMPP server deployment

Perfect for:
- Portfolio
- Graduate Assistant role
- Cybersecurity consulting demo
- ICT unit presentation
- Academic projects

--------------------------------------------------

TECHNOLOGIES USED

Frontend:
- HTML5
- CSS3 (External Stylesheet)
- JavaScript

Backend:
- PHP (File handling system)

Server:
- XAMPP (Apache)

--------------------------------------------------

FOLDER STRUCTURE

securesphere/
│
├── index.php
├── about.php
├── services.php
├── threat.php
├── compliance.php
├── industries.php
├── blog.php
├── contact.php
├── request-audit.php
├── admin.php
├── careers.php
├── privacy.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── data/
│   ├── blog.txt
│   └── messages.txt
│
└── README.md

--------------------------------------------------

HOW TO INSTALL AND RUN USING XAMPP

STEP 1:
Download and install XAMPP.

STEP 2:
Open XAMPP Control Panel.

STEP 3:
Start Apache.

STEP 4:
Navigate to:

C:\xampp\htdocs\

STEP 5:
Copy the entire "securesphere" folder into htdocs.

Final path should be:

C:\xampp\htdocs\securesphere\

STEP 6:
Open your browser.

Type:

http://localhost/securesphere/

Press Enter.

--------------------------------------------------

HOW THE SYSTEM WORKS

1. Contact Page
   - Users submit message
   - Message saved inside data/messages.txt

2. Blog Page
   - Reads blog posts from data/blog.txt
   - Displays them dynamically

3. Admin Page
   - Allows admin to publish blog posts
   - Allows viewing client messages
   - No login system (for simplicity)

4. Includes Folder
   - header.php and footer.php are reused across all pages
   - Makes site modular and clean

--------------------------------------------------

IMPORTANT CONFIGURATION NOTES

- Make sure Apache is running.
- Ensure folder is directly inside htdocs.
- Ensure files are saved as .php (not .php.txt).
- Ensure data folder exists.
- Ensure blog.txt and messages.txt exist.
- If permission error occurs, right-click data folder → Properties → Allow write access.

--------------------------------------------------

FEATURES

- Responsive layout
- Multi-page corporate design
- PHP backend
- File-based content management
- Enterprise branding
- Professional structure
- No database required
- No configuration complexity

--------------------------------------------------

FUTURE UPGRADE OPTIONS

- Add authentication system
- Add MySQL database
- Add role-based admin
- Add email notification system
- Add real-time dashboard
- Convert to SaaS security monitoring platform

--------------------------------------------------

AUTHOR

Developed by:
Drwebinstitute for Isaac Arch

Computer Science Graduate
Cybersecurity & Data Systems Enthusiast
DR WEB INSTITUTE

--------------------------------------------------

END OF DOCUMENT