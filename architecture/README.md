# Architecture Notes

## Modules

- `patient/*`, `doctor/*`, `admin/*` role pages
- `includes/config.php` shared config/bootstrap
- `includes/auth.php` authentication and session handling
- `api/*` integration endpoints

## Data Flow

1. User authenticates and role is resolved.
2. Role dashboard performs module-specific operations.
3. Data persisted in MySQL via shared config connection.
4. Upload paths store record artifacts with metadata tracking.
