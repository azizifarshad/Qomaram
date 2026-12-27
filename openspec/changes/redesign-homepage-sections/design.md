# Design

## Context

See `proposal.md` for motivation and scope. Technically, `https://qomaram.ir/` runs WordPress with:
- Active parent theme `mega-mag` (whose `functions.php` and `RTL_License_a1f67c359b8b4c5d.php` are ionCube-encrypted).
- Deployed child theme `mega-mag-child` (currently inactive; deployed via `.cpanel.yml` from GitHub `main`).
- Existing `theme_mods_mega-mag` storing `nav_menu_locations['primary_menu'] = 66`, `custom_css_post_id = 7146`, and `custom_logo = 8532`.
- Homepage `ID = 8411` built with Elementor `3.25.10` containing 8 top-level containers (`b643300`, `e21802b`, `8fe9e40`, `a0e95cd`, `567de8c`, `74930be`, `fe70ef7`, `336796c`).
- Dedicated `زیارت مجازی` page `ID = 8441` currently with empty `post_content`.
- Only one post category (`اخبار`, `term_id = 1`) and 2 published posts (`8697`, `8694`).

Because `mega-mag` expects writable CSS paths inside `get_stylesheet_directory()` (`/assets/css/user-style.css`, `/admin/assets/css/custom-admin-style.css`, `/elementor/assets/css/admin/custom-elementor-style.css`), `mega-mag-child` already includes `.gitkeep` folders for those paths and enqueues `user-style.css` + `style.css`.

## Goals / Non-Goals

**Goals:**
- Deliver the redesign in 4 verifiable phases (`Phase 1` through `Phase 4`) so each increment can be verified live on `https://qomaram.ir/`.
- Keep all custom markup, CSS, and JS version-controlled inside `wp-content/themes/mega-mag-child/` and deployed via Git + cPanel `.cpanel.yml`.
- Keep Elementor edits on `ID = 8411` minimal and structural (removing dead `زیارت مجازی` containers and placing clean Elementor `Shortcode` widgets for the new sections).
- Ensure multiple sliders on the homepage work independently in RTL using the theme's existing Swiper runtime.

**Non-Goals:**
- Modifying ionCube-encrypted `mega-mag/functions.php` or commercial `mega-mag` parent files.
- Rebuilding existing Hero (`b643300`), `خدمات آرامستان` (`e21802b`/`8fe9e40`), or `آخرین مطالب` (`a0e95cd`/`567de8c`) widgets from scratch.
- Writing final historical/editorial copy beyond clean, accurate starter copy that the user can refine in WP Admin.

## Decisions

### 1. Shortcode + Template Partials in `mega-mag-child` vs Pure Elementor JSON
- **Decision**: Implement three clean shortcodes in `mega-mag-child`:
  - `[qomaram_org_intro]` — renders `template-parts/sections/org-intro.php`
  - `[qomaram_martyrs_section]` — renders `template-parts/sections/martyrs-showcase.php` (parameterized by `title`, `category`, `poster`, `text`, `more_url`, `instance_id`)
  - `[qomaram_virtual_ziyarat]` — renders `template-parts/sections/virtual-ziyarat.php`
- **Rationale**: Pure Elementor `_elementor_data` lives only in MySQL (`wp_postmeta`) and cannot be tracked or reviewed cleanly in Git. Using shortcodes backed by PHP templates, `assets/css/qomaram-sections.css`, and `assets/js/qomaram-sections.js` puts 100% of the custom UI under Git and `.cpanel.yml` deployment while keeping placement editable in Elementor.
- **Alternative Considered**: Creating custom Elementor Widget PHP classes extending `\Elementor\Widget_Base`. Rejected for initial simplicity and safety against Elementor lifecycle version changes; shortcodes work identically inside Elementor's native Shortcode widget and standard WordPress pages (`ID = 8441`).

