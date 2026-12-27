# Proposal

## Why

The current `https://qomaram.ir/` homepage (WordPress page ID `8411`, built in Elementor on the `mega-mag` theme) contains an incomplete and visually broken Virtual Pilgrimage (`زیارت مجازی`) section with empty video players and blank columns, lacks an introduction section for the Qom Municipality Cemeteries Organization (`معرفی سازمان آرامستان‌های شهرداری قم`), and does not highlight `قطعه شهدا` or `شهدای گمنام` sections before the footer. Restructuring the homepage into clean, phased, version-controlled modules in `mega-mag-child` removes dead UI, establishes clear content architecture, and prepares dedicated category-driven showcases.

## What Changes

- Activate the version-controlled child theme `mega-mag-child` on WordPress while migrating `theme_mods_mega-mag` (`primary_menu`, `custom_css_post_id`, `custom_logo`) so existing menus, styling, and header/footer templates remain intact.
- Preserve the top Hero section (Imam Sadiq Hadith banner + 2 featured news cards), `خدمات آرامستان` (6-card service grid), `آخرین مطالب` carousel, and the Footer (`theme-footer` ID `2980`).
- Add a new **Organization Introduction** (`معرفی سازمان آرامستان‌های شهرداری قم`) section on the homepage below the Hero banner and before `خدمات آرامستان`.
- **BREAKING (Homepage Layout)**: Remove the broken `زیارت مجازی` section (`74930be`, `fe70ef7`, `336796c`) from the homepage (`ID = 8411`).
- Replace homepage position 4 (formerly `زیارت مجازی`) with a dedicated **`قطعه شهدا`** section containing a poster, a category-driven posts slider, and an introductory text block.
- Add a dedicated **`شهدای گمنام`** section at position 5 (immediately before the footer), also containing a poster, a category-driven posts slider, and an introductory text block.
- Create WordPress post categories for `قطعه شهدا` and `شهدای گمنام` to feed the new sliders dynamically.
- Implement the **Virtual Pilgrimage (`زیارت مجازی`)** "Coming Soon" showcase on the dedicated page `/زیارت-مجازی/` (`ID = 8441`) using a recognizable background image under a soft blur overlay with a clear `به‌زودی` badge and message.

## Capabilities

### New Capabilities
- `homepage-layout`: Defines the homepage section ordering, child-theme activation with `theme_mods` preservation, removal of homepage `زیارت مجازی`, and placement of `معرفی سازمان`, `قطعه شهدا`, and `شهدای گمنام` ahead of the footer.
- `organization-intro`: Defines the `معرفی سازمان آرامستان‌های شهرداری قم` section rendered via shortcode/template in `mega-mag-child`, matching site colors, typography, and linking to `درباره سازمان` (`ID = 8484`).
- `martyrs-showcase`: Defines the reusable WordPress shortcode/template component (`poster` + `category posts slider` + `text block`) powering both the `قطعه شهدا` and `شهدای گمنام` homepage sections.
- `virtual-pilgrimage-coming-soon`: Defines the dedicated `/زیارت-مجازی/` (`ID = 8441`) coming-soon banner featuring a recognizable photo under a subtle backdrop-blur layer with `به‌زودی` status messaging.

### Modified Capabilities
<!-- None: no existing specs exist under openspec/specs/. -->

## Impact

- **Repository / Code (`mega-mag-child`)**: New shortcodes, template partials, CSS, and Swiper initialization scripts in `wp-content/themes/mega-mag-child/`, deployed via `.cpanel.yml` and cPanel Git™ Version Control.
- **WordPress Database (`iicdoysh_dataqomaram`)**:
  - `wp_options`: Switch active theme (`template` = `mega-mag`, `stylesheet` = `mega-mag-child`) and copy `theme_mods_mega-mag` to `theme_mods_mega-mag-child`.
  - `wp_terms` / `wp_term_taxonomy`: Add post categories `قطعه شهدا` and `شهدای گمنام`.
  - `wp_posts` / `wp_postmeta`: Update Elementor data on homepage (`ID = 8411`) and content on Virtual Pilgrimage page (`ID = 8441`).
- **Live Site (`https://qomaram.ir/`)**: Direct visual and structural update to homepage and `/زیارت-مجازی/` across desktop, tablet, and mobile viewports.
