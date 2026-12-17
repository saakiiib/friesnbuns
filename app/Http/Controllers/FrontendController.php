<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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

        $this->seo('home', 'FriesNBuns | Smashed Burgers & Loaded Fries');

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

        $this->seo('menu', 'Menu | FriesNBuns', 'Explore the FriesNBuns menu — smashed burgers, loaded fries, chicken and thick shakes, made fresh to order at every location.');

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

        $this->seo('locations', 'Locations | FriesNBuns', 'Find your nearest FriesNBuns — addresses, opening hours and directions for every smashed burger kitchen.');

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

        $this->seo('about', 'About Us | FriesNBuns', 'The FriesNBuns story — every patty smashed to order, fries twice-cooked, and shakes worth slowing down for.');

        return spa('frontend.about', compact('stats', 'values'));
    }

    public function offers()
    {
        $offers = Offer::active()->get();
        $testimonials = Testimonial::active()->take(3)->get();

        $this->seo('offers', 'Offers & What\'s On | FriesNBuns', 'FriesNBuns deals and what\'s on — limited-time burgers, loaded fries offers and club specials.');

        return spa('frontend.offers', compact('offers', 'testimonials'));
    }

    public function franchising()
    {
        $this->seo('franchising', 'Franchising | FriesNBuns', 'Open your own FriesNBuns — franchising opportunities, support and what it takes to smash with us.');

        return spa('frontend.franchising');
    }

    /**
     * Generate a simple math question for the contact form.
     * The answer is kept only in the server session (never in the page),
     * and is one-time use — regenerated after every submit attempt.
     */
    private function makeMathQuestion(): string
    {
        $op = ['+', '-', '×'][random_int(0, 2)];

        if ($op === '×') {
            $a = random_int(2, 9);
            $b = random_int(2, 9);
            $answer = $a * $b;
        } elseif ($op === '-') {
            $a = random_int(5, 15);
            $b = random_int(2, $a - 1);
            $answer = $a - $b;
        } else {
            $a = random_int(2, 15);
            $b = random_int(2, 15);
            $answer = $a + $b;
        }

        session(['contact_math_answer' => $answer]);

        return "{$a} {$op} {$b}";
    }

    public function contact()
    {
        $locations = Location::active()->get();
        $mathQuestion = $this->makeMathQuestion();

        $this->seo('contact', 'Contact Us | FriesNBuns', 'Get in touch with FriesNBuns — questions, feedback, catering or franchising enquiries.');

        return spa('frontend.contact', compact('locations', 'mathQuestion'));
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
            'math_answer' => 'required|integer',
        ], [
            'math_answer.required' => 'Please answer the quick math question.',
            'math_answer.integer' => 'Please enter a number for the math question.',
        ]);

        // One-time check against the server-side session answer.
        $expected = session('contact_math_answer');
        session()->forget('contact_math_answer');

        if ($expected === null || (int) $validated['math_answer'] !== (int) $expected) {
            $question = $this->makeMathQuestion();
            $error = 'Incorrect answer to the quick math question. Please try again.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => $error,
                    'errors' => ['math_answer' => [$error]],
                    'math_question' => $question,
                ], 422);
            }

            return redirect()->back()->withErrors(['math_answer' => $error])->withInput();
        }

        // Honeypot (checked AFTER the math answer): humans never see/fill
        // this field, bots fill everything. Pretend success, save nothing.
        if (!empty($request->input('url'))) {
            $question = $this->makeMathQuestion();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Thanks — your message has been sent. We will get back to you shortly.', 'math_question' => $question]);
            }

            return redirect()->back()->with('success', 'Thanks — your message has been sent.');
        }

        unset($validated['math_answer']);
        $contactMessage = ContactMessage::create($validated);
        $this->sendContactEmail($contactMessage);

        $question = $this->makeMathQuestion();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Thanks — your message has been sent. We will get back to you shortly.', 'math_question' => $question]);
        }

        return redirect()->back()->with('success', 'Thanks — your message has been sent.');
    }

    /**
     * Email the contact message to the company inbox — but only when mail
     * is properly configured in .env (real mailer + host set). Otherwise
     * silently skip: the message is already saved in the database.
     * Never throws — a mail failure must not break the form submission.
     */
    private function sendContactEmail(ContactMessage $message): void
    {
        try {
            $mailer = config('mail.default');

            // Not really configured (defaults): log/array/null mailers or no SMTP host.
            if (! $mailer || in_array($mailer, ['log', 'array', 'null'], true)) {
                return;
            }

            if ($mailer === 'smtp' && empty(config('mail.mailers.smtp.host'))) {
                return;
            }

            $to = config('mail.contact_to');

            if (empty($to) || ! filter_var($to, FILTER_VALIDATE_EMAIL)) {
                return;
            }

            Mail::to($to)->send(new ContactMessageMail($message));
        } catch (\Throwable $e) {
            Log::warning('Contact form email failed: '.$e->getMessage());
        }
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

        $this->seo('privacy', 'Privacy Policy | FriesNBuns', 'How FriesNBuns handles your personal data — our privacy policy in plain English.');

        return spa('frontend.page', ['title' => 'Privacy Policy', 'body' => $company?->privacy_policy]);
    }

    public function terms()
    {
        $company = CompanyDetails::first();

        $this->seo('terms', 'Terms & Conditions | FriesNBuns', 'FriesNBuns terms and conditions — website use, offers and promotions.');

        return spa('frontend.page', ['title' => 'Terms & Conditions', 'body' => $company?->terms_and_conditions]);
    }

    private function seo($pageKey = null, $title = null, $description = null, $keywords = null, $image = null)
    {
        $company = CompanyDetails::first();

        $pageSeo = $pageKey ? PageSeo::where('page_key', $pageKey)->first() : null;

        // Admin Page SEO (when filled) wins over the code fallback,
        // which wins over the global company defaults.
        $title = $pageSeo?->meta_title ?: $title ?: $company?->meta_title;

        $description = $pageSeo?->meta_description ?: $description ?: $company?->meta_description;

        $keywords = $pageSeo?->meta_keywords ?: $keywords ?: $company?->meta_keywords;

        $image = $image ?: ($pageSeo?->meta_image
            ? asset($pageSeo->meta_image)
            : ($company?->meta_og_image
                ? asset('uploads/company/meta/' . $company->meta_og_image)
                : asset('resources/frontend/img/og-image.png')));

        OpenGraph::setUrl(url()->current());
        OpenGraph::setType('website');
        OpenGraph::setSiteName($company?->company_name ?? config('app.name'));
        Twitter::setType('summary_large_image');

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
