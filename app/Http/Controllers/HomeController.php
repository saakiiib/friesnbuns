<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Location;
use App\Models\MenuItem;
use App\Models\NewsletterSubscriber;
use App\Models\Offer;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    public function dashboard()
    {
        if (Auth::check()) {
            $user = auth()->user();

            if ($user->user_type == '1') {
                return redirect()->route('admin.dashboard');
            } else if ($user->user_type == '0') {
                return redirect()->route('user.dashboard');
            }
        } else {
            return redirect()->route('login');
        }
    }

    public function adminHome()
    {
        $stats = [
            'locations' => Location::count(),
            'menuItems' => MenuItem::count(),
            'offers' => Offer::count(),
            'testimonials' => Testimonial::count(),
            'subscribers' => NewsletterSubscriber::count(),
            'messages' => ContactMessage::count(),
        ];

        $latestMessages = ContactMessage::latest()->take(5)->get();
        $latestSubscribers = NewsletterSubscriber::latest()->take(5)->get();

        return spa('admin.pages.dashboard', compact('stats', 'latestMessages', 'latestSubscribers'));
    }

    public function userHome()
    {
        return 'user';
    }
}