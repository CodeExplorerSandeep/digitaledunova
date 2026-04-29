# DigitalEduNova - Site Map

This document provides a comprehensive site map showing all pages, navigation paths, and user workflows for the DigitalEduNova system.

## Site Structure Overview

```
DigitalEduNova
├── Public Pages
│   ├── Landing Page
│   ├── Login
│   ├── Registration
│   ├── Forgot Password
│   └── Search
├── Admin Panel
│   ├── Dashboard
│   ├── User Management
│   ├── Course Management
│   ├── Batch Management
│   ├── Enrollment Requests
│   ├── Academic Management
│   ├── Financial Management
│   ├── Reports
│   └── Settings
├── Teacher Panel
│   ├── Dashboard
│   ├── Batch Management
│   ├── Materials
│   ├── Assignments
│   ├── Tests
│   ├── Attendance
│   └── Profile
├── Student Panel
│   ├── Dashboard
│   ├── My Courses
│   ├── Materials
│   ├── Assignments
│   ├── Tests
│   ├── Attendance
│   ├── Grades
│   ├── Payments
│   └── Profile
└── Parent Panel
    ├── Dashboard
    ├── My Children
    ├── Enrollment Requests
    ├── Courses & Batches
    ├── Performance
    ├── Attendance
    ├── Fees
    └── Profile
```

## Public Pages

### Landing Page
- **URL**: `/index.php`
- **Access**: Public
- **Features**:
  - Site overview
  - Course catalog display
  - Registration link
  - Login link
  - Public feedback submission

### Login Page
- **URL**: `/login.php`
- **Access**: Public
- **Features**:
  - User authentication
  - Role-based redirection
  - Forgot password link
  - Registration link

### Registration
- **URL**: `/index.php` (registration form)
- **Access**: Public
- **Features**:
  - New user registration
  - Role selection (student, teacher, parent)
  - Form validation
  - Admin approval required

### Forgot Password
- **URL**: `/forgot-password.php`
- **Access**: Public
- **Features**:
  - Email-based password recovery
  - Security question verification

### Reset Password
- **URL**: `/reset-password.php`
- **Access**: Public (with token)
- **Features**:
  - Password reset with token
  - Password strength validation

### Search
- **URL**: `/search.php` (API) and `/search-results.php`
- **Access**: Public
- **Features**:
  - Live search functionality
  - Course and batch search
  - AJAX-powered results

## Admin Panel

### Dashboard
- **URL**: `/admin/dashboard.php`
- **Access**: Admin only
- **Features**:
  - System statistics
  - Quick actions
  - Recent activity
  - User counts by role

### User Management

#### Users
- **URL**: `/admin/users.php`
- **Access**: Admin only
- **Features**:
  - Create, edit, delete users
  - Role assignment
  - User approval
  - User status management

#### Students
- **URL**: `/admin/students.php`
- **Access**: Admin only
- **Features**:
  - Student management
  - Registration number generation
  - Student profile management

#### Teachers
- **URL**: `/admin/teachers.php`
- **Access**: Admin only
- **Features**:
  - Teacher management
  - Teacher approval
  - Profile management

#### Parents
- **URL**: `/admin/parents.php`
- **Access**: Admin only
- **Features**:
  - Parent management
  - Student linkage
  - Profile management

### Course Management

#### Courses
- **URL**: `/admin/courses.php`
- **Access**: Admin only
- **Features**:
  - Create, edit, delete courses
  - Course image upload
  - Course description
  - Teacher assignment

#### Batches
- **URL**: `/admin/batches.php`
- **Access**: Admin only
- **Features**:
  - Create, edit, delete batches
  - Batch thumbnail upload
  - Pricing and discounts
  - Teacher assignment
  - Capacity management

### Enrollment Management

#### Enrollment Requests
- **URL**: `/admin/enrollment_requests.php`
- **Access**: Admin only
- **Features**:
  - View pending parent enrollment requests
  - Approve/reject requests
  - Request history
  - Rejection reason tracking

#### Approvals
- **URL**: `/admin/approvals.php`
- **Access**: Admin only
- **Features**:
  - Teacher approval requests
  - Student approval requests
  - Approval workflow

