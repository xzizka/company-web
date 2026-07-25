# Contributing Guidelines

Thank you for your interest in contributing to the NexusCore Technologies corporate website. This document provides guidelines and instructions for contributing.

## Getting Started

1. Fork the repository
2. Clone your fork locally
3. Create a new branch from `main`
4. Make your changes
5. Submit a pull request

### Branch Naming

Use descriptive branch names with prefixes:

```
feat/add-contact-form-validation
fix/blog-article-pagination-bug
docs/update-deployment-guide
refactor/admin-dashboard-components
test/add-careers-feature-tests
```

## Development Setup

Follow the [Installation Guide](INSTALL.md) to set up your local development environment before contributing.

## Code Style

### PHP (PSR-12)

This project uses Laravel Pint for PHP code formatting:

```bash
# Check code style
./vendor/bin/pint --test

# Fix code style
./vendor/bin/pint
```

### JavaScript

ESLint is configured for JavaScript linting:

```bash
# Lint
npm run lint

# Format
npm run format
```

### Blade Templates

- Use 4 spaces for indentation
- Keep components in `resources/views/components/`
- Use anonymous Blade components where possible
- Follow existing naming conventions

## Architecture Conventions

### Adding a New Public Page

1. Create a model: `app/Models/YourModel.php`
2. Create a migration: `database/migrations/xxxx_create_your_table.php`
3. Create a factory: `database/factories/YourModelFactory.php`
4. Create a seeder: `database/seeders/YourModelSeeder.php`
5. Create a controller: `app/Http/Controllers/YourController.php`
6. Add routes to `routes/web.php`
7. Create views in `resources/views/your-section/`
8. Add tests in `tests/Feature/`
9. Update `DatabaseSeeder.php` if needed

### Adding a New Admin Resource

1. Follow steps 1-4 from above
2. Create an admin controller: `app/Http/Controllers/Admin/AdminYourController.php`
3. Add resource routes to `routes/admin.php`
4. Create admin views in `resources/views/admin/your-section/` (index, create, edit)
5. Add admin CRUD tests in `tests/Feature/Admin/`

### Adding a New Component

1. Create an anonymous Blade component: `resources/views/components/your-component.blade.php`
2. Use the `<x-your-component />` syntax in views
3. Document any props in the component file

## Testing

### Running Tests

```bash
# Run all tests
php artisan test

# Run a specific test file
php artisan test --filter=BlogTest

# Run a specific test method
php artisan test --filter="test_can_view_blog_index"

# Run with verbose output
php artisan test -v
```

### Writing Tests

- Place feature tests in `tests/Feature/`
- Place unit tests in `tests/Unit/`
- Use descriptive test method names: `test_can_view_blog_index`, `test_admin_can_create_service`
- Use factories for test data
- Test both success and failure scenarios

### Test Conventions

```php
class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_blog_index(): void
    {
        $article = BlogArticle::factory()->published()->create();

        $response = $this->get(route('blog.index'));

        $response->assertOk();
        $response->assertSee($article->title);
    }

    public function test_admin_can_create_article(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->post(route('admin.blog.store'), [
            'title' => 'Test Article',
            'slug' => 'test-article',
            'content' => 'Test content',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('blog_articles', ['slug' => 'test-article']);
    }
}
```

## Commit Messages

Follow the [Conventional Commits](https://www.conventionalcommits.org/) specification:

```
feat: add newsletter subscription form
fix: resolve blog pagination offset issue
docs: update installation instructions
refactor: extract SEO meta into Blade component
test: add feature tests for contact form
chore: update dependencies
```

### Commit Types

| Type | Description |
|------|-------------|
| `feat` | New feature |
| `fix` | Bug fix |
| `docs` | Documentation changes |
| `style` | Code style changes (formatting, no logic changes) |
| `refactor` | Code refactoring without feature changes |
| `test` | Adding or updating tests |
| `chore` | Maintenance tasks |

## Pull Request Process

1. Update documentation if adding/changing features
2. Add or update tests for new functionality
3. Ensure all tests pass: `php artisan test`
4. Run code style checks: `./vendor/bin/pint --test`
5. Keep PRs focused on a single change
6. Write a clear PR description

### PR Description Template

```markdown
## Description
Brief description of the changes.

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Refactoring
- [ ] Documentation update

## Testing
- [ ] Existing tests pass
- [ ] New tests added

## Checklist
- [ ] Code follows project style guidelines
- [ ] Documentation updated if needed
- [ ] No new warnings or errors
```

## Reporting Issues

When reporting bugs, include:

1. **Environment** - PHP version, OS, browser
2. **Steps to reproduce** - Clear steps
3. **Expected behavior** - What should happen
4. **Actual behavior** - What actually happens
5. **Screenshots** - If applicable

## Security Issues

Do **not** report security vulnerabilities through public GitHub issues. Instead, please email [security@nexuscore.io](mailto:security@nexuscore.io) with details. See [SECURITY.md](SECURITY.md) for more information.

## License

By contributing, you agree that your contributions will be licensed under the [MIT License](LICENSE).
