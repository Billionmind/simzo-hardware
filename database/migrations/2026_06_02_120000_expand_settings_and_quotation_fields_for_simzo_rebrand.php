<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'experience_years')) {
                $table->string('experience_years')->nullable()->after('home_intro_text');
            }
            if (! Schema::hasColumn('settings', 'products_available')) {
                $table->string('products_available')->nullable()->after('experience_years');
            }
            if (! Schema::hasColumn('settings', 'projects_completed')) {
                $table->string('projects_completed')->nullable()->after('products_available');
            }
            if (! Schema::hasColumn('settings', 'happy_customers')) {
                $table->string('happy_customers')->nullable()->after('projects_completed');
            }
            if (! Schema::hasColumn('settings', 'business_hours')) {
                $table->text('business_hours')->nullable()->after('whatsapp_phone_display');
            }
            if (! Schema::hasColumn('settings', 'google_map_url')) {
                $table->string('google_map_url')->nullable()->after('business_hours');
            }
        });

        Schema::table('quotations', function (Blueprint $table) {
            if (! Schema::hasColumn('quotations', 'request_category')) {
                $table->string('request_category')->nullable()->after('message');
            }
            if (! Schema::hasColumn('quotations', 'preferred_contact_method')) {
                $table->string('preferred_contact_method')->nullable()->after('request_category');
            }
            if (! Schema::hasColumn('quotations', 'attachment_path')) {
                $table->string('attachment_path')->nullable()->after('preferred_contact_method');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = [];

            foreach (['experience_years', 'products_available', 'projects_completed', 'happy_customers', 'business_hours', 'google_map_url'] as $column) {
                if (Schema::hasColumn('settings', $column)) {
                    $columns[] = $column;
                }
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('quotations', function (Blueprint $table) {
            $columns = [];

            foreach (['request_category', 'preferred_contact_method', 'attachment_path'] as $column) {
                if (Schema::hasColumn('quotations', $column)) {
                    $columns[] = $column;
                }
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