### Academic Management

#### Materials
- **URL**: `/admin/materials.php`
- **Access**: Admin only
- **Features**:
  - View all study materials
  - Material management
  - File validation

#### Assignments
- **URL**: `/admin/assignments.php`
- **Access**: Admin only
- **Features**:
  - View all assignments
  - Assignment overview
  - Submission tracking

### Financial Management

#### Payments
- **URL**: `/admin/payments.php`
- **Access**: Admin only
- **Features**:
  - View all payments
  - Payment status tracking
  - Transaction management

#### Coupons
- **URL**: `/admin/coupons.php`
- **Access**: Admin only
- **Features**:
  - Create discount coupons
  - Coupon management
  - Usage tracking
  - Expiry management

### System Management

#### Notifications
- **URL**: `/admin/notifications.php`
- **Access**: Admin only
- **Features**:
  - Send notifications
  - Target specific roles
  - Notification history

#### Feedback
- **URL**: `/admin/feedback.php`
- **Access**: Admin only
- **Features**:
  - View user feedback
  - View public feedback
  - Feedback filtering
  - Rating analysis

#### Activity Log
- **URL**: `/admin/activity-log.php`
- **Access**: Admin only
- **Features**:
  - View system audit trail
  - User activity tracking
  - Action logging

#### Reports
- **URL**: `/admin/reports.php`
- **Access**: Admin only
- **Features**:
  - User reports
  - Course reports
  - Batch reports
  - Attendance reports
  - Assignment reports
  - Test reports
  - Payment reports
  - Export to CSV

#### Settings
- **URL**: `/admin/settings.php`
- **Access**: Admin only
- **Features**:
  - Site configuration
  - Logo upload
  - Site name
  - Theme settings

### Profile
- **URL**: `/admin/profile.php`
- **Access**: Admin only
- **Features**:
  - Update personal information
  - Change password
  - Profile picture upload

## Teacher Panel

### Dashboard
- **URL**: `/teacher/dashboard.php`
- **Access**: Teacher only
- **Features**:
  - Teacher statistics
  - Assigned batches
  - Quick actions
  - Recent activity

### Batch Management
- **URL**: `/teacher/batches.php`
- **Access**: Teacher only
- **Features**:
  - View assigned batches
  - Batch thumbnail upload
  - Student list per batch
  - Batch details

### Materials
- **URL**: `/teacher/materials.php`
- **Access**: Teacher only
- **Features**:
  - Upload study materials
  - Material management
  - File validation
  - Material organization by batch

### Assignments
- **URL**: `/teacher/assignments.php`
- **Access**: Teacher only
- **Features**:
  - Create assignments
  - View submissions
  - Grade submissions
  - Provide feedback

### Submissions
- **URL**: `/teacher/submissions.php`
- **Access**: Teacher only
- **Features**:
  - View student submissions
  - Download submissions
  - Grade assignments
  - Add feedback

### Tests
- **URL**: `/teacher/tests.php`
- **Access**: Teacher only
- **Features**:
  - Create tests
  - Add MCQ questions
  - Test management
  - View results

### Attendance
- **URL**: `/teacher/attendance.php`
- **Access**: Teacher only
- **Features**:
  - Mark attendance
  - View attendance history
  - Attendance reports
  - Student-wise tracking

### Feedback
- **URL**: `/teacher/feedback.php`
- **Access**: Teacher only
- **Features**:
  - View student feedback
  - Submit feedback

### Notifications
- **URL**: `/teacher/notifications.php`
- **Access**: Teacher only
- **Features**:
  - View notifications
  - Mark as read

### Profile
- **URL**: `/teacher/profile.php`
- **Access**: Teacher only
- **Features**:
  - Update personal information
  - Change password
  - Profile picture upload

## Student Panel

### Dashboard
- **URL**: `/student/dashboard.php`
- **Access**: Student only
- **Features**:
  - Student statistics
  - Enrolled courses
  - Quick actions
  - Recent activity

### My Courses
- **URL**: `/student/my-courses.php`
- **Access**: Student only
- **Features**:
  - View enrolled courses
  - Course details
  - Batch information

