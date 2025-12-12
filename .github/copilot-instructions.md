# Copilot instructions — FectionWP Blocks

This file gives concise, repository-specific guidance for AI coding agents working on FectionWP Blocks (WordPress plugin).

- **Big picture:** This repository is a WordPress plugin that provides Bootstrap 5 Gutenberg blocks and shortcodes used by the `FectionWP Pro` theme. Server-side rendering and block registration live in PHP (`includes/gutenberg-blocks.php`) while editor UX lives in committed JS assets under `assets/js/`.

- **Core entry points:**
  - Plugin bootstrap: [fectionwp-blocks.php](fectionwp-blocks.php) — defines constants, checks theme, and includes core modules.
  - Block registration + renderers: [includes/gutenberg-blocks.php](includes/gutenberg-blocks.php) — contains `FWP_Bootstrap_Blocks` class with `register_blocks()` and PHP render callbacks (e.g., `render_card_block`).
  - Editor scripts: [assets/js/blocks-editor.js](assets/js/blocks-editor.js) — Gutenberg `registerBlockType` definitions and inspector controls.
  - Frontend inline editor: [assets/js/frontend-editor.js](assets/js/frontend-editor.js) — lightweight inline editing and AJAX save logic.

- **Architecture & data flow:**
  - Blocks are registered in PHP with `register_block_type()` and use a `render_callback` that outputs HTML server-side (see `register_blocks()` in `includes/gutenberg-blocks.php`).
  - Editor UI is provided by committed JS files in `assets/js/`; blocks are dynamic (server-rendered), so `save()` often returns `null` in editor code and final output is produced by PHP render callbacks.
  - Frontend inline edits post content via AJAX to `admin-ajax.php` (see `wp_localize_script('fwp-blocks-frontend', 'fwpEditor', ...)` and `assets/js/frontend-editor.js` save flow).

- **Conventions & patterns to follow:**
  - Server-side rendering is authoritative: prefer changing PHP renderers (`render_*` methods) over altering editor `save()` output.
  - Sanitization & escaping: follow existing patterns — use `esc_attr()`, `esc_url()`, `esc_html()` for output and `sanitize_*` helpers for input. See `render_column_block()` and `render_button_block()` examples.
  - Filters/actions: plugin exposes filters like `fwp_row_block_classes` and actions like `fwp_blocks_loaded`. Prefer non-invasive extensions via `add_filter` / `add_action` where possible.
  - No jQuery: JS uses vanilla/dedicated WP packages — avoid introducing jQuery unless absolutely necessary.

- **Developer workflows (discoverable):**
  - No build scripts found (no `package.json` or `composer.json` in repo root). JS/CSS are committed in `assets/` and appear production-ready. Edit with care and commit built files directly unless you add a build system.
  - Install for manual testing: copy plugin to `/wp-content/plugins/fectionwp-blocks/` and activate via WP admin (see README). The plugin requires the `FectionWP Pro` theme active.

- **Quick examples:**
  - To change markup for the button block, edit `includes/gutenberg-blocks.php` → `render_button_block()` and keep escaping patterns when building attributes.
  - To add a new inspector control for a block, modify the corresponding block in `assets/js/blocks-editor.js` (the code registers InspectorControls panels). Keep `save()` returning `null` for dynamic blocks.
  - To debug frontend inline save, check `assets/js/frontend-editor.js` (collects `.entry-content` innerHTML) and the localized `fwpEditor.ajaxUrl`/`nonce` initialization (see `enqueue_frontend_assets()` in `includes/gutenberg-blocks.php`).

- **Edge cases & safety notes:**
  - Theme dependency: plugin checks for `FectionWP Pro` in `fectionwp-blocks.php`; behavior may be limited without that theme.
  - Be conservative adding new runtime dependencies; repo currently ships all assets and expects to run inside WP.

- **Where to look first when asked to implement something:**
  - Rendering/markup changes: [includes/gutenberg-blocks.php](includes/gutenberg-blocks.php)
  - Block editor UI: [assets/js/blocks-editor.js](assets/js/blocks-editor.js)
  - Inline editing / AJAX: [assets/js/frontend-editor.js](assets/js/frontend-editor.js)
  - Plugin boot & constants: [fectionwp-blocks.php](fectionwp-blocks.php)
  - Project overview and shortcodes: [README.md](README.md)

- **If you change JS files:** commit the edited `assets/js/*` files directly and verify functionality in a local WP install; no automatic bundler is present.

Please review this draft: tell me if you want more detail about any specific block, build steps (if you plan to add a build system), or document additional hooks exposed by `page-sections.php`.