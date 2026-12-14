# French Typo Documentation

This folder contains the complete documentation for the French Typo plugin, intended for developers and AI tools like Cursor.

> **Note**: For user documentation intended for WordPress.org, see the [`readme.txt`](../readme.txt) file at the root of the project.

## Documentation Organization

### Developer Documentation

- **[Architecture](architecture.md)** — Detailed technical architecture of the plugin, code structure, processing flow, design decisions
- **[API](api.md)** — Complete public API documentation, hooks, filters, and usage examples
- **[Development](development.md)** — Local development guide, code conventions, Git workflow, testing and validation

### User Guides

- **[Installation](installation.md)** — Detailed installation guide, installation methods and prerequisites
- **[Configuration](configuration.md)** — Complete configuration and settings guide for the plugin
- **[FAQ](faq.md)** — Frequently asked questions and detailed answers

## About This Documentation

This documentation is maintained in the project's Git repository and is versioned with the code. It is automatically accessible to AI tools like Cursor to provide context during code generation.

### Project Structure

```
french-typo/
├── docs/              # Documentation (this folder)
├── french-typo.php    # Main plugin file (typography engine)
├── includes/          # Admin side, loaded only in the admin area
├── readme.txt         # WordPress.org documentation
├── README.md          # Project overview
└── ...
```

## Contributing

To contribute to the documentation:

1. Edit the Markdown files in this `docs/` folder
2. Follow French typography rules (non-breaking spaces, etc.)
3. Point to **functions and files** in `french-typo.php` (avoid hard-coded line numbers—they go stale)
4. Maintain consistency with the source code

## Useful Links

- [GitHub Repository](https://github.com/jaz-on/french-typo)
- [GitHub Issues](https://github.com/jaz-on/french-typo/issues)
- [WordPress.org Plugin Directory](https://wordpress.org/plugins/french-typo/)
