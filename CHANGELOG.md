# Changelog

All notable changes to the NexusCore Technologies corporate website will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/), and this project adheres to [Semantic Versioning](https://semver.org/).

## [Unreleased]

### Added
- Complete public-facing website with 14+ pages
- Full admin CMS with 17 resource controllers
- Dark mode with system preference detection
- SEO service with meta tags, OpenGraph, Twitter cards, and Schema.org
- XML sitemap generation at `/sitemap.xml`
- RSS feed at `/rss`
- Newsletter subscription system
- Contact form with message management
- Careers section with job application support
- FAQ accordion section
- Case studies showcase
- Blog with categories, tags, and authors
- Pricing plans display
- Team members section
- Customer testimonials
- Search functionality
- 404 and 500 error pages
- Docker Compose configuration with Nginx, PHP-FPM, and Node services
- Multi-stage Dockerfile with OPcache and JIT
- Responsive design across all pages
- Scroll-triggered animations with Alpine.js
- 13 reusable Blade components
- 18 Eloquent models with relationships
- 22 database migrations
- 17 database seeders with realistic demo data
- 16 model factories
- 26 test files (Unit and Feature tests)
- API controllers for headless data access
- Role-based access control for admin panel
- Session-based authentication with encrypted cookies
- CSRF protection on all forms
- Rate limiting on authentication endpoints

### Changed
- Migrated to Laravel 12
- Upgraded to Tailwind CSS 3.4
- Upgraded to Vite 6
- Upgraded to Alpine.js 3.x
- Upgraded to PHP 8.2 minimum

### Security
- Added `EnsureUserIsAdmin` middleware for admin route protection
- Added `ShareSeoData` middleware for global SEO data injection
- Session encryption enabled by default
- Bcrypt rounds set to 12

## [0.1.0] - 2025-01-01

### Added
- Initial project scaffolding
- Laravel 12 project skeleton
- Docker Compose configuration
- Vite + Tailwind CSS build pipeline
- Design system (Deep Navy, Electric Cyan, Vivid Orange)
- Inter + Space Grotesk typography

---

For a complete history of changes, see the [Git commit log](https://github.com/nexuscore/company-web/commits/main).
