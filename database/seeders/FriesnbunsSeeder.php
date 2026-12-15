<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CompanyDetails;
use App\Models\Location;
use App\Models\MenuItem;
use App\Models\Offer;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FriesnbunsSeeder extends Seeder
{
    public function run(): void
    {
        CompanyDetails::firstOrCreate([], [
            'company_logo' => 'friesnbuns_logo.png',
            'footer_logo' => 'friesnbuns_logo.png',
            'fav_icon' => 'friesnbuns_favicon.png',
            'company_name' => 'FriesNBuns',
            'business_name' => 'FriesNBuns',
            'about_us' => 'Smashed, stacked and loaded — FriesNBuns serves burgers and fries worth slowing down for.',
            'footer_content' => 'Smashed burgers, loaded fries and shakes, served fresh at locations across the UK.',
            'copyright' => 'FriesNBuns. All rights reserved.',
            'address1' => 'London, United Kingdom',
            'phone1' => '+44 20 7946 0000',
            'email1' => 'hello@friesnbuns.co.uk',
            'website' => 'https://friesnbuns.co.uk',
            'facebook' => 'https://www.facebook.com/',
            'twitter' => 'https://x.com/',
            'instagram' => 'https://www.instagram.com/',
            'youtube' => 'https://www.youtube.com/',
            'tiktok' => 'https://www.tiktok.com/',
            'currency' => 'GBP',
            'opening_time' => 'Open daily 11:30am - 11:00pm',
            'meta_title' => 'FriesNBuns | Smashed Burgers & Loaded Fries',
            'meta_description' => 'FriesNBuns — smashed burgers, loaded fries and shakes. Find your nearest location and explore the menu.',
            'meta_keywords' => 'burgers, fries, smashed burgers, chicken burgers, milkshakes, friesnbuns',
        ])->update([
            'company_logo' => 'friesnbuns_logo.png',
            'footer_logo' => 'friesnbuns_logo.png',
            'fav_icon' => 'friesnbuns_favicon.png',
            'company_name' => 'FriesNBuns',
            'business_name' => 'FriesNBuns',
        ]);

        $img = fn ($id) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w=1000&q=80";

        $categories = [
            'Burgers' => 'Smashed beef patties, signature sauces and toasted brioche buns.',
            'Chicken Burgers' => 'Crispy fried chicken, hot honey and buffalo flavours.',
            'Fries & Sides' => 'Twice-cooked fries, loaded fries, tenders and wings.',
            'Shakes & Drinks' => 'Thick shakes, soft drinks and slush to wash it down.',
            'Vegan & Veggie' => 'Plant-based burgers and sides with all the flavour.',
        ];

        $catIds = [];
        foreach ($categories as $name => $description) {
            $cat = Category::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'description' => $description,
                'status' => 1,
            ]);
            $catIds[$name] = $cat->id;
        }

        $items = [
            // name, category, price, badge, featured, image id, description, allergens
            ['FNB Signature Smash', 'Burgers', 8.95, 'Best Seller', 1, 'photo-1568901346375-23c9450c58cd', 'Double smashed beef, American cheese, pickles, diced onion and our signature FNB sauce in a toasted brioche bun.', 'Gluten, Milk, Egg'],
            ['Double Bacon Cheeseburger', 'Burgers', 10.95, null, 1, 'photo-1551782450-a2132b4ba21d', 'Two smashed patties, crispy bacon, double cheese and smoky mayo.', 'Gluten, Milk, Egg'],
            ['Truffle Smash', 'Burgers', 10.50, 'New', 1, 'photo-1550547660-d9450f859349', 'Smashed beef, truffle mayo, Swiss cheese, caramelised onions and rocket.', 'Gluten, Milk, Egg'],
            ['BBQ SmokeStack', 'Burgers', 9.95, null, 0, 'photo-1571091718767-18b5b1457add', 'Smashed beef, BBQ sauce, crispy onions, cheese and pickles.', 'Gluten, Milk'],
            ['Hot Honey Chicken Burger', 'Chicken Burgers', 9.50, 'Popular', 1, 'photo-1562967914-608f82629710', 'Crispy fried chicken thigh, hot honey glaze, slaw and pickles.', 'Gluten, Egg, Mustard'],
            ['Buffalo Chicken Burger', 'Chicken Burgers', 9.95, null, 1, 'photo-1606755962773-d324e0a13086', 'Buttermilk chicken tossed in buffalo sauce with ranch slaw.', 'Gluten, Milk, Egg'],
            ['OG Chicken Burger', 'Chicken Burgers', 8.50, null, 0, 'photo-1561758033-d89a9ad46330', 'The original — crispy chicken, lettuce, tomato and garlic mayo.', 'Gluten, Egg'],
            ['Classic Fries', 'Fries & Sides', 3.50, null, 0, 'photo-1573080496219-bb080dd4f877', 'Hand-cut, twice-cooked fries with skin on and sea salt.', ''],
            ['Loaded Cheese Fries', 'Fries & Sides', 6.95, 'Best Seller', 1, 'photo-1541592106381-b31e9677c0e5', 'Fries loaded with cheese sauce, crispy onions and jalapeños.', 'Milk'],
            ['Chicken Tenders', 'Fries & Sides', 6.50, null, 0, 'photo-1565299624946-b28f40a0ae38', 'Buttermilk chicken tenders with your choice of dip.', 'Gluten, Egg'],
            ['Vanilla Bean Shake', 'Shakes & Drinks', 4.95, null, 0, 'photo-1572490122747-3968b75cc699', 'Thick-spun vanilla shake made with real dairy ice cream.', 'Milk'],
            ['Chocolate Fudge Shake', 'Shakes & Drinks', 5.50, 'New', 0, 'photo-1553530666-ba11a7da3888', 'Chocolate ice cream, fudge sauce and whipped cream.', 'Milk'],
            ['Plant Smash Burger', 'Vegan & Veggie', 9.50, 'Vegan', 1, 'photo-1526318896980-cf78c088247c', 'Plant-based smashed patty, vegan cheese, pickles and burger sauce.', 'Gluten, Soya'],
            ['Garden Stack Burger', 'Vegan & Veggie', 8.95, null, 0, 'photo-1512621776951-a57141f2eefd', 'Satay-glazed veggie patty, slaw and fresh salad in a toasted bun.', 'Gluten, Soya'],
        ];

        foreach ($items as $i => [$name, $cat, $price, $badge, $featured, $imageId, $description, $allergens]) {
            MenuItem::firstOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $catIds[$cat] ?? null,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'image' => $img($imageId),
                'badge' => $badge,
                'allergens' => $allergens,
                'is_featured' => (bool) $featured,
                'status' => 1,
                'sort_order' => $i,
            ]);
        }

        $locations = [
            ['Shepherd\'s Bush', '112 Askew Road', 'London', 'W12 9BL', 0, 'photo-1555396273-367ea4eb4db5'],
            ['Manchester', '24 Oxford Road', 'Manchester', 'M1 5QA', 1, 'photo-1552566626-52f8b828add9'],
            ['Birmingham', '58 Broad Street', 'Birmingham', 'B1 2HP', 1, 'photo-1517244683847-7456b63c5969'],
            ['Leeds', '9 Briggate', 'Leeds', 'LS1 6HD', 0, 'photo-1555396273-367ea4eb4db5'],
        ];

        foreach ($locations as $i => [$name, $address, $city, $postcode, $halal, $imageId]) {
            Location::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'address' => $address,
                'city' => $city,
                'postcode' => $postcode,
                'phone' => '+44 20 7946 0000',
                'email' => 'hello@friesnbuns.co.uk',
                'opening_hours' => "Monday - Thursday: 11:30am - 10:30pm\nFriday - Saturday: 11:30am - 11:00pm\nSunday: 12:00pm - 10:00pm",
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($address . ' ' . $postcode),
                'image' => $img($imageId),
                'description' => "Our {$name} kitchen — dine in, collect or grab a seat on the terrace and watch the patties being smashed to order.",
                'is_halal' => (bool) $halal,
                'status' => 1,
                'sort_order' => $i,
            ]);
        }

        $offers = [
            ['2-for-Tuesday', 'Two signature smash burgers for one great price, every Tuesday in every location.', 'photo-1568901346375-23c9450c58cd', 'Every Tuesday · Dine-in & collection'],
            ['Loaded Fries Friday', '£3 loaded fries when you buy any burger — every Friday.', 'photo-1541592106381-b31e9677c0e5', 'Every Friday · With any burger'],
            ['Student Club', 'Show your student card for 15% off burgers at participating locations.', 'photo-1550547660-d9450f859349', 'Term time · Valid student ID required'],
        ];

        foreach ($offers as $i => [$title, $description, $imageId, $validNote]) {
            Offer::firstOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'description' => $description,
                'image' => $img($imageId),
                'valid_note' => $validNote,
                'status' => 1,
                'sort_order' => $i,
            ]);
        }

        $testimonials = [
            ['"My new go-to when I fancy a burger. Absolutely glorious food — tastes beautiful and the portion sizes are wonderful."', 'Sarah M.', 'Manchester'],
            ['"Had my first FNB burger at the weekend and have been thinking about it ever since."', 'James T.', 'London'],
            ['"Our order was unreal. Full of flavour, good pricing for what you get. Definitely recommend."', 'Aisha K.', 'Birmingham'],
            ['"Simply incredible. The burgers are exceptional, so filling and exactly what we needed."', 'Tom R.', 'Leeds'],
        ];

        foreach ($testimonials as $i => [$quote, $name, $location]) {
            Testimonial::firstOrCreate(['name' => $name, 'quote' => $quote], [
                'location_name' => $location,
                'rating' => 5,
                'status' => 1,
                'sort_order' => $i,
            ]);
        }
    }
}
