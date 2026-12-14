<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CompanyDetails;
use App\Models\ContactMessage;
use App\Models\Location;
use App\Models\MenuItem;
use App\Models\NewsletterSubscriber;
use App\Models\Offer;
use App\Models\PageSeo;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use OpenGraph;
use SEOMeta;
use Twitter;

class FrontendController extends Controller
{
    public function index()
    {
        $featuredItems = MenuItem::active()->with('category')
            ->where('is_featured', 1)->orderBy('sort_order')->take(8)->get();

        $categories = Category::where('status', 1)->whereNull('parent_id')
            ->withCount('menuItems')->orderBy('name')->get();

        $locations = Location::active()->take(4)->get();
        $offers = Offer::active()->take(3)->get();
        $testimonials = Testimonial::active()->take(4)->get();

        $this->seo(null, 'FriesNBuns | Smashed Burgers & Loaded Fries');

        return spa('frontend.index', compact(
            'featuredItems', 'categories', 'locations', 'offers', 'testimonials'
        ));
    }

    public function menu(Request $request)
    {
        $categories = Category::where('status', 1)->whereNull('parent_id')
            ->whereHas('menuItems', fn ($q) => $q->where('status', 1))
            ->orderBy('name')->get();

        $itemsQuery = MenuItem::active()->with('category');

        if ($categorySlug = $request->input('category')) {
            $itemsQuery->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($search = trim($request->input('search', ''))) {
            $itemsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $items = $itemsQuery->orderBy('sort_order')->orderBy('name')->get();

        $this->seo('menu', 'Menu | FriesNBuns');

        return spa('frontend.menu', compact('items', 'categories'));
    }

    public function menuItem(MenuItem $menuItem)
    {
        $menuItem->load('category');

        $related = MenuItem::active()->with('category')
            ->when($menuItem->category_id, fn ($q) => $q->where('category_id', $menuItem->category_id))
            ->where('id', '!=', $menuItem->id)
            ->orderBy('sort_order')->take(3)->get();

        $this->seo(null, $menuItem->name . ' | FriesNBuns', $menuItem->description);

        return spa('frontend.menu-show', compact('menuItem', 'related'));
    }

    public function locations()
    {
        $locations = Location::active()->get();

        $this->seo('locations', 'Locations | FriesNBuns');

        return spa('frontend.locations', compact('locations'));
    }

    public function location(Location $location)
    {
        $otherLocations = Location::active()->where('id', '!=', $location->id)->take(3)->get();

        $this->seo(null, $location->name . ' | FriesNBuns Locations', $location->description);

        return spa('frontend.location-show', compact('location', 'otherLocations'));
    }

    public function about()
    {
        $locationCount = Location::active()->count();
        $itemCount = MenuItem::active()->count();

        $stats = [
            ['label' => 'Locations & growing', 'value' => $locationCount > 0 ? $locationCount . '+' : '10+'],
            ['label' => 'Menu favourites', 'value' => $itemCount > 0 ? $itemCount . '+' : '30+'],
            ['label' => 'Patties smashed fresh daily', 'value' => '100%'],
            ['label' => 'Fries, twice-cooked', 'value' => '2x'],
        ];

        $values = [
            ['icon' => 'bi bi-fire', 'title' => 'Smashed to order', 'text' => 'Every patty is smashed on the grill when you order, so the edges go crispy and caramelised while the centre stays juicy.'],
            ['icon' => 'bi bi-egg-fried', 'title' => 'Fries worth the trip', 'text' => 'Hand-cut and twice-cooked for a fluffy middle and proper crunch — plain, loaded or drowned in cheese sauce.'],
            ['icon' => 'bi bi-shop', 'title' => 'Made for hanging out', 'text' => 'Dine-in booths, counter seats and terraces. Come for a quick smash burger, stay for a shake.'],
            ['icon' => 'bi bi-heart', 'title' => 'Something for everyone', 'text' => 'Beef, chicken, vegan and veggie — plus halal options at selected locations. Check your local page.'],
        ];

        $this->seo('about');

        return spa('frontend.about', compact('stats', 'values'));
    }

    public function offers()
    {
        $offers = Offer::active()->get();
        $testimonials = Testimonial::active()->take(3)->get();

        $this->seo('offers', 'Offers & What\'s On | FriesNBuns');

        return spa('frontend.offers', compact('offers', 'testimonials'));
    }

    public function franchising()
    {
        $this->seo(null, 'Franchising | FriesNBuns');

        return spa('frontend.franchising');
    }

    public function contact()
    {
        $locations = Location::active()->get();

        $this->seo('contact');

        return spa('frontend.contact', compact('locations'));
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        ContactMessage::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Thanks — your message has been sent. We will get back to you shortly.']);
        }

        return redirect()->back()->with('success', 'Thanks — your message has been sent.');
    }

    public function newsletterStore(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => $validated['email']],
            ['status' => 1]
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'You\'re in the club — check your inbox for tasty offers.']);
        }

        return redirect()->back()->with('success', 'You\'re in the club — welcome to FriesNBuns.');
    }

    public function privacy()
    {
        $company = CompanyDetails::first();

        $this->seo(null, 'Privacy Policy | FriesNBuns');

        return spa('frontend.page', ['title' => 'Privacy Policy', 'body' => $company?->privacy_policy]);
    }

    public function terms()
    {
        $company = CompanyDetails::first();

        $this->seo(null, 'Terms & Conditions | FriesNBuns');

        return spa('frontend.page', ['title' => 'Terms & Conditions', 'body' => $company?->terms_and_conditions]);
    }

    private function seo($pageKey = null, $title = null, $description = null, $keywords = null, $image = null)
    {
        $company = CompanyDetails::first();

        $pageSeo = $pageKey ? PageSeo::where('page_key', $pageKey)->first() : null;

        $title = $title ?: ($pageSeo?->meta_title ?: $company?->meta_title);

        $description = $description ?: ($pageSeo?->meta_description ?: $company?->meta_description);

        $keywords = $keywords ?: ($pageSeo?->meta_keywords ?: $company?->meta_keywords);

        $image = $image ?: ($pageSeo?->meta_image ? asset($pageSeo->meta_image) : ($company?->meta_image ? asset('uploads/company/meta/' . $company->meta_image) : null));

        if ($title) {
            SEOMeta::setTitle($title);
            OpenGraph::setTitle($title);
            Twitter::setTitle($title);
        }

        if ($description) {
            SEOMeta::setDescription($description);
            OpenGraph::setDescription($description);
            Twitter::setDescription($description);
        }

        if ($keywords) {
            SEOMeta::setKeywords($keywords);
        }

        if ($image) {
            OpenGraph::addImage($image);
            Twitter::setImage($image);
        }
    }
}
