# Spec Delta

## Purpose

Defines the `انواع قطعات` page layout (`ID = 8453`) and navigation paths connecting visitors from `انواع قطعات` and the homepage `قطعه شهدا` section to the searchable `قطعه شهدا` directory.

## ADDED Requirements

### Requirement: Plot Types page displays cemetery plot cards featuring Martyrs Section
The `انواع قطعات` page (`/انواع-قطعات/`, `ID = 8453`) SHALL display an organized RTL grid of cemetery plot cards including `قطعه شهدا`, where the `قطعه شهدا` card navigates directly to the dedicated `قطعه شهدا` directory page.

#### Scenario: Visitor navigates from Plot Types page to Martyrs Section directory
- **WHEN** a visitor opens `/انواع-قطعات/` and clicks the `قطعه شهدا` card
- **THEN** the browser navigates to the `قطعه شهدا` directory page showing the martyr search form and records

### Requirement: Homepage Martyrs Section CTA links to the Martyrs directory
The homepage `قطعه شهدا` showcase section SHALL link its `مشاهده همه` action to the dedicated `قطعه شهدا` directory page.

#### Scenario: Visitor clicks view-all link from homepage Martyrs Section
- **WHEN** a visitor clicks the action link inside the homepage `قطعه شهدا` section
- **THEN** they land on the `قطعه شهدا` directory page
