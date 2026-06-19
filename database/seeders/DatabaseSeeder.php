<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Setting::current();
        User::ensureDefaultSuperAdminExists();

        $brands = $this->seedBrands();
        $categories = $this->seedCategories();

        $this->seedProducts($brands, $categories);
        $this->seedPromotions();
        $this->seedTestimonials();
        $this->seedBanner();
    }

    private function seedBrands(): array
    {
        $brandDefinitions = [
            ['name' => 'Buildcore', 'slug' => 'buildcore', 'description' => 'Trusted granite and finishing materials for homes and businesses.', 'sort_order' => 1],
            ['name' => 'VoltEdge', 'slug' => 'voltedge', 'description' => 'Reliable electrical accessories for household and business installations.', 'sort_order' => 2],
            ['name' => 'Hydroline Pro', 'slug' => 'hydroline-pro', 'description' => 'Quality plumbing pipes, valves, and fittings built for dependable performance.', 'sort_order' => 3],
        ];

        $brands = [];

        foreach ($brandDefinitions as $brand) {
            $brands[$brand['slug']] = Brand::updateOrCreate(
                ['slug' => $brand['slug']],
                array_merge($brand, ['active' => true]),
            );
        }

        return $brands;
    }

    private function seedCategories(): array
    {
        $categoryDefinitions = [
            ['name' => 'Plumbing Materials', 'slug' => 'plumbing', 'description' => 'Quality pipes, fittings, valves, taps, pumps, drainage systems, and water storage solutions for residential and commercial projects.', 'sort_order' => 1],
            ['name' => 'Electrical Supplies', 'slug' => 'electrical', 'description' => 'Home and industrial electrical products including cables, switches, sockets, circuit breakers, distribution boards, and lighting solutions.', 'sort_order' => 2],
            ['name' => 'Granite Works', 'slug' => 'granite', 'description' => 'Custom granite fabrication and installation for kitchen countertops, bathroom vanities, window sills, commercial surfaces, and tombstones.', 'sort_order' => 3],
        ];

        $categories = [];

        foreach ($categoryDefinitions as $category) {
            $categories[$category['slug']] = Category::updateOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, ['active' => true]),
            );
        }

        return $categories;
    }

    private function seedProducts(array $brands, array $categories): void
    {
        $products = [
            'plumbing' => [
                ['brand' => 'hydroline-pro', 'name' => 'PPR Pipe Bundle', 'sku' => 'PL-3001', 'price' => 74.00, 'featured' => true, 'short' => 'Hot and cold water pipe bundle for household and commercial plumbing installations.', 'description' => 'Reliable PPR piping solution for new connections, upgrades, and maintenance work.', 'specifications' => ['Material' => 'PPR', 'Length' => '4m per pipe', 'Use Case' => 'Water reticulation']],
                ['brand' => 'hydroline-pro', 'name' => 'PVC Pipe Set', 'sku' => 'PL-3007', 'price' => 48.00, 'featured' => true, 'short' => 'PVC pipe set for drainage and general plumbing installations.', 'description' => 'Durable PVC pipe solution for waste-water lines, repairs, and new plumbing work.', 'specifications' => ['Material' => 'PVC', 'Length' => 'Assorted', 'Use Case' => 'Drainage and plumbing']],
                ['brand' => 'hydroline-pro', 'name' => 'Brass Ball Valve', 'sku' => 'PL-3002', 'price' => 18.40, 'featured' => false, 'short' => 'Reliable shut-off valve for supply lines, maintenance points, and control loops.', 'description' => 'Demo valve product for service isolation and flow control in plumbing systems.', 'specifications' => ['Material' => 'Brass', 'Pressure Rating' => 'PN16', 'Use Case' => 'Shut-off control']],
                ['brand' => 'hydroline-pro', 'name' => 'Water Storage Tank', 'sku' => 'PL-3003', 'price' => 210.00, 'featured' => false, 'short' => 'Water storage tank for residential and business water reserve needs.', 'description' => 'Dependable storage tank option for homes, schools, and commercial premises.', 'specifications' => ['Capacity' => '1000L', 'Material' => 'UV-stabilized polyethylene', 'Use Case' => 'Water storage']],
                ['brand' => 'hydroline-pro', 'name' => 'Compression Fittings Set', 'sku' => 'PL-3004', 'price' => 21.50, 'featured' => false, 'short' => 'Mixed fittings kit for quick plumbing connections and repairs.', 'description' => 'Demo fittings assortment to speed up quote building for pipe installation projects.', 'specifications' => ['Material' => 'Poly compression', 'Pack Size' => '24 pieces', 'Use Case' => 'Pipe connections']],
                ['brand' => 'hydroline-pro', 'name' => 'Water Pump', 'sku' => 'PL-3005', 'price' => 189.90, 'featured' => false, 'short' => 'Water pump for boosting pressure and moving water efficiently.', 'description' => 'Practical pump solution for domestic, agricultural, and small business water systems.', 'specifications' => ['Power' => '1HP', 'Use Case' => 'Water transfer', 'Mounting' => 'Surface']],
            ],
            'electrical' => [
                ['brand' => 'voltedge', 'name' => 'Twin and Earth Cable Roll', 'sku' => 'EL-4001', 'price' => 86.00, 'featured' => true, 'short' => 'Insulated cable roll for lighting circuits, sockets, and general wiring work.', 'description' => 'Demo electrical cable listing for domestic and commercial installations.', 'specifications' => ['Cable Type' => 'Twin and earth', 'Length' => '100m', 'Use Case' => 'General wiring']],
                ['brand' => 'voltedge', 'name' => 'Distribution Board', 'sku' => 'EL-4002', 'price' => 55.00, 'featured' => false, 'short' => 'Distribution board for safe and organized electrical circuit control.', 'description' => 'Practical distribution board for homes, offices, and small commercial installations.', 'specifications' => ['Protection' => 'IP65', 'Ways' => '8-way', 'Use Case' => 'Circuit distribution']],
                ['brand' => 'voltedge', 'name' => 'LED Flood Light 100W', 'sku' => 'EL-4003', 'price' => 34.50, 'featured' => false, 'short' => 'Bright flood lighting for yards, sites, warehouses, and security perimeters.', 'description' => 'Demo lighting line for project handover, maintenance, and security installs.', 'specifications' => ['Power' => '100W', 'Light Output' => 'Daylight', 'Use Case' => 'Exterior lighting']],
                ['brand' => 'voltedge', 'name' => 'Industrial Socket', 'sku' => 'EL-4004', 'price' => 16.20, 'featured' => false, 'short' => 'Heavy-duty socket for generators, workshops, and industrial power applications.', 'description' => 'Reliable socket option for demanding electrical environments and backup systems.', 'specifications' => ['Current Rating' => '32A', 'Protection' => 'Weather resistant', 'Use Case' => 'Power connection']],
                ['brand' => 'voltedge', 'name' => 'Circuit Breaker', 'sku' => 'EL-4005', 'price' => 24.90, 'featured' => true, 'short' => 'Circuit breaker for safe electrical protection in homes and businesses.', 'description' => 'Trusted breaker option for new installations, maintenance, and panel upgrades.', 'specifications' => ['Current Rating' => '20A', 'Voltage' => '240V', 'Use Case' => 'Circuit protection']],
            ],
            'granite' => [
                ['brand' => 'buildcore', 'name' => 'Black Granite Kitchen Top', 'sku' => 'GR-5001', 'price' => 420.00, 'featured' => true, 'short' => 'Polished black granite top suited to premium kitchen installations.', 'description' => 'Custom granite kitchen top option for home upgrades and new installations.', 'specifications' => ['Finish' => 'Polished', 'Application' => 'Kitchen top', 'Customization' => 'Cut to measure']],
                ['brand' => 'buildcore', 'name' => 'Bathroom Vanity Top', 'sku' => 'GR-5002', 'price' => 260.00, 'featured' => false, 'short' => 'Durable granite vanity surface for modern bathrooms.', 'description' => 'Granite bathroom vanity top prepared for custom fabrication and installation.', 'specifications' => ['Finish' => 'Honed', 'Application' => 'Bathroom vanity', 'Customization' => 'Cut-outs available']],
                ['brand' => 'buildcore', 'name' => 'Granite Window Sill', 'sku' => 'GR-5003', 'price' => 95.00, 'featured' => false, 'short' => 'Granite window sill for clean and durable interior or exterior finishes.', 'description' => 'Granite sill option for homes, offices, and commercial spaces.', 'specifications' => ['Finish' => 'Polished edge', 'Application' => 'Window sill', 'Customization' => 'Sized to opening']],
                ['brand' => 'buildcore', 'name' => 'Memorial Tombstone', 'sku' => 'GR-5004', 'price' => 890.00, 'featured' => true, 'short' => 'Granite memorial tombstone with engraving-ready polished surfaces.', 'description' => 'Durable stonework and custom memorial fabrication for lasting remembrance.', 'specifications' => ['Finish' => 'Polished', 'Application' => 'Memorial stone', 'Customization' => 'Engraving ready']],
                ['brand' => 'buildcore', 'name' => 'Granite Countertop Installation', 'sku' => 'GR-5005', 'price' => 650.00, 'featured' => false, 'short' => 'Custom granite countertop fabrication and installation for homes and businesses.', 'description' => 'Complete granite countertop solution for kitchens, counters, and other fitted surfaces.', 'specifications' => ['Finish' => 'Polished', 'Application' => 'Countertop installation', 'Customization' => 'Project specific']],
                ['brand' => 'buildcore', 'name' => 'Granite Stair Finish Set', 'sku' => 'GR-5006', 'price' => 310.00, 'featured' => false, 'short' => 'Stone stair finish package for durable high-traffic interiors.', 'description' => 'Demo granite stair finish system for premium residential and commercial builds.', 'specifications' => ['Finish' => 'Anti-slip edge', 'Application' => 'Stair finish', 'Customization' => 'Sized to stair run']],
            ],
        ];

        $sortOrder = 1;

        foreach ($products as $categorySlug => $items) {
            foreach ($items as $item) {
                $slug = Str::slug($item['name']);

                Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'brand_id' => $brands[$item['brand']]->id,
                        'category_id' => $categories[$categorySlug]->id,
                        'name' => $item['name'],
                        'sku' => $item['sku'],
                        'short_description' => $item['short'],
                        'description' => $item['description'],
                        'specifications' => $item['specifications'],
                        'price' => $item['price'],
                        'is_featured' => $item['featured'],
                        'active' => true,
                        'sort_order' => $sortOrder++,
                    ],
                );
            }
        }
    }

    private function seedPromotions(): void
    {
        $promotions = [
            [
                'title' => 'SIMZO Plumbing Supply Offer',
                'slug' => 'simzo-plumbing-supply-offer',
                'subtitle' => 'Helpful value on selected plumbing lines and everyday installation essentials.',
                'details' => 'Seasonal SIMZO offer designed to make plumbing upgrades and maintenance projects more affordable.',
                'button_text' => 'Request pricing',
                'button_url' => '/quote',
                'active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Granite Finishing Packages',
                'slug' => 'granite-finishing-packages',
                'subtitle' => 'Custom granite support for kitchens, bathrooms, counters, and memorial work.',
                'details' => 'Talk to the SIMZO team for granite fabrication and installation packages tailored to your project needs.',
                'button_text' => 'Request a quote',
                'button_url' => '/products',
                'active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($promotions as $promotion) {
            Promotion::updateOrCreate(
                ['slug' => $promotion['slug']],
                $promotion,
            );
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => 'Tawanda M.',
                'title' => 'Homeowner, Harare',
                'quote' => 'SIMZO made it easy to find plumbing products and get advice quickly for our home upgrade.',
                'rating' => 5,
                'active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Nyasha K.',
                'title' => 'Business Owner, Harare CBD',
                'quote' => 'We sourced electrical supplies and got responsive support without any hassle.',
                'rating' => 5,
                'active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Farai D.',
                'title' => 'Property Developer',
                'quote' => 'The granite options and quote process feel clear, professional, and easy to trust.',
                'rating' => 5,
                'active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name'], 'title' => $testimonial['title']],
                $testimonial,
            );
        }
    }

    private function seedBanner(): void
    {
        Banner::updateOrCreate(
            ['sort_order' => 1],
            [
                'title' => 'SIMZO HARDWARE',
                'subtitle' => 'Piping Dreams, Wiring Reality',
                'cta_text' => 'Browse products',
                'cta_url' => '/products',
                'active' => true,
                'sort_order' => 1,
            ],
        );
    }
}
