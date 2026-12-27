# Spec Delta

## Purpose

Defines the Virtual Pilgrimage (`زیارت مجازی`) coming-soon presentation on the dedicated `/زیارت-مجازی/` page (`ID = 8441`).

## ADDED Requirements

### Requirement: Virtual Pilgrimage page renders recognizable photo behind soft blur with Coming Soon label
The `/زیارت-مجازی/` page (`ID = 8441`) SHALL display a full-width or centered showcase card featuring a representative photograph of Behesht-e Masoumeh Cemetery with a gentle backdrop-blur overlay such that the underlying photo remains clearly recognizable while foreground **`به‌زودی`** ("Coming Soon") title and brief descriptive text remain high-contrast and legible.

#### Scenario: Visitor navigates to Virtual Pilgrimage from header menu
- **WHEN** a visitor clicks `زیارت مجازی` in the navigation menu and opens `https://qomaram.ir/زیارت-مجازی/`
- **THEN** the page displays the recognizable photo beneath a soft glass/blur layer with a clear `به‌زودی` badge and message, and no empty `<video>` elements or broken media controls are rendered

### Requirement: Virtual Pilgrimage showcase is responsive and accessible
The coming-soon card SHALL maintain proper RTL text alignment, readable contrast, and proportional framing on desktop and mobile screens.

#### Scenario: Mobile visitor opens Virtual Pilgrimage page
- **WHEN** a visitor views `https://qomaram.ir/زیارت-مجازی/` at `390px` width
- **THEN** the card and `به‌زودی` overlay fit within the viewport without clipped text or horizontal scrolling
