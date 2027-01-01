# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.8.1] - 2027-01-01

### Fixed

- Transitions on `x-btn` components are now paused when switching the appearance using `$ddfsn`, previously this only happened when the system preference changed or after navigating with Livewire.
- Transitions on `x-table-head`, `x-table-cell` and `x-progress-bar` components are now paused during appearance changes.

## [1.8.0] - 2027-01-01

### Added

- Added `xxs` size to `x-avatar` component.

### Changed

- Adjusted the overlap for `x-avatar-stack` elements.
- #3: Added default y-padding to `x-main` and `x-footer` components.

### Removed

- Support for Laravel 11.x has been removed.

### Fixed

- The `currency` attribute on `x-currency` components is now respected, previously all values were formatted as `EUR`.
- The `indicator` slot on `x-accordion-title` components is now rendered instead of the default indicator icon.
- Additional attributes, like `class` and `id`, on `x-card-title` components are now passed to the heading.
- Formatting zero or negative sizes using the `FormatsSize` trait no longer casts a non-finite value to an integer.
- #5: Added a `stack-spacer` to the `x-stack` components, this resolves overlapping when the first or last element is hidden.

## [1.7.0] - 2026-11-11

### Added

- Added support for descriptions in `x-list-group-item` components.
- Added support for `layout.icon` within `x-list-group-item` components using the `icon` attribute.
- Added conditional support for content wrapping within `x-list-group-item` components using the `wrap` attribute.
- Updated `x-list-group-item` styling, now matching `x-card` paddings.

## [1.6.3] - 2026-09-03

### Added

- The `ThemeVariable::SIDEBAR` and `ThemeVariable::HEADER` variables have been added and now use the `ThemeVariable::BACKGROUND` as their default value.
- Added slots to breadcrumb components.

### Fixed

- Pause transitions during appearance changes, this resolves button flickering when switching between light and/or dark mode.

## [1.6.2] - 2026-09-01

### Fixed

- Added state management for the `@ddfsnAppearance` directive.

## [1.6.1] - 2026-08-24

### Fixed

- Corrected the `Etag` header set on the binary and file response for `.js` and `.css` assets.

## [1.6.0] - 2026-08-23

### Added

- The `ThemeVariable::BACKDROP`, `ThemeVariable::HEADER_HEIGHT` and `ThemeVariable::SIDEBAR_WIDTH` theme variables have been added.
- Added `fixed` display state to `x-header` component.

### Changed

- The `x-sidebar-backdrop` component now uses the `ThemeVariable::BACKDROP` variable for its background.
- Replaced the sidebar spacer (used when a sidebar is in the fixed display state) with padding on the containing element.
- Updated the default theme.
    - Base color palette has been changed from `neutral` to `zinc`.
    - Softer background color for dark theme.
    - Increased contrast across components.

## [1.5.0] - 2026-08-17

### Changed

- The `distortedfusion/blade-colors` implementation has been deprecated and replaced.
    - References to the `DistortedFusion\BladeColors` namespace should be replaced with `DistortedFusion\BladeComponents`.
    - Themes must implement `DistortedFusion\BladeComponents\Contracts\ThemeContract`.
        - The `bladeColorDefinitions` method has been renamed to `definitions`.
- The `ddfsnStyles` directive is now defined by `ddfsn/blade-components`.
    - The inline styles, previously rendered by this directive, have been replaced with dedicated file endpoints.
    - The `ddfsnStyles` endpoint, `/ddfsn/blade-components.css`, renders minified CSS when `APP_ENV` is set to `production`.
- Theme examples, previously shipped with `distortedfusion/blade-colors`, have been moved to `ddfsn/blade-component-themes`.

## [1.4.0] - 2026-08-14

### Added

- The `@ddfsnScripts` directive has been added which is required for the `x-sidebar` component.
    - Alternatively import `dist/blade-components.js` or `dist/blade-components.esm.js` in your `app.js`.
- Various interactive layout components have been added:
    - `x-footer`
    - `x-header`
    - `x-main`
    - `x-sidebar-toggle`
    - `x-sidebar`

### Changed

- Reduced the z-index of the `list-group-item` indicator when used as a link or button.

