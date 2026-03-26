# Translation Files

This directory contains translation files for Admin Sticky Notes plugin.

## Available Translations

- **Persian/Farsi (fa_IR)**: Complete translation included
- **English**: Default language (no translation file needed)

## Generating MO Files

To compile PO files to MO files, you can use:

### Option 1: Using Poedit
1. Download and install [Poedit](https://poedit.net/)
2. Open the `.po` file
3. Save the file (MO file will be automatically generated)

### Option 2: Using msgfmt command line
```bash
msgfmt admin-sticky-notes-fa_IR.po -o admin-sticky-notes-fa_IR.mo
```

### Option 3: Using WP-CLI
```bash
wp i18n make-mo languages/
```

## Adding New Translations

To add a new translation:

1. Copy `admin-sticky-notes.pot` to `admin-sticky-notes-{locale}.po`
   - Example: `admin-sticky-notes-ar.po` for Arabic
   - Example: `admin-sticky-notes-de_DE.po` for German

2. Translate all strings in the PO file

3. Compile to MO file using one of the methods above

4. Submit your translation via GitHub pull request or WordPress translation platform

## Contributing Translations

We welcome translations! You can contribute in two ways:

1. **Via WordPress.org**: https://translate.wordpress.org/projects/wp-plugins/admin-sticky-notes
2. **Via GitHub**: Submit a pull request with your translation files

## Translation Tools

- [Poedit](https://poedit.net/) - Desktop translation editor
- [Loco Translate](https://wordpress.org/plugins/loco-translate/) - WordPress plugin for translations
- [GlotPress](https://wordpress.org/plugins/glotpress/) - WordPress translation platform

## Updating POT File

To update the POT template after code changes:

```bash
wp i18n make-pot . languages/admin-sticky-notes.pot
```

Or use a tool like Poedit to scan the source code and update the POT file.

