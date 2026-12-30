#####   Version 2.8.3 (2026-12-30)

- Fixed script execution through JavaScript snippet attributes in comment author names.
- Updated dependencies

#####   Version 2.8.2 (2026-12-28)

- Updated dependencies

#####   Version 2.8.1 (2026-11-25)

- Updated dependencies

####   Version 2.8.0 (2026-11-25)

- Added AI abilities to trash and restore snippets, restore revisions, read the available locations and condition options, and read the last error of a snippet.
- Added support for CSS and JS snippets in the AI ability that creates and updates snippets.
- Added structured display conditions, tags, priority and list filters to the AI abilities.
- Added a Status switch to the Publish box of the snippet editor.
- Fixed a deactivated snippet being activated again on every Update when Auto-activate New Snippets is on.
- Fixed generated CSS/JS files and cached data not being cleaned up when a snippet is trashed or deleted outside the admin screens.
- Added the list of countries to the condition options that the AI abilities read (needs the premium plugin).
- Fixed the generated CSS/JS folder, three notice options and the Snippets Library cache being left behind after a complete uninstall.
- Fixed a Registration Date condition with Between and absolute dates not using the selected dates.
- Fixed an error in a universal shortcode snippet breaking the whole page.
- Fixed fatal errors being recorded for the wrong snippet, or not at all, when a snippet runs inside another one or as a shortcode.
- Fixed a snippet whose code is exactly 0 being treated as empty.
- Fixed a blank conditions value removing the display conditions of a snippet through the AI abilities.
- Fixed status switches, the priority field and Snippets Library buttons getting stuck after a failed request.
- Fixed settings switches such as Delete All Data on Uninstall showing as on while the option was off on a new install.
- Fixed the AI abilities that create, trash and restore snippets failing on sites with plain permalinks or index.php in their REST URLs.
- Improved the layout of the display conditions, the Snippets Library, the snippet type badges, the settings page and the Woody block.
- Fixed the Viewing depth condition never matching with the Between operator.
- Fixed Black Friday warning when default promotion data was missing.
- Fixed a request from a logged-out visitor being able to stop a snippet from running for that request.
- Fixed the Watch button of the Snippets Library showing a tutorial title as HTML.
- Limited the notices, emails and stored records that a repeating snippet error can create, and removed error notices once the snippet code changes.
- Limited the labels that the AI abilities return to short plain text.
- Fixed the AI abilities dropping backslashes from descriptions and tags, and saving number conditions that never matched.
- Changed the AI ability that saves snippets to refuse more than one condition group, because only the last group was applied.
- Updated dependencies

#####   Version 2.7.12 (2026-11-13)

- Enhanced security

#####   Version 2.7.11 (2026-11-09)

- Fixed site crash when URL contains array-style parameters
- Enhanced security
- Updated dependencies

#####   Version 2.7.10 (2026-10-23)

- Fixed Universal snippets with strict_types declarations crashing pages
- Set PHP 7.4 as the minimum version required
- Updated dependencies

#####   Version 2.7.9 (2026-10-05)

- Fixed a fatal error when activating legacy Premium versions.
- Fixed repeated PHP and Universal shortcodes breaking pages after function declarations.
- Fixed snippet previews and inactive saves running code before activation.
- Updated dependencies

#####   Version 2.7.8 (2026-09-29)

- Updated dependencies
- Added AI agent support: let AI assistants read and change your Woody code snippets and settings.

#####   Version 2.7.7 (2026-09-14)

- Improved the plugins reliability with expanded automated testing
- Fixed fatal PHP error details missing from the Safe Mode screen for administrators.
- Fixed PHP shortcodes crashing pages when a stored snippet has invalid PHP.
- Improved the Woody Snippets block setup when no snippets are available.
- Fixed PHP shortcodes that stopped page indexing after a snippet error.
- Fixed Safe Mode to stop all shortcode snippets for administrators.
- Fixed PHP shortcodes that could crash pages after a snippet runtime error.
- Fixed snippet saves that crashed when a function name was already in use.
- Fixed frontend pages stopping when a PHP shortcode snippet has a runtime error.

#####   Version 2.7.6 (2026-07-22)

- Fixed a PHP warning that could appear in server logs when the plugin checked incoming REST API requests.
- Fixed an issue where a snippet error message could be shown to site visitors instead of only to administrators.
- Updated dependencies

#####   Version 2.7.5 (2026-05-15)

- Improved compatibility with PHP 8.1
- Added display of actual PHP error message on the snippet error splash page

#####   Version 2.7.4 (2026-04-27)

- Fixed error caused by dependencies

#####   Version 2.7.3 (2026-04-23)

- Added an option to disable the Active Snippets notice from the menu
- Fixed issue with tags area is not visible unless you enable/disable it from Screen Options
- Fixed issue with text snippets paragraph formatting when rendered via shortcode
- Fixed issue where Tags and Custom shortcode names are not imported when importing snippets
- Enhanced security
- Updated dependencies

#####   Version 2.7.2 (2026-01-27)

- This release focuses on improving the security and robustness of snippet type handling in the codebase.

#####   Version 2.7.1 (2026-01-21)

- Added a compatibility check for the Woody Pro version during activation to prevent fatal errors.

####   Version 2.7.0 (2026-01-19)

### New Features

- Export and clone functionality now available in free version
- Active snippets menu item for better snippet management
- New feature to receive emails during fatal error caused by snippets
- New Improved Plugin UI.
- Non-premium snippets can now be accessed via API
- Use IPHub as Geolocation Tool. [PRO]

### Enhancements

- Improved PHP code validation before saving
- Better Location terminology for improved clarity
- Added save hotkey support
- Enhanced snippet labels in library for easier identification
- Improved Add Snippet button UI for better user experience
- Updated license management system (SDK-based approach)

### Bug Fixes

- Fixed translation and deprecation errors
- Fixed safe mode functionality
- Fixed location number field not appearing with certain conditions
- Fixed inactive snippets not being exported
- Fixed RTL (right-to-left) issues in toggle controls
- Fixed sync modal not appearing for advert type snippets
- Fixed license message display issues
- Fixed critical error with export logs tool permission checking
- Fixed trashing posts from removing associated metadata

#####   Version 2.6.1 (2025-10-21)

- fix error with missing asset files

####   Version 2.6.0 (2025-10-20)

Woody Snippets plugin has been acquired by Themeisle 🎉
We’re happy to announce that Themeisle is now the new owner of Woody Snippets. This acquisition will help ensure the plugin’s continued development, better support, and exciting new updates in the future.

Your existing setup will continue to work as usual — no action is required on your part.
