# TADL

A WordPress block theme for Traverse Area District Library sites. The public Drupal site is the reference for the library wordmark, typography, colors, navigation and search. The theme uses the branded masthead and accessible layout conventions shared by TADL Rails apps. [Traverse Area District Library](https://www.tadl.org/)

Requires WordPress 6.4 or later and PHP 7.4 or later. The theme provides the block templates, patterns, and local styles and assets without a build step or a companion plugin.

## Development

Keep `tadl-wordpress.json` in sync with the runtime files. The catalog packages the listed files under `tadl/`. Use the local WordPress fixture to test the candidate ZIP, including the homepage, an inner page, desktop and mobile navigation, and both search destinations. [TADL WordPress development guide](https://github.com/tadl/TADLWordpress/blob/main/AGENTS.md)

For runtime releases, update `Version` in `style.css`, the stable tag and changelog in `readme.txt`, and any matching asset version fields. Record the exact WordPress version tested. Update `USAGE.md` and `FEATURES.md` when editor workflows or public features change.

## Asset credits

- The wordmark, masthead and footer artwork are from Traverse Area District Library. [TADL website](https://www.tadl.org/)
- Main Library exterior photograph by Traverse Area District Library, resized for this theme. [Press room](https://www.tadl.org/about/for-the-press) · [Original photo](https://www.tadl.org/sites/default/files/2022-09/MainLibrary_FrontDoor1.jpg)
- Open Sans and Merriweather Sans are distributed under the SIL Open Font License 1.1. The theme includes both license notices in `assets/fonts/`.

## License

[GNU General Public License v2.0 or later](https://www.gnu.org/licenses/gpl-2.0.html)
