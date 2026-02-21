# The Local House - Premium Restaurant Website

A fully responsive, modern restaurant website with admin panel for The Local House restaurant in Panchkula, Haryana.

## 🏨 Features

### Frontend (User Side)
- **Dark Elegant Theme**: Premium dark theme with gold accents
- **Responsive Design**: Works perfectly on all devices
- **Modern Animations**: Smooth transitions and hover effects
- **Pages**: Home, About Us, Menu, Gallery, Contact
- **Interactive Features**: 
  - Sticky navigation with scroll effects
  - Gallery lightbox
  - Contact form with validation
  - Testimonials slider
  - Animated counters
  - Parallax effects

### Admin Panel
- **Secure Login System**: Session-based authentication
- **Dashboard**: Overview with statistics
- **Menu Management**: Add, edit, delete menu items
- **Category Management**: Organize menu categories
- **Gallery Management**: Upload and manage images
- **Messages**: View and manage contact form submissions
- **Settings**: Update restaurant information

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- XAMPP/WAMP/MAMP (for local development)
- Modern web browser

## 🚀 Installation

### 1. Setup Database
1. Start XAMPP and start Apache and MySQL services
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Create a new database named `thelocalhouse`
4. Import the `database.sql` file into the database

### 2. Configure Files
1. Copy all files to your XAMPP htdocs folder (`c:\xampp\htdocs\thelocalhouse\`)
2. Open `config.php` and update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'thelocalhouse');
   ```

### 3. File Permissions
Ensure the following folders have write permissions:
- `assets/images/menu/`
- `assets/images/gallery/`

### 4. Access the Website
- **Frontend**: http://localhost/thelocalhouse/
- **Admin Panel**: http://localhost/thelocalhouse/admin/

## 🔑 Default Login Credentials

**Admin Panel:**
- Username: `admin`
- Password: `admin123`

⚠️ **Important**: Change the default password after first login for security.

## 📁 Project Structure

```
thelocalhouse/
├── admin/                  # Admin panel files
│   ├── login.php          # Admin login page
│   ├── dashboard.php      # Admin dashboard
│   ├── manage-menu.php    # Menu management
│   ├── manage-category.php # Category management
│   ├── manage-gallery.php # Gallery management
│   ├── messages.php       # Contact messages
│   ├── settings.php       # Website settings
│   └── logout.php         # Admin logout
├── assets/                # Static assets
│   ├── css/
│   │   └── style.css      # Main stylesheet
│   ├── js/
│   │   └── script.js      # JavaScript file
│   └── images/            # Image folders
│       ├── menu/          # Menu item images
│       └── gallery/       # Gallery images
├── index.php              # Homepage
├── about.php              # About page
├── menu.php               # Menu page
├── gallery.php            # Gallery page
├── contact.php            # Contact page
├── config.php             # Configuration file
├── database.sql           # Database structure
└── README.md              # This file
```

## 🎨 Customization

### Changing Colors
Edit the CSS variables in `assets/css/style.css`:
```css
:root {
    --primary-color: #d4af37;      /* Gold */
    --secondary-color: #1a1a1a;    /* Dark Black */
    --accent-color: #f8f8f8;        /* Light White */
    /* ... more variables */
}
```

### Adding Images
1. **Menu Images**: Place in `assets/images/menu/`
2. **Gallery Images**: Upload via admin panel to `assets/images/gallery/`
3. **Hero/Background Images**: Place in `assets/images/`

### Updating Content
Most content can be updated through the admin panel under Settings:
- Restaurant name, address, phone
- About us text
- Reservation information
- Opening hours

## 🔧 Technical Details

### Security Features
- SQL injection protection (prepared statements)
- XSS protection (input sanitization)
- Session-based authentication
- File upload validation
- CSRF protection

### Performance
- Optimized database queries
- Lazy loading for images
- Minified CSS and JS
- Responsive image handling

### Browser Support
- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## 📞 Support

For issues or questions:
1. Check the error logs in `error.log`
2. Verify database connection
3. Ensure file permissions are correct
4. Test with default credentials

## 📄 License

This project is for educational and demonstration purposes.

## 🔄 Updates

### Version 1.0.0
- Initial release
- Complete frontend and admin functionality
- Responsive design
- Database integration

---

**Note**: This is a demonstration project. For production use, consider:
- Implementing stronger password hashing (bcrypt)
- Adding SSL certificate
- Setting up proper error handling
- Adding backup functionality
- Implementing caching
