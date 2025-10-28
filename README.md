Course Creator - Laravel Web Application
A comprehensive course management system built with Laravel, allowing users to create courses with multiple modules and various content types.

🚀 Features
Course Management: Create, view, and delete courses
Multiple Modules: Add unlimited modules to each course
Rich Content Types: Support for videos, text, images, PDFs, and external links
File Upload: Handle video files up to 100MB for feature videos
Nested Structure: Clear visual hierarchy of courses → modules → contents
Responsive Design: Mobile-friendly interface using Bootstrap 5
Form Validation: Both frontend and backend validation
Database Relationships: Proper relational database design
Service Layer: Clean architecture with Repository pattern
📋 Requirements
PHP >= 8.1
Composer
MySQL/MariaDB
Node.js & NPM (optional, for asset compilation)
🛠️ Installation
1. Clone the Repository
bash
git clone <your-repo-url>
cd course-creator
2. Install Dependencies
bash
composer install
3. Environment Setup
bash
cp .env.example .env
php artisan key:generate
4. Configure Database
Edit .env file with your database credentials:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=course_creator
DB_USERNAME=root
DB_PASSWORD=your_password
5. Create Database
bash
mysql -u root -p
CREATE DATABASE course_creator;
exit;
6. Run Migrations
bash
php artisan migrate
7. Create Storage Link
bash
php artisan storage:link
8. Start Development Server
bash
php artisan serve
Visit: http://localhost:8000

📁 Project Structure
course-creator/
├── app/
│   ├── Http/Controllers/CourseController.php
│   ├── Http/Requests/StoreCourseRequest.php
│   ├── Models/
│   │   ├── Course.php
│   │   ├── Module.php
│   │   └── Content.php
│   └── Services/CourseService.php
├── database/migrations/
├── resources/views/
│   ├── layouts/app.blade.php
│   └── courses/
│       ├── create.blade.php
│       ├── index.blade.php
│       └── show.blade.php
└── routes/web.php
🎯 Usage
Creating a Course
Navigate to "Create Course" from the navbar
Fill in course details:
Title
Description
Category
Level (Beginner/Intermediate/Advanced)
Price (optional)
Feature Video (required, up to 100MB)
Add Modules:
Click "Add Module"
Enter module title and description
Set order number
Add Content to Each Module:
Click "Add Content" within a module
Enter content title
Select content type
Fill in type-specific fields
Click "Create Course" to save
Content Types Supported
Video: Upload video files (MP4, MOV, AVI, WMV)
Text: Rich text content
Image: Upload images (JPG, PNG, GIF)
PDF: Upload PDF documents
Link: External URL links
Viewing Courses
All courses are listed on the home page
Click "View" to see full course details
Accordion interface for modules and contents
Inline media preview for videos and images
Deleting Courses
Click the delete button on course cards or detail page
Confirmation dialog before deletion
Automatically removes all associated files
🏗️ Architecture
Design Patterns Used
Repository Pattern: Service layer (CourseService) separates business logic
MVC Pattern: Standard Laravel MVC structure
Form Request Validation: Dedicated request class for validation
Eloquent ORM: Database abstraction with relationships
Database Relationships
Course (1) ──── (N) Module (1) ──── (N) Content
One course has many modules
One module has many contents
Cascade delete on relationships
Validation Rules
Backend Validation
Course title: required, max 255 characters
Description: required, minimum 10 characters
Feature video: required, video file, max 100MB
Modules: minimum 1 required
Contents: minimum 1 per module required
Frontend Validation
Real-time field validation
File size checking
Required field indicators
User-friendly error messages
🔒 Security Features
CSRF protection on all forms
File type validation
File size limits
SQL injection prevention (Eloquent ORM)
Mass assignment protection
📊 Database Schema
courses
sql
id, title, description, category, feature_video, price, level, timestamps
modules
sql
id, course_id (FK), title, description, order, timestamps
contents
sql
id, module_id (FK), title, type, content, file_path, 
external_link, duration, order, timestamps
🧪 Testing
bash
# Run migrations in testing environment
php artisan migrate --env=testing

# Run tests (if implemented)
php artisan test
📸 Screenshots
Course Creation Form
Dynamic module and content addition
Drag and drop ordering
File upload with preview
Course List
Grid layout with course cards
Video preview thumbnails
Quick statistics
Course Details
Expandable module accordion
Inline content preview
Rich media display
🚧 Future Enhancements
 User authentication and authorization
 Course editing functionality
 Drag-and-drop reordering
 Bulk content upload
 Course categories management
 Student enrollment system
 Progress tracking
 Quiz and assessment module
 Certificate generation
 Payment integration
🤝 Contributing
Fork the repository
Create a feature branch (git checkout -b feature/AmazingFeature)
Commit changes (git commit -m 'Add AmazingFeature')
Push to branch (git push origin feature/AmazingFeature)
Open a Pull Request
📝 License
This project is open-source and available under the MIT License.

👨‍💻 Developer
Created with ❤️ by Imam Hossain

📧 Contact
For questions or support, please contact: md.imamhossain.bng@gmail.com

Troubleshooting
Storage Link Issues
bash
php artisan storage:link
Permission Issues
bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
Database Connection Issues
Check .env database credentials
Ensure MySQL service is running
Verify database exists
File Upload Issues
Check php.ini upload_max_filesize and post_max_size
Verify storage directory permissions
Check disk space availability
Performance Optimization
Enable Laravel caching: php artisan config:cache
Optimize routes: php artisan route:cache
Enable query caching for production
Use CDN for static assets
Implement lazy loading for media files
<img width="1365" height="626" alt="image" src="https://github.com/user-attachments/assets/13ee9a3b-5abf-42b3-bf4e-96c692bf2288" />
<img width="1366" height="1092" alt="image" src="https://github.com/user-attachments/assets/6d27a044-8633-4bda-abb8-719943da3a0c" />

