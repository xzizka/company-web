# Architecture Overview

Technical architecture documentation for the NexusCore Technologies corporate website.

## High-Level Architecture

```
┌─────────────────────────────────────────────────┐
│                    Clients                       │
│  (Browsers, Mobile Devices, Search Engines)      │
└──────────────────────┬──────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────┐
│               Nginx / Reverse Proxy              │
│         (Static files, SSL termination)          │
└──────────────────────┬──────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────┐
│              PHP-FPM / Laravel 12                │
│  ┌─────────────────────────────────────────┐    │
│  │           Route Layer                    │    │
│  │  (web.php, admin.php, api.php)           │    │
│  └──────────────┬──────────────────────────┘    │
│                 │                                │
│  ┌──────────────▼──────────────────────────┐    │
│  │         Middleware Pipeline              │    │
│  │  (Auth, SEO, Admin, CSRF)               │    │
│  └──────────────┬──────────────────────────┘    │
│                 │                                │
│  ┌──────────────▼──────────────────────────┐    │
│  │         Controllers                      │    │
│  │  (Public, Admin, API, Auth)              │    │
│  └──────────────┬──────────────────────────┘    │
│                 │                                │
│  ┌──────────────▼──────────────────────────┐    │
│  │         Eloquent ORM                     │    │
│  │  (18 Models, Relationships, Scopes)      │    │
│  └──────────────┬──────────────────────────┘    │
│                 │                                │
│  ┌──────────────▼──────────────────────────┐    │
│  │     Services & Utilities                 │    │
│  │  (SeoService, Formatters, Helpers)       │    │
│  └─────────────────────────────────────────┘    │
└──────────────────────┬──────────────────────────┘
                       │
          ┌────────────┼────────────┐
          ▼            ▼            ▼
    ┌──────────┐ ┌──────────┐ ┌──────────┐
    │ SQLite   │ │  Cache   │ │  Queue   │
    │ Database │ │ (file)   │ │(database)│
    └──────────┘ └──────────┘ └──────────┘
```

## Application Layers

### 1. Presentation Layer

The presentation layer consists of Blade templates with Tailwind CSS and Alpine.js.

**Layouts:**
- `layouts/app.blade.php` - Public-facing layout with header, footer, navigation
- `layouts/admin.blade.php` - Admin dashboard layout with sidebar navigation

**Blade Components** (`resources/views/components/`):

| Component | Purpose |
|-----------|---------|
| `hero` | Hero sections with gradient backgrounds |
| `card` | Generic content cards |
| `blog-card` | Blog article preview cards |
| `pricing-card` | Pricing tier cards with feature lists |
| `testimonial-card` | Customer testimonial display |
| `team-card` | Team member profile cards |
| `cta-section` | Call-to-action sections |
| `section-header` | Page section headers |
| `stats-counter` | Animated statistics counters |
| `faq-item` | Expandable FAQ accordion items |
| `button` | Styled button variants |
| `breadcrumb` | Breadcrumb navigation |
| `icon` | SVG icon wrapper |

**Client-side Interactivity:**
- Alpine.js powers dropdowns, modals, mobile menus, form validation, and scroll animations
- Tailwind CSS handles all styling with no custom CSS framework

### 2. Routing Layer

Routes are organized by domain in separate files:

| File | Prefix | Middleware | Purpose |
|------|--------|------------|---------|
| `web.php` | `/` | web | Public-facing pages |
| `admin.php` | `/admin` | auth, EnsureUserIsAdmin | Admin CMS |
| `api.php` | `/api` | sanctum | REST API (headless) |
| `console.php` | - | - | Artisan commands |
| `channels.php` | - | - | Broadcast channels |

**Public Routes:**

| Route | Controller | Name |
|-------|-----------|------|
| `GET /` | HomeController | `home` |
| `GET /about` | AboutController | `about` |
| `GET /services` | ServicesController | `services.index` |
| `GET /services/{slug}` | ServicesController | `services.show` |
| `GET /products` | ProductsController | `products.index` |
| `GET /products/{slug}` | ProductsController | `products.show` |
| `GET /pricing` | PricingController | `pricing.index` |
| `GET /case-studies` | CaseStudiesController | `case-studies.index` |
| `GET /case-studies/{slug}` | CaseStudiesController | `case-studies.show` |
| `GET /blog` | BlogController | `blog.index` |
| `GET /blog/{slug}` | BlogController | `blog.show` |
| `GET /careers` | CareersController | `careers.index` |
| `GET /careers/{slug}` | CareersController | `careers.show` |
| `POST /careers/{slug}/apply` | CareersController | `careers.apply` |
| `GET /faq` | FaqController | `faq.index` |
| `GET /contact` | ContactController | `contact.index` |
| `POST /contact` | ContactController | `contact.store` |
| `POST /newsletter` | Closure | `newsletter.subscribe` |
| `GET /sitemap.xml` | SitemapController | `sitemap` |
| `GET /rss` | RssController | `rss` |
| `GET /search` | Closure | `search` |

