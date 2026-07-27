<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Composite indexes for (is_active, sort_order) - most used filter pattern
        $activeSortTables = [
            'services', 'products', 'testimonials', 'customers',
            'careers', 'team_members', 'faqs', 'pricing_plans',
            'authors', 'categories',
        ];

        foreach ($activeSortTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->index(['is_active', 'sort_order']);
            });
        }

        // is_featured indexes
        Schema::table('testimonials', function (Blueprint $table) {
            $table->index('is_featured');
        });

        Schema::table('case_studies', function (Blueprint $table) {
            $table->index('is_featured');
        });

        // is_published + published_at composite for case_studies and pages
        Schema::table('case_studies', function (Blueprint $table) {
            $table->index(['is_published', 'published_at']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->index(['is_published', 'published_at']);
        });

        // is_published composite on blog_articles
        Schema::table('blog_articles', function (Blueprint $table) {
            $table->index(['is_published', 'published_at']);
        });

        // contact_messages.is_read
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->index('is_read');
        });

        // users.is_admin
        Schema::table('users', function (Blueprint $table) {
            $table->index('is_admin');
        });

        // page_views device_type and is_unique
        Schema::table('page_views', function (Blueprint $table) {
            $table->index('device_type');
            $table->index('is_unique');
        });

        // newsletter_subscribers.is_active
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->index('is_active');
        });

        // blog_articles category_id composite
        Schema::table('blog_articles', function (Blueprint $table) {
            $table->index(['category_id', 'is_published']);
        });
    }

    public function down(): void
    {
        $activeSortTables = [
            'services', 'products', 'testimonials', 'customers',
            'careers', 'team_members', 'faqs', 'pricing_plans',
            'authors', 'categories',
        ];

        foreach ($activeSortTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropIndex(['is_active', 'sort_order']);
            });
        }

        Schema::table('testimonials', fn (Blueprint $t) => $t->dropIndex('testimonials_is_featured_index'));
        Schema::table('case_studies', function (Blueprint $table) {
            $table->dropIndex('case_studies_is_featured_index');
            $table->dropIndex('case_studies_is_published_published_at_index');
        });
        Schema::table('pages', fn (Blueprint $t) => $t->dropIndex(['is_published', 'published_at']));
        Schema::table('blog_articles', function (Blueprint $table) {
            $table->dropIndex('blog_articles_is_published_published_at_index');
            $table->dropIndex(['category_id', 'is_published']);
        });
        Schema::table('contact_messages', fn (Blueprint $t) => $t->dropIndex('contact_messages_is_read_index'));
        Schema::table('users', fn (Blueprint $t) => $t->dropIndex('users_is_admin_index'));
        Schema::table('page_views', function (Blueprint $table) {
            $table->dropIndex('page_views_device_type_index');
            $table->dropIndex('page_views_is_unique_index');
        });
        Schema::table('newsletter_subscribers', fn (Blueprint $t) => $t->dropIndex('newsletter_subscribers_is_active_index'));
    }
};
