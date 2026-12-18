<?php

namespace App\Http\Controllers;

use App\Enums\SellerStatus;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\NewSellerApplication;
use App\Support\Malaysia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class SellController extends Controller
{
    /** Public "Sell with EK" page. Approved sellers go straight to their dashboard. */
    public function landing(Request $request): View|RedirectResponse
    {
        if (! Setting::marketplaceOn()) {
            $whatsapp = preg_replace('/\D/', '', (string) Setting::get('contact_whatsapp'));

            return view('pages.sell.to-ek', ['whatsapp' => $whatsapp ? preg_replace('/^0/', '60', $whatsapp) : null]);
        }

        if ($request->user()?->isApprovedSeller()) {
            return redirect()->route('seller.dashboard');
        }

        return view('pages.sell.landing', [
            'profile' => $request->user()?->sellerProfile,
            'commission' => Setting::get('commission_rate'),
            'minimum' => Setting::get('payout_minimum'),
        ]);
    }

    public function apply(Request $request): View|RedirectResponse
    {
        if (! Setting::marketplaceOn()) {
            return redirect()->route('sell');
        }

        if ($request->user()->sellerProfile) {
            return redirect()->route('sell');
        }

        return view('pages.sell.apply', ['states' => Malaysia::STATES, 'banks' => self::BANKS]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if(! Setting::marketplaceOn() || $user->sellerProfile !== null, 403);

        $data = $request->validate([
            'shop_name' => ['required', 'string', 'min:3', 'max:40', Rule::unique('seller_profiles', 'shop_name')],
            'bio' => ['nullable', 'string', 'max:500'],
            'phone' => ['required', 'regex:/^[0-9+\s-]{9,20}$/'],
            'pickup_state' => ['required', Rule::in(Malaysia::STATES)],
            'bank_name' => ['required', Rule::in(self::BANKS)],
            'bank_account_name' => ['required', 'string', 'max:100'],
            'bank_account_no' => ['required', 'regex:/^[0-9 -]{6,20}$/'],
            'agree' => ['accepted'],
        ], ['agree.accepted' => 'Please agree to the seller rules to continue.']);

        $user->forceFill(['phone' => $data['phone']])->save();
        $profile = $user->sellerProfile()->create([
            'shop_name' => $data['shop_name'],
            'username' => str($data['shop_name'])->slug()->append('-'.$user->id)->toString(),
            'bio' => $data['bio'] ?? null,
            'pickup_state' => $data['pickup_state'],
            'bank_name' => $data['bank_name'],
            'bank_account_name' => $data['bank_account_name'],
            'bank_account_no' => preg_replace('/\D/', '', $data['bank_account_no']),
        ]);
        $profile->forceFill(['status' => SellerStatus::Pending])->save();

        Notification::send(User::where('is_admin', true)->get(), new NewSellerApplication($profile));

        return redirect()->route('sell')->with('success', 'Application sent! We’ll email you within 1–2 working days.');
    }

    public const BANKS = [
        'Maybank', 'CIMB Bank', 'Public Bank', 'RHB Bank', 'Hong Leong Bank', 'AmBank', 'Bank Islam', 'Bank Rakyat',
        'BSN', 'Alliance Bank', 'Affin Bank', 'Bank Muamalat', 'OCBC Bank', 'UOB', 'HSBC', 'Standard Chartered',
        'Agrobank', 'MBSB Bank', 'Al Rajhi Bank', 'GXBank', 'Boost Bank', 'AEON Bank',
    ];
}
