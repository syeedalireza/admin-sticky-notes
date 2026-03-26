# Admin Sticky Notes

🎯 A powerful sticky notes and todo manager with **Kanban Board** for WordPress admin area. Create, organize, and manage your tasks efficiently like Trello!

## Description

Admin Sticky Notes is a comprehensive task management and note-taking solution designed specifically for WordPress administrators. Keep track of your tasks, create reminders, and organize your workflow without leaving the WordPress admin area. Now with **full Kanban Board support**!

## 🌟 Key Features

### 📝 Notes Management
- ✅ **Create and Manage Notes** - Easily create, edit, and delete notes
- 📋 **Todo Lists** - Create checklist items with progress tracking
- 🎯 **Priority Levels** - Set priorities: Low, Medium, High, Urgent
- 🎨 **Color Coding** - 6 vibrant colors with live preview
- 📁 **Categories** - Organize notes by categories (Note, Todo, Reminder, Important)
- 📅 **Due Dates** - Set deadlines with calendar support
- 🏷️ **Tags** - Add tags for better organization
- 👤 **Private Notes** - Personal notes visible only to you
- 👥 **Public Notes** - Share notes with all administrators

### 🎯 Kanban Board (NEW!)
- ✅ **Trello-style Board** - Visual project management
- 📊 **Multiple Columns** - Default: To Do, In Progress, Review, Done
- 🎨 **Custom Columns** - Create unlimited custom columns
- 🔄 **Drag & Drop Cards** - Move cards between columns
- 📌 **Drag & Drop Columns** - Reorder columns
- ➕ **Quick Add** - Add card button in each column
- 🎨 **Column Colors** - Customize column colors
- 📊 **Card Counter** - See number of cards in each column

### 🎨 User Interface
- 📊 **Dashboard Widget** - Quick access to your notes
- 🔍 **Advanced Search** - Find notes instantly
- 🎛️ **Smart Filters** - Filter by type, priority, status
- ⚡ **AJAX Powered** - Fast and smooth without page reloads
- 🎨 **Live Color Preview** - See colors before saving
- 📱 **Fully Responsive** - Perfect on desktop, tablet, and mobile
- 🎭 **Beautiful UI** - Modern and clean design

### 🌍 Internationalization
- 🇬🇧 **English** - Default language
- 🇮🇷 **Persian/Farsi** - Complete translation with Vazir font
- 🔄 **RTL Support** - Full right-to-left layout
- 🌐 **Translation Ready** - Easy to translate to any language

### 🔒 Security & Standards
- ✅ **WordPress Coding Standards** - 100% compliant
- 🔐 **Nonce Verification** - All AJAX requests protected
- 👮 **Capability Checks** - User permissions validated
- 🛡️ **Input Sanitization** - All inputs cleaned
- 🚫 **XSS Protection** - Output properly escaped
- 💉 **SQL Injection Prevention** - Prepared statements only

## 🚀 Quick Start (5 minutes)

### 1. Install & Activate
```bash
Upload → Activate → Deactivate → Activate (for Kanban setup)
```

### 2. Create Your First Note
```
Sticky Notes → All Notes → [+ Add New Note]
```

### 3. Try Kanban Board
```
Sticky Notes → Kanban Board → [+ Add Card] → Drag & Drop!
```

**📖 Detailed Guide:** See `QUICK-START-GUIDE.md`

## Installation

### Automatic Installation
1. Log in to your WordPress admin panel
2. Navigate to **Plugins → Add New**
3. Search for "Admin Sticky Notes"
4. Click **Install Now** and then **Activate**
5. **Deactivate** and **Activate** again (to setup Kanban tables)

### Manual Installation
1. Download the plugin files
2. Upload to `/wp-content/plugins/admin-sticky-notes`
3. Activate through the 'Plugins' menu
4. **Deactivate** and **Activate** again (important!)
5. Navigate to **Sticky Notes** in your admin menu

### After Installation
1. Go to **Sticky Notes → Kanban Board**
2. You should see 4 default columns
3. If not, go to: `/wp-admin/admin.php?page=admin-sticky-notes-kanban-setup`
4. Click **"Run Setup Now"**

## System Requirements

- WordPress 5.0 or higher
- PHP 7.2 or higher
- MySQL 5.6 or higher
- Modern web browser with JavaScript enabled

## 📖 How to Use

### Adding a Card to Kanban

1. Go to **Sticky Notes → Kanban Board**
2. Click **"+ Add Card"** in any column (e.g., "To Do")
3. A modal opens showing: **"✨ New Note → To Do"**
4. Fill in the form:
   - **Title** (required)
   - Type, Priority, Color (optional)
   - Content, Due Date, Tags (optional)
5. Click **"Save Note"**
6. Your card appears in that column! ✅

### Drag & Drop

- **Move cards between columns:** Drag card to another column
- **Reorder cards:** Drag card within same column
- **Reorder columns:** Drag column title

### Managing Columns

- **Add Column:** Click `[+ Add Column]` button
- **Edit Column:** Click ✏️ icon (custom columns only)
- **Delete Column:** Click 🗑️ icon (cards move to first column)

**📖 Detailed Guide:** See `HOW-TO-ADD-CARD.md`

## Screenshots

Coming soon...

## Development

This plugin follows WordPress coding standards and best practices.

### File Structure

```
admin-sticky-notes/
├── admin-sticky-notes.php
├── uninstall.php
├── includes/
│   ├── class-activator.php
│   ├── class-deactivator.php
│   ├── class-admin-sticky-notes.php
│   ├── class-database.php
│   ├── class-ajax-handler.php
│   └── class-i18n.php
├── admin/
│   ├── class-admin-menu.php
│   ├── class-dashboard-widget.php
│   └── partials/
├── assets/
│   ├── css/
│   ├── js/
│   └── fonts/
└── languages/
```

## License

This plugin is licensed under GPL v2 or later.

## Credits

- Vazir Font by Saber Rastikerdar - [GitHub](https://github.com/rastikerdar/vazir-font)

## Support

For support and feature requests, please use the WordPress plugin support forum.