### Enroll
- **URL**: `/student/enroll.php`
- **Access**: Student only
- **Features**:
  - Browse available courses
  - View batch details
  - Enroll in batches
  - Payment processing

### Materials
- **URL**: `/student/materials.php`
- **Access**: Student only
- **Features**:
  - View study materials
  - Download materials
  - Filter by batch

### Assignments
- **URL**: `/student/assignments.php`
- **Access**: Student only
- **Features**:
  - View assignments
  - Submit assignments
  - View submission status
  - View grades

### Tests
- **URL**: `/student/tests.php`
- **Access**: Student only
- **Features**:
  - View available tests
  - Attempt tests
  - View test results
  - MCQ support

### Attendance
- **URL**: `/student/attendance.php`
- **Access**: Student only
- **Features**:
  - View attendance record
  - Attendance percentage
  - Attendance history

### Grades
- **URL**: `/student/grades.php`
- **Access**: Student only
- **Features**:
  - View grades
  - Grade history
  - Performance tracking

### Payments
- **URL**: `/student/payments.php`
- **Access**: Student only
- **Features**:
  - View payment history
  - Make payments
  - View invoices

### Invoice
- **URL**: `/student/invoice.php`
- **Access**: Student only
- **Features**:
  - View invoices
  - Download invoices
  - GST breakdown

### Receipt
- **URL**: `/student/receipt.php`
- **Access**: Student only
- **Features**:
  - View payment receipts
  - Download receipts

### Feedback
- **URL**: `/student/feedback.php`
- **Access**: Student only
- **Features**:
  - Submit feedback
  - View feedback history

### Notifications
- **URL**: `/student/notifications.php`
- **Access**: Student only
- **Features**:
  - View notifications
   - Mark as read

### Profile
- **URL**: `/student/profile.php`
- **Access**: Student only
- **Features**:
  - Update personal information
  - Change password
  - Profile picture upload

## Parent Panel

### Dashboard
- **URL**: `/parent/dashboard.php`
- **Access**: Parent only
- **Features**:
  - Parent statistics
  - Linked children list
  - Quick actions
  - Recent activity

### My Children
- **URL**: `/parent/dashboard.php` (My Children section)
- **Access**: Parent only
- **Features**:
  - View linked children
  - View child details
  - Add course/batch to children
  - View child progress

### Enrollment Requests
- **URL**: `/parent/enrollment_requests.php`
- **Access**: Parent only
- **Features**:
  - Submit enrollment requests for children
  - View request status
  - Purchase batches for approved students
  - View approved students

### Enroll
- **URL**: `/parent/enroll.php`
- **Access**: Parent only
- **Features**:
  - Browse available courses
  - View batch details
  - Enroll children in batches
  - Payment processing

### Courses
- **URL**: `/parent/courses.php`
- **Access**: Parent only
- **Features**:
  - View available courses
  - Course catalog

### Batches
- **URL**: `/parent/batches.php`
- **Access**: Parent only
- **Features**:
  - View available batches
  - Batch details
  - Pricing information

### My Courses
- **URL**: `/parent/my-courses.php`
- **Access**: Parent only
- **Features**:
  - View children's enrolled courses
  - Course progress

### Performance
- **URL**: `/parent/performance.php`
- **Access**: Parent only
- **Features**:
  - View child performance
  - Grades overview
  - Academic progress

### Attendance
- **URL**: `/parent/attendance.php`
- **Access**: Parent only
- **Features**:
  - View child attendance
  - Attendance percentage
  - Attendance history

### Fees
- **URL**: `/parent/fees.php`
- **Access**: Parent only
- **Features**:
  - View fee structure
  - Payment history
  - Pending payments

### Invoice
- **URL**: `/parent/invoice.php`
- **Access**: Parent only
- **Features**:
  - View invoices
  - Download invoices
  - GST breakdown

### Receipt
- **URL**: `/parent/receipt.php`
- **Access**: Parent only
- **Features**:
  - View payment receipts
  - Download receipts

