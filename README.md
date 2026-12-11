# WooCommerce Product Changelog Shortcode

A lightweight WordPress shortcode for displaying a searchable WooCommerce product changelog table. Showcase product updates with product images, automatic version detection, update status badges, grouped update dates, image previews, and pagination.

Built by **Technical Himanshu**.

## Features

- **Product Search** – Let visitors quickly find products.
- **Responsive Table** – Display product changelogs in a clean table layout.
- **Product Image Preview** – Show WooCommerce product images.
- **Product Image Zoom** – Allow visitors to view product images more clearly.
- **Automatic Version Detection** – Detect product versions from descriptions.
- **New / Updated Status Badge** – Highlight product update status.
- **Grouped Update Dates** – Organize products by their update dates.
- **Pagination** – Keep larger changelog lists organized.
- **Mobile Friendly** – Responsive layout for different screen sizes.
- **WooCommerce Compatible** – Uses your existing WooCommerce products.

## Preview

### Desktop View

![Desktop Preview](images/screenshot.png)

### Mobile View

![Mobile Preview](images/mobile-view.png)

### Product Search

![Search Preview](images/search-example.png)

## Shortcode

Add the following shortcode to any WordPress page or post:

```text
[woocommerce_changelog]
```

The changelog table will be displayed wherever the shortcode is placed.

## Installation

This repository provides a standalone PHP snippet. You do not need to install a separate plugin to use it.

### Option 1: Add to Your Theme

1. Download or clone this repository.
2. Open the PHP file:

   `code/woocommerce-product-changelog-shortcode.php`

3. Copy its contents.
4. Open your active WordPress theme's `functions.php` file.
5. Paste the code and save the file.
6. Add the shortcode `[woocommerce_changelog]` to your desired page.

**Important:** Use a child theme when adding code to `functions.php`. Theme updates can overwrite changes made directly to the parent theme.

### Option 2: Use WPCode

1. Install and activate the WPCode plugin.
2. Create a new PHP snippet.
3. Copy the contents of `code/woocommerce-product-changelog-shortcode.php`.
4. Paste the code into the snippet editor.
5. Configure it to run on the frontend or everywhere, as appropriate.
6. Save and activate the snippet.

## Version Detection

The shortcode automatically detects product version information written in the WooCommerce product description.

Example:

```text
Product Version: 2.3.4
```

Add version information to your product descriptions so it can be detected and displayed in the changelog.

## Requirements

- WordPress
- WooCommerce
- PHP version compatible with your WordPress and WooCommerce installation

## Need More Features? Try the Official Plugin

Looking for a more complete WooCommerce product changelog solution?

Check out **Technical Himanshu Product Changelog for WooCommerce**, the official WordPress plugin developed by Technical Himanshu.

[![Download Technical Himanshu Product Changelog](https://img.shields.io/badge/WordPress-Download%20Plugin-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/plugins/technical-himanshu-product-changelog/)

### Official Plugin Features

- Automatic product version and update date extraction.
- No manual changelog creation required.
- Dedicated frontend shortcode: `[thpcm_changelog]`.
- AJAX-powered product search.
- Product category filtering.
- Pagination.
- Cached changelog results for better performance.
- Bulk scanner for existing WooCommerce products.
- Admin dashboard with statistics.
- Configurable plugin settings.
- Product version and date management.
- Product demo URL field.

### Get the Official Plugin

- **WordPress.org:** https://wordpress.org/plugins/technical-himanshu-product-changelog/
- **Installation:** Install directly from your WordPress Dashboard → Plugins → Add New Plugin.
- **Usage:** Activate the plugin and add `[thpcm_changelog]` to a page or post.

**Which version should you use?**

- Use this standalone shortcode if you prefer a lightweight PHP snippet.
- Use the official plugin if you want a dedicated WordPress plugin with additional administration and configuration features.

Avoid activating both implementations on the same page if you intend to display only one changelog.

## Source Code

You can explore, download, customize, and contribute to this project.

[View Repository on GitHub](https://github.com/himanshuksah/woocommerce-product-changelog-shortcode)

## Author

**Technical Himanshu**

WordPress Plugin Developer & Website Developer

- Website: https://technicalhimanshu.in
- GitHub: https://github.com/himanshuksah
- WordPress.org: https://profiles.wordpress.org/technicalhimanshu/

## License

This project is licensed under the MIT License.

See the [LICENSE](LICENSE) file for details.
