# Gold Nest 369 - Setup Guide

## Initial Setup

### 1. Database Setup
1. Open your browser and navigate to:
   ```
   http://localhost/Golden_Nest_369/admin/setup/database_setup.php
   ```
2. Click "Setup Database" button
3. This will create all required tables

### 2. Create Admin User
1. After database setup, navigate to:
   ```
   http://localhost/Golden_Nest_369/admin/setup/create_admin.php
   ```
2. Click "Create Admin User" button
3. Default credentials:
   - **Email:** admin@goldnest369.com
   - **Password:** admin123
   - **⚠️ IMPORTANT:** Change password after first login!

### 3. Login to Admin Panel
1. Go to: `http://localhost/Golden_Nest_369/admin/index.php`
2. Login with the admin credentials
3. You'll be redirected to the Dashboard

## Admin Features

### Property Management
- Add/Edit/Delete Properties
- Upload multiple images (gallery, floor plans, master plans)
- Set property type (Residential/Commercial)
- Manage pricing, location, amenities
- Mark properties as featured

### Builder Management
- Add/Edit/Delete Builders
- Upload builder logos
- Add builder information and statistics

### City Management
- Add/Edit/Delete Cities
- Track property count per city

### Other Features
- **Enquiries:** View and manage property enquiries
- **Testimonials:** Add client testimonials
- **Team:** Manage team members
- **Contact Info:** Update contact information
- **Statistics:** Update homepage statistics
- **Settings:** Configure site settings

## Frontend Features

### Property Listing
- View all properties: `properties_data.php`
- Filter by type (Residential/Commercial)
- Filter by city
- Search properties

### Single Property Page
- Dynamic property pages based on slug
- Full property details
- Gallery, floor plans, master plans
- Enquiry form
- Builder information

### Navigation
- Properties menu dynamically shows all properties
- Featured properties appear in dropdown

## File Structure

```
Golden_Nest_369/
├── admin/
│   ├── config.php              # Database configuration
│   ├── Dashboard.php            # Main admin dashboard
│   ├── index.php               # Admin login page
│   ├── insert.php              # Handle all insert operations
│   ├── update.php              # Handle all update operations
│   ├── delete.php              # Handle all delete operations
│   ├── includes/
│   │   └── functions.php       # Helper functions
│   ├── pages/
│   │   ├── dashboard.php       # Dashboard page
│   │   ├── property_page.php   # Property management
│   │   ├── builder_page.php    # Builder management
│   │   ├── city_page.php       # City management
│   │   ├── enquiries_page.php  # Enquiries management
│   │   ├── testimonials_page.php
│   │   ├── team_page.php
│   │   ├── contact_info_page.php
│   │   ├── statistics_page.php
│   │   └── settings_page.php
│   └── setup/
│       ├── database_setup.php  # Database setup script
│       └── create_admin.php    # Admin user creation
├── properties.php              # Single property page (dynamic)
├── properties_data.php         # Property listing page
├── contact.php                 # Contact page
├── index.php                   # Homepage
└── assest/
    ├── css/
    │   └── style.css           # Main stylesheet
    └── component/
        ├── header.php          # Site header
        └── footer.php          # Site footer
```

## Database Tables

- `users` - Admin and user accounts
- `builders` - Builder information
- `property` - Property details
- `cities` - City information
- `statistics` - Homepage statistics
- `testimonials` - Client testimonials
- `enquiries` - Property enquiries
- `contact_info` - Contact information
- `team_members` - Team members
- `site_settings` - Site settings

## Important Notes

1. **Image Uploads:** All images are uploaded to `admin/uploadimage/` directory
2. **Slug Generation:** Property slugs are auto-generated from titles if not provided
3. **Property URLs:** Properties are accessed via `properties.php?slug=property-slug`
4. **Dynamic Navigation:** Header menu automatically shows all active properties
5. **Featured Properties:** Featured properties appear in the navigation dropdown

## Troubleshooting

### Database Connection Error
- Check `admin/config.php` for correct database credentials
- Ensure MySQL/XAMPP is running

### Images Not Uploading
- Check `admin/uploadimage/` directory permissions
- Ensure directory exists and is writable

### Admin Login Not Working
- Run `admin/setup/create_admin.php` again
- Check if users table exists

### Properties Not Showing
- Ensure properties are marked as "Active" in admin panel
- Check if `is_active = 1` in database

## Support

For issues or questions, check:
- Database connection settings in `admin/config.php`
- PHP error logs
- Browser console for JavaScript errors