### Feedback
- **URL**: `/parent/feedback.php`
- **Access**: Parent only
- **Features**:
  - Submit feedback
  - View feedback history

### Profile
- **URL**: `/parent/profile.php`
- **Access**: Parent only
- **Features**:
  - Update personal information
  - Change password
  - Profile picture upload

## Visitor Pages

### Courses
- **URL**: `/visitor/courses.php`
- **Access**: Public
- **Features**:
  - View course catalog
  - Course details
  - Batch information
  - Registration link

## User Workflows

### Student Enrollment Workflow
1. Student registers on landing page
2. Admin approves student account
3. Student logs in
4. Student browses courses (My Courses → Enroll)
5. Student selects batch
6. Student makes payment
7. Student receives enrollment confirmation
8. Student accesses course materials

### Parent Enrollment Workflow
1. Parent registers on landing page
2. Admin approves parent account
3. Parent links children to account
4. Parent submits enrollment request for child (Dashboard → Add Course)
5. Admin reviews and approves request
6. Parent purchases batch for child
7. Parent monitors child progress

### Teacher Workflow
1. Teacher registers on landing page
2. Admin approves teacher account
3. Teacher logs in
4. Teacher views assigned batches
5. Teacher uploads materials
6. Teacher creates assignments
7. Teacher marks attendance
8. Teacher grades submissions

### Admin Workflow
1. Admin logs in
2. Admin manages users
3. Admin creates courses and batches
4. Admin assigns teachers to batches
5. Admin approves enrollment requests
6. Admin monitors system activity
7. Admin generates reports

## Navigation Structure

### Admin Navigation
- Dashboard
- Users
  - All Users
  - Students
  - Teachers
  - Parents
- Courses
  - Courses
  - Batches
- Academic
  - Materials
  - Assignments
- Enrollment
  - Enrollment Requests
  - Approvals
- Financial
  - Payments
  - Coupons
- System
  - Notifications
  - Feedback
  - Activity Log
  - Reports
  - Settings
- Profile

### Teacher Navigation
- Dashboard
- Batches
- Materials
- Assignments
- Submissions
- Tests
- Attendance
- Notifications
- Profile

### Student Navigation
- Dashboard
- My Courses
- Enroll
- Materials
- Assignments
- Tests
- Attendance
- Grades
- Payments
- Notifications
- Profile

### Parent Navigation
- Dashboard
- My Children
- Enrollment Requests
- Courses
- Batches
- Performance
- Attendance
- Fees
- Notifications
- Profile

## URL Patterns

### Admin
- `/admin/*.php` - All admin pages

### Teacher
- `/teacher/*.php` - All teacher pages

### Student
- `/student/*.php` - All student pages

### Parent
- `/parent/*.php` - All parent pages

### Public
- `/index.php` - Landing page
- `/login.php` - Login
- `/logout.php` - Logout
- `/forgot-password.php` - Forgot password
- `/reset-password.php` - Reset password
- `/search.php` - Search API
- `/search-results.php` - Search results

## Access Control

### Role-Based Access
- **Admin**: Full system access
- **Teacher**: Assigned batches and related features
- **Student**: Enrolled courses and related features
- **Parent**: Linked children and monitoring features
- **Visitor**: Public pages only

### Authentication Required
All panel pages (admin, teacher, student, parent) require authentication and appropriate role authorization.

## File Upload Locations

### Uploads Directory Structure
```
/uploads/
├── batches/          # Batch thumbnails
├── courses/          # Course images
├── materials/        # Study materials
└── profile_pictures/ # User profile pictures
```

## API Endpoints

### Search API
- **URL**: `/search.php`
- **Method**: GET
- **Parameters**: `q` (search query)
- **Returns**: JSON search results

## External Links

### Documentation
- [README.md](README.md) - System overview
- [INSTALLATION.md](INSTALLATION.md) - Installation guide
- [DEPLOYMENT.md](DEPLOYMENT.md) - Deployment guide
- [SITEMAP.md](SITEMAP.md) - This file

## Support

For navigation or page access issues:
1. Check user role and permissions
2. Verify authentication status
3. Review access control in `includes/auth.php`
4. Check URL routing
