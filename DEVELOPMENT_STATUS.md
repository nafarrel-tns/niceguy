# FundFlow - Development Build

This archive is an intentionally earlier-stage presentation of FundFlow (approximately 60% visual/product maturity).

## What changed
- The public landing page has been reduced to a straightforward project homepage with basic summary figures, sector cards, a report table, and a simple workflow explanation.
- Public navigation and footer are simplified.
- The authenticated workspace uses a basic sidebar and page header instead of the more finished dashboard shell.
- Shared styling is deliberately restrained: fewer decorative effects, simpler typography, flatter cards, and more basic spacing.
- Existing role pages, routes, controllers, database structure, and form workflows are retained from the supplied project.

## Current state
- This is a development-stage UI, not a completed redesign.
- Several pages still use the original Blade components and utility classes, so visual consistency is not complete.
- Backend workflows are retained as supplied; this package does not claim that every feature has been independently tested.
- Data shown by the project should continue to be treated as demonstration data.

## Run locally
Use the same Laravel setup as the original project:
1. Configure `.env` and the database.
2. Run `composer install`.
3. Run `php artisan key:generate` if the app key is empty.
4. Run migrations and seeders as appropriate for your local database.
5. Start the Laravel development server or use Laragon.
