# Project Rules & Safety Guardrails

## Rule 1: All code changes go through Fluent Snippets

- Any time a task requires adding or changing code, the code MUST be added as a new code snippet inside the **Fluent Snippets** plugin. Never write code directly into theme files, plugin files, or any other random file in the project.
- Never edit WordPress core files (`wp-admin/`, `wp-includes/`) — this is already prohibited by [STUDIO.md](STUDIO.md), and Fluent Snippets is the approved mechanism for everything else too.
- Fluent Snippets is installed and active on this site (plugin slug `easy-code-manager`). If it is ever found inactive, reactivate it first before adding any snippet.
- If a task genuinely cannot be accomplished through a Fluent Snippets code snippet (e.g. it requires a file that isn't PHP/JS executable as a snippet, a build step, binary assets, etc.), STOP and do not write the code. Instead, explain to the user exactly what needs to be done and why it can't go through Fluent Snippets, propose a plan, and get explicit approval before proceeding.

---

## Rule 2: Page building stack — Elementor (native) + XPRO Theme Builder + WPForms

This site's pages are built with **Elementor** using native Elementor elements only — **Container** (not inner sections), and core Elementor widgets (heading, text-editor, button, icon-box, icon-list, accordion, image, etc.). Do not use Elementor Pro widgets anywhere, and do not use atomic editor elements (the atomic editor is disabled on this site).

- **Header & footer**: built separately from page content using **XPRO Elementor Theme Builder** (post type `xpro-themer`), using XPRO's own widgets (`xpro-site-logo`, `xpro-horizontal-menu`, `xpro-button`, `xpro-social-icon`, etc.) rather than Elementor Pro's theme-builder widgets. Saved templates:
  - Header: "VerthScale Header" (post ID 26)
  - Footer: "VerthScale Footer" (post ID 27)
  - Both are targeted site-wide via `xpro_theme_builder_target_include_locations = ['basic-global']` and are editable from **XPRO Theme Builder → Templates** in wp-admin.
  - **Important**: any page meant to show the XPRO header/footer must use the Elementor page template **"Default" (`_wp_page_template = elementor_theme`)**, NOT "Elementor Canvas". Canvas skips `get_header()`/`get_footer()` entirely, so the theme's `astra_header`/`astra_footer` hooks (which XPRO hooks into) never fire and the custom header/footer won't render.
- **Navigation**: menu items live in the WP **Menu** named "Main Menu" (term ID 2), assigned to the theme's `primary` nav location. The XPRO header's `xpro-horizontal-menu` widget points at this menu by ID.
- **Homepage**: the static front page is set via `show_on_front = page` / `page_on_front` pointing at the "VerthScale Home" page.
- **Contact / lead-gen form**: the site's lead-capture page is **"Client Growth Blueprint"** (`/client-growth-blueprint/`) — there is no separate "Contact" page; this page fills that role sitewide (nav CTAs and footer links point here). The form on it is a **WPForms** form ("Client Growth Blueprint", form ID 18) embedded via WPForms' own native Elementor widget (`wpforms`) — not a custom HTML form, not Gravity/Ninja Forms.
- Global brand colors/fonts are set in the active **Elementor Kit** (Site Settings → Global Colors/Fonts): primary `#0052FF`, secondary text `#5B616E`, dark text `#050F1A`, accent/success `#05B169`, plus custom colors for error `#DF2935`, warning `#F0AD4E`. Typography: **DM Sans** (body/headings), **JetBrains Mono** (figures/mono accents). Reuse these globals rather than hardcoding colors on new widgets.
- The original page design was a static HTML/CSS mockup (Crypto Blue Glass design system) with bespoke animated SVG diagrams — those are decorative-only and were intentionally not reproduced 1:1, since recreating them would require an HTML/custom-code widget, which is disallowed. Content and structure were preserved; complex animated diagrams were simplified to static native-widget equivalents.

---

@AGENTS.md
