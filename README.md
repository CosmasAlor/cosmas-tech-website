# Cosmas Tech website

Landing page for Cosmas Tech: online Mikhmon, VPS remote access and MikroTik configuration.

## Files
- `index.php`: builds the page
- `template.html`: layout, styles and scripts
- `content.json`: text, prices and contacts
- `edit.php`: password-protected content editor

## Setup
1. Use hosting with PHP 7.4 or newer and HTTPS.
2. Upload the files and make `content.json` writable.
3. On the server only, set `PASSWORD` in `edit.php`. Never commit the real password.
4. Open `index.php`. Edit content at `edit.php`.

The login link expects your existing `admin.php`. The dashboard and voucher demo use sample data.
