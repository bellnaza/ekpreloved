<tr>
<td>
<table class="footer" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="content-cell" align="center">
<img src="{{ asset('images/logo-light.png') }}" alt="EK Preloved" width="104" height="36" style="height: 36px; width: auto; margin-bottom: 10px;">
<p class="footer-tagline">Loved once, loved again.</p>
{{ Illuminate\Mail\Markdown::parse($slot) }}
<p class="footer-social">@foreach (\App\Models\Setting::socialLinks() as $icon => $link)<a href="{{ $link['url'] }}" class="footer-social-icon" title="EK Preloved on {{ $link['label'] }}"><img src="{{ asset('images/social/'.$icon.'.png') }}" alt="{{ $link['label'] }}" width="22" height="22" style="width: 22px; height: 22px; display: inline-block; vertical-align: middle;"></a>@endforeach<br><span>@ekpreloved</span></p>
<p><a href="{{ route('shop.index') }}">Shop</a> &nbsp;·&nbsp; <a href="{{ route('sell') }}">{{ \App\Models\Setting::marketplaceOn() ? 'Sell with us' : 'Sell to us' }}</a> &nbsp;·&nbsp; <a href="{{ route('contact') }}">Contact</a></p>
</td>
</tr>
</table>
</td>
</tr>
