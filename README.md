📚 Publishing Company Website – Full Stack Design Documentation

📌 Project Title:

Hattus Publishers – Full Stack Publishing Company Website

🎯 Objective:

To design and develop a responsive and dynamic website for a publishing company that showcases books, authors, publishing services, and allows manuscript submissions. The system includes an admin dashboard for managing content and a user interface for client interactions, built using HTML, CSS, Bootstrap, PHP, and MySQL.

🧱 Technologies Used:

HTML5 – Semantic page structure and content

CSS3 – Custom styling and responsive design elements

Bootstrap 5 – Frontend responsiveness and UI components

PHP (Procedural/OOP) – Backend server logic and routing

MySQL – Database storage for books, authors, submissions, and users

 JavaScript – UI enhancement (file upload preview, modals)

🗂️ Project Structure:

pagecraft/

├── index.php

├── about.php

├── books.php

├── authors.php

├── services.php

├── submit-manuscript.php

├── contact.php

├── login.php

├── register.php

├── user-dashboard.php

├── admin/

│   ├── login.php

│   ├── dashboard.php

│   ├── manage-books.php

│   ├── manage-authors.php

│   ├── view-submissions.php

├── includes/

│   ├── db.php

│   ├── auth.php

│   ├── header.php

│   └── footer.php

├── css/

│   └── style.css

├── uploads/

│   └── (book covers, manuscripts)

└── sql/
    └── pagecraft_database.sql

🖼️ Key Features and Pages:
1. Homepage (index.php)

Featured books carousel and company intro

Quick links to authors, publishing services, and book categories

Testimonials from authors and readers

2. Books Page (books.php)

List of published books with thumbnails, titles, authors, and genres

Bootstrap grid layout for responsive viewing

3. Authors Page (authors.php)

Profiles of published authors with bios and their works

Link to individual author’s portfolio or website

4. Services Page (services.php)

Overview of publishing packages (editing, printing, distribution, marketing)

CTA to submit manuscripts

5. Manuscript Submission (submit-manuscript.php)

Logged-in users can submit manuscripts with:

Book title

Synopsis

Upload manuscript file (PDF/doc)

PHP backend stores data and files, sends confirmation message

6. User Dashboard (user-dashboard.php)

View submission status

Track manuscript reviews or rejections

Edit profile and change password

7. Admin Panel (admin/dashboard.php)

Manage book catalog and author records

Review and approve/reject submitted manuscripts

Update service information and homepage content

🧑‍💻 Design & UX Highlights:

Clean, Publishing-Oriented Design: Balanced layout, serif fonts, editorial-style aesthetics

Mobile-Responsive Interface: Bootstrap ensures accessibility across devices

Secure User Management: Session-based login and manuscript privacy controls

Modular Design: Header/footer includes and reusability of components

🗄️ Database Schema (MySQL Overview):

users – id, name, email, password, role

books – id, title, author_id, genre, cover_image, publish_date

authors – id, name, bio, photo

submissions – id, user_id, title, synopsis, manuscript_file, status

admins – id, username, password (hashed)

✅ Outcome:

A complete and functional publishing company website

Enables content browsing, author promotion, and secure manuscript submission

Demonstrates full-stack web development skills in a content and service-based business context
