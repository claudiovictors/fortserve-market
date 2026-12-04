<div class="gallery">
    <div class="gallery__thumbs">
        @foreach ($product['images'] as $i => $img)
            <button type="button"
                    class="gallery__thumb {{ $i === 0 ? 'is-active' : '' }}"
                    data-gallery-thumb="{{ asset($img) }}"
                    aria-label="Ver imagem {{ $i + 1 }}">
                <img src="{{ asset($img) }}" alt="" loading="lazy">
            </button>
        @endforeach
    </div>

    <div class="gallery__main" data-gallery-main>
        <img id="galleryImage" src="{{ asset($product['images'][0]) }}" alt="{{ $product['title'] }}">
        @if ($discount)
            <span class="product__discount">-{{ $discount }}%</span>
        @endif
    </div>
</div>