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

Assign a menu to **Primary navigation**. The original **Sidebar Widgets** and **Bottombar** areas are available under **Appearance → Widgets**. The desktop layout keeps its original width; the columns fit smaller screens.

Tested on WordPress 7.2 and PHP 8.5.

**Appearance → Theme Settings → Theme Language** offers English, فارسی, Türkçe, Azerbaijani, and <bdi lang="azb" dir="rtl">آذربایجان تۆرکجه‌سی</bdi>. The setting controls public-facing labels and layout direction, not the dashboard, posts, or custom menu labels. Choose **Use WordPress Site Language** to follow WordPress instead.

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Theme Language**, choose **Your latest posts** under **Settings → Reading**, and assign the imported menu to **Primary navigation**.

## WordPress 7.2 changes

### Compatibility and original design

- Published the classic theme from the original local source. Restored the original desktop width, date badges, artwork, and both widget areas.
- Replaced the separate browser-detection script with WordPress-enqueued styles while retaining the original browser-specific stylesheets.
- Updated archive, search, and 404 templates. Sharing controls use links for the current post. WordPress supplies titles, site icons, and feeds; meta descriptions follow site or post data.
- Moved comments, threaded replies, and the comment-cookie consent field to WordPress.

### English and Persian

- The menu, post headings, article column, sidebar, and form labels follow the reading direction. Date badges sit opposite their titles without covering them.
- The layout stacks on small screens rather than forcing the desktop canvas to scroll sideways. The 404 and copyright copy use the theme language.

### Screenshots and packaging

- Added separate English and Persian demo imports and current captures from WordPress 7.2 and PHP 8.5. The historical screenshot is still included.
- Recorded version and requirements, plus Araz Gray’s author details, in `style.css`. The ZIP uses the `classicweb/` directory.

[Restoration #1](https://github.com/arazgray/classicweb/pull/1) · [Bilingual demos #2](https://github.com/arazgray/classicweb/pull/2)

## Notes

The original all-rights-reserved notice remains in place. Comment replies and the comment consent cookie are handled by WordPress.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad)