## [1.3.2] - 2026-07-22

### Added

- The `x-kbd` and `x-kbd-group` components have been added.

### Changed

- Adjusted the border color for the `x-alert`, `default` style.
- The `x-avatar` component is now square by default.
    - Use the `circle` boolean attribute to revert to the previous round style.

### Deprecated

- The following component namespaces have been deprecated and will be removed in a future release:
    - `accordion.item`, replaced with `accordion-item`
    - `accordion.content`, replaced with `accordion-content`
    - `accordion.toggle`, replaced with `accordion-toggle`
    - `accordion.title`, replaced with `accordion-title`
    - `avatar.stack`, replaced with `avatar-stack`
    - `btn.group`, replaced with `btn-group`
    - `breadcrumb.item`, replaced with `breadcrumb-item`
    - `breadcrumb.ellipsis`, replaced with `breadcrumb-ellipsis`
    - `breadcrumb.separator`, replaced with `breadcrumb-separator`
    - `card.body`, replaced with `card-body`
    - `card.footer`, replaced with `card-footer`
    - `card.header`, replaced with `card-header`
    - `card.title`, replaced with `card-title`
    - `layout.icon`, replaced with `layout-icon`
    - `list-group.item`, replaced with `list-group-item`
    - `list-group.item-btn`, replaced with `list-group-item`
    - `list-group.item-button`, replaced with `list-group-item`
    - `list-group.item-link`, replaced with `list-group-item`

## [1.3.1] - 2026-06-23

### Fixed

- Corrected selector.

## [1.3.0] - 2026-06-18

### Added

- The `x-table` component has been added, together with various `table` related components.

### Changed

- Simplified `x-list-group` pills spacing by using `gap-y-*`.

## [1.2.2] - 2026-06-15

### Fixed

- Ensured `x-stack` elements don't overflow the stack container.

## [1.2.1] - 2026-06-12

### Fixed

- Adjusted color mixing.

## [1.2.0] - 2026-06-12

### Added

- The `x-stack` component has been added which can be used for stacking `x-card` and `x-alert` components.
- Added `muted` style to the `x-card` component.

### Changed

- The `x-alert` component can now be used as a direct decendant of a `x-card` component, this resets the alert border radius and overlaps the `x-card` border.
- Moved the `data-style` attribute from `x-list-group.item` elements to the `x-list-group` component.
- The `x-alert` component now uses a background and border color-mix with `--background` instead of `transparent`.

## [1.1.1] - 2026-04-22

### Fixed

- Corrected transition property on buttons fixing color(s) transition.

## [1.1.0] - 2026-04-22

### Added

- Added current `x-list-group.item` style attribute using `data-style`.

### Changed

- Adjusted `x-list-group` pill style spacing.
- Adjusted `x-btn` outline styling.
- Allow svg size override in `x-btn`.
- Less specific base font-size on `x-heading`.
- Slimmer `x-card`, `x-card.body` and `x-card.footer` padding.

### Fixed

- Updated transition property on buttons fixing outline blinking.
- Matched the list-group hover style with the ghost button style.

## [1.0.0] - 2025-12-30

### Added

- The `x-spinner` component now has additional styles, including: `primary`, `success`, `info`, `warning` and `danger`.
- The `x-separator` component now has additional styles, including: `solid`, and `dashed`.
- The `x-separator` component now has support for arbitrary contents.
- The `x-btn.group` component has been added.

### Changed

- The `x-list-group` component now uses the same `default` styling as cards.
- Added the `unit` attribute to the `x-number` component.
- The default size for the `x-heading` component has been changed from `null` to `default`.
- The default size for the `x-layout.icon` component has been changed from `null` to `default`.
- The default size for the `x-progress-bar` component has been changed from `null` to `default`.
- The default size for the `x-spinner` component has been changed from `null` to `default`.

### Removed

- The `x-layout.empty-state` component has been removed and replaced by the `x-empty` component.
- The `x-entity.field` component has been removed. No replacement was provided.

### Deprecated

- The `x-btn` component `prefix` and `suffix` slots have been deprecated and will be removed in a future release.
- The `x-badge` component `icon` slot has been deprecated and will be removed in a future release.
