# Translation files and language icons

Laravel interface translations use keyed PHP files under `lang/en`, `lang/km`, and `lang/zh_CN`. English is the default and fallback. Add or update the same key in each locale directory when introducing interface copy.

Place the corresponding language-switcher flag SVG files at these paths:

- `storage/app/public/languages/en.svg` — English
- `storage/app/public/languages/kh.svg` — Khmer
- `storage/app/public/languages/zh.svg` — Simplified Chinese

They are served from `/storage/languages/{filename}` through Laravel's public storage link. Simple SVG placeholders are included and can be replaced with your preferred icons while retaining the exact filenames.
