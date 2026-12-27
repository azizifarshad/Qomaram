# Spec Delta

## Purpose

Defines how the homepage `قطعه شهدا` slider renders admin-configured homepage martyr cards (`تصویر صفحه اصلی` and `متن صفحه اصلی`).

## ADDED Requirements

### Requirement: Homepage Martyrs slider displays admin-selected martyrs with homepage image and text
When `qomaram_martyr` records are marked for homepage display, the homepage `قطعه شهدا` slider SHALL render each selected martyr using their admin-configured homepage image (`تصویر صفحه اصلی`) and homepage summary text (`متن صفحه اصلی`) and link each slide to that martyr's profile page.

#### Scenario: Admin marks martyr for homepage display with homepage image and text
- **WHEN** an administrator enables homepage display and sets a homepage image and text on a published martyr record
- **THEN** the homepage `قطعه شهدا` slider displays that slide with the configured homepage image, martyr name, and homepage summary text

#### Scenario: No martyrs are marked for homepage display
- **WHEN** zero martyr records are enabled for the homepage slider
- **THEN** the slider falls back to matching category posts (`ghate-shohada`) or displays the clean empty-state notice
