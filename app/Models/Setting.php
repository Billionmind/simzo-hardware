<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_tagline',
        'site_meta_description',
        'hero_title',
        'hero_subtitle',
        'hero_highlight',
        'hero_supporting_text',
        'home_intro_title',
        'home_intro_text',
        'experience_years',
        'products_available',
        'projects_completed',
        'happy_customers',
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
        'business_hours',
        'google_map_url',
        'quote_response_target',
        'footer_description',
    ];

    protected $casts = [
        'about_values' => 'array',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'SIMZO HARDWARE',
                'site_tagline' => 'Piping Dreams, Wiring Reality',
                'site_meta_description' => 'SIMZO HARDWARE is a trusted supplier of plumbing materials, electrical supplies, and granite products in Zimbabwe.',
                'hero_title' => 'SIMZO HARDWARE',
                'hero_subtitle' => 'Piping Dreams, Wiring Reality',
                'hero_highlight' => 'Your trusted partner for plumbing, electrical, and granite solutions.',
                'hero_supporting_text' => 'Your trusted partner for quality plumbing materials, electrical supplies, and premium granite solutions. We help homeowners, businesses, contractors, and institutions bring their projects to life with reliable products, expert advice, and exceptional service.',
                'home_intro_title' => 'Why Choose SIMZO Hardware',
                'home_intro_text' => 'SIMZO HARDWARE is a trusted supplier of plumbing materials, electrical supplies, and granite products in Zimbabwe. We are committed to helping customers complete projects successfully through quality products, professional advice, and dependable service.',
                'experience_years' => '10+',
                'products_available' => '500+',
                'projects_completed' => '1,200+',
                'happy_customers' => '2,500+',
                'about_heading' => 'Zimbabwe\'s trusted partner for plumbing, electrical, and granite solutions.',
                'about_intro' => 'At Simzo Hardware, we provide quality plumbing and electrical products, expert advice, and outstanding customer service, helping our customers turn their plans into reality one connection, one project, and one success at a time.',
                'about_body' => 'To be Zimbabwe\'s most trusted plumbing and electrical solutions provider, transforming homes, businesses, and communities through quality products, innovation, and exceptional service for generations to come.',
                'about_values' => ['Quality', 'Integrity', 'Reliability', 'Innovation', 'Customer Satisfaction', 'Community Development'],
                'contact_heading' => 'Visit SIMZO HARDWARE',
                'contact_intro' => 'Find us at 99 Harare Street (99 Mall), Shop No. 14, Harare, Zimbabwe. Call, email, or WhatsApp for plumbing, electrical, and granite enquiries.',
                'contact_address' => '99 Harare Street (99 Mall), Shop No. 14, Harare, Zimbabwe',
                'support_phone' => '263785278304',
                'support_phone_display' => '0785 278 304',
                'alt_phone' => '263785411949',
                'alt_phone_display' => '0785 411 949',
                'support_email' => 'sales@simzohardware.co.zw',
                'whatsapp_phone' => '263785278304',
                'whatsapp_phone_display' => '0785 278 304',
                'business_hours' => "Mon - Fri: 8:00 AM - 5:00 PM\nSat: 8:00 AM - 1:00 PM\nSun: Closed",
                'google_map_url' => 'https://maps.google.com/?q=99+Harare+Street+Harare+Zimbabwe',
                'quote_response_target' => '24hr',
                'footer_description' => 'SIMZO Hardware provides quality plumbing materials, electrical supplies, and granite solutions for homes, businesses, contractors, and institutions throughout Zimbabwe.',
            ],
        );
    }
}
