<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Yajra\DataTables\Facades\DataTables;

class PageSeoController extends Controller
{
    private array $pages = [
        'home'        => 'Home',
        'menu'        => 'Menu',
        'locations'   => 'Locations',
        'about'       => 'About Us',
        'offers'      => "Offers & What's On",
        'franchising' => 'Franchising',
        'contact'     => 'Contact',
        'privacy'     => 'Privacy Policy',
        'terms'       => 'Terms & Conditions',
    ];

    // Sensible defaults so every page has unique SEO even before editing.
    private array $defaults = [
        'home'        => ['FriesNBuns | Smashed Burgers & Loaded Fries', 'FriesNBuns — smashed burgers, loaded fries and shakes. Find your nearest location and explore the menu.'],
        'menu'        => ['Menu | FriesNBuns', 'Explore the FriesNBuns menu — smashed burgers, loaded fries, chicken and thick shakes, made fresh to order at every location.'],
        'locations'   => ['Locations | FriesNBuns', 'Find your nearest FriesNBuns — addresses, opening hours and directions for every smashed burger kitchen.'],
        'about'       => ['About Us | FriesNBuns', 'The FriesNBuns story — every patty smashed to order, fries twice-cooked, and shakes worth slowing down for.'],
        'offers'      => ["Offers & What's On | FriesNBuns", 'FriesNBuns deals and what\'s on — limited-time burgers, loaded fries offers and club specials.'],
        'franchising' => ['Franchising | FriesNBuns', 'Open your own FriesNBuns — franchising opportunities, support and what it takes to smash with us.'],
        'contact'     => ['Contact Us | FriesNBuns', 'Get in touch with FriesNBuns — questions, feedback, catering or franchising enquiries.'],
        'privacy'     => ['Privacy Policy | FriesNBuns', 'How FriesNBuns handles your personal data — our privacy policy in plain English.'],
        'terms'       => ['Terms & Conditions | FriesNBuns', 'FriesNBuns terms and conditions — website use, offers and promotions.'],
    ];

    public function index(Request $request)
    {
        $validKeys = array_keys($this->pages);

        foreach ($this->pages as $key => $label) {
            [$defaultTitle, $defaultDescription] = $this->defaults[$key];

            $record = PageSeo::firstOrCreate(
                ['page_key' => $key],
                [
                    'page_label'       => $label,
                    'meta_title'       => $defaultTitle,
                    'meta_description' => $defaultDescription,
                ]
            );

            // Backfill any empty fields on existing records with defaults.
            $record->page_label = $label;
            if (empty($record->meta_title)) {
                $record->meta_title = $defaultTitle;
            }
            if (empty($record->meta_description)) {
                $record->meta_description = $defaultDescription;
            }
            $record->save();
        }

        PageSeo::whereNotIn('page_key', $validKeys)->delete();

        if ($request->ajax()) {
            return DataTables::of(PageSeo::latest()->get())
                ->addIndexColumn()
                ->addColumn('image', fn($row) => $row->meta_image
                    ? '<img src="' . asset($row->meta_image) . '" class="img-thumbnail" style="max-width:80px;">'
                    : '-')
                ->addColumn('action', function ($row) {
                    return '
                        <div class="dropdown">
                            <button class="btn btn-soft-secondary btn-sm" type="button" data-bs-toggle="dropdown">
                                <i class="ri-more-fill align-middle"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <button class="dropdown-item EditBtn" data-id="' . $row->id . '">
                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                    </button>
                                </li>
                            </ul>
                        </div>';
                })
                ->rawColumns(['image', 'action'])
                ->make(true);
        }

        return spa('admin.page-seo.index');
    }

    public function edit($id)
    {
        return response()->json(PageSeo::findOrFail($id));
    }

    public function update(Request $request)
    {
        $request->validate([
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'meta_image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $pageSeo = PageSeo::findOrFail($request->id);
        $data    = $request->only(['meta_title', 'meta_description', 'meta_keywords']);

        if ($request->hasFile('meta_image')) {
            $path = public_path('uploads/page-seo/');
            if (!file_exists($path)) mkdir($path, 0755, true);

            if ($pageSeo->meta_image && file_exists(public_path($pageSeo->meta_image))) {
                unlink(public_path($pageSeo->meta_image));
            }

            $name = time() . '.webp';
            Image::make($request->file('meta_image'))
                ->resize(1200, 630, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('webp', 80)
                ->save($path . $name);

            $data['meta_image'] = 'uploads/page-seo/' . $name;
        }

        $pageSeo->update($data);
        return response()->json(['message' => 'Page SEO updated successfully']);
    }
}
