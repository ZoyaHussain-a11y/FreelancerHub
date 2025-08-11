# FreelancerHub

A comprehensive web platform connecting freelancers with employers, built with PHP, MySQL, HTML, CSS, and JavaScript.

## Key Features

### For Freelancers
- **Advanced Job Search**: Filter jobs by category, skills, budget, and deadline
- **Personalized Dashboard**: Track applications, messages, and saved jobs
- **Portfolio Showcase**: Upload work samples and highlight your skills
- **Application Tracking**: Monitor the status of your job applications
- **Profile Visibility**: Control what employers see on your public profile

### For Employers
- **Job Posting**: Create detailed job listings with requirements and budget
- **Applicant Management**: Review, shortlist, and contact candidates
- **Company Profile**: Showcase your company and work culture
- **Talent Search**: Find and connect with skilled freelancers
- **Project Management**: Track project progress and milestones

### For Administrators
- **User Management**: Approve/disable user accounts
- **Content Moderation**: Review and approve job postings
- **Analytics Dashboard**: View platform statistics and growth metrics
- **System Configuration**: Manage site settings and email templates
- **Security Controls**: Monitor and prevent suspicious activities

## System Requirements

### Server Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher or MariaDB 10.3+
- Web server (Apache 2.4+ or Nginx 1.18+)
- PHP extensions: PDO, MySQLi, OpenSSL, JSON, cURL, GD Library
- Composer (for dependency management)

### Development Environment
- XAMPP/WAMP/MAMP (for local development)
- Git for version control
- Modern web browser (Chrome, Firefox, Edge, or Safari)
- Code editor (VS Code, PHPStorm, or Sublime Text)

## Installation Guide

### Prerequisites
1. Ensure you have XAMPP/WAMP/MAMP installed and running
2. Make sure PHP and MySQL services are running

### Step 1: Setup Database
1. Create a new MySQL database (e.g., `freelancerhub`)
2. Import the database schema:
   - Using phpMyAdmin: Import `database.sql` or `freelancerhub.sql`
   - Or via command line: `mysql -u username -p database_name < database.sql`

### Step 2: Configure Application
1. Open `db.php` and update the database credentials:
   ```php
   $db_host = 'localhost';
   $db_user = 'your_username';
   $db_pass = 'your_password';
   $db_name = 'freelancerhub';
   ```
2. Set proper file permissions:
   ```bash
   chmod 755 -R /path/to/freelancerhub/
   chmod 777 -R /path/to/freelancerhub/uploads/
   ```

### Step 3: Web Server Setup
1. For Apache: Ensure `mod_rewrite` is enabled
2. For Nginx: Configure proper rewrite rules
3. Set the document root to the `public` directory (if applicable)

### Step 4: Access the Application
1. Open your web browser
2. Navigate to: `http://localhost/FreelancerHub`
3. Default admin credentials (change after first login):
   - Email: admin@example.com
   - Password: admin123

## Project Structure

- `/` - Main application files
  - `admin.php` - Admin dashboard
  - `apply.php` - Job application handling
  - `employers.php` - Employers section
  - `freelancerss.php` - Freelancers section
  - `jobs.php` - Job listings
  - `post-job.php` - Job posting form
  - `profile.php` - User profiles
  - `reports.php` - Reporting system
  - `login.php` & `sign.php` - Authentication
  - `db.php` - Database configuration
- `/images` - Image assets
- `/uploads` - User-uploaded files

## Database

The database schema is provided in `database.sql` and `freelancerhub.sql`. Import one of these files to set up the required tables and initial data.

## Usage

1. **For Employers**:
   - Register/Login
   - Post job opportunities
   - Review applications
   - Manage job listings

2. **For Freelancers**:
   - Register/Login
   - Browse available jobs
   - Apply for jobs
   - Manage profile and portfolio

3. **For Administrators**:
   - Manage users
   - Approve/reject job postings
   - Generate reports
   - Monitor platform activity

## Contributing

We welcome contributions from the community! Here's how you can help:

### Reporting Issues
- Check existing issues before creating a new one
- Provide detailed steps to reproduce the issue
- Include screenshots or error messages if applicable
- Specify your environment (OS, PHP version, etc.)

### Development Workflow
1. Fork the repository
2. Create a feature branch: `git checkout -b feature/amazing-feature`
3. Commit your changes: `git commit -m 'Add some amazing feature'`
4. Push to the branch: `git push origin feature/amazing-feature`
5. Open a Pull Request

### Code Style
- Follow PSR-12 coding standards
- Write meaningful commit messages
- Add comments for complex logic
- Update documentation when making changes

### Testing
- Write unit tests for new features
- Test your changes thoroughly
- Ensure all tests pass before submitting a PR

## License

This project is open-source and available under the MIT License.

