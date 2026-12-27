# Proposal

## Why

The site's `انواع قطعات` page (`ID = 8453`) is currently empty, there is no structured database or search system for martyrs buried in Behesht-e Masoumeh Cemetery (`قطعه شهدا`), and the homepage `قطعه شهدا` slider currently has no dedicated martyr entries managed from WP Admin. Providing a custom WP Admin martyr management system alongside a dedicated searchable `قطعه شهدا` directory under `انواع قطعات` allows administrators to maintain martyr records (including separate homepage teaser assets) and lets visitors search martyrs and view grave details cleanly.

## What Changes

- Register a dedicated WordPress Custom Post Type (`qomaram_martyr` / `شهدا`) in `mega-mag-child` with structured WP Admin meta boxes for:
  - Directory/Profile fields: Father's Name, Plot Number (`شماره قطعه`), Row (`ردیف`), Grave Number (`شماره قبر`), Grave Photo (`تصویر مزار`), optional metadata (birth/martyrdom dates, operation/location), and Martyr Biography (`زندگینامه شهید` via post editor).
  - Homepage-only fields: toggle (`نمایش در اسلایدر صفحه اصلی`), Homepage Image (`تصویر صفحه اصلی`), and Homepage Summary Text (`متن صفحه اصلی`).
- Populate `انواع قطعات` (`/انواع-قطعات/`, `ID = 8453`) via a `[qomaram_plot_types]` shortcode showing cemetery plot categories (featuring **`قطعه شهدا`** linking to the dedicated directory page, alongside other plot types).
- Create a dedicated **`قطعه شهدا`** directory page (e.g. `/قطعه-شهدا/`) rendered via `[qomaram_martyrs_directory]` supporting multi-criteria filtering by:
  - Martyr Full Name (`نام و نام خانوادگی شهید`)
  - Father's Name (`نام پدر`)
  - Plot Number, Row Number, and Grave Number (`شماره قطعه، ردیف و قبر`)
- Provide a dedicated single-martyr detail template (`single-qomaram_martyr.php`) displaying the Grave Photo, Martyr Info & Biography, and an Exact Map Location card blurred with a **`به‌زودی`** overlay badge — while strictly hiding the homepage-only image/summary fields from both the `قطعه شهدا` directory and detail pages.
- Extend `[qomaram_martyrs_section]` (`martyrs-showcase.php`) so the homepage `قطعه شهدا` slider queries `qomaram_martyr` entries marked for homepage display using their admin-configured Homepage Image and Homepage Text, and links its CTA to the `قطعه شهدا` directory page.

## Capabilities

### New Capabilities
- `martyr-records-admin`: Custom Post Type `qomaram_martyr` and WP Admin meta boxes for managing grave metadata, biography, grave photo, and separate homepage-only showcase image/text.
- `plot-types-navigation`: `انواع قطعات` (`ID = 8453`) plot-type cards linking visitors to `قطعه شهدا`, plus homepage CTA linking to the directory.
- `martyrs-directory-search`: Multi-field martyr search (`full name`, `father name`, `plot`, `row`, `grave`), result listing, and single-martyr profile displaying grave photo, biography, and blurred "به‌زودی" map while excluding homepage-only teaser fields.
- `homepage-martyrs-feed`: Homepage `قطعه شهدا` slider integration querying admin-selected `qomaram_martyr` entries with their homepage image and summary text.

### Modified Capabilities
<!-- Leave empty: existing homepage-layout / martyrs-showcase specs are in the sibling pending change `redesign-homepage-sections` and not yet archived to `openspec/specs/`. -->

## Impact

- **Code (`mega-mag-child`)**: New CPT & meta box registration (`inc/martyrs-cpt.php`), admin media-uploader JS (`assets/js/admin-martyrs.js`), directory & plot-types templates (`template-parts/sections/plot-types.php`, `martyrs-directory.php`), `single-qomaram_martyr.php`, updated `martyrs-showcase.php`, and CSS/JS updates.
- **WordPress Database (`iicdoysh_dataqomaram`)**:
  - New `قطعه شهدا` WordPress page (`[qomaram_martyrs_directory]`), updated `انواع قطعات` (`ID = 8453`, `[qomaram_plot_types]`), updated homepage `ID = 8411` `قطعه شهدا` shortcode attributes (`source="martyrs"` + `more_url`), and optional sample martyr entries for verification.
  - Rewrite rules flush for `/شهید/...` or `qomaram_martyr` permalinks.
