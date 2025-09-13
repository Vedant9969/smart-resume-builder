-- Demo data for Smart Resume Builder
-- Run this after importing database.sql

USE resume_builder;

-- Insert demo user
INSERT INTO users (name, email, password) VALUES 
('Demo User', 'demo@smartresume.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert demo resume
INSERT INTO resumes (user_id, name, email, phone, address, education, experience, skills) VALUES 
(1, 'John Smith', 'john.smith@email.com', '+1 (555) 123-4567', '123 Main Street, New York, NY 10001', 
'Bachelor of Science in Computer Science
University of Technology, 2018-2022
GPA: 3.8/4.0

Relevant Coursework:
- Data Structures and Algorithms
- Database Management Systems
- Web Development
- Software Engineering', 

'Software Developer | TechCorp Inc. | 2022-Present
- Developed and maintained web applications using PHP, MySQL, and JavaScript
- Collaborated with cross-functional teams to deliver high-quality software solutions
- Improved application performance by 30% through code optimization
- Mentored junior developers and conducted code reviews

Web Development Intern | StartupXYZ | Summer 2021
- Built responsive websites using HTML, CSS, and JavaScript
- Assisted in database design and implementation
- Participated in agile development processes', 

'Programming Languages: PHP, JavaScript, Python, Java, C++
Web Technologies: HTML5, CSS3, Bootstrap, jQuery, AJAX
Databases: MySQL, PostgreSQL, MongoDB
Frameworks: Laravel, React, Node.js
Tools: Git, Docker, AWS, VS Code, Postman
Soft Skills: Team Leadership, Problem Solving, Communication, Project Management');

-- Note: The password hash above is for 'password' (demo123)
-- You can change it to any password you prefer for demo purposes
