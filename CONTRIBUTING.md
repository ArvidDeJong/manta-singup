# Contributing to Manta Signup Form Package

We welcome contributions to the Manta Signup Form package! This document provides guidelines for contributing to the project.

## Getting Started

1. Fork the repository
2. Clone your fork locally
3. Create a new branch for your feature or bugfix
4. Make your changes
5. Test your changes thoroughly
6. Submit a pull request

## Development Setup

### Requirements

- PHP ^8.2
- Laravel ^12.0
- Composer
- darvis/manta-laravel-flux-cms

### Installation for Development

```bash
git clone https://github.com/darvis/manta-signup.git
cd manta-signup
composer install
```

## Code Style

- Follow PSR-12 coding standards
- Use meaningful variable and method names
- Add appropriate comments for complex logic
- Ensure all public methods have proper docblocks

## Testing

- Write tests for new features
- Ensure all existing tests pass
- Run the test suite before submitting:

```bash
composer test
```

## Pull Request Guidelines

### Before Submitting

- Ensure your code follows the project's coding standards
- Write or update tests as needed
- Update documentation if necessary
- Make sure all tests pass

### Pull Request Process

1. **Title**: Use a clear, descriptive title
2. **Description**: Explain what your changes do and why
3. **Testing**: Describe how you tested your changes
4. **Breaking Changes**: Clearly mark any breaking changes

### Example PR Title Format

- `feat: add email validation to signup forms`
- `fix: resolve namespace issue in service provider`
- `docs: update installation instructions`

## Reporting Issues

When reporting issues, please include:

- Laravel version
- PHP version
- Package version
- Steps to reproduce
- Expected behavior
- Actual behavior
- Any error messages

## Feature Requests

We welcome feature requests! Please:

- Check if the feature already exists
- Explain the use case
- Describe the proposed solution
- Consider backward compatibility

## Code of Conduct

- Be respectful and inclusive
- Focus on constructive feedback
- Help others learn and grow
- Maintain a professional tone

## Questions?

If you have questions about contributing, feel free to:

- Open an issue for discussion
- Contact us at info@arvid.nl
- Check the documentation in the `/docs` directory

Thank you for contributing to the Manta Signup Form package!
