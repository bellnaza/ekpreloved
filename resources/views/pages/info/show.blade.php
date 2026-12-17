@php
    // Pages are written by the admin in the rich-text editor. Keep formatting tags only and
    // strip anything that could run script, as a safety net if an admin account is ever misused.
    $allowed = '<p><br><h2><h3><h4><strong><b><em><i><u><a><ul><ol><li><blockquote><hr><table><thead><tbody><tr><th><td>';
    $body = strip_tags((string) $page->body, $allowed);
    $body = preg_replace('/\s(on\w+|style)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $body);
    $body = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/i', 'href="#"', $body);
@endphp
<x-layouts.app :title="$page->meta_title ?: $page->title" :description="$page->meta_description">
    <article class="container-page max-w-3xl pt-8 md:pt-14">
        <p class="text-sm text-ink-muted"><a href="{{ route('home') }}" class="hover:text-brand">Home</a> / {{ $page->title }}</p>
        <h1 class="mt-2 text-4xl text-ink md:text-5xl">{{ $page->title }}</h1>
        <div class="prose-ek mt-8">{!! $body !!}</div>
        <p class="mt-10 text-xs text-ink-muted">Last updated {{ $page->updated_at->format('j F Y') }}</p>
    </article>
</x-layouts.app>