**Admin Routes:** Full CRUD resources for pages, blog articles, categories, authors, services, products, pricing plans, case studies, testimonials, team members, customers, careers, FAQs, settings, contact messages, and newsletter subscribers.

### 3. Controller Layer

**Public Controllers** (`app/Http/Controllers/`):

| Controller | Responsibility |
|-----------|----------------|
| `HomeController` | Homepage with featured content |
| `AboutController` | Company information, team, customers |
| `ServicesController` | Service listing and detail pages |
| `ProductsController` | Product catalog |
| `PricingController` | Pricing plans display |
| `CaseStudiesController` | Case study listing and detail |
| `BlogController` | Blog articles with filtering |
| `CareersController` | Job listings and applications |
| `FaqController` | Frequently asked questions |
| `ContactController` | Contact form and submission |
| `PageController` | Dynamic CMS pages |
| `SitemapController` | XML sitemap generation |
| `RssController` | RSS feed generation |

**Admin Controllers** (`app/Http/Controllers/Admin/`):

17 admin controllers providing full CRUD operations for all content types, plus a `DashboardController` for the admin overview.

**API Controllers** (`app/Http/Controllers/Api/`):

- `BlogController` - Blog articles API
- `ServiceController` - Services API
- `TeamController` - Team members API

### 4. Data Layer

**Eloquent Models** (`app/Models/`) - 18 models:

| Model | Table | Key Relationships |
|-------|-------|-------------------|
| `User` | users | has sessions |
| `Service` | services | - |
| `Product` | products | - |
| `Category` | categories | has many blog articles |
| `Tag` | tags | many-to-many with blog articles |
| `Author` | authors | has many blog articles |
| `BlogArticle` | blog_articles | belongs to category, author; many-to-many tags |
| `PricingPlan` | pricing_plans | - |
| `Testimonial` | testimonials | belongs to customer |
| `Customer` | customers | has many testimonials |
| `TeamMember` | team_members | - |
| `Career` | careers | soft deletes |
| `Faq` | faqs | - |
| `Page` | pages | - |
| `CaseStudy` | case_studies | - |
| `SiteSetting` | site_settings | key-value store |
| `NewsletterSubscriber` | newsletter_subscribers | - |
| `ContactMessage` | contact_messages | - |

**Database Schema:**

- 22 migrations creating all tables
- SQLite default with MySQL/PostgreSQL support
- Soft deletes on careers table
- Pivot table for blog article tags

### 5. Middleware

| Middleware | Purpose |
|-----------|---------|
| `EnsureUserIsAdmin` | Protects admin routes with admin role check |
| `ShareSeoData` | Injects SEO data into all views |
| `TrackPageViews` | Tracks page view analytics |
| Standard Laravel | CSRF, EncryptCookies, TrimStrings, etc. |

### 6. Service Layer

**SeoService** (`app/Services/SeoService.php`):

Centralized SEO management including:
- Meta tag generation (title, description, keywords)
- OpenGraph tags for social sharing
- Twitter Card meta tags
- Schema.org JSON-LD structured data
- Canonical URL management
- Sitemap and RSS feed generation

### 7. Form Requests

Form request validation classes ensure input validation:
- Contact form validation
- Newsletter subscription validation
- Admin CRUD validation for all content types

## Design System

### Brand Colors

| Name | Hex | Usage |
|------|-----|-------|
| Deep Navy | `#0F172A` | Primary background, text |
| Electric Cyan | `#06B6D4` | Primary accent, links, CTAs |
| Vivid Orange | `#F97316` | Secondary accent, highlights |
| White | `#FFFFFF` | Backgrounds, text on dark |

### Typography

- **Headings:** Space Grotesk (geometric sans-serif)
- **Body:** Inter (highly legible sans-serif)

### Dark Mode

The site supports automatic dark mode with:
- System preference detection via `prefers-color-scheme`
- Manual toggle with localStorage persistence
- Tailwind `dark:` class strategy

## Security Architecture

- CSRF protection on all forms via Laravel tokens
- Session-based authentication with encrypted cookies
- Role-based access control (Admin, Editor roles)
- Input validation on all form submissions
- SQL injection prevention via Eloquent ORM
- XSS prevention via Blade template escaping
- Rate limiting on authentication endpoints

## Performance Considerations

- Vite builds with content hashing for cache busting
- Laravel view caching in production
- Config and route caching for fast bootstrapping
- SQLite for zero-configuration development
- Lazy loading of images
- Alpine.js for lightweight client-side interactivity (no heavy JS framework)

## File Organization

```
app/
├── Console/                    # Artisan commands
├── Contracts/                  # Interfaces
├── Exceptions/                 # Custom exception classes
├── Http/
│   ├── Controllers/
│   │   ├── Admin/              # 17 admin controllers
│   │   ├── Api/                # 3 API controllers
│   │   ├── Auth/               # Authentication controller
│   │   └── *Controller.php     # 13 public controllers
│   ├── Middleware/              # 3 custom middleware
│   └── Requests/               # Form request validation
├── Models/                     # 18 Eloquent models
├── Providers/                  # Service providers
└── Services/                   # Business logic services
```
