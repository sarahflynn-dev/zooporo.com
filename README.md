# zooporo.com — Zooporo landing page

A PHP rebuild of the home page of <https://zooporo.weebly.com>, served from
zooporo.com. Every other page (Art, Archive, Terms, About, FAQ, Contact, Links,
the yearly archive pages) still lives on Weebly, and the menu links there.

## Layout

```
index.php            the landing page
includes/config.php  site settings, navigation and social links (edit links here)
includes/nav.php     renders the menu in Weebly's markup so the theme CSS applies
assets/css/          Weebly base CSS, the "Cento" theme CSS, self-hosted fonts
assets/js/           jQuery 1.8.3, theme scripts, flyout.js (desktop dropdowns)
assets/images/       logo and header GIF
.htaccess            HTTPS + canonical host, blocks includes/, old *.html URLs -> Weebly
```

Everything is self-hosted: the page makes no requests to Weebly's CDN and
carries no Weebly tracking or "Powered by Weebly" badge.

To point the menu somewhere else, change `WEEBLY_BASE` or the entries in
`nav_items()` in `includes/config.php`.

## Run locally

```sh
php -S localhost:8080
```

Then open <http://localhost:8080>. Requires PHP 8.0+.

## Deploy: GitHub → DreamHost

1. The code lives at <https://github.com/sarahflynn-dev/zooporo.com>. To connect a local copy and push:

   ```sh
   git remote add origin https://github.com/sarahflynn-dev/zooporo.com.git
   git push -u origin main
   ```

2. In the DreamHost panel, host zooporo.com with PHP 8.x and turn on the free
   Let's Encrypt certificate (the `.htaccess` forces HTTPS).

3. SSH into DreamHost and replace the domain folder with a clone
   (back up anything already in it first):

   ```sh
   cd ~
   mv zooporo.com zooporo.com.bak
   git clone https://github.com/sarahflynn-dev/zooporo.com.git zooporo.com
   ```

4. To publish later changes: push to GitHub, then on DreamHost

   ```sh
   cd ~/zooporo.com && git pull
   ```

   (Or automate that step with a GitHub Action that SSHes in and runs `git pull`.)

After changing CSS or JS, bump `ASSET_VER` in `includes/config.php` so browsers
fetch the new files.
