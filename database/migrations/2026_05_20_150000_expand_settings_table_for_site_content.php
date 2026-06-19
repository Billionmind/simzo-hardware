<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'site_name')) {
                $table->string('site_name')->nullable();
            }
            if (! Schema::hasColumn('settings', 'site_tagline')) {
                $table->string('site_tagline')->nullable();
            }
            if (! Schema::hasColumn('settings', 'site_meta_description')) {
                $table->text('site_meta_description')->nullable();
            }
            if (! Schema::hasColumn('settings', 'hero_title')) {
                $table->string('hero_title')->nullable();
            }
            if (! Schema::hasColumn('settings', 'hero_subtitle')) {
                $table->string('hero_subtitle')->nullable();
            }
            if (! Schema::hasColumn('settings', 'hero_highlight')) {
                $table->string('hero_highlight')->nullable();
            }
            if (! Schema::hasColumn('settings', 'hero_supporting_text')) {
                $table->text('hero_supporting_text')->nullable();
            }
            if (! Schema::hasColumn('settings', 'home_intro_title')) {
                $table->string('home_intro_title')->nullable();
            }
            if (! Schema::hasColumn('settings', 'home_intro_text')) {
                $table->text('home_intro_text')->nullable();
            }
            if (! Schema::hasColumn('settings', 'about_heading')) {
                $table->string('about_heading')->nullable();
            }
            if (! Schema::hasColumn('settings', 'about_intro')) {
                $table->text('about_intro')->nullable();
            }
            if (! Schema::hasColumn('settings', 'about_body')) {
                $table->text('about_body')->nullable();
            }
            if (! Schema::hasColumn('settings', 'about_values')) {
                $table->json('about_values')->nullable();
            }
            if (! Schema::hasColumn('settings', 'contact_heading')) {
                $table->string('contact_heading')->nullable();
            }
            if (! Schema::hasColumn('settings', 'contact_intro')) {
                $table->text('contact_intro')->nullable();
            }
            if (! Schema::hasColumn('settings', 'contact_address')) {
                $table->text('contact_address')->nullable();
            }
            if (! Schema::hasColumn('settings', 'support_phone')) {
                $table->string('support_phone')->nullable();
            }
            if (! Schema::hasColumn('settings', 'support_phone_display')) {
                $table->string('support_phone_display')->nullable();
            }
            if (! Schema::hasColumn('settings', 'alt_phone')) {
                $table->string('alt_phone')->nullable();
            }
            if (! Schema::hasColumn('settings', 'alt_phone_display')) {
                $table->string('alt_phone_display')->nullable();
            }
            if (! Schema::hasColumn('settings', 'support_email')) {
                $table->string('support_email')->nullable();
            }
            if (! Schema::hasColumn('settings', 'whatsapp_phone')) {
                $table->string('whatsapp_phone')->nullable();
            }
            if (! Schema::hasColumn('settings', 'whatsapp_phone_display')) {
                $table->string('whatsapp_phone_display')->nullable();
            }
            if (! Schema::hasColumn('settings', 'quote_response_target')) {
                $table->string('quote_response_target')->nullable();
            }
            if (! Schema::hasColumn('settings', 'footer_description')) {
                $table->text('footer_description')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = [
                'site_name',
                'site_tagline',
                'site_meta_description',
                'hero_title',
                'hero_subtitle',
                'hero_highlight',
                'hero_supporting_text',
                'home_intro_title',
                'home_intro_text',
                'about_heading',
                'about_intro',
                'about_body',
                'about_values',
                'contact_heading',
                'contact_intro',
                'contact_address',
                'support_phone',
                'support_phone_display',
                'alt_phone',
                'alt_phone_display',
                'support_email',
                'whatsapp_phone',
                'whatsapp_phone_display',
                'quote_response_target',
                'footer_description',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
