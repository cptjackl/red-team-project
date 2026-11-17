![Homepage](images/homepage_screenshot.jpg)

# Retro Restoration WordPress Project

Retro Restoration was created as a capstone term project by our group in Algonquin College's Web Development and Internet Applications program. Over the course of six weeks, we worked with a real client to develop a project shaped by their needs and goals.

The experience gave our group the opportunity to take a project from its early stages through completion, following the full project management lifecycle. It brought together the skills and knowledge we developed in the program and gave us practical experience collaborating as a team, communicating with a client, and carrying out a web project within a defined timeline.

## Installing the Theme

The Retro Restoration theme relies on WooCommerce for its shop features. Install and activate WooCommerce before using the theme:

1. In the WordPress dashboard, go to **Plugins → Add New Plugin**.
2. Search for **WooCommerce**.
3. Find the official WooCommerce plugin and select **Install Now**, then **Activate**. Follow the setup prompts if you want to configure your store.

Then install the theme:

1. Download or clone this repository.
2. In the WordPress dashboard, go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Create a ZIP archive of the repository's `theme/` folder and upload it. Make sure the archive contains the theme files, including `style.css`, at its top level.
4. Select **Install Now**, then **Activate**.

Alternatively, copy the `theme/` folder into your WordPress installation's `wp-content/themes/` directory, then activate **Retro Restoration** from **Appearance → Themes**.

## Adding Social Links

1. In the WordPress dashboard, go to **Appearance → Customize**.
2. Open the **Social Links** section.
3. Enter the full URL for each account you want to display: Facebook, X, Instagram, Discord, and/or YouTube.
4. Select **Publish** to save your changes.

The Facebook, X, Instagram, and YouTube links appear as icon buttons in both the site header and footer. The Discord link appears as a labeled button in the header only. Links are omitted when their URL field is left blank, and each social link opens in a new tab.

## Managing Tags, Categories, and Navigation

The theme uses WordPress's standard **post tags** and **post categories** to organize content. Several of the built-in homepage sections and navigation links look for specific tag or category slugs, so use the names below when assigning terms to posts.

### Post tags

Add tags from **Posts → Tags**, or while editing a post in the **Tags** panel. The theme matches tag slugs, not just the labels shown to readers.

| Tag slug(s) | How the theme uses the tag |
| --- | --- |
| `video` | Populates the homepage's **Recent Videos** section and the **Videos** page. The default navigation's **Videos** link points to this tag archive. |
| `article` | Populates the **Articles** page and gives matching individual posts the article-style reading layout. The homepage's Articles column also recognizes this tag. |
| `articles` | Also recognized by the homepage's Articles column, but not by the Articles page or the article-style post layout. |
| `review` or `reviews` | Populates the homepage's Reviews column. The default **Featured → Reviews** link uses the first matching tag archive, preferring `reviews` and then `review`. |
| `tutorial` or `tutorials` | Populates the homepage's Tutorials column. The default **Featured → Tutorials** link uses the first matching tag archive, preferring `tutorials` and then `tutorial`. |

For **Videos**, the theme's content sections specifically query for the `video` slug. Use that exact tag to ensure posts appear there. The default menu can link to the `videos` archive only if the `video` tag does not exist, but that does not make `videos`-tagged posts appear in the video sections.

### Post categories

Manage categories under **Posts → Categories**, or from the **Categories** panel when editing a post. The built-in category navigation is generated from the category hierarchy:

| Category setup | How it appears |
| --- | --- |
| Top-level category | Appears under the default **Consoles** dropdown, unless it is WordPress's default category. |
| Parent category with child categories | Appears as a dropdown item, with its child categories nested beneath it. |
| Child category | Appears in a nested dropdown under its parent category. |
| Category with no children | Appears as a direct item in the **Consoles** dropdown. |
| Category with the slug `consoles` | Collects posts for the **Consoles** page. Assign this category to posts you want listed there. |

The hierarchy is created by selecting a **Parent Category** when adding or editing a category. The default dropdown includes empty categories too. The Consoles page uses the `consoles` slug specifically; a category with a different slug will not populate that page just because its name is similar. On the homepage's Recent Posts feature, the first category assigned to the featured post is shown as its label.

### Navigation options

By default, the theme builds its header navigation from the tags and categories above. To replace it with a custom menu, open **Appearance → Menus**, create or select a menu, add pages, categories, or custom links, and drag submenu items slightly to the right beneath their parent. The theme displays up to three menu levels. Assign the menu to the **Header Menu** location and save it. A custom Header Menu replaces the generated links and dropdowns, but does not change how tags and categories populate the homepage or content pages.
