# Contributing to Smart Resume Builder

Thank you for your interest in contributing to Smart Resume Builder! This document provides guidelines and information for contributors.

## 🚀 Getting Started

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Git
- Composer (for development dependencies)

### Development Setup

1. **Fork and Clone**
   ```bash
   git clone https://github.com/yourusername/smart-resume-builder.git
   cd smart-resume-builder
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Setup Database**
   ```bash
   php setup.php
   ```

4. **Start Development Server**
   ```bash
   php -S localhost:8000
   ```

## 📝 Development Guidelines

### Code Style
- Follow PSR-12 coding standards
- Use meaningful variable and function names
- Add comments for complex logic
- Keep functions small and focused

### Security
- Always use prepared statements for database queries
- Validate and sanitize all user inputs
- Use `htmlspecialchars()` for output escaping
- Never store passwords in plain text

### Testing
- Write tests for new features
- Ensure all tests pass before submitting PR
- Test on multiple PHP versions (7.4, 8.0, 8.1, 8.2)

## 🔄 Pull Request Process

1. **Create Feature Branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. **Make Changes**
   - Write clean, documented code
   - Add tests if applicable
   - Update documentation if needed

3. **Commit Changes**
   ```bash
   git add .
   git commit -m "Add: Brief description of changes"
   ```

4. **Push and Create PR**
   ```bash
   git push origin feature/your-feature-name
   ```

5. **Submit Pull Request**
   - Provide clear description of changes
   - Reference any related issues
   - Ensure CI checks pass

## 🐛 Bug Reports

When reporting bugs, please include:
- PHP version
- Web server type and version
- Database type and version
- Steps to reproduce
- Expected vs actual behavior
- Screenshots if applicable

## ✨ Feature Requests

For feature requests, please:
- Check existing issues first
- Provide clear use case
- Explain expected behavior
- Consider implementation complexity

## 📋 Issue Labels

- `bug` - Something isn't working
- `enhancement` - New feature or request
- `documentation` - Improvements to documentation
- `good first issue` - Good for newcomers
- `help wanted` - Extra attention is needed

## 🏗️ Project Structure

```
smart-resume-builder/
├── 📄 login.php              # User authentication
├── 📄 register.php           # User registration
├── 📄 dashboard.php          # Main application interface
├── 📄 generate_pdf.php       # PDF generation
├── 📄 db_connect.php         # Database configuration
├── 📄 database.sql           # Database schema
├── 📄 demo_data.sql          # Demo data
├── 📄 setup.php              # Setup script
├── 📁 fpdf/                  # PDF library
├── 📁 screenshots/           # Demo images
└── 📁 .github/               # GitHub workflows
```

## 🔧 Development Tools

### Code Quality
```bash
# Run PHP CS Fixer
composer cs-fix

# Run PHPStan
composer stan

# Run all quality checks
composer quality
```

### Testing
```bash
# Run tests
composer test

# Run with coverage
composer test-coverage
```

## 📚 Resources

- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [FPDF Documentation](http://www.fpdf.org/)
- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)

## 💬 Community

- GitHub Issues: For bug reports and feature requests
- GitHub Discussions: For questions and general discussion
- Pull Requests: For code contributions

## 📄 License

By contributing, you agree that your contributions will be licensed under the MIT License.

---

Thank you for contributing to Smart Resume Builder! 🎉