### 2. Child Theme Activation & `theme_mods` Preservation
- **Decision**: Before switching `stylesheet` to `mega-mag-child` in WordPress, copy the serialized `theme_mods_mega-mag` option value to `theme_mods_mega-mag-child` (or perform the switch via WP Admin Customizer/Themes and immediately verify `nav_menu_locations`, `custom_logo`, and `custom_css_post_id`). Also update `.cpanel.yml` if needed so runtime CSS files (`user-style.css`, `custom-admin-style.css`, `custom-elementor-style.css`) are never overwritten or deleted during deployment (`cp -Rf` preserves non-colliding files).
- **Rationale**: `mega-mag/admin/redux-config.php` already supports child themes (`$theme = $theme->parent() ?: $theme;` and shared `theme_settings` option), so preserving `theme_mods` guarantees zero visual regression upon activation.

### 3. Category-Driven Martyrs Showcase & Independent Swiper Sliders
- **Decision**: Create two WordPress post categories:
  - `قطعه شهدا` (slug: `martyrs-section` or `ghate-shohada`)
  - `شهدای گمنام` (slug: `unknown-martyrs` or `shohada-gomnam`)
  Each `[qomaram_martyrs_section]` instance renders:
  - Header bar styled identically to `ar_advanced_heading` + dashed divider + scoped `.qomaram-swiper-prev` / `.qomaram-swiper-next` buttons
  - Split grid/flex body with:
    - **Poster + Text side**: Prominent visual poster card (`<img>` with graceful gradient framing) paired with a clean narrative text block (plus optional "مشاهده بیشتر" link to the category archive or page)
    - **Slider side**: Scoped Swiper container querying up to `8` published posts from the specified category (`WP_Query`), falling back cleanly to an informative empty-state card (`در حال تکمیل مطالب این بخش...`) when `0` posts exist.
- **Rationale**: Keeps `قطعه شهدا` and `شهدای گمنام` DRY with one shared template/shortcode, guarantees independent slider controls via unique container IDs, and avoids the broken whitespace seen on the old `زیارت مجازی` section when categories start empty.

### 4. Phased Delivery Structure
- **Phase 1**: Activate `mega-mag-child` safely (preserving `theme_mods`) + remove `زیارت مجازی` containers (`74930be`, `fe70ef7`, `336796c`) from homepage `ID = 8411`.
- **Phase 2**: Add `mega-mag-child` assets & templates for `[qomaram_org_intro]` and `[qomaram_virtual_ziyarat]`; deploy via Git + cPanel; place Organization Intro on homepage (`ID = 8411`, below Hero `b643300` and above `خدمات آرامستان` `e21802b`) and Virtual Pilgrimage Coming Soon on `/زیارت-مجازی/` (`ID = 8441`).
- **Phase 3**: Create `قطعه شهدا` and `شهدای گمنام` categories; add `[qomaram_martyrs_section]` template, styles, and Swiper JS; deploy via Git + cPanel; place `قطعه شهدا` (position 4, replacing removed `زیارت مجازی`) and `شهدای گمنام` (position 5, before footer) on `ID = 8411`.
- **Phase 4**: Verify desktop (`1440px`) and mobile (`390px`) layouts, console/network health, slider navigation, and RTL spacing on `https://qomaram.ir/` and `https://qomaram.ir/زیارت-مجازی/`.

## Risks / Trade-offs

- **[Risk] Elementor `_elementor_data` JSON edits via SQL vs WP Admin Elementor** → Prefer updating Elementor containers cleanly through WP Admin / Elementor or validated JSON with automatic backup of `wp_postmeta` (`_elementor_data` snapshot saved before editing) and regenerating Elementor CSS cache after updates.
- **[Risk] Swiper API availability across pages** → `mega-mag` enqueues `swiper` globally (`wp_enqueue_script('swiper', ...)`), and Elementor provides `elementorFrontend.utils.swiper`; `qomaram-sections.js` will guard for `typeof Swiper !== 'undefined'` with `DOMContentLoaded` / `elementor/frontend/init` fallback.
- **[Risk] Backdrop-blur browser support / excessive blur hiding photo** → Keep blur mild (`backdrop-filter: blur(5px)` with semi-transparent dark gradient `rgba(17, 24, 39, 0.35)`) on a focused overlay card or veil so the underlying photo (`bezodii.jpg` or chosen cemetery photo) stays clearly recognizable behind the **`به‌زودی`** badge.
