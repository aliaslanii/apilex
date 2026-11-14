# Changelog

All notable changes to `apilex` will be documented in this file.

## v1.4.0

### Changed
- Docs login now requires `API_DOCS_USERNAME` / `API_DOCS_PASSWORD` outside the `local` environment (`admin`/`secret` fallback is local-only).
- Login attempts are throttled (`api-docs.auth.max_attempts`, default 5 per minute).
- Password may be a bcrypt/argon hash. Credentials and tokens are compared in constant time.
- Access tokens are accepted only via `X-Api-Docs-Token` header or Bearer auth (`?token=` removed).
- Added `api-docs.ui_route` config (post-login redirect).

### Fixed
- Regenerated `dictionaries/classMap.php` (serialized lengths were broken by the rename).
- Default docs routes are now loaded by the service provider.
- Removed non-existent `database/factories` autoload path; refreshed `composer.lock`.
- Session is regenerated on login.

### Chore
- Stopped tracking PHPStan cache (`build/`), formatted code with Pint.
