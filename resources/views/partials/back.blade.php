@php
    $path = request()->path();

    if (str_starts_with($path, 'admin')) {
        $target = 'admin.dashboard';
    } elseif (auth()->check()) {
        $target = 'profile';
    } else {
        $target = 'home';
    }

    // Принудительное переопределение: @include('partials.back', ['to' => 'home'])
    $target = $to ?? $target;
@endphp

<a href="{{ route($target) }}" class="btn-back">← Назад</a>