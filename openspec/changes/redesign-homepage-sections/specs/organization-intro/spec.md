# Spec Delta

## Purpose

Defines the `معرفی سازمان آرامستان‌های شهرداری قم` section on the homepage introducing the organization, its mission, and linking visitors to full organizational details.

## ADDED Requirements

### Requirement: Organization Introduction section displays title, summary text, visual, and link
The homepage SHALL display a dedicated section titled `معرفی سازمان آرامستان‌های شهرداری قم` containing an organization overview paragraph, visual branding/imagery consistent with the site theme (`#017A5C` green and `#212121` dark slate), and a call-to-action link to the organization details page (`/درباره-سازمان/`).

#### Scenario: Visitor reads the organization overview on desktop and mobile
- **WHEN** a visitor reaches the Organization Introduction section on `https://qomaram.ir/`
- **THEN** the RTL Persian heading `معرفی سازمان آرامستان‌های شهرداری قم`, readable overview text, accompanying visual block, and link to `/درباره-سازمان/` render cleanly without horizontal overflow on desktop (`1440px`) or mobile (`390px`)

### Requirement: Organization Introduction content is customizable via parameters
The Organization Introduction component SHALL support configurable title, body text, image URL, and CTA link URL/label so site administrators can update its text without editing PHP template code.

#### Scenario: Administrator overrides title or body text in page builder
- **WHEN** an administrator passes custom `title`, `text`, or `cta_url` attributes to the component
- **THEN** the rendered section displays the overridden values safely escaped
