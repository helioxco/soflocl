# SofloCL WordPress Project

## Overview

This repository contains the WordPress codebase used for the SofloCL website.

## Environment

- Local URL: `http://soflocl.local`
- Live URL: `https://soflocl.com`
- WordPress root: `app/public`
- Local service configs: `conf/`
- Local logs: `logs/`

## Project Structure

- `app/public/` WordPress core, themes, plugins, uploads, and `wp-config.php`
- `app/sql/` local SQL snapshots/backups
- `conf/php/` local PHP configuration templates
- `conf/nginx/` local Nginx configuration templates
- `logs/php/`, `logs/nginx/`, `logs/mysql/` local runtime logs

## Local Development (Local App)

1. Open Local and start the `soflocl` site.
2. Open the site at `http://soflocl.local`.
3. Open admin at `http://soflocl.local/wp-admin`.
4. Site shell command location should be `app/public` before running WP-CLI.

## Common Maintenance Tasks

### Regenerate Elementor CSS/files

```bash
cd app/public
wp elementor flush-css --regenerate
wp cache flush
```

Then in wp-admin:

- `Elementor -> Tools -> Clear Files & Data`
- `Settings -> Permalinks -> Save Changes`

### Enable Elementor Container/Nested experiments (if layout breaks)

```bash
cd app/public
wp option update elementor_experiment-container active
wp option update elementor_experiment-nested-elements active
```

### Fix domain mismatch after migration

Use serialized-safe search/replace:

```bash
wp search-replace 'OLD_DOMAIN' 'https://soflocl.com' --all-tables-with-prefix --precise
```

### Remove duplicate menu items (safe approach)

Always export a DB backup first:

```bash
wp db export ~/before-menu-cleanup-$(date +%F-%H%M%S).sql
```

## Known Issues and Fixes

### 1) Demo import 403 for `logixpress.xml`

If One Click Demo Import fails with 403, use local importer paths in:

- `app/public/wp-content/themes/logixpress/inc/theme-functions.php`

Use `local_import_file` and `local_import_customizer_file` (filesystem path), not URL fetch.

### 2) White screen + missing Elementor CSS (`post-12.css`, `post-279.css`)

Cause: generated Elementor CSS missing or stale.

Fix:

- regenerate Elementor CSS
- clear Elementor/files cache
- verify files exist under `wp-content/uploads/elementor/css/`

### 3) Mobile hamburger menu text not visible

Cause: Easy Elements mobile sidebar menu inheriting light text on white background.

Fix is in theme stylesheet:

- `app/public/wp-content/themes/logixpress/style.css`

The mobile `.sidebar-on-mobile` override forces readable text color.

## Deployment Notes (Bluehost)

- Use cPanel/SSH for live fixes.
- Clear Elementor cache and host cache after CSS/PHP/theme updates.
- If browser upload limits block large imports, use host-level limit changes or import backup files directly into the plugin backup folder.

## License

This project is licensed under the MIT License.  
See `LICENSE` for details.
