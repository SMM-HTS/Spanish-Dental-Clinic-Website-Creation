# Clínica Dental - PHP Backend Management System

## Overview
Complete PHP backend system for managing the dental clinic website with admin panel.

## Features
- **Admin Dashboard** with authentication
- **Content Management** (Services, Team, Testimonials, Gallery)
- **Contact Form** handling with database storage
- **Site Settings** management
- **Secure Admin Login** with strong credentials

## Installation

### 1. Database Setup
1. Create a MySQL database named `dental_clinic`
2. Run the setup script: `http://your-domain.com/setup.php?setup=1`
3. This will create all necessary tables and insert default data

### 2. Configuration
1. Update `.env` file with your database credentials
2. Update admin credentials if needed
3. Configure email settings for contact form notifications

### 3. File Permissions
Ensure the following directories have write permissions:
- `admin/api/` (for API endpoints)
- `api/` (for frontend API)

## Admin Access

### Login Credentials
- **Username**: `admin`
- **Password**: `DentalAdmin2025!Secure`

### Admin Panel URL
`http://your-domain.com/admin/`

## File Structure

```
├── admin/
│   ├── index.php          # Admin dashboard
│   ├── login.php          # Admin login page
│   ├── auth.php           # Authentication system
│   └── api/
│       ├── services.php   # Services management API
│       ├── team.php       # Team management API
│       ├── testimonials.php # Testimonials API
│       ├── gallery.php    # Gallery management API
│       ├── messages.php   # Contact messages API
│       └── settings.php   # Site settings API
├── api/
│   └── content.php        # Frontend content API
├── config.php             # Configuration loader
├── database.php           # Database connection and operations
├── contact_handler.php    # Contact form processor
├── setup.php              # Database setup script
└── .env                   # Environment variables
```

## Database Tables

### Core Tables
- `services` - Dental services information
- `team_members` - Team member profiles
- `testimonials` - Patient testimonials
- `gallery_items` - Gallery images and categories
- `contact_messages` - Contact form submissions
- `site_settings` - Website configuration
- `admin_users` - Admin user accounts

## API Endpoints

### Frontend API (`/api/content.php`)
- `GET /api/content.php?type=services` - Get all services
- `GET /api/content.php?type=team` - Get team members
- `GET /api/content.php?type=testimonials` - Get testimonials
- `GET /api/content.php?type=gallery` - Get gallery items
- `GET /api/content.php?type=settings` - Get site settings

### Admin APIs (`/admin/api/`)
- `GET/POST/PUT/DELETE /admin/api/services.php` - Services CRUD
- `GET/POST/PUT/DELETE /admin/api/team.php` - Team CRUD
- `GET/POST/PUT/DELETE /admin/api/testimonials.php` - Testimonials CRUD
- `GET/POST/PUT/DELETE /admin/api/gallery.php` - Gallery CRUD
- `GET/POST /admin/api/messages.php` - Messages management
- `GET/POST /admin/api/settings.php` - Settings management

## Security Features

### Authentication
- Secure password hashing using `password_hash()`
- Session-based authentication
- Admin role management
- Automatic logout functionality

### Input Validation
- Prepared statements for all database queries
- SQL injection prevention
- XSS protection with `htmlspecialchars()`
- CSRF protection considerations

### Access Control
- Admin-only access to management functions
- Role-based permissions
- Secure session management

## Frontend Integration

To integrate with your existing HTML pages:

### 1. Update Contact Form
```javascript
// Update your contact form JavaScript
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'submit_contact');
    
    fetch('contact_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            this.reset();
        } else {
            // Show error message
        }
    });
});
```

### 2. Load Dynamic Content
```javascript
// Load services dynamically
fetch('api/content.php?type=services')
    .then(response => response.json())
    .then(services => {
        // Update your services section
    });

// Load team members
fetch('api/content.php?type=team')
    .then(response => response.json())
    .then(team => {
        // Update your team section
    });
```

## Admin Panel Features

### Dashboard
- Real-time statistics
- Recent contact messages
- Quick access to all sections

### Content Management
- **Services**: Add, edit, delete dental services
- **Team**: Manage team members with ordering
- **Testimonials**: Patient testimonials with ratings
- **Gallery**: Image management with categories

### Message Management
- View all contact form submissions
- Mark messages as read/replied
- Delete spam messages

### Site Settings
- Update clinic information
- Modify contact details
- Change hero section content
- Update business hours

## Security Recommendations

1. **Change Admin Credentials**: Update the default admin password
2. **Database Security**: Use strong database passwords
3. **File Permissions**: Restrict access to sensitive files
4. **HTTPS**: Use SSL certificates for production
5. **Regular Updates**: Keep PHP and MySQL updated
6. **Backup**: Regular database backups

## Support

This backend system provides:
- Complete CRUD operations for all content
- Secure admin authentication
- Responsive admin interface
- API integration for frontend
- Contact form handling
- Site configuration management

The system is built with plain PHP (no frameworks required) and can be easily customized and extended.
