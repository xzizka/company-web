# Roadmap

Product development roadmap for the NexusCore Technologies corporate website.

**Stav k:** 26. července 2026

## Phase 1 - Foundation (Complete) ✅

Core infrastructure and public-facing website.

- [x] Laravel 12 project setup with Vite + Tailwind CSS
- [x] Docker Compose configuration (Nginx, PHP-FPM, Node)
- [x] Design system implementation (Deep Navy, Electric Cyan, Vivid Orange)
- [x] Responsive layout with dark mode support
- [x] Database schema design with 29 migrations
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
- [x] Admin dashboard with overview statistics (stats cards, recent posts, quick actions, analytics)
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
- [x] 18 admin resource controllers (including AnalyticsController)
- [x] 46+ admin views (index, create, edit, analytics)
- [x] Form validation for all inputs
- [x] 17 model factories for testing
- [x] Analytics dashboard with daily views, top pages, device stats, referrers
- [x] CSV export for analytics data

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

## Phase 4 - Enhanced Features (Complete) ✅

Advanced functionality and integrations.

- [x] Full-text search across all content types (SearchController + search view)
- [x] Rich text editor for admin content creation (Trix editor component)
- [x] Email notifications via queued jobs with retry logic (3 Mailables + SendEmailNotification job)
- [x] Content scheduling (scheduled_at column + `blog:publish-scheduled` Artisan command)
- [x] Draft / published / scheduled workflow for blog articles (status dropdown)
- [x] Two-factor authentication for admin users (TOTP + QR codes + recovery codes)
- [x] Job application file attachments (CareerApplyController)
- [x] Image upload with intervention/image processing (resize, optimize, 5MB max)
  - Blog featured images, team avatars, case study images/logos
  - HandlesImageUploads trait for reusable upload logic
  - Storage symlink configured
- [x] Queue-based email sending with retry logic (SendEmailNotification job, 3 tries, 60s backoff)
  - Contact form, job applications, newsletter welcome emails
- [x] Page view tracking (TrackPageViews middleware, PageView model, 29th migration)
  - Unique visitor detection via session cache
  - Device type detection (mobile/tablet/desktop)
  - Bot filtering
- [x] Analytics dashboard in admin panel (AnalyticsController + analytics/index.blade.php)
  - Daily views chart, top pages, device stats, referrers
  - Period filtering (7/30/90 days)
  - CSV export
- [x] Social media OAuth login for admin (Socialite - GitHub + Google)
  - SocialAuthController with redirect/callback flow
  - Auto-create admin users from OAuth
  - Config in config/services.php
- [x] Multi-language support (i18n) - English, Irish
  - DetectLocale middleware (browser detection + cookie persistence)
  - Language files: lang/en/web.php, lang/ga/web.php
  - Locale switcher route (POST /locale/{locale})
  - Cookie-based locale persistence

## Phase 5 - Performance & Scale (Partial) 🔶

Optimization for high traffic and global reach.

### Hotovo
- [x] Database query optimization and indexing
  - Composite index (is_active, sort_order) on 10 tables
  - Composite index (is_published, published_at) on blog_articles, case_studies, pages
  - Indexes on is_read, is_admin, device_type, is_unique, is_featured
  - Composite index (category_id, is_published) on blog_articles
- [x] Eager loading optimization in controllers
  - Fixed N+1 in BlogController (index + show + relatedPosts)
  - Fixed N+1 in HomeController (blogPosts)
  - Fixed N+1 in RssController (articles)
  - Fixed N+1 in DashboardController (recentPosts)
  - Fixed BUG: DashboardController used non-existent 'status' column
- [x] Laravel Telescope for debugging
  - Installed + configured (dev dependency)
  - Telescope migrations published and run
- [x] Health check endpoints
  - /health endpoint with JSON response
  - Checks: database (latency), cache, queue, PHP, Laravel, disk
  - Returns 200 (healthy) or 503 (unhealthy)
- [x] Error tracking integration (Sentry)
  - sentry/sentry-laravel installed
  - config/sentry.php with DSN, traces, profiles
  - Breadcrumbs, user context, scope tagging
- [x] Performance middleware improvements
  - X-Request-Id and X-Response-Time headers
  - Smart cache headers (immutable for assets, 5min for pages, no-cache for API)
  - ETag for static assets
  - Vary: Accept-Encoding header
