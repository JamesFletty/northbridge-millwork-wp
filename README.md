# Northbridge Millwork — custom WordPress theme

**Live demo:** [northbridge-millwork-demo.vercel.app](https://northbridge-millwork-demo.vercel.app) — a static render of the theme's templates with sample content.

A classic (PHP template) theme written from scratch for a fictional architectural millwork and commercial interiors studio. No parent theme, no starter theme, no page builder, no ACF, no jQuery.

## Architecture

```
northbridge-millwork/
├── style.css                 Theme header only (Text Domain: northbridge, Requires PHP: 8.1)
├── theme.json                v3: palette, self-hosted font faces, fluid type scale, spacing, layout
├── functions.php             Thin loader, requires each inc/ module
├── inc/
│   ├── setup.php             Theme supports, menus, image sizes, excerpt, meta description
│   ├── assets.php            filemtime() cache busting, defer strategy, font preloads
│   ├── cpt-projects.php      nb_project CPT + nb_sector taxonomy + native meta box
│   ├── hardening.php         Emoji/RSD/wlwmanifest/generator removal, XML-RPC off, headers
│   ├── blocks.php            northbridge/project-grid dynamic block + block pattern
│   └── template-tags.php     Render helpers, menu fallback, vector "material plates"
├── blocks/project-grid/      block.json (apiVersion 3), no-build editor.js, editor.asset.php
├── template-parts/           site-header, site-footer, project-card, project-row, drawing-reception
├── front-page.php  archive-nb_project.php  single-nb_project.php  page.php  index.php  404.php
└── assets/
    ├── css/                  base.css (tokens, type) · layout.css (grid, header) · components.css
    ├── js/                   main.js (drawer, header, reveal) · project-filter.js (sector filter)
    └── fonts/                Newsreader, Hanken Grotesk, IBM Plex Mono (woff2, self-hosted)
```

## Custom content model

- **`nb_project`** post type. Archive at `/work/`, REST-enabled, with title, editor, excerpt, thumbnail, revisions and page attributes. Menu order sets the curated order.
- **`nb_sector`** taxonomy (hierarchical, admin column, `/work/sector/<slug>/`).
- **Native meta box** for Client, Location, Year, Area (sq ft) and Materials (one per line). One schema, `northbridge_project_fields()`, drives `register_post_meta()` (REST + sanitizing), the meta box UI and saving. Saving checks the nonce (`wp_verify_nonce`), skips autosaves and revisions, checks `current_user_can( 'edit_post' )`, and sanitizes each value with its field callback. Year is clamped to a sane range.
- Projects list table gets Client and Year columns. `pre_get_posts` orders the work index by menu order.

## Dynamic block: `northbridge/project-grid`

Registered from `block.json` with a PHP `render_callback`. Attributes are `count`, `sector` and `showFilter`. The editor uses `ServerSideRender`, so editors see exactly what visitors get, with no build step. `front-page.php` calls the same renderer directly, so the hand-built home page and editor-built pages share one code path. The filter script is enqueued only when a grid with a filter is rendered.

## Performance

- Three small stylesheets and two deferred scripts (about 4 KB of JS in total), all vanilla.
- `filemtime()` versions bust caches on every deploy.
- Self-hosted fonts with `font-display: swap`. The two above-the-fold faces are preloaded. No Google Fonts request.
- The hero drawing and the project "material plates" are inline SVG, so there are no image requests until real photography is added. When a project has a featured image, `northbridge_project_media()` switches to `get_the_post_thumbnail()` with lazy loading and async decoding.
- Emoji script and styles are removed, and `classic-theme-styles` is dequeued.

## Security

- XML-RPC is disabled, the pingback header is removed, and generator, RSD, wlwmanifest and shortlink tags are stripped.
- `/wp/v2/users` is hidden from anonymous requests to stop user enumeration.
- `send_headers` adds `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` and `Permissions-Policy`. They can be filtered via `northbridge_security_headers`.
- All output is escaped at the point of output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses`).

## Accessibility

Skip link, landmark roles, `aria-current` in navigation, a filter built from `aria-pressed` buttons with an `aria-live` result count, a drawer that closes on Escape and returns focus, visible `:focus-visible` rings, and support for `prefers-reduced-motion`.

## Install

1. Download this repository as a ZIP (**Code → Download ZIP**), or clone it into `wp-content/themes/`.
2. In WordPress, go to **Appearance → Themes → Add New → Upload**, choose the ZIP and activate the theme.
3. Add Projects with Sectors, set a static front page, and assign menus. Until menus are assigned, a sensible fallback menu renders.

## Demo content

Northbridge Millwork is a fictional business created to demonstrate the theme. Names, addresses, phone numbers (555), email addresses (`.example`), clients and project figures are sample content only.
