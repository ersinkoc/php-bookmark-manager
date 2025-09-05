# Bookmark Manager

A modern, feature-rich bookmark management system built with PHP and SQLite with multi-user support.

![PHP](https://img.shields.io/badge/PHP-8.0%2B-blue)
![License](https://img.shields.io/badge/License-MIT-green)
![Version](https://img.shields.io/badge/Version-1.0.0-brightgreen)

## Features

- 📚 **Bookmark Management**: Add, edit, delete, and organize bookmarks
- 🏷️ **Tag System**: Organize bookmarks with tags
- 📁 **Categories**: Group bookmarks into categories with colors and icons
- 🔍 **Search & Filter**: Powerful search and filtering capabilities
- 👥 **User Management**: Multi-user support with admin panel
- 📤 **Import/Export**: Import bookmarks from browsers, export to various formats
- 🎨 **Modern UI**: Clean, responsive design with dark mode support
- 🔒 **Security**: Secure authentication with CSRF protection
- 📱 **Mobile Friendly**: Fully responsive design

## Quick Start

### Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/ersinkoc/php-bookmark-manager.git
   cd php-bookmark-manager
   ```

2. **Web Server Setup**: Place files in your web server's document root

3. **Run Installation Wizard**: Open your browser and navigate to:
   ```
   http://your-domain/install.php
   ```

4. **Follow the Steps**:
   - System requirements check
   - Database setup (automatic)
   - Create admin account
   - Complete installation

5. **Login**: Navigate to `http://your-domain/login.php`

### Requirements

- PHP 8.0 or higher
- PDO SQLite extension
- Session support
- Web server (Apache, Nginx, etc.)

## Usage

### Adding Bookmarks

1. **Manual Addition**: Click "Add Bookmark" and fill in the details
2. **Auto-fetch**: The system can automatically fetch titles and descriptions
3. **Bookmarklet**: Use the bookmarklet for quick adding from any website

### Organizing Bookmarks

- **Categories**: Create categories to group related bookmarks
- **Tags**: Add multiple tags to each bookmark for flexible organization
- **Favorites**: Mark important bookmarks as favorites for quick access

### Keyboard Shortcuts

- `Ctrl/Cmd + K`: Focus search bar
- `Ctrl/Cmd + N`: Add new bookmark

## File Structure

```
php-bookmark-manager/
├── config/                 # Configuration files
│   ├── config.php         # Main configuration
│   └── database.php       # Database connection
├── src/                   # Source code
│   ├── Controllers/       # MVC controllers
│   ├── Models/           # Data models
│   ├── Helpers/          # Helper classes
│   └── Installer.php     # Installation system
├── templates/            # View templates
├── database/             # Database files
├── public/              # Static assets
├── install.php          # Installation wizard
├── index.php           # Main entry point
├── README.md           # This file
└── LICENSE             # MIT License
```

## Database Schema

The system uses SQLite with the following tables:

- **users**: User accounts
- **categories**: Bookmark categories  
- **bookmarks**: Bookmark entries
- **tags**: Tag system
- **bookmark_tags**: Many-to-many relationship between bookmarks and tags

## Security Features

- Password hashing with PHP's `password_hash()` and `password_verify()`
- CSRF protection for forms
- Input validation and sanitization
- SQL injection prevention with prepared statements
- Secure session configuration
- XSS prevention with output escaping

## Configuration

Edit `config/config.php` to customize:

- `SITE_NAME`: Application name
- `SITE_URL`: Base URL of the application
- `DEFAULT_PASSWORD`: Default admin password
- `ALLOW_SIGNUP`: Allow user registration
- `SESSION_LIFETIME`: Session timeout in seconds

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Contributing

Contributions are welcome! Please feel free to submit issues and pull requests.

### Development Setup

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support and questions, please create an issue in the repository.

---

**Built with ❤️ using PHP and SQLite**