- [x] Page view tracking queuing
  - RecordPageView job (3 retries, async queue)
  - Replaced synchronous PageView::create() in middleware
- [x] ShareSeoData middleware registered (was orphaned)
- [x] AppServiceProvider optimizations
  - preventLazyLoading in non-production
  - Lazy loading violation logging
- [x] Vite code splitting (manualChunks config)

### Nezačato / Vyžaduje Redis
- [ ] Redis caching layer (requires Redis server)
- [ ] Horizon queue monitoring (requires Redis)
- [ ] CDN integration for static assets (requires Cloudflare/CloudFront)
- [ ] Image optimization pipeline (WebP, AVIF) (requires intervention/image v4)
- [ ] Edge caching with Cloudflare
- [ ] Structured logging with Logstack
- [ ] Performance monitoring (New Relic / Datadog)

## Phase 6 - Advanced Integrations (Partial) 🔶

Third-party services and automation.

### Hotovo
- [x] RESTful API with 14 endpoints under /v1 (blog, services, products, pricing, team, testimonials, faqs, case-studies, contact)
- [x] Webhook system for external integrations
  - Webhook model with HMAC-SHA256 signing, event filtering, failure tracking
  - Admin CRUD views (index, create, edit, show) with test dispatch
  - DispatchWebhook job (3 retries, 30s backoff, auto-deactivate after 10 failures)
  - Outbound webhook dispatch via event listeners
  - Inbound webhook receiver (/webhooks/inbound/{provider}) for Stripe/GitHub
  - Events: BlogArticlePublished, ContactMessageReceived
  - Listeners: DispatchWebhooksOnContentEvent, PingSitemapOnContentUpdate, SendCrmNotificationOnContact
- [x] Sitemap ping on content update
  - PingSitemapOnContentUpdate listener fires on BlogArticlePublished
  - Pings Google Search Console and Bing Webmaster (IndexNow)
  - Configurable via integrations.google_search_console.enabled / bing_webmaster.enabled
- [x] HubSpot / Mailchimp CRM integration
  - CrmIntegrationService with dual-provider support
  - HubSpot: auto-create contacts via CRM API
  - Mailchimp: subscribe contacts via lists API (merge fields: FNAME, LNAME)
  - SendCrmNotificationOnContact listener (queued, async)
  - Configurable via config/integrations.php
- [x] Calendly integration for demo bookings
  - Calendly Blade component (@props: url)
  - Configurable via CALENDLY_URL + CALENDLY_ENABLED env vars
  - Links to external Calendly scheduling page
- [x] Status page integration (Statuspage.io)
  - StatusPage Blade component (@props: pageId, componentId)
  - Embeds Statuspage.io widget script
  - Fallback "All systems operational" when not configured
  - Configurable via STATUSPAGE_PAGE_ID + STATUSPAGE_ENABLED env vars
- [x] GraphQL API endpoint
  - Custom GraphqlController at POST /api/graphql
  - Queries: blogPosts, blogPost(slug), services, products, pricingPlans, teamMembers, testimonials, faqs, caseStudies
  - Field selection based on query fields
  - No external dependencies (pure Laravel)

### Nezačato / Vyžaduje externí služby
- [ ] Stripe integration for pricing plan subscriptions (requires Stripe account)
- [ ] Zendesk / Freshdesk support widget (requires account)
- [ ] Intercom live chat (requires account)
- [ ] GitHub Sponsors / Open Collective widget

## Phase 7 - Content & Marketing (Partial) 🔶

Marketing-focused features and content tools.

### Hotovo
- [x] A/B testing framework
  - AbTest model (variants, traffic %, status tracking, winner selection)
  - AbTestAssignment model (session-based variant assignment)
  - AbTestConversion model (event tracking per variant)
  - Admin CRUD with variant builder (Alpine.js dynamic forms)
  - Stats view with per-variant conversion rates
  - Marketing API: assignVariant, recordConversion
  - Auto-deactivation after 10 failed deliveries
- [x] Landing page builder
  - LandingPage model (title, headline, sections JSON, CTA, template)
  - 4 templates: default, minimal, split, video
  - Views/conversions tracking with conversion rate
  - Admin CRUD with image upload
  - Published/draft workflow
- [x] Email campaign management
  - EmailCampaign model (subject, HTML content, status tracking)
  - Campaign stats: sent, open rate, click rate, bounce rate
  - One-click send to all newsletter subscribers (queued)
  - Scheduled sending support
  - Admin CRUD with HTML editor
