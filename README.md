# wifi-billing-php

A lightweight, production-ready Wi-Fi Billing platform built with plain PHP, MySQL, and modern frontend technologies.

## Features

-   **Sell Wi-Fi Plans**: Time, data, or subscription-based access.
-   **Automated Payments**: Integrated with PesaPal v3 for seamless payment processing.
-   **Auto-Activation**: Wi-Fi access is automatically activated upon successful payment via webhook.
-   **Automated Session Control**: Users are automatically disconnected at their plan's expiry using FreeRADIUS CoA.
-   **SMS Expiry Warnings**: Sends a warning via Africa's Talking 1 hour before a plan expires.
-   **Modern Admin Panel**: A role-based access control (RBAC) admin panel with dashboards, reports, user management, and more.
-   **Modern UI**: Built with Tailwind CSS, Alpine.js for interactivity, and AOS for smooth animations. The primary color theme is blue.

## Stack

-   **Backend**: PHP 8.2+ (Vanilla MVC), MySQL 8, PDO
-   **Frontend**: Tailwind CSS (via CDN), Alpine.js, AOS (Animate On Scroll), Chart.js
-   **Dependencies**: Composer for autoloading, Guzzle for HTTP requests.
-   **Server**: Requires `radclient` for RADIUS CoA communication.

## Requirements

-   PHP 8.2 or higher
-   MySQL 8 or higher
-   Composer
-   `radclient` command-line utility (usually part of a FreeRADIUS client package).

## Setup Instructions

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/your-username/wifi-billing-php.git
    cd wifi-billing-php
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    ```

3.  **Database Setup**
    -   Create a new MySQL database (e.g., `wifi_billing`).
    -   Import the schema and seed data from the `sql/schema.sql` file.
        ```bash
        mysql -u your_user -p your_database < sql/schema.sql
        ```

4.  **Configuration**
    -   Rename or copy `config/config.php.example` to `config/config.php`.
    -   Update `config/config.php` with your database credentials, PesaPal API keys, Africa's Talking credentials, and FreeRADIUS server details.
    -   Make sure to set the `base_url` to your application's public URL.

5.  **Web Server Configuration**
    -   Point your web server's document root to the `public/` directory.
    -   Ensure that `mod_rewrite` (for Apache) is enabled to handle URL rewriting.

6.  **PesaPal Webhook**
    -   On your PesaPal dashboard, set the callback/webhook URL to:
        `${BASE_URL}/webhook/pesapal`
    -   Replace `${BASE_URL}` with the `base_url` you configured in `config/config.php`.

7.  **Cron Jobs**
    -   Set up the following cron jobs to run every minute:
    ```cron
    * * * * * php /path/to/your/project/scripts/cron-send-reminders.php
    * * * * * php /path/to/your/project/scripts/cron-disconnect-expired.php
    ```

## Customization Notes

-   **Theme**: The primary color is blue, controlled by Tailwind CSS classes. You can modify the theme by editing the classes in the view files (`resources/views/**/*.php`).
-   **Animations**: Animations are provided by the AOS (Animate On Scroll) library. You can customize animations by changing the `data-aos` attributes in the view files.

## Admin Access

-   **Default Admin User**:
    -   **Phone**: `0700000000`
    -   **Password**: `password` (seeded by `sql/schema.sql`)
-   Access the admin panel at `/admin`.
