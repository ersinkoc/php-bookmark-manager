# Documentation

Welcome to the Bookmark Manager documentation. This guide will help you understand the project structure, installation process, and how to use the system effectively.

## Table of Contents

1. [Installation](#installation)
2. [Configuration](#configuration)
3. [User Guide](#user-guide)
4. [Developer Guide](#developer-guide)
5. [Database Schema](#database-schema)
6. [API Reference](#api-reference)
7. [Troubleshooting](#troubleshooting)

## Installation

### System Requirements

- PHP 8.0 or higher
- PDO SQLite extension
- Session support
- Web server (Apache, Nginx, etc.)

### Quick Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/ersinkoc/php-bookmark-manager.git
   cd php-bookmark-manager
   ```

2. Place files in your web server's document root

3. Run the installation wizard by visiting:
   ```
   http://your-domain/install.php
   ```

4. Follow the on-screen instructions to:
   - Check system requirements
   - Set up the database
   - Create an admin account
   - Complete the installation

### Manual Installation

If the web installer doesn't work:

1. Create the database file:
   ```bash
   touch database/bookmarks.db
   chmod 666 database/bookmarks.db
   ```

2. Configure the application by editing `config/config.php`

3. Create an admin user through the setup page

## Configuration

### Basic Configuration

Edit `config/config.php` to customize the application:

```php
define('SITE_NAME', 'Bookmark Manager');
define('SITE_URL', 'http://localhost/bookmark-manager');
define('ALLOW_SIGNUP', true);
define('SESSION_LIFETIME', 86400); // 24 hours
define('DEFAULT_PASSWORD', 'admin123');
define('REQUIRE_PASSWORD_CHANGE', true);
```

### Security Configuration

The application includes several security features:

- Password hashing with PHP's `password_hash()`
- CSRF protection for forms
- Input validation and sanitization
- SQL injection prevention with prepared statements
- Secure session configuration
- XSS prevention with output escaping

## User Guide

### Getting Started

1. **Login**: Access the application at your domain and login with your admin credentials
2. **Add Bookmarks**: Use the "Add Bookmark" button to add new bookmarks
3. **Organize**: Create categories and tags to organize your bookmarks
4. **Search**: Use the search bar to quickly find bookmarks

### Managing Bookmarks

#### Adding Bookmarks

1. Click the "Add Bookmark" button
2. Fill in the bookmark details:
   - URL (required)
   - Title (auto-fetched from URL)
   - Description (auto-fetched from URL)
   - Category
   - Tags
   - Favorite status
3. Click "Save" to add the bookmark

#### Editing Bookmarks

1. Find the bookmark you want to edit
2. Click the edit icon (pencil)
3. Modify the bookmark details
4. Click "Update" to save changes

#### Deleting Bookmarks

1. Find the bookmark you want to delete
2. Click the delete icon (trash can)
3. Confirm the deletion

### Categories and Tags

#### Categories

Categories help you group related bookmarks:

1. Click "Categories" in the navigation
2. Click "Add Category"
3. Enter category name, select color and icon
4. Click "Save"

#### Tags

Tags provide flexible organization:

1. When adding/editing a bookmark, enter tags in the tags field
2. Separate multiple tags with commas
3. Tags are automatically created as needed

### Import and Export

#### Import Bookmarks

1. Click "Import" in the navigation
2. Choose the import format (HTML from browser bookmarks)
3. Upload your bookmarks file
4. Review and confirm the import

#### Export Bookmarks

1. Click "Export" in the navigation
2. Choose the export format
3. Click "Export" to download your bookmarks

## Developer Guide

### Project Structure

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
└── docs/               # Documentation
```

### MVC Architecture

The application follows a Model-View-Controller (MVC) pattern:

- **Models**: Handle data logic and database interactions
- **Views**: Handle presentation and user interface
- **Controllers**: Handle business logic and user input

### Database Schema

The application uses SQLite with the following tables:

- `users`: User accounts and authentication
- `categories`: Bookmark categories with colors and icons
- `bookmarks`: Individual bookmark entries
- `tags`: Flexible tagging system
- `bookmark_tags`: Many-to-many relationship between bookmarks and tags

### Adding New Features

1. **Database Changes**: Update the database schema using migrations
2. **Model**: Create or update model classes for data access
3. **Controller**: Create or update controller classes for business logic
4. **View**: Create or update template files for the user interface
5. **Routes**: Update the routing configuration in `index.php`

## Database Schema

### Users Table

```sql
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    email TEXT UNIQUE,
    password TEXT NOT NULL,
    is_admin BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### Categories Table

```sql
CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    color TEXT DEFAULT '#3B82F6',
    icon TEXT DEFAULT 'fa-bookmark',
    user_id INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### Bookmarks Table

```sql
CREATE TABLE bookmarks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    url TEXT NOT NULL,
    title TEXT,
    description TEXT,
    user_id INTEGER NOT NULL,
    category_id INTEGER,
    is_favorite BOOLEAN DEFAULT 0,
    click_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);
```

### Tags Table

```sql
CREATE TABLE tags (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    user_id INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### Bookmark_Tags Table

```sql
CREATE TABLE bookmark_tags (
    bookmark_id INTEGER,
    tag_id INTEGER,
    PRIMARY KEY (bookmark_id, tag_id),
    FOREIGN KEY (bookmark_id) REFERENCES bookmarks(id),
    FOREIGN KEY (tag_id) REFERENCES tags(id)
);
```

## API Reference

### Authentication Endpoints

- `POST /login` - User login
- `GET /logout` - User logout

### Bookmark Endpoints

- `GET /api/bookmarks` - List bookmarks
- `POST /api/bookmarks` - Create bookmark
- `PUT /api/bookmarks/{id}` - Update bookmark
- `DELETE /api/bookmarks/{id}` - Delete bookmark

### Category Endpoints

- `GET /api/categories` - List categories
- `POST /api/categories` - Create category
- `PUT /api/categories/{id}` - Update category
- `DELETE /api/categories/{id}` - Delete category

### Tag Endpoints

- `GET /api/tags` - List tags
- `POST /api/tags` - Create tag
- `DELETE /api/tags/{id}` - Delete tag

### Import/Export Endpoints

- `POST /api/import` - Import bookmarks
- `GET /api/export` - Export bookmarks

## Troubleshooting

### Common Issues

#### Installation Problems

1. **Permission Errors**: Ensure the `database/` directory is writable
2. **Database Locked**: Close all database connections and try again
3. **PHP Extensions**: Verify PDO SQLite is enabled
4. **Session Issues**: Check PHP session configuration

#### Database Issues

1. **"Table doesn't exist"**: Run the installation wizard again
2. **"Access denied"**: Check file permissions and database ownership
3. **"Database locked"**: Ensure no other processes are using the database

#### Login Issues

1. **"Invalid credentials"**: Check username and password
2. **"Session expired"**: Increase SESSION_LIFETIME in config
3. **"CSRF token mismatch"**: Clear browser cookies and try again

### Error Messages

| Error Message | Solution |
|---------------|----------|
| "Unable to connect to database" | Check database file permissions |
| "Table 'users' doesn't exist" | Run installation wizard |
| "Session already started" | Check for duplicate session_start() calls |
| "Headers already sent" | Check for whitespace before PHP tags |

### Debug Mode

Enable debug mode by setting `APP_DEBUG` to `true` in `config/config.php`:

```php
define('APP_DEBUG', true);
```

This will display detailed error messages for development purposes.

## Support

For additional support:

1. Check the [GitHub Issues](https://github.com/ersinkoc/php-bookmark-manager/issues) page
2. Create a new issue if your problem isn't already reported
3. Include detailed information about your environment and the issue

## Contributing

We welcome contributions! Please see the main README.md file for information on how to contribute to the project.