{{-- Variáveis: $title, $text, $items = [['icon' => 'bi-...', 'text' => '...'], ...] --}}
<aside class="auth__aside" aria-hidden="true">
    <span class="auth__aside-icon"><i class="bi bi-bag-heart"></i></span>

    <div>
        <h2>{{ $title }}</h2>
        <p>{{ $text }}</p>
    </div>

    <ul class="auth__perks">
        @foreach ($items as $item)
            <li>
                <span><i class="bi {{ $item['icon'] }}"></i></span>
                {{ $item['text'] }}
            </li>
        @endforeach
    </ul>
</aside>