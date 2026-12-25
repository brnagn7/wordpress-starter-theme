# WordPress Starter Theme

A lightweight classic WordPress theme built from scratch with PHP, Bootstrap 5 and reusable template parts. Based on Alpha Theme, it provides a starting point for developing custom WordPress websites without a page builder.

## Features

- Locally hosted Bootstrap 5.3.8 (CSS and JavaScript bundle)
- Responsive navigation and primary/footer menu locations
- Reusable header, footer, post cards and metadata
- Responsive blog grid with excerpts and pagination
- Featured images and a custom 640 × 360 card image size
- Individual post and static page layouts
- Selectable landing page template
- WordPress actions, filters and asset dependency management

## Requirements

- A working WordPress installation with PHP and a supported database
- Git and, optionally, GitHub CLI (`gh`)
- PhpStorm or another PHP editor
- SSH/SFTP access when developing against a remote server

WordPress core, site content, database credentials and plugins are not included in this repository.

## Quick Start: Create a New Theme

1. On GitHub, open [wordpress-starter-theme](https://github.com/brnagn7/wordpress-starter-theme).
2. Choose **Use this template → Create a new repository** (enable template functionality in the repository settings first, if necessary).
3. Give the new repository a theme-specific name, for example `my-theme`.
4. Clone the new repository into the WordPress themes directory:

   ```bash
   cd /path/to/wordpress/wp-content/themes
   gh repo clone brnagn7/my-theme
   ```

   Alternatively, create and clone an independent repository in one operation:

   ```bash
   gh repo create brnagn7/my-theme \
       --private \
       --template brnagn7/wordpress-starter-theme \
       --clone
   ```

   Use one of these approaches, not both.

5. Update the theme metadata in `style.css`:

   ```css
   /*
   Theme Name: My Theme
   Theme URI: https://example.com
   Author: Edward Mooney
   Description: Custom WordPress theme.
   Version: 1.0.0
   Text Domain: my-theme
   */
   ```

6. If changing the text domain, replace every `alpha-theme` translation-domain reference in the PHP files with the new domain. If renaming the `alpha_` PHP function prefix, update its hook callbacks as well.
7. For a remote WordPress installation, deploy the theme directory using SFTP.
8. Activate the theme under **Appearance → Themes**.

## Theme Structure

```text
my-theme/
├── assets/
│   └── vendor/
│       └── bootstrap/
│           ├── bootstrap.min.css
│           └── bootstrap.bundle.min.js
├── page-templates/
│   └── landing.php
├── template-parts/
│   ├── content-card.php
│   ├── content-single.php
│   ├── content-page.php
│   ├── post-meta.php
│   └── posts-grid.php
├── .gitignore
├── functions.php
├── header.php
├── footer.php
├── home.php
├── index.php
├── single.php
├── page.php
├── style.css
└── README.md
```

| File / directory | Responsibility |
| --- | --- |
| `style.css` | Theme registration, version and custom styles |
| `functions.php` | Asset enqueueing, theme support, actions, filters and menu registration |
| `header.php` / `footer.php` | Shared layout and WordPress output hooks |
| `index.php` | Universal fallback template |
| `home.php` | Blog posts listing |
| `single.php` | Individual post |
| `page.php` | Default static page |
| `template-parts/` | Reusable presentation components |
| `page-templates/` | Selectable complete page layouts |
| `assets/` | Local third-party and theme assets |

## WordPress Administration

After activating the theme:

- [ ] Create Home, About, Blog and Contact pages.
- [ ] Assign the **Landing Page** template to Home.
- [ ] Under **Settings → Reading**, select a static homepage.
- [ ] Assign Home as the homepage and Blog as the posts page.
- [ ] Under **Appearance → Menus**, create a menu and assign it to **Primary Menu**.
- [ ] Add the page links and arrange them as required.
- [ ] Publish sample blog posts and assign featured images.

The Blog page should be left empty; WordPress uses `home.php` and its main query to display posts.

## Build a Classic Theme from Scratch

Use this checklist when starting from an empty theme directory instead of cloning the starter.

1. Create `style.css` with theme metadata and `index.php` as the fallback template.
2. Create `header.php` and `footer.php`; include `wp_head()`, `wp_body_open()` and `wp_footer()` in their appropriate positions.
3. Create `functions.php`:
   - Enqueue Bootstrap CSS, then custom CSS with Bootstrap as a dependency.
   - Enqueue the Bootstrap JavaScript bundle in the footer.
   - Register menu locations on `after_setup_theme`.
   - Enable `title-tag` and `post-thumbnails`.
   - Register a custom card image size with `add_image_size()`.
   - Add a scoped `nav_menu_link_attributes` filter for Bootstrap navigation links.
4. Add `get_header()` and `get_footer()` to the main templates.
5. Display content using the WordPress Loop.
6. Add `single.php`, `page.php` and `home.php`.
7. Render the primary menu using `wp_nav_menu()`.
8. Add featured images and a responsive Bootstrap grid.
9. Extract reusable sections into `template-parts/`.
10. Add selectable layouts in `page-templates/`.
11. Activate, configure and test the theme.

### Basic WordPress Loop

```php
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <?php the_title(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>
<?php endif; ?>
```

### Reusable Template Parts

```php
<?php get_template_part('template-parts/content', 'card'); ?>
```

Loads `template-parts/content-card.php`, using the current post established by the Loop.

Pass optional arguments:

```php
<?php get_template_part(
    'template-parts/post-meta',
    null,
    ['show_label' => true]
); ?>
```

### Create a New Custom Page Template

Create a PHP file such as `page-templates/full-width.php`:

```php
<?php
/*
Template Name: Full Width
Template Post Type: page
*/

get_header();
?>

<main class="container-fluid py-4">

    <?php while (have_posts()) : the_post(); ?>

        <h2><?php the_title(); ?></h2>

        <?php the_content(); ?>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
```

Deploy the file, edit a WordPress page, select **Full Width** under its template settings, and save or publish.

If `front-page.php` is added later, it takes precedence on the website front page. It is intentionally absent from this starter so the administrator can select the landing page template.

## Deployment

1. Open the local WordPress project in PhpStorm.
2. Configure SFTP to the remote server.
3. Map the local theme directory to `/path/to/wordpress/wp-content/themes/my-theme/`.
4. Deploy only the theme runtime files; exclude `.git/`, editor settings and any local configuration.
5. Confirm that the server can read the theme files and the deployment user can write to the theme directory (typically directories 755, files 644, with appropriate ownership).

Do not deploy WordPress core, `wp-config.php`, database credentials or the local Git history as part of theme deployment.

## Development Conventions

- Use WordPress hooks and functions rather than modifying core files.
- Prefix custom PHP functions and image-size identifiers to avoid naming conflicts.
- Enqueue CSS and JavaScript instead of hardcoding asset tags.
- Load custom styles after Bootstrap; increment the theme version when CSS changes.
- Use template parts for repeated presentation and escape dynamic output as appropriate.
- Keep site-specific functionality in a plugin when it must survive a theme change.
- Keep the starter site-neutral; maintain website-specific changes in its own repository.

## Testing Checklist

- [ ] Theme activates without PHP errors.
- [ ] Bootstrap and custom assets load successfully.
- [ ] Navigation and mobile toggle work.
- [ ] Blog cards, featured images, excerpts and pagination work.
- [ ] Single posts display full content.
- [ ] Static pages and custom page templates display correctly.
- [ ] Home and Blog have distinct layouts.
- [ ] Posts without featured images render correctly.
- [ ] No credentials or WordPress configuration files are tracked.

The current primary navigation supports one level; dropdown menus are not yet implemented. Existing uploads may need thumbnail regeneration to use the custom image size.

## Git Workflow

Commit changes from the theme directory, not the WordPress installation root:

```bash
git status
git add .
git commit -m "feat: describe the theme improvement"
git push
```

Before committing, review `git status` to ensure that only intended theme files are included.

## Reference Documentation

- [WordPress Theme Handbook](https://developer.wordpress.org/themes/)
- [WordPress Code Reference](https://developer.wordpress.org/reference/)
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)
- [GitHub CLI Manual](https://cli.github.com/manual/)

## Author

Edward Mooney — [GitHub: brnagn7](https://github.com/brnagn7)
