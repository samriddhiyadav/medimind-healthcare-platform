# MediMind - Telemedicine Collaboration Platform

[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](./LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4.svg)](#tech-stack)
[![Status](https://img.shields.io/badge/status-active-success.svg)](#)

MediMind is a multi-role healthcare platform enabling patients, doctors, and admins to manage appointments, communication, profiles, records, and operational dashboards in one application.

## Problem Statement

Healthcare operations often rely on disconnected tools for scheduling, patient records, and communication. This fragmentation increases delays and reduces care continuity.

## Solution Overview

MediMind unifies:
- patient/doctor/admin role portals
- appointments and interaction workflows
- record upload and profile management
- chat and API hooks for future integrations

## Architecture

```mermaid
graph LR
    U[Patients/Doctors/Admins] --> UI[PHP Role Dashboards]
    UI --> APP[Core PHP Modules]
    APP --> DB[(MySQL)]
    APP --> FS[Medical Record Storage]
    APP --> API[/api/* endpoints/]
```

## Tech Stack

- **Frontend**: PHP-rendered role dashboards
- **Backend**: Core PHP modules + API endpoints
- **Database**: MySQL via PDO
- **Runtime**: XAMPP / Apache + PHP + MySQL

## Features

- Multi-role healthcare portal (patient/doctor/admin)
- Appointment management workflows
- Medical record upload and retrieval
- Role-based dashboards and profile management
- Basic chat and communication modules

## Project Structure

```text
medimind/
  index.php
  includes/
    config.php
    auth.php
    functions.php
  patient/
  doctor/
  admin/
  api/
    appointments.php
    chat.php
  docs/
    schema.sql
    DEPLOYMENT.md
    API.md
    SECURITY.md
  tests/
    README.md
```

## Screenshots

Add screenshots in `docs/screenshots/`:
- `home.png`
- `patient-dashboard.png`
- `doctor-dashboard.png`
- `admin-dashboard.png`

## Demo

- **Live URL**: `https://<your-demo-url>`
- **Demo GIF**: `docs/screenshots/demo.gif`

## Installation

1. Clone repository.
2. Copy `.env.example` to `.env` and configure values.
3. Import `docs/schema.sql`.
4. Start Apache/MySQL in XAMPP.
5. Open `http://localhost/medimind`.

## Usage

1. Authenticate by role.
2. Access role-specific dashboard.
3. Manage appointments, profiles, and records.
4. Use API endpoints for integration scenarios.

## API Notes

Current API endpoints:
- `api/appointments.php`
- `api/chat.php`

Detailed notes: [docs/API.md](./docs/API.md)

## Deployment Plan

Fastest path:
- PHP app on **Railway** or **Render**
- Managed MySQL

Steps: [docs/DEPLOYMENT.md](./docs/DEPLOYMENT.md)

## Security Notes

See [docs/SECURITY.md](./docs/SECURITY.md) for hardening checklist and PHI-sensitive handling guidance.

## Future Improvements

- Add stronger RBAC middleware across all routes.
- Add audit logging for clinical actions.
- Add automated tests for appointment and auth flows.
- Add upload scanning and stricter document policy enforcement.

## Contributing

See [CONTRIBUTING.md](./CONTRIBUTING.md).

## License

MIT License - see [LICENSE](./LICENSE).
