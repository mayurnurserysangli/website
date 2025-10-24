# Mayur Nursery – GitHub Pages deployment

This repository contains a PHP site. GitHub Pages only serves static files, so the site is "built" in CI by starting PHP's built‑in server and mirroring the rendered pages into static HTML, CSS, JS, and image assets.

## How it works

-   On every push to `main`, GitHub Actions:
    -   Checks out the code
    -   Starts `php -S 127.0.0.1:8000 -t .`
    -   Crawls the site with `wget --mirror` and writes static files to `dist/`
    -   Uploads `dist/` as the GitHub Pages artifact and deploys it

Dynamic/admin pages are excluded from the crawl (e.g., `admin_*.php`, `login.php`, `register.php`), since they don't work on static hosting.

## View the site

After the first successful run of the "Build and Deploy static site to GitHub Pages" workflow, the site will be available at the repository's GitHub Pages URL (Settings → Pages).

## Notes

-   Assets that are not linked from any page are not included in the static build output. You can keep them in the repo for reference, but they won't be deployed.
-   If you add new pages, make sure there is a link to them from an existing page so the crawler can find and export them.
-   If your pages rely on query strings (e.g., `page.php?id=123`), you'll need a custom list of URLs to crawl or a small sitemap to ensure those routes are exported.
