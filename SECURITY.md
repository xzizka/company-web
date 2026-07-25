# Security Policy

The NexusCore Technologies team takes security seriously. This document describes our security practices and how to report vulnerabilities.

## Supported Versions

| Version | Supported |
|---------|-----------|
| 0.1.x | Yes |
| < 0.1.0 | No |

## Reporting a Vulnerability

**Do not report security vulnerabilities through public GitHub issues.**

Instead, please report them by emailing [security@nexuscore.io](mailto:security@nexuscore.io).

Include the following information:

- Type of vulnerability (e.g., XSS, SQL injection, CSRF, authentication bypass)
- Full paths of source file(s) related to the vulnerability
- The location of the affected source code (tag/branch/commit or direct URL)
- Any special configuration required to reproduce the issue
- Step-by-step instructions to reproduce the vulnerability
- Proof-of-concept code (if possible)
- Impact assessment

### What to Expect

- **Acknowledgment** within 48 hours of your report
- **Initial assessment** within 5 business days
- **Resolution timeline** communicated within 10 business days
- **Credit** in the release notes once the vulnerability is fixed

### Severity Levels

| Severity | Response Time | Description |
|----------|---------------|-------------|
| Critical | 24 hours | Remote code execution, authentication bypass, data exposure |
| High | 72 hours | Privilege escalation, SQL injection, CSRF on sensitive actions |
| Medium | 1 week | XSS, information disclosure, denial of service |
| Low | 2 weeks | Minor issues with limited impact |

## Security Practices

### Authentication & Authorization

- Session-based authentication with encrypted cookies
- Password hashing using bcrypt with 12 rounds
- Role-based access control (Admin role for CMS)
- `EnsureUserIsAdmin` middleware protects all admin routes
- Session timeout after 120 minutes of inactivity
- Session encryption enabled by default

### Input Validation

- Form request validation on all form submissions
- Server-side validation for all user inputs
- Eloquent ORM prevents SQL injection by using parameterized queries
- Blade template engine auto-escapes output to prevent XSS

### CSRF Protection

All forms include CSRF tokens via Laravel's `@csrf` directive. The `VerifyCsrfToken` middleware is active on all web routes.

### Security Headers

The following security headers should be configured at the web server level:

```
X-Frame-Options: SAMEORIGIN
X-Content-Type-Options: nosniff
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:;
Strict-Transport-Security: max-age=31536000; includeSubDomains; preload
Permissions-Policy: camera=(), microphone=(), geolocation=()
```

### Rate Limiting

Rate limiting is applied to:
- Login attempts (throttled via Laravel's `ThrottlesLogins` trait)
- Contact form submissions
- Newsletter subscription

### Session Security

```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=null
```

- Database-backed sessions prevent client-side tampering
- Encrypted session data
- HTTP-only cookies (no JavaScript access)
- Secure cookies in production (HTTPS only)

### Environment Security

- `.env` file is excluded from version control via `.gitignore`
- `APP_DEBUG` must be `false` in production
- Application key (`APP_KEY`) is a 32-byte random string
- Sensitive configuration stored in environment variables, not code

### Dependency Management

- Dependencies are regularly updated
- `composer audit` checks for known vulnerabilities in PHP packages
- `npm audit` checks for known vulnerabilities in Node packages

## Best Practices for Deployment

1. Set `APP_DEBUG=false` in production
2. Use HTTPS everywhere (redirect HTTP to HTTPS)
3. Configure a Web Application Firewall (WAF)
4. Enable database backups on a schedule
5. Monitor logs for suspicious activity
6. Use strong, unique passwords for all accounts
7. Rotate application keys periodically
8. Keep PHP, Laravel, and all dependencies up to date
9. Restrict admin access to trusted IP addresses (optional)
10. Implement database encryption at rest (optional)

## Security Updates

Security updates will be released as patch versions (e.g., 0.1.1, 0.1.2) and announced through:

- GitHub Security Advisories
- Email notifications to maintainers
- Release notes in [CHANGELOG.md](CHANGELOG.md)

## Contact

For security-related inquiries, email [security@nexuscore.io](mailto:security@nexuscore.io).

For general support, email [support@nexuscore.io](mailto:support@nexuscore.io).
