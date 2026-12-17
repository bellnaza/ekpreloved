@props(['condition'])
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-medium leading-none '.$condition->badgeClasses()]) }}
      title="{{ $condition->description() }}">{{ $condition->label() }}</span>
