# TechNest Solutions CMS Admin Panel

A PHP-based Content Management System for the TechNest Solutions website.

## Features

- 🔐 Secure authentication with session management
- 📊 Dashboard with statistics and overview
- 📝 Content management for all website sections
- 🛠️ Services management with pricing and features
- ⭐ Testimonials management with ratings
- 📧 Contact form submissions management
- 👥 Admin user management (admin role only)
- 🔒 CSRF protection and input validation
- 📱 Responsive Bootstrap interface

## Installation

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Steps

1. **Database Setup**
   - Ensure MySQL is running
   - Create a database or use the installer to create one

2. **Install CMS**
   - Navigate to `/admin/install.php` in your browser
   - Fill in database credentials
   - Set up admin account
   - Click "Install CMS"

3. **Login**
   - Go to `/admin/login.php`
   - Use the credentials you created during installation

### Manual Database Setup

If you prefer manual setup:

```sql
mysql -u root -p < admin/config/setup.sql
```

Then update `admin/config/database.php` with your database credentials.

## Usage

### Default Login
- Username: `admin`
- Password: `admin123` (if using the default setup)

### API Endpoints

The CMS provides REST API endpoints for the frontend:

- `GET /admin/api/services.php` - Get all active services
- `GET /admin/api/testimonials.php` - Get all active testimonials  
- `GET /admin/api/content.php` - Get all site content
- `GET /admin/api/content.php?section=hero` - Get specific section content
- `POST /admin/api/contact.php` - Submit contact form

### Frontend Integration

To use dynamic content in your frontend, make AJAX calls to the API endpoints:

```javascript
// Get services
fetch('/admin/api/services.php')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Use data.data array of services
    }
  });

// Submit contact form
fetch('/admin/api/contact.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    name: 'John Doe',
    email: 'john@example.com',
    message: 'Hello!'
  })
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    alert(data.message);
  }
});
```

## Security Features

- Password hashing with PHP's `password_hash()`
- CSRF token protection on all forms
- Session-based authentication
- Input sanitization and validation
- Rate limiting on login attempts
- File upload validation
- Security headers on API endpoints

## File Structure

```
admin/
├── api/                 # API endpoints
│   ├── services.php
│   ├── testimonials.php
│   ├── content.php
│   └── contact.php
├── config/              # Configuration files
│   ├── database.php
│   └── setup.sql
├── includes/            # Common includes
│   ├── auth.php
│   ├── db.php
│   ├── security.php
│   ├── header.php
│   └── footer.php
├── uploads/             # File uploads directory
├── index.php           # Dashboard
├── login.php           # Login page
├── logout.php          # Logout handler
├── services.php        # Services management
├── testimonials.php    # Testimonials management
├── content.php         # Content management
├── contacts.php        # Contact submissions
├── install.php         # Installation script
└── README.md           # This file
```

## Troubleshooting

### Database Connection Issues
- Check that MySQL is running
- Verify database credentials in `config/database.php`
- Ensure the database exists

### Permission Issues
- Make sure the `uploads/` directory is writable
- Check file permissions on the admin directory

### Login Issues
- Verify the admin user exists in the database
- Check session configuration in PHP
- Clear browser cookies/session data

## Support

For support or questions about this CMS, please contact the development team.
