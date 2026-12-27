# Design

## Context

See `proposal.md` for motivation. On `https://qomaram.ir/`:
- `mega-mag-child` is active (`stylesheet = mega-mag-child`) and deployed via `c:\Users\Sadra\Desktop\Qomaram\wp-content\themes\mega-mag-child`.
- `انواع قطعات` (`ID = 8453`, `/انواع-قطعات/`) is currently an empty page (`post_content = ""`).
- Homepage `ID = 8411` includes `[qomaram_martyrs_section instance_id="ghate-shohada" ...]` rendered by `template-parts/sections/martyrs-showcase.php`.
- `mega-mag/single.php` relies on theme Redux settings and sidebar/author blocks intended for blog posts, so a dedicated `single-qomaram_martyr.php` in `mega-mag-child` prevents blog UI leakage.

## Goals / Non-Goals

**Goals:**
- Provide an intuitive WP Admin management screen (`شهدا`) for non-technical admins with WordPress Media Library pickers for Grave Photo and Homepage Image, plus independent Homepage visibility toggle and Homepage Summary Text.
- Support instant multi-field search (`full name`, `father name`, `plot`, `row`, `grave`) via standard GET parameters (`?m_name=...&m_father=...&m_plot=...&m_row=...&m_grave=...`) so search URLs are shareable, cache-friendly, and work even without JS dependencies.
- Guarantee strict separation: Homepage teaser fields (`_qomaram_home_image_id`, `_qomaram_home_text`) render ONLY in the homepage `قطعه شهدا` slider, never on `/قطعه-شهدا/` or `single-qomaram_martyr.php`.
- Keep all code inside `mega-mag-child` under Git control.

**Non-Goals:**
- Interactive GIS/SVG coordinate pin placement on the cemetery map (explicitly deferred behind the blurred `به‌زودی` map preview).
- Bulk CSV/Excel martyr importer (can be added later without schema changes because all fields are standard `wp_postmeta`).
- Modifying `قمیار` (`https://my.qom.ir/service/dead`) external deceased search service.

## Decisions

### 1. Custom Post Type (`qomaram_martyr`) vs Posts Category or Custom DB Table
- **Decision**: Register a WordPress Custom Post Type `qomaram_martyr` (`شهدا`, rewrite slug `martyr`, `has_archive => false`, `public => true`) with standard `wp_postmeta` fields:
  - `_qomaram_father_name` (string)
  - `_qomaram_plot_number` (string, trimmed/normalized so numeric or alphanumeric plot IDs like `12` or `ب-4` work)
  - `_qomaram_row_number` (string)
  - `_qomaram_grave_number` (string)
  - `_qomaram_grave_photo_id` (int attachment ID)
  - `_qomaram_birth_date` / `_qomaram_martyrdom_date` / `_qomaram_martyrdom_place` (optional strings)
  - `_qomaram_map_image_id` (int optional custom map preview; defaults to `نقشه-آرامستان.jpg` ID `8511` or clean aerial shot)
  - `_qomaram_show_on_home` (`'1'` or `''`)
  - `_qomaram_home_image_id` (int attachment ID — used ONLY in homepage slider)
  - `_qomaram_home_text` (textarea string — used ONLY in homepage slider)
- **Rationale**: Native WordPress CPT provides revision history, rich biography editor (`post_content`), Media Library integration, user permissions, and clean `WP_Query` meta filtering without custom SQL tables or third-party ACF/CMB2 bloat.
- **Alternative Considered**: Custom MySQL table. Rejected because it requires custom admin CRUD pages, lacks native WordPress editor/revisions, and adds migration overhead.

### 2. Automatic Rewrite Flush Guard for `qomaram_martyr`
- **Decision**: Track option `qomaram_martyr_rewrite_version` (`'1'`); on `init` after `register_post_type( 'qomaram_martyr', ... )`, flush rewrite rules once if the stored version differs.
- **Rationale**: Avoids manual Permalinks Save clicks in WP Admin after deploying via SQL/File Manager/Git while flushing only once.

### 3. Page Architecture (`انواع قطعات` -> `قطعه شهدا` -> Single Martyr)
- **Decision**:
  - Update existing page `ID = 8453` (`انواع قطعات`) with `[qomaram_plot_types]` inside Elementor, displaying curated plot cards (`قطعه شهدا`, `قطعه شهدای گمنام`, `قطعه مشاهیر`, `قطعات عمومی و خانوادگی`).
  - Create a dedicated child page (or top-level page `/قطعه-شهدا/` with `post_parent = 8453`, resulting in `/انواع-قطعات/قطعه-شهدا/`!) containing `[qomaram_martyrs_directory]`. Using `post_parent = 8453` naturally reflects the user's hierarchy: `انواع قطعات -> قطعه شهدا`!
  - Create `single-qomaram_martyr.php` in `mega-mag-child` rendering: breadcrumb/back link to `/انواع-قطعات/قطعه-شهدا/`, Grave Photo (`_qomaram_grave_photo_id`), structured metadata grid (Full Name, Father's Name, Plot, Row, Grave, optional dates/place), full Biography (`the_content()`), and the Blurred Exact Map container with `به‌زودی` badge.
  - Explicitly exclude `_qomaram_home_image_id` and `_qomaram_home_text` in both `martyrs-directory.php` and `single-qomaram_martyr.php`.

### 4. Homepage `قطعه شهدا` Slider Integration
- **Decision**: Add `source="martyrs"` attribute support to `[qomaram_martyrs_section]` (`martyrs-showcase.php`). When `source === 'martyrs'`, query `qomaram_martyr` posts with `_qomaram_show_on_home = '1'`. Each slide renders `_qomaram_home_image_id` (falling back to post thumbnail / `fallback_image` if empty, never throwing broken `<img>`), `get_the_title()`, and `_qomaram_home_text` (falling back cleanly if empty), linking to `get_permalink()`. If zero `qomaram_martyr` posts have `_qomaram_show_on_home = '1'`, fall back to `ghate-shohada` blog posts or the empty-state card.

### 5. Archive-Safe File Permissions on Shared Host
- **Decision**: When staging any temporary zip upload for cPanel extraction prior to final `git push`, explicitly assign Unix mode `0644` (files) and `0755` (directories) in zip `external_attr`, and verify via browser/HTTP `200` checks so `BitNinja-WafPro` never blocks assets with `403`.

## Risks / Trade-offs

- **[Risk] Search matching Arabic vs Persian letter variants (`ي`/`ی`, `ك`/`ک`)** → Normalize search input and support matching both `ی`/`ي` and `ک`/`ك` (or clean `LIKE` meta queries across normalized variants) so Persian keyboard differences never miss a martyr.
- **[Risk] Empty `شهدا` records right after deployment** → Seed 1–2 clearly marked draft or sample/demo martyr entries (or ask user whether to create 1–2 test martyrs during verification and keep/remove them before `git push`) so we verify BOTH the homepage slider with real martyr image/text AND the `قطعه شهدا` multi-field search & single profile end-to-end!
