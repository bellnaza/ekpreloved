<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\NewContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

final class PageController extends Controller
{
    public function show(string $slug): View|RedirectResponse
    {
        if ($slug === 'contact') {
            return redirect()->route('contact');
        }

        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.info.show', ['page' => $page]);
    }

    public function contact(): View
    {
        return view('pages.info.contact', [
            'whatsapp' => Setting::get('contact_whatsapp'),
            'email' => Setting::get('contact_email'),
            'instagram' => Setting::get('instagram_url'),
        ]);
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['prohibited'], // honeypot
        ]);

        $message = ContactMessage::create($data);
        Notification::send(User::where('is_admin', true)->get(), new NewContactMessage($message));

        return back()->with('success', 'Thanks! We usually reply within 1 working day.');
    }
}
