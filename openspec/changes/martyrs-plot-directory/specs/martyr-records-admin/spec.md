# Spec Delta

## Purpose

Defines WordPress Admin management for martyr records (`شهدا`), separating grave/biography profile data from homepage showcase image and summary text fields.

## ADDED Requirements

### Requirement: Administrators can manage structured martyr records in WP Admin
The WP Admin dashboard SHALL provide a dedicated `شهدا` content type where administrators can create, edit, and delete martyr records with full name, father's name, plot number, row number, grave number, grave photo, optional biographical metadata, and full biography text.

#### Scenario: Administrator saves a martyr record with grave and biography data
- **WHEN** an administrator creates or updates a `شهدا` record in WP Admin with valid nonce and permissions
- **THEN** the system sanitizes and persists father's name, plot, row, grave, grave photo, optional dates/operation, and biography text

### Requirement: Administrators control separate homepage image and text per martyr
Each `شهدا` record SHALL include dedicated admin controls to enable homepage slider visibility, select or remove a homepage showcase image, and add, edit, or clear homepage summary text independently of the grave photo and full biography.

#### Scenario: Administrator toggles homepage display and updates homepage teaser fields
- **WHEN** an administrator enables homepage display and sets or clears the homepage image or summary text on a `شهدا` record
- **THEN** those homepage-specific fields are saved independently without overwriting the martyr's grave photo or biography
