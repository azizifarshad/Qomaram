# Tasks

## 1. WP Admin Martyr Records (`شهدا`) Post Type & Meta Boxes

- [x] 1.1 Create `inc/martyrs-cpt.php` in `mega-mag-child` registering CPT `qomaram_martyr` (`شهدا`, rewrite slug `martyr`, one-time rewrite version flush guard), admin list columns (`نام پدر`، `قطعه / ردیف / قبر`، `صفحه اصلی`), and admin meta boxes for both grave/biography fields (`_qomaram_father_name`, `_qomaram_plot_number`, `_qomaram_row_number`, `_qomaram_grave_number`, `_qomaram_grave_photo_id`, `_qomaram_birth_date`, `_qomaram_martyrdom_date`, `_qomaram_martyrdom_place`, `_qomaram_map_image_id`) and homepage-only teaser fields (`_qomaram_show_on_home`, `_qomaram_home_image_id`, `_qomaram_home_text`), and verify WordPress nonce/capability checks on save.
- [x] 1.2 Create `assets/js/admin-martyrs.js` and enqueue `wp_enqueue_media()` on `qomaram_martyr` edit screens so admins can pick or remove Grave Photo, Homepage Image, and optional Map Preview via the Media Library, verifying clean asset loading on the `qomaram_martyr` edit screen.

## 2. Plot Types Hub (`انواع قطعات`) & Searchable Martyrs Directory (`قطعه شهدا`)

- [x] 2.1 Implement `[qomaram_plot_types]` (`template-parts/sections/plot-types.php`) displaying cemetery plot cards featuring `قطعه شهدا` linked to the directory page, and verify shortcode registration and responsive RTL card rendering.
- [x] 2.2 Implement `[qomaram_martyrs_directory]` (`template-parts/sections/martyrs-directory.php`) supporting search by full name (`m_name`), father's name (`m_father`), plot (`m_plot`), row (`m_row`), and grave (`m_grave`) with Persian/Arabic character normalization, pagination, reset control, and strict exclusion of `_qomaram_home_image_id` and `_qomaram_home_text`.
- [x] 2.3 Implement `single-qomaram_martyr.php` in `mega-mag-child` rendering Grave Photo (`_qomaram_grave_photo_id`), plot/row/grave & biographical metadata, full biography (`the_content()`), back link to `قطعه شهدا`, and a blurred Exact Map box with prominent `به‌زودی` badge (strictly omitting `_qomaram_home_image_id` and `_qomaram_home_text`), and add responsive styles to `assets/css/qomaram-sections.css`.

## 3. Homepage Slider Integration & WordPress Pages Setup

- [x] 3.1 Extend `[qomaram_martyrs_section]` (`template-parts/sections/martyrs-showcase.php`) with `source="martyrs"` querying `qomaram_martyr` entries where `_qomaram_show_on_home = '1'`, rendering `_qomaram_home_image_id` and `_qomaram_home_text` inside the homepage `قطعه شهدا` slider with fallback to `ghate-shohada` posts or empty-state card.
- [x] 3.2 Package `mega-mag-child` with explicit `0644`/`0755` permissions, extract onto `/home/iicdoysh/public_html/wp-content/themes/mega-mag-child/`, create child page `قطعه شهدا` under `انواع قطعات` (`ID = 8453`), populate `انواع قطعات` (`ID = 8453`) with `[qomaram_plot_types]`, and update homepage `ID = 8411` `قطعه شهدا` shortcode (`source="martyrs"`, `more_url` pointing to `/انواع-قطعات/قطعه-شهدا/`), verifying HTTP `200` on all CSS/JS assets.

## 4. End-to-End Verification & Git Push After Review

- [x] 4.1 Seed temporary/sample martyr test record(s) (or verify with real admin-entered records) having distinct Grave Photo vs Homepage Image and Biography vs Homepage Text, then verify in browser (`1440x900` and `390x844`):
  - Homepage `قطعه شهدا` slider shows Homepage Image + Homepage Text and links to the martyr profile.
  - `/انواع-قطعات/` links cleanly to `/انواع-قطعات/قطعه-شهدا/`.
  - All 5 search filters (`name`, `father`, `plot`, `row`, `grave`) return accurate results and reset cleanly.
  - `/انواع-قطعات/قطعه-شهدا/` and single martyr page show Grave Photo, Info/Biography, and blurred `به‌زودی` map while strictly omitting the Homepage Image and Homepage Text.
- [x] 4.2 After user review and approval, commit and push all changes (`redesign-homepage-sections` + `martyrs-plot-directory`) to `origin/main` and synchronize cPanel Git™ Version Control (`Update from Remote` + `Deploy HEAD Commit`), confirming `HEAD` SHA matches across local, GitHub, and server.
