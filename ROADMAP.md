# Roadmap

Product development roadmap for the NexusCore Technologies corporate website.

**Stav k:** 26. července 2026

## Phase 1 - Foundation (Complete) ✅

Core infrastructure and public-facing website.

- [x] Laravel 12 project setup with Vite + Tailwind CSS
- [x] Docker Compose configuration (Nginx, PHP-FPM, Node)
- [x] Design system implementation (Deep Navy, Electric Cyan, Vivid Orange)
- [x] Responsive layout with dark mode support
- [x] Database schema design with 28 migrations
- [x] 18+ Eloquent models with relationships
- [x] Public pages: Home, About, Services, Products, Pricing
- [x] Public pages: Blog, Careers, Case Studies, FAQ, Contact
- [x] Public pages: Privacy Policy, Terms, 404, 500
- [x] 15+ reusable Blade components
- [x] SEO service with meta tags, OpenGraph, Schema.org
- [x] XML sitemap and RSS feed generation
- [x] Newsletter subscription system
- [x] Contact form with message management
- [x] Database seeders with realistic demo data
- [x] Full-text search (SearchController, 6 content types)
- [x] Homepage SVG screenshot (v1.0.0)

## Phase 2 - Admin CMS (Complete) ✅

Content management system for site administrators.

- [x] Admin authentication with role-based access
- [x] Admin dashboard with overview statistics (stats cards, recent posts, quick actions)
- [x] CRUD management for all content types:
  - [x] Pages (dynamic CMS pages)
  - [x] Blog articles, categories, authors, tags
  - [x] Services and products
  - [x] Pricing plans
  - [x] Case studies
  - [x] Testimonials and customers
  - [x] Team members
  - [x] Careers (with soft deletes and restore)
  - [x] FAQs
  - [x] Site settings (key-value store)
  - [x] Contact messages
  - [x] Newsletter subscribers
- [x] 17 admin resource controllers
- [x] 44+ admin views (index, create, edit)
- [x] Form validation for all inputs
- [x] 17 model factories for testing

## Phase 3 - Testing & Quality (Complete) ✅

Comprehensive test coverage and code quality.

- [x] Unit tests for models (User, Service, SiteSetting, BlogArticle, Career, PricingPlan)
- [x] Unit tests for SeoService
- [x] Feature tests for all public pages
- [x] Feature tests for admin dashboard and CRUD operations
- [x] Feature tests for API endpoints
- [x] Feature tests for Sitemap and RSS feeds
- [x] Feature tests for Newsletter and Contact forms
- [x] Error page tests (404, 500)
- [x] Laravel Pint code style configuration
- [x] All route references verified (26 public pages + 8 API endpoints returning HTTP 200)

## Phase 4 - Enhanced Features (Partial) 🔶

Advanced functionality and integrations.

### Hotovo
- [x] Full-text search across all content types (SearchController + search view)
- [x] Rich text editor for admin content creation (Trix editor component)
- [x] Email notifications (contact form, job applications, newsletter - 3 Mailables)
- [x] Content scheduling (scheduled_at column + `blog:publish-scheduled` Artisan command)
- [x] Draft / published / scheduled workflow for blog articles (status dropdown)
- [x] Two-factor authentication for admin users (TOTP + QR codes + recovery codes)
- [x] Job application file attachments (CareerApplyController)

### Nezačato
- [ ] Image upload with intervention/image processing
- [ ] Queue-based email sending with retry logic
- [ ] Multi-language support (i18n) - English, Irish
- [ ] Analytics dashboard in admin panel
- [ ] Page view tracking with reporting
- [ ] Social media OAuth login for admin

## Phase 5 - Performance & Scale (Planned) ⬜

Optimization for high traffic and global reach.

- [ ] Redis caching layer
- [ ] CDN integration for static assets
- [ ] Image optimization pipeline (WebP, AVIF)
- [ ] Edge caching with Cloudflare
- [ ] Database query optimization and indexing
- [ ] Horizon queue monitoring (if using Redis)
- [ ] Laravel Telescope for debugging
- [ ] Health check endpoints
- [ ] Structured logging with Logstack
- [ ] Error tracking integration (Sentry / Bugsnag)
- [ ] Performance monitoring (New Relic / Datadog)

## Phase 6 - Advanced Integrations (Future) ⬜

Third-party services and automation.

- [x] RESTful API with 14 endpoints under /v1 (blog, services, products, pricing, team, testimonials, faqs, case-studies, contact)
- [ ] Stripe integration for pricing plan subscriptions
- [ ] HubSpot / Mailchimp CRM integration
- [ ] Zendesk / Freshdesk support widget
- [ ] Intercom live chat
- [ ] Calendly integration for demo bookings
- [ ] GitHub Sponsors / Open Collective widget
- [ ] Status page integration (Statuspage.io)
- [ ] Webhook system for external integrations
- [ ] GraphQL API endpoint
- [ ] Sitemap ping on content update

## Phase 7 - Content & Marketing (Future) ⬜

Marketing-focused features and content tools.

- [ ] A/B testing framework
- [ ] Landing page builder
- [ ] Email campaign management
- [ ] Social media content scheduling
- [ ] SEO audit tools
- [ ] Meta pixel / Google Analytics integration
- [ ] Conversion tracking
- [ ] Cookie consent management (GDPR)
- [ ] Customer feedback surveys
- [ ] NPS score tracking
- [ ] Case study PDF export

## Version Milestones

| Version | Stav | Focus |
|---------|------|-------|
| 0.1.0 | ✅ Dokončeno | Foundation & CMS |
| 0.2.0 | 🔶 Rozpracováno | Enhanced Features (7/13 položek hotovo) |
| 0.3.0 | ⬜ Nezačato | Performance & Scale |
| 1.0.0 | ⬜ Nezačato | Production Launch |

## Celkový pokrok

| Fáze | Stav | Položky |
|------|------|---------|
| Phase 1 - Foundation | ✅ 100% | 16/16 |
| Phase 2 - Admin CMS | ✅ 100% | 16/16 |
| Phase 3 - Testing & Quality | ✅ 100% | 10/10 |
| Phase 4 - Enhanced Features | 🔶 54% | 7/13 |
| Phase 5 - Performance & Scale | ⬜ 0% | 0/11 |
| Phase 6 - Advanced Integrations | ⬜ 8% | 1/11 |
| Phase 7 - Content & Marketing | ⬜ 0% | 0/11 |
| **Celkem** | **64%** | **51/89** |

## Statistiky projektu

- **331 souborů** (bez vendor/node_modules/cache)
- **13 commitů** na main
- **26 veřejných stránek** (HTTP 200)
- **8 API endpointů** (HTTP 200)
- **18+ Eloquent modelů**
- **28 databázových migrací**
- **17 admin controllerů**
- **Deploy:** Běží na portu 8080

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines on contributing to this project.
