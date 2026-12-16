# ClassicWeb

A classic blog layout with a white masthead, dark menu strip, date badges, and a widget sidebar.

![ClassicWeb in Persian with a dark toolbar, stacked gray date badges, and sidebar widgets](docs/home.png)

[Mobile home page](docs/mobile.png) · [Mobile article and comments](docs/post-mobile.png)

## Setup

Download the repository ZIP. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, then activate **ClassicWeb**. The theme was tested with WordPress 7.2 and PHP 8.5 and requires PHP 8.2 or later.

If you are replacing an older installation, back up the site and keep the existing theme folder name. WordPress uses it to associate saved theme settings and menu assignments with the theme.

Set the site name, tagline, logo, and site icon in WordPress. Put your pages in **Primary navigation** and add widgets to **Sidebar Widgets** or **Bottombar**. The category strip and date badges are built from your posts.

Posts support categories, tags, featured images, and threaded comments. Use the block editor or the classic editor. If another plugin handles descriptions, you can disable the theme’s meta description with the `classicweb_meta_description` filter.

## Demo

Import [`demo/content.xml`](demo/content.xml) on a test site with **Tools → Import → WordPress**. Set the home page to **Your latest posts** and assign the sample pages to your primary menu. Choose **فارسی** to match the screenshot.

## Languages

Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. The theme follows the site’s reading direction and translates interface labels. To add a language, start with [`languages/classicweb.pot`](languages/classicweb.pot). Translate your menu labels and content in WordPress.

## About this theme

The theme was originally used for Heshzad. Social links and search now use links and forms that work without the old JavaScript bundle.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [All rights reserved](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad)
