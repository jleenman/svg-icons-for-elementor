# Contributing

This project is preparing for public release.

## Development

```bash
npm install
composer install
npm run build
npm run lint:php
npm run test
npm run zip
composer test
```

## Rules

- Do not commit `node_modules`, `vendor`, or release ZIP files.
- Do not add CDN runtime dependencies.
- Do not render arbitrary SVG from user input.
- Keep provider-specific SVG renderers behind `IconRendererInterface`.
- Run `npm run ci` before opening a pull request.
- Run `composer phpcs` and `composer phpcompat` for release changes.

## WordPress.org Readiness

Before public submission, maintainers should verify:

- `readme.txt`
- `.distignore`
- generated WordPress.org assets
- release ZIP contents
