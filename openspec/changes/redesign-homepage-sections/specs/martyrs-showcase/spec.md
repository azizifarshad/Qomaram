# Spec Delta

## Purpose

Defines the reusable showcase section displaying a poster, a category-backed posts slider, and a descriptive text area for `قطعه شهدا` and `شهدای گمنام` on the homepage.

## ADDED Requirements

### Requirement: Showcase section includes heading, poster, posts slider, and text block
Each martyrs showcase section (`قطعه شهدا` and `شهدای گمنام`) SHALL render:
1. A section header matching the site's pill-badge and dashed-divider heading style (`قطعه شهدا` or `شهدای گمنام`) along with slider prev/next controls
2. A dedicated poster image area (`پوستر`)
3. An interactive RTL posts slider (`اسلایدر مطالب`) showing posts from its assigned category
4. A dedicated descriptive text area (`بخش متن`) presenting summary/narrative text for that section

#### Scenario: Visitor interacts with slider controls in Martyrs Section and Unknown Martyrs
- **WHEN** a visitor views `قطعه شهدا` or `شهدای گمنام` and clicks next/previous slider controls (or swipes on touch devices)
- **THEN** the posts slider for that specific section advances independently without affecting the other slider or `آخرین مطالب` carousel

### Requirement: Slider queries posts dynamically from a configured WordPress category
Each showcase section SHALL query published WordPress posts filtered by its configured category slug (`قطعه شهدا` or `شهدای گمنام`) and display each post's featured image (with fallback placeholder if absent), title, excerpt, date, and link to the post permalink.

#### Scenario: Category contains published posts
- **WHEN** published posts exist in the configured category (`قطعه شهدا` or `شهدای گمنام`)
- **THEN** the slider renders those posts ordered newest-first with working links to each post page

#### Scenario: Category has zero published posts
- **WHEN** the configured category has no published posts yet
- **THEN** the section still renders the heading, poster, descriptive text block, and a clean placeholder message inside the slider area without layout collapse or PHP warnings

### Requirement: Showcase instances work cleanly across responsive breakpoints
Both `قطعه شهدا` and `شهدای گمنام` sections SHALL adapt cleanly across desktop, tablet, and mobile viewports without overlapping text, clipped posters, or broken RTL alignment.

#### Scenario: Mobile viewport renders stacked poster, text, and slider
- **WHEN** a visitor opens `https://qomaram.ir/` at `390px` viewport width
- **THEN** the poster, text block, and slider stack cleanly in readable RTL order with no horizontal page scroll
