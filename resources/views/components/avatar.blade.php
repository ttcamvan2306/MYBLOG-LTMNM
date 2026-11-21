@props(['user' => null, 'size' => 'w-8 h-8', 'text' => 'text-[14px]'])
@if ($user?->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" {{ $attributes->merge(['class' => "$size rounded-full object-cover shrink-0"]) }}>
@else
    <div {{ $attributes->merge(['class' => "$size rounded-full bg-primary text-on-primary flex items-center justify-center font-semibold shrink-0 $text"]) }}>
        {{ $user?->initials ?? '?' }}
    </div>
@endif
