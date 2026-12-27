# Spec Delta

## Purpose

Defines multi-criteria martyr search and martyr detail views inside the `قطعه شهدا` directory under `انواع قطعات`, including blurred map placeholder presentation and strict exclusion of homepage-only teaser fields.

## ADDED Requirements

### Requirement: Visitors can search martyrs by name, father's name, and grave location
The `قطعه شهدا` directory page SHALL provide a search form supporting filtering by martyr full name (`نام و نام خانوادگی شهید`), father's name (`نام پدر`), plot number (`شماره قطعه`), row (`ردیف`), and grave number (`شماره قبر`), combined with a filter reset control.

#### Scenario: Visitor filters martyrs by combined criteria
- **WHEN** a visitor enters one or more filters (such as full name, father's name, plot, row, or grave) and submits the search
- **THEN** matching published martyr records are displayed with pagination or clean empty-state feedback when no record matches

### Requirement: Martyr profile displays grave photo, biography, and blurred coming-soon map
Each martyr profile view (and summary cards inside `قطعه شهدا`) SHALL display the martyr's grave photo (`تصویر مزار`), identifying information (full name, father's name, plot, row, grave), full biography (`زندگینامه شهید`), and an exact map location block featuring a blurred map image with a prominent `به‌زودی` badge.

#### Scenario: Visitor opens a martyr's profile from search results
- **WHEN** a visitor clicks a martyr record in `قطعه شهدا`
- **THEN** the martyr detail page renders the grave photo, structured plot/row/grave details, biography text, and a softly blurred map box labeled `به‌زودی`

### Requirement: Homepage-only teaser image and text are excluded from Martyrs directory
Neither the `قطعه شهدا` search directory cards nor the single martyr profile page SHALL render the admin's homepage-specific showcase image or homepage summary text fields.

#### Scenario: Martyr has distinct homepage image and homepage text configured
- **WHEN** a martyr record has homepage-specific image and summary text stored in admin and a visitor views that martyr in `قطعه شهدا`
- **THEN** only the grave photo, biographical/plot details, and blurred `به‌زودی` map are shown, and the homepage-specific image and text are omitted
