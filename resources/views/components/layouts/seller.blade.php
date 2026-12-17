@props(['title'])
<x-layouts.account :title="$title" :links="[
    ['seller.dashboard', 'Seller home', 'home'], ['seller.listings', 'My listings', 'tag'], ['seller.sales', 'Sales to ship', 'truck'],
    ['seller.earnings', 'Earnings', 'wallet'], ['account', 'My account', 'user'],
]">{{ $slot }}</x-layouts.account>
