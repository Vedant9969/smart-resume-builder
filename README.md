# 📄 Smart Resume Builder

A modern, responsive web application built with PHP that allows users to create professional resumes and generate them as PDFs. Features a beautiful, glassmorphism-inspired interface with secure user authentication and data handling.

![Smart Resume Builder](https://img.shields.io/badge/PHP-7.4+-blue) ![License](https://img.shields.io/badge/License-MIT-green) ![Status](https://img.shields.io/badge/Status-Production%20Ready-brightgreen)

## ✨ Features

- 🔐 **Secure Authentication** - User registration and login with password hashing
- 🎨 **Modern UI/UX** - Beautiful glassmorphism design with smooth animations
- 📱 **Responsive Design** - Works perfectly on desktop, tablet, and mobile
- 📄 **PDF Generation** - Generate professional PDF resumes using FPDF
- 🔒 **Security First** - SQL injection protection and XSS prevention
- 📊 **Resume Management** - View and manage all your created resumes
- ⚡ **Fast & Lightweight** - Optimized for performance

## 🚀 Live Demo

### Demo Credentials
- **Email**: `demo@smartresume.com`
- **Password**: `password`

### Quick Setup
1. Clone the repository
2. Run `php setup.php` to set up the database
3. Access `http://localhost/smart-resume-builder/login.php`

### Demo Features
1. **Registration** - Create a new account with validation
2. **Login** - Secure authentication with error handling
3. **Resume Creation** - Fill out comprehensive resume form
4. **PDF Generation** - Download professionally formatted PDF
5. **Resume History** - View all your previously created resumes

## 📸 Screenshots

### Login Page
![Login Page](screenshots/login.png)
*Modern login interface with gradient background and glassmorphism design*

### Registration Page
![Registration Page](screenshots/register.png)
*User-friendly registration form with real-time validation*

### Dashboard
![Dashboard](screenshots/dashboard.png)
*Comprehensive dashboard with resume creation form and history*

### PDF Resume
![PDF Resume](screenshots/resume-pdf.png)
*Professional PDF output with clean formatting*

## 🛠️ Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP/LAMP (recommended for local development)

### Local Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/smart-resume-builder.git
   cd smart-resume-builder
   ```

2. **Setup Database**
   - Import the `database.sql` file into your MySQL database
   - Update database credentials in `db_connect.php` if needed

3. **Configure Web Server**
   - Place the project files in your web server's document root
   - For XAMPP: Copy to `C:\xampp\htdocs\`
   - For WAMP: Copy to `C:\wamp64\www\`

4. **Start Services**
   - Start Apache and MySQL services
   - Access the application at `http://localhost/smart-resume-builder/`

### Production Setup

1. **Server Requirements**
   - PHP 7.4+ with MySQL extension
   - Web server (Apache/Nginx)
   - SSL certificate (recommended)

2. **Database Configuration**
   ```php
   // Update db_connect.php with production credentials
   $host = "your-production-host";
   $user = "your-db-username";
   $pass = "your-db-password";
   $db = "resume_builder";
   ```

3. **Security Considerations**
   - Change default database credentials
   - Enable HTTPS
   - Set proper file permissions
   - Regular security updates

## 📁 Project Structure

```
smart-resume-builder/
├── 📄 login.php              # User login page
├── 📄 register.php           # User registration page
├── 📄 dashboard.php          # Main dashboard
├── 📄 generate_pdf.php       # PDF generation script
├── 📄 logout.php             # Logout functionality
├── 📄 db_connect.php         # Database connection
├── 📄 database.sql           # Database schema
├── 📁 fpdf/                  # FPDF library for PDF generation
├── 📁 screenshots/           # Demo screenshots
├── 📄 README.md              # Project documentation
├── 📄 .gitignore             # Git ignore rules
└── 📄 LICENSE                # MIT License
```

## 🔧 Configuration

### Database Setup
```sql
CREATE DATABASE resume_builder;
USE resume_builder;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE resumes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    education TEXT,
    experience TEXT,
    skills TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Environment Variables
```php
// db_connect.php
$host = "localhost";
$user = "root";
$pass = "";
$db = "resume_builder";
```

## 🎯 Usage

1. **Register** - Create a new account
2. **Login** - Access your dashboard
3. **Create Resume** - Fill out the resume form
4. **Generate PDF** - Download your professional resume
5. **Manage** - View and edit your resume history

## 🔒 Security Features

- **SQL Injection Prevention** - Prepared statements for all database queries
- **XSS Protection** - Input sanitization and output escaping
- **Password Security** - Bcrypt password hashing
- **Session Management** - Secure session handling
- **Input Validation** - Server-side validation for all inputs

## 🚀 Performance Optimizations

- **Minified CSS** - Optimized stylesheets
- **Efficient Queries** - Optimized database queries
- **Caching** - Browser caching for static assets
- **Responsive Images** - Optimized image loading

## 🚀 GitHub Setup

### Initial Setup
```bash
# Clone the repository
git clone https://github.com/yourusername/smart-resume-builder.git
cd smart-resume-builder

# Add remote origin (replace with your GitHub URL)
git remote add origin https://github.com/yourusername/smart-resume-builder.git

# Push to GitHub
git branch -M main
git push -u origin main
```

### Adding to Existing GitHub Repository
```bash
# Initialize git (if not already done)
git init

# Add all files
git add .

# Commit changes
git commit -m "Initial commit: Smart Resume Builder"

# Add remote repository
git remote add origin https://github.com/yourusername/smart-resume-builder.git

# Push to GitHub
git branch -M main
git push -u origin main
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Your Name**
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

## 🙏 Acknowledgments

- [FPDF](http://www.fpdf.org/) - PDF generation library
- [Font Awesome](https://fontawesome.com/) - Icons
- [Google Fonts](https://fonts.google.com/) - Typography

## 📊 Project Stats

![GitHub stars](https://img.shields.io/github/stars/yourusername/smart-resume-builder)
![GitHub forks](https://img.shields.io/github/forks/yourusername/smart-resume-builder)
![GitHub issues](https://img.shields.io/github/issues/yourusername/smart-resume-builder)
![GitHub pull requests](https://img.shields.io/github/issues-pr/yourusername/smart-resume-builder)

---

⭐ **Star this repository if you found it helpful!**
