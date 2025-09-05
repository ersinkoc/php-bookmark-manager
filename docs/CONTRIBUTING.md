# Contributing to Bookmark Manager

Thank you for your interest in contributing to Bookmark Manager! This document provides guidelines and instructions for contributors.

## Table of Contents

1. [Code of Conduct](#code-of-conduct)
2. [Getting Started](#getting-started)
3. [Development Setup](#development-setup)
4. [Coding Standards](#coding-standards)
5. [Pull Request Process](#pull-request-process)
6. [Reporting Issues](#reporting-issues)
7. [Feature Requests](#feature-requests)

## Code of Conduct

This project follows the Contributor Covenant Code of Conduct. Please read [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md) for more details.

## Getting Started

### Prerequisites

- PHP 8.0 or higher
- PDO SQLite extension
- Git
- A web server (Apache, Nginx, or PHP built-in server)

### Fork and Clone

1. Fork the repository on GitHub
2. Clone your fork locally:
   ```bash
   git clone https://github.com/your-username/php-bookmark-manager.git
   cd php-bookmark-manager
   ```

3. Add the original repository as upstream:
   ```bash
   git remote add upstream https://github.com/ersinkoc/php-bookmark-manager.git
   ```

## Development Setup

1. Install dependencies:
   ```bash
   # The project uses minimal dependencies - mainly PHP and SQLite
   # Ensure you have PHP 8.0+ and SQLite extensions enabled
   ```

2. Set up the development environment:
   ```bash
   # Create the database directory
   mkdir -p database
   touch database/bookmarks.db
   chmod 666 database/bookmarks.db
   ```

3. Configure the application:
   ```bash
   cp config/config.php config/config.php.local
   # Edit config/config.php.local for your development environment
   ```

4. Run the installation wizard:
   ```bash
   # Start PHP built-in server
   php -S localhost:8000
   # Then visit http://localhost:8000/install.php
   ```

## Coding Standards

### PHP Standards

We follow PSR-12 coding standards:

- Use 4 spaces for indentation (no tabs)
- Use snake_case for variable and function names
- Use PascalCase for class names
- Use UPPER_CASE for constants
- Add PHPDoc blocks for all classes and methods

### Example

```php
<?php

/**
 * Bookmark Controller Class
 * 
 * Handles bookmark-related operations
 */
class BookmarkController
{
    /**
     * Create a new bookmark
     *
     * @param array $data Bookmark data
     * @return int|false Returns bookmark ID on success, false on failure
     */
    public function createBookmark(array $data)
    {
        // Implementation
    }
}
```

### HTML/CSS/JavaScript Standards

- Use semantic HTML5 elements
- Follow BEM methodology for CSS class names
- Use ES6+ JavaScript features
- Minimize use of inline styles and scripts
- Ensure accessibility (ARIA labels, keyboard navigation)

### Database Standards

- Use prepared statements for all database queries
- Follow naming conventions: snake_case for table/column names
- Add foreign key constraints for relationships
- Include proper indexing for performance

## Pull Request Process

1. **Create a feature branch**:
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. **Make your changes**:
   - Follow the coding standards
   - Add tests if applicable
   - Update documentation if needed
   - Keep changes focused and atomic

3. **Test your changes**:
   ```bash
   # Run the application locally
   php -S localhost:8000
   
   # Test all features you modified
   # Check for PHP errors and warnings
   ```

4. **Commit your changes**:
   ```bash
   git add .
   git commit -m "Add your commit message here"
   ```

5. **Push to your fork**:
   ```bash
   git push origin feature/your-feature-name
   ```

6. **Create a Pull Request**:
   - Go to the original repository on GitHub
   - Click "New Pull Request"
   - Select your branch
   - Fill in the PR template
   - Submit the PR

### Pull Request Template

```markdown
## Description
<!-- Describe your changes in detail -->

## Type of Change
<!-- What type of change is this? -->
- [ ] Bug fix (non-breaking change which fixes an issue)
- [ ] New feature (non-breaking change which adds functionality)
- [ ] Breaking change (fix or feature that would cause existing functionality to not work as expected)
- [ ] Documentation update

## Testing
<!-- How did you test your changes? -->

## Checklist
- [ ] My code follows the project's coding standards
- [ ] I have performed a self-review of my own code
- [ ] I have commented my code, particularly in hard-to-understand areas
- [ ] I have made corresponding changes to the documentation
- [ ] My changes generate no new warnings
- [ ] I have added tests that prove my fix is effective or that my feature works
- [ ] New and existing unit tests pass locally with my changes
```

## Reporting Issues

### Bug Reports

When reporting bugs, please include:

1. **Environment Information**:
   - PHP version
   - Web server software
   - Database version
   - Operating system
   - Browser and version

2. **Steps to Reproduce**:
   - Clear, step-by-step instructions
   - Expected behavior
   - Actual behavior
   - Screenshots if applicable

3. **Error Messages**:
   - Full error messages
   - Stack traces
   - Log files (redact sensitive information)

### Issue Template

```markdown
## Bug Description
<!-- Describe the bug -->

## Environment
- PHP Version: 
- Web Server: 
- Database: 
- OS: 
- Browser: 

## Steps to Reproduce
1. Go to '...'
2. Click on '....'
3. Scroll down to '....'
4. See error

## Expected Behavior
<!-- What should have happened? -->

## Actual Behavior
<!-- What actually happened? -->

## Error Messages
<!-- Include any error messages -->

## Additional Context
<!-- Add any other context about the problem here -->
```

## Feature Requests

### Requesting Features

When requesting new features:

1. **Check existing issues** to avoid duplicates
2. **Provide a clear description** of the feature
3. **Explain the use case** and why it's needed
4. **Suggest implementation ideas** if you have any

### Feature Request Template

```markdown
## Feature Description
<!-- Describe the feature you'd like to see -->

## Use Case
<!-- Explain how this feature would be used -->

## Proposed Solution
<!-- How do you think this should be implemented? -->

## Alternatives
<!-- Are there alternative solutions or approaches? -->

## Additional Context
<!-- Add any other context or screenshots about the feature request -->
```

## Development Guidelines

### Git Workflow

1. **Branch Naming**:
   - Features: `feature/feature-name`
   - Bug fixes: `fix/bug-description`
   - Documentation: `docs/documentation-update`
   - Hotfixes: `hotfix/urgent-fix`

2. **Commit Messages**:
   - Use present tense ("Add feature" not "Added feature")
   - Be concise but descriptive
   - Reference issues when applicable: `Fixes #123`

3. **Keeping Updated**:
   ```bash
   git fetch upstream
   git rebase upstream/main
   ```

### Testing

- Test all changes thoroughly
- Test on multiple browsers if applicable
- Test on mobile devices if making UI changes
- Consider edge cases and error conditions

### Documentation

- Update relevant documentation
- Add comments to complex code
- Include examples for new features
- Update the changelog for significant changes

## Getting Help

If you need help with contributing:

1. Check existing issues and discussions
2. Create a new issue with the "question" label
3. Join discussions in existing pull requests
4. Review the main documentation

## Recognition

Contributors will be recognized in:
- The contributors section of the README
- Release notes for significant contributions
- The project's commit history

Thank you for helping improve Bookmark Manager!