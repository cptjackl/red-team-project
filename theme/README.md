# Retro Restoration

Retro Restoration is a WordPress theme for a retro gaming and restoration site. It includes blog layouts, content page templates, configurable social links, and WooCommerce shop integration.

## Installation

1. Copy the `theme` directory into `wp-content/themes/retro-restoration`, or create a ZIP of the theme files with `style.css` at the archive root and upload it under **Appearance → Themes**.
2. Activate **Retro Restoration** under **Appearance → Themes**.
3. Install and activate WooCommerce to use the shop, cart, checkout, and account features.

## Configuration

- Assign menus to the **Header Menu** and **Footer Menu** locations under **Appearance → Menus**. If no menu is assigned, the theme supplies fallback navigation.
- Set social URLs under **Appearance → Customize → Social Links**. Discord is shown as a labeled header link; Facebook, X, Instagram, and YouTube are shown as icon links in the header and footer.
- The homepage and content templates use WordPress posts, categories, and tags. For the built-in video sections, use the `video` tag. The Articles, Reviews, and Tutorials sections recognize the `article`/`articles`, `review`/`reviews`, and `tutorial`/`tutorials` tag slugs respectively.
- Page templates are available in the page editor's **Template** selector. Configure the My Account page under **WooCommerce → Settings → Advanced**. Include the WooCommerce My Account shortcode or block in its content; an empty legacy account page is also supported. The theme no longer creates or reassigns this page automatically.
- Account login, registration, and password recovery are handled by WooCommerce. Registration visibility follows **WooCommerce → Settings → Accounts & Privacy**; existing accounts are not changed. The Members plugin manages roles and content restrictions separately.

## Theme code

`functions.php` loads the theme modules in `inc/`: `setup.php` contains theme setup and shared presentation helpers, `menus.php` contains navigation helpers, `customizer.php` contains social link settings and rendering, and `account.php` contains account functionality.

## Translation

The theme text domain is `retro-restoration`. Its gettext template is in `languages/retro-restoration.pot`; use that file as the source for locale-specific `.po` and `.mo` files.
