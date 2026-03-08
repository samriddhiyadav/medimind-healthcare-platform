# Deployment Guide (MediMind)

MediMind is a PHP + MySQL telemedicine platform.

## Recommended Quick Deploy: Railway

1. Push repository to GitHub.
2. Create Railway PHP app service.
3. Add MySQL service.
4. Configure environment variables from `.env.example`.
5. Import `docs/schema.sql`.
6. Deploy and validate role dashboards + appointment flow.

## Alternative: Render

- Deploy PHP web service.
- Attach managed MySQL.
- Configure the same env values.

## Post-Deploy Checklist

- DB and schema integrity
- auth/session behavior over HTTPS
- appointment CRUD and role isolation
- upload restrictions and secure storage path
