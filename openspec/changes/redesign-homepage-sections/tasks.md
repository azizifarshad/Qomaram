# Tasks

## 1. Phase 1 — Child Theme Activation & Homepage Cleanup

- [x] 1.1 Back up `wp_options` (`theme_mods_mega-mag`, `stylesheet`) and `wp_postmeta` (`_elementor_data` for page `ID = 8411`) before modifying live state, and verify the backup snapshots are stored safely in `scratch/` (excluded from Git).
- [x] 1.2 Migrate `theme_mods_mega-mag` into `theme_mods_mega-mag-child` and activate `mega-mag-child` as `stylesheet`, then verify `https://qomaram.ir/` preserves the logo, 5 desktop menu links, Customizer styles, and zero PHP/console errors.
- [x] 1.3 Remove the legacy `زیارت مجازی` Elementor containers (`74930be`, `fe70ef7`, `336796c`) from homepage `ID = 8411` and regenerate Elementor CSS, then verify via browser inspection that no empty `<video>` players or blank gap remain above the footer.

## 2. Phase 2 — Organization Introduction & Virtual Pilgrimage Coming Soon

- [x] 2.1 Implement `[qomaram_org_intro]` and `[qomaram_virtual_ziyarat]` shortcodes, PHP template partials (`template-parts/sections/org-intro.php`, `template-parts/sections/virtual-ziyarat.php`), and shared stylesheet (`assets/css/qomaram-sections.css`) in `mega-mag-child`, and verify `php -l` syntax checks pass on all edited PHP files.
- [x] 2.2 Commit and push `mega-mag-child` updates to `main`, pull and deploy via cPanel Git™ Version Control (`Deploy HEAD Commit`), and verify the new files exist under `/home/iicdoysh/public_html/wp-content/themes/mega-mag-child/`.
- [x] 2.3 Embed `[qomaram_org_intro]` on homepage `ID = 8411` immediately below Hero (`b643300`) and above `خدمات آرامستان` (`e21802b`), and verify live rendering on `https://qomaram.ir/` at `1440px` and `390px`.
- [x] 2.4 Embed `[qomaram_virtual_ziyarat]` on `/زیارت-مجازی/` (`ID = 8441`) with `bezodii.jpg` (or cemetery entrance photo) visible beneath a mild backdrop-blur overlay and clear `به‌زودی` badge, and verify live rendering on `https://qomaram.ir/زیارت-مجازی/` across desktop and mobile.

## 3. Phase 3 — Martyrs Section (`قطعه شهدا`) & Unknown Martyrs (`شهدای گمنام`)

- [x] 3.1 Create WordPress post categories `قطعه شهدا` and `شهدای گمنام` in `wp_terms` / `wp_term_taxonomy` and verify both category slugs exist and resolve in WordPress.
- [x] 3.2 Implement `[qomaram_martyrs_section]` shortcode, template partial (`template-parts/sections/martyrs-showcase.php`), responsive styles in `assets/css/qomaram-sections.css`, and scoped RTL Swiper initialization in `assets/js/qomaram-sections.js` (including empty-category fallback), and verify syntax and asset enqueueing.
- [x] 3.3 Commit, push, and deploy `mega-mag-child` via cPanel Git™ Version Control, then add `قطعه شهدا` (position 4, replacing old Virtual Pilgrimage) and `شهدای گمنام` (position 5, before footer) Shortcode blocks to homepage `ID = 8411` and regenerate Elementor CSS.
- [x] 3.4 Verify both sections render their heading, poster, descriptive text block, and independent slider controls on `https://qomaram.ir/` (testing both populated/sample post state and empty-category state if applicable).

## 4. Phase 4 — Final Cross-Viewport & Regression Verification

- [x] 4.1 Inspect `https://qomaram.ir/` and `https://qomaram.ir/زیارت-مجازی/` in desktop (`1440x900`) and mobile (`390x844`) viewports, confirming section order (Hero -> Organization Intro -> Services -> Latest Posts -> Martyrs Section -> Unknown Martyrs -> Footer), zero console errors, zero HTTP 4xx/5xx responses, and clean RTL layout.
- [x] 4.2 Verify `git status` is clean, all changes are pushed to `origin/main`, and cPanel deployed SHA matches local `HEAD`.
