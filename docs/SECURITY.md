# Security Checklist

## Healthcare-Sensitive Risks

- Medical record files must be treated as sensitive data.
- Role misconfiguration can expose patient information.
- Verbose errors should never leak operational details.

## Required Hardening

1. Enforce strict RBAC for all role routes.
2. Add CSRF checks for all write operations.
3. Add MIME/size restrictions and scanning for uploads.
4. Keep sensitive logs private; avoid PHI in logs.
5. Enforce HTTPS and secure session cookies in production.
