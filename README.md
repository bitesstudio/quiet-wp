# Quiet

A clean, restrained, minimal WordPress theme. White backgrounds, hairline borders, rounded cards and comfortable typography — no neon, no cyber aesthetic, just an interface you can keep writing in for years.

![Quiet preview](screenshot.png)

> Interface strings are currently Simplified Chinese and translation-ready (text domain `quiet`).

## Features

- **Visual**: white background + hairline gray borders + 12px rounded cards; system font stack (PingFang SC / Microsoft YaHei included); no external font requests
- **Dark mode**: moon / sun toggle in the header, follows the system by default, choice remembered locally; no flash (bootstrapped before first paint)
- **Memorial mode**: one-click site-wide grayscale (login screen included), manually enabled by admins only
- **Notice boxes**: native Gutenberg block + `[quiet_notice]` shortcode; four levels — green check (success), yellow (warning), red (error), gray (info); separate palettes for light and dark
- **Buttons**: the core button block is automatically restyled to the theme design (solid ink pill / outline pill)
- **Login screen**: split layout, image left / card right; email + password + remember-me; optional external SSO button (Authelia or any OIDC / SSO provider; the local form can be hidden); left image, privacy / terms links and footer copyright all configurable in the Customizer
- **Header**: sticky nav, logo / menu / login entry / search button / ink pill button (label and URL customizable)
- **Home**: site intro + two action cards (archive / categories) + minimal post list
- **Single post**: breadcrumbs, author / date / reading time, one-click code copy, tag pills, previous / next cards
- **Floating card**: optional recommendation / announcement card in the bottom-right corner, dismissible (remembered per session)
- **Block editor**: `theme.json` palette, wide / full alignments, editor styles in sync
- **Zero dependencies**: no jQuery, no build step, plain CSS / JS
- **Accessibility**: skip link, aria labels, `:focus-visible` rings, `prefers-reduced-motion`
- **Responsive**: collapsing mobile menu, stacking cards, login left panel hidden on small screens

## Requirements

| Item | Version |
| --- | --- |
| WordPress | 6.6+ (tested up to 7.15) |
| PHP | 7.4+ |

## Installation

**Option 1: admin upload**

Download the repository zip (or zip the theme directory yourself), install it via Appearance → Themes → Add New → Upload Theme, then activate.

**Option 2: manual copy**

Copy the theme folder into `wp-content/themes/` (name it `quiet`), then activate it in the admin.

**Option 3: Git**

```bash
cd wp-content/themes
git clone https://github.com/bitesstudio/quiet-wp.git quiet
```

## Customization

After activating, go to Appearance → Customize. Panel labels in the UI are Chinese; their meanings:

| Panel (UI label) | Options |
| --- | --- |
| General (Quiet · 通用) | Default scheme (system / light / dark); memorial mode (site-wide grayscale) |
| Header (Quiet · 头部) | Login / dashboard entry toggle; ink button label and URL (empty hides it) |
| Home (Quiet · 首页) | Home intro (empty falls back to the tagline); title / description / URL of the two cards |
| Floating card (Quiet · 浮动卡片) | Enable toggle, title, subtitle, body, URL, icon |
| Login (Quiet · 登录页) | Left image, privacy URL, terms URL, footer copyright, external SSO (enable / URL / button label / SSO-only) |
| Site Identity | Logo, site icon (used by the home avatar and the floating card default icon) |
| Menus | Top navigation (two-level dropdowns), footer navigation |

> Before publishing, replace `Theme URI` / `Author URI` in the `style.css` header with your own URLs.

## Notice boxes

**Block editor**: search the inserter for the 「提示框」 (Notice) block, pick a level under "Notice settings" in the sidebar, edit title and body inline.

**Classic editor / anywhere**:

```text
[quiet_notice level="success" title="Success"]Your message here.[/quiet_notice]
[quiet_notice level="warning"]Falls back to the default warning title.[/quiet_notice]
[quiet_notice level="error" title="Something failed"]Check your input and retry.[/quiet_notice]
```

`level` accepts `success` / `warning` / `error` / `info`.

## Login screen

- The form still POSTs to core `wp-login.php`; authentication, password reset and registration all use native WordPress logic — the theme only replaces the default login UI.
- Failed sign-ons redirect back with an error code, rendered as a red notice box.
- External SSO: once enabled with a URL, a jump button appears at the top of the card and credentials are entered on the SSO site. "Hide local email / password form" leaves only the SSO entry. The button is a plain link — it never proxies credentials and does not touch core login flows.

## File structure

```
.
├── style.css              # theme header + all styles (dark / memorial / notices)
├── functions.php          # theme bootstrap
├── theme.json             # block editor settings
├── header.php / footer.php
├── index.php              # home post list / fallback template
├── single.php / page.php
├── archive.php / search.php / 404.php
├── comments.php / searchform.php
├── inc/
│   ├── customizer.php     # Customizer panels
│   ├── template-tags.php  # breadcrumbs / cards / notices / comments
│   └── login.php          # custom login screen
├── template-parts/
│   └── post-row.php       # list row
├── assets/
│   ├── css/editor.css     # editor styles
│   ├── css/login.css      # login styles
│   ├── js/main.js         # search / menu / theme toggle / floating card / copy
│   ├── js/login.js        # login helper (autofocus)
│   └── js/blocks.js       # Notice block (no build)
├── screenshot.png
└── readme.txt
```

## Development

No build step. Edit `style.css` and `assets/js/*.js`; the version lives in the `QUIET_VERSION` constant in `functions.php` (used for cache busting).

## Pushing to GitHub

The repository already contains the initial commit on `main`. After creating an empty GitHub repository:

```bash
git remote add origin https://github.com/bitesstudio/quiet-wp.git
git push -u origin main
```

The first push opens a browser via Git Credential Manager for GitHub sign-in; later updates only need `git add .`, `git commit`, `git push`.

## License

GPL-2.0-or-later — see [LICENSE](LICENSE). Derivative WordPress themes must remain GPL-compatible.
