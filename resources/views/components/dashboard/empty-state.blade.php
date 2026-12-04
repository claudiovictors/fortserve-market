@props(['items' => []])
@if (! empty($items))
    <ul class="empty-list">
        @foreach ($items as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
@endif
