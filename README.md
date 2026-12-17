# ClassicWeb

The original Heshzad blog layout, with its dark navigation bar, date badges, and sidebar.

## Screenshots

### English (LTR)

![ClassicWeb in English on WordPress 7.2](docs/restored-en.png)

### فارسی (RTL)

![ClassicWeb in Persian on WordPress 7.2](docs/restored.png)

[Original screenshot](docs/original-screenshot.png)

## Install

Upload the theme ZIP under **Appearance → Themes → Add New → Upload Theme**. When upgrading, keep the `classicweb` directory name so WordPress retains the theme’s saved settings.

Assign a menu to **Primary navigation**. The original **Sidebar Widgets** and **Bottombar** areas are available under **Appearance → Widgets**. The classic fixed-width layout is retained.

Tested on WordPress 7.2 and PHP 8.5. Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. For another language, start with [`languages/classicweb.pot`](languages/classicweb.pot).

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Site Language**, choose **Your latest posts** under **Settings → Reading**, and assign the imported menu to **Primary navigation**.

## WordPress 7.2 changes

- Restored the fixed-width layout, date badges, and both widget areas.
- Replaced the separate browser-detection script with WordPress-enqueued styles while retaining the original browser-specific stylesheets.
- Updated archive, search, and 404 templates. Sharing controls now use links for the current post.
- Moved comments, threaded replies, and the comment-cookie consent field to WordPress.

[Restoration PR #1](https://github.com/arazgray/classicweb/pull/1)

## Notes

The original all-rights-reserved notice remains in place. Comment replies and the comment consent cookie are handled by WordPress.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad)
