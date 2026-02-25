# Jodoo Survey Plugin

A modern survey plugin for the Jodoo dating app, built for WordPress. This plugin features custom database storage, an AJAX-powered multi-step frontend, and a dedicated admin dashboard for managing responses.

## 🚀 Features

- **Multi-step Survey Interface**: Seamless user experience with smooth transitions and progress tracking.
- **Custom Database Integration**: Efficiently stores survey responses in a custom WordPress table (`wp_jodoo_survey_responses`).
- **JCoins Reward System**: Automatically calculates and rewards users with JCoins based on their response time.
- **Admin Dashboard**: View, search, and manage all survey submissions directly from the WordPress backend.
- **Export Capabilities**: Export survey data for analysis.
- **AJAX Powered**: No page reloads for a fast, app-like feel.

## 🛠️ Installation

1. Upload the `jodoo-survey` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. The plugin will automatically create the necessary database table upon activation.

## 📁 Project Structure

- `admin/`: CSS and logic for the admin dashboard.
- `assets/`: Frontend CSS, images, and JavaScript (`script.js`).
- `includes/`: Core PHP logic (Database handler, AJAX, Frontend/Admin classes).
- `templates/`: HTML templates for the survey and results pages.
- `jodoo-survey.php`: Main plugin entry point.

## 💻 Tech Stack

- **PHP**: WordPress Plugin API.
- **JavaScript**: jQuery & AJAX.
- **Database**: MySQL (WPDB).
- **CSS**: Custom vanilla CSS for premium aesthetics.

## 📄 License

GPL v2 or later.

---
Built with ❤️ by Jodoo Team.