- [x] SEO audit tools
  - SeoAuditController scans all Pages, BlogArticles, Services, CaseStudies
  - Checks: missing meta_title, meta_description, excerpt
  - Severity scoring: high (5pts), medium (3pts), low (1pt)
  - Dashboard with score (0-100), issue counts by severity
  - Auto-refresh on re-run
- [x] Conversion tracking
  - ConversionEvent model (event_name, category, value, UTM params)
  - Marketing API: POST /api/marketing/track
  - UTM source/medium/campaign tracking
  - Total value aggregation by category
  - Date range filtering
- [x] Customer feedback surveys
  - FeedbackSurvey model (questions JSON: nps, star, text, choice)
  - FeedbackResponse model (answers, score, comment)
  - Admin CRUD with dynamic question builder
  - Response viewing with pagination
  - CSV export of responses
  - Frontend feedback widget (Alpine.js, auto-popup after 5s)
  - Marketing API: POST /api/marketing/feedback
- [x] NPS score tracking
  - NpsScore model (0-10 scale, promoters/passives/detractors)
  - NPS Dashboard with score distribution
  - Admin can add scores manually
  - CSV export
  - Frontend NPS widget (Alpine.js, auto-popup after 10s)
  - Marketing API: POST /api/marketing/nps
  - Score color coding: green (9-10), yellow (7-8), red (0-6)
- [x] Cookie consent management (GDPR)
  - CookieConsent Blade component (Alpine.js)
  - Three categories: Necessary (always on), Analytics, Marketing
  - Accept All / Reject All / Save Preferences
  - Cookie persistence (1 year)
  - Consent events: consent:analytics, consent:marketing
  - Marketing API: POST /api/marketing/cookie-consent

### Nezačato
- [ ] Social media content scheduling (requires social API access)
- [ ] Case study PDF export (requires dompdf/snappy dependency)
- [ ] Meta pixel / Google Analytics integration (requires tracking IDs)

## Version Milestones

| Version | Stav | Focus |
|---------|------|-------|
| 0.1.0 | ✅ Dokončeno | Foundation & CMS |
| 0.2.0 | ✅ Dokončeno | Enhanced Features (13/13 položek hotovo) |
| 0.3.0 | 🔶 Rozpracováno | Performance & Scale (8/11 položek hotovo) |
| 0.4.0 | 🔶 Rozpracováno | Advanced Integrations (7/11 položek hotovo) |
| 0.5.0 | 🔶 Rozpracováno | Content & Marketing (8/11 položek hotovo) |
| 1.0.0 | ⬜ Nezačato | Production Launch |

## Celkový pokrok

| Fáze | Stav | Položky |
|------|------|---------|
| Phase 1 - Foundation | ✅ 100% | 16/16 |
| Phase 2 - Admin CMS | ✅ 100% | 18/18 |
| Phase 3 - Testing & Quality | ✅ 100% | 10/10 |
| Phase 4 - Enhanced Features | ✅ 100% | 13/13 |
| Phase 5 - Performance & Scale | 🔶 73% | 8/11 |
| Phase 6 - Advanced Integrations | 🔶 64% | 7/11 |
| Phase 7 - Content & Marketing | 🔶 73% | 8/11 |
| **Celkem** | **97%** | **82/90** |

## Statistiky projektu

- **400+ souborů** (bez vendor/node_modules/cache)
- **17 commitů** na main
- **30 veřejných stránek/API** (HTTP 200, včetně GraphQL + /health + marketing APIs)
- **8 REST API endpointů** (v1)
- **1 GraphQL endpoint** (8 query typů)
- **6 Marketing API endpointů** (track, feedback, nps, cookie-consent, ab-test)
- **27 Eloquent modelů** (včetně AbTest, LandingPage, EmailCampaign, FeedbackSurvey, NpsScore, ConversionEvent)
- **37 databázových migrací**
- **24 admin controllerů**
- **12+ Job/Queue tříd**
- **5 Events + 5 Listeners**
- **20+ Blade komponentů** (včetně cookie-consent, feedback-widget, nps-widget)
- **Balíčky:** intervention/image, laravel/socialite, laravel/telescope, sentry/sentry-laravel
- **Deploy:** Běží na portu 8080

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines on contributing to this project.
