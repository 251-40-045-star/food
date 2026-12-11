# Nayon Bistro — Food Website

A responsive restaurant website preview plus its WordPress theme and companion plugin.

## Live preview

https://251-40-045-star.github.io/food/

## What's included

- `index.html` — GitHub Pages entry page (copied from `preview.html`)
- `preview.html` — original static preview
- `nayon-bistro/` — WordPress theme source, including CSS and JavaScript assets
- `nayon-bistro-menu-gallery/` — WordPress plugin source with menu and gallery shortcodes
- `.github/workflows/pages.yml` — publishes the static preview from the repository root

## GitHub Pages

This is a static preview, so it can be hosted on GitHub Pages without a build step. In the repository, open **Settings → Pages** and select **GitHub Actions** as the source. Then rerun the deploy workflow from the Actions tab. New pushes to `main` will deploy automatically.

GitHub Pages serves the HTML/CSS/JavaScript preview only. It does not run PHP or WordPress. To run the WordPress theme and plugin, install them on a WordPress site with PHP enabled. The repository ZIP contains both source folders; zip `nayon-bistro/` and `nayon-bistro-menu-gallery/` separately for installation.

## Reservation form

The preview form is frontend-only and does not send or store bookings. It displays a demo message after submission.