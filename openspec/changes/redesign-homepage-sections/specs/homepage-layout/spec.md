# Spec Delta

## Purpose

Defines the overall top-to-bottom section structure, active theme behavior, and legacy section cleanup for the `https://qomaram.ir/` homepage (`ID = 8411`).

## ADDED Requirements

### Requirement: Child theme preserves existing site appearance and navigation
The WordPress site SHALL run with the `mega-mag-child` child theme active while preserving the primary navigation menu, custom logo, Customizer CSS, Redux theme settings, header (`theme-header`), and footer (`theme-footer`).

#### Scenario: Activating child theme keeps navigation and header/footer intact
- **WHEN** a visitor loads `https://qomaram.ir/` after `mega-mag-child` is activated
- **THEN** the header displays the organization logo, the 5 desktop navigation links (`خانه`, `راهنمای مراجعین`, `شهدای گمنام`, `زیارت مجازی`, `درباره ما`), search trigger, and the site footer without broken styles or missing menus

### Requirement: Homepage follows the approved ordered section sequence
The homepage (`ID = 8411`) SHALL render sections in top-to-bottom order: Hero banner, `معرفی سازمان آرامستان‌های شهرداری قم`, `خدمات آرامستان`, `آخرین مطالب`, `قطعه شهدا`, `شهدای گمنام`, and the site Footer.

#### Scenario: Homepage renders all six content sections above the footer in order
- **WHEN** a visitor scrolls from top to bottom on `https://qomaram.ir/`
- **THEN** the Hero banner appears first, followed sequentially by Organization Introduction, `خدمات آرامستان`, `آخرین مطالب`, `قطعه شهدا`, `شهدای گمنام`, and finally the Footer

### Requirement: Virtual Pilgrimage section is removed from the homepage
The homepage (`ID = 8411`) SHALL NOT display the legacy `زیارت مجازی` heading, empty video players, or empty `ar_post_video` placeholder blocks (`74930be`, `fe70ef7`, `336796c`).

#### Scenario: Legacy Virtual Pilgrimage blocks no longer render on homepage
- **WHEN** a visitor views or inspects the DOM of `https://qomaram.ir/`
- **THEN** no `زیارت مجازی` section heading or empty `<video>` player placeholders exist on the homepage, and no large blank gap appears before the footer
