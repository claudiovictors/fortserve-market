@extends('layouts.dashboard')

@section('title', 'Avaliações')

@section('content')
    @php
        $stars = function (int $rating) {
            $html = '';
            for ($i = 1; $i <= 5; $i++) {
                $html .= '<i class="bi ' . ($i <= $rating ? 'bi-star-fill' : 'bi-star') . '"></i>';
            }
            return new \Illuminate\Support\HtmlString($html);
        };
    @endphp

    <x-dashboard.page-head title="Avaliações" subtitle="Modera as opiniões publicadas sobre os produtos." />

    <div class="dash-card">
        <div class="dash-card__head">
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="filter-bar">
                <div class="dash-search filter-search">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar comentário...">
                </div>

                <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="">Todos os estados</option>
                    @foreach (['approved' => 'Aprovadas', 'pending' => 'Pendentes', 'rejected' => 'Rejeitadas'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit" class="dash-btn dash-btn--outline dash-btn--sm">Filtrar</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Cliente</th>
                        <th>Avaliação</th>
                        <th>Estado</th>
                        <th>Data</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>
                                <div class="cell-title">
                                    <img src="{{ $review->product?->image_url ?? asset('assets/products/img-1.webp') }}"
                                         alt="{{ $review->product?->name }}" class="thumb">
                                    <span>
                                        <strong>{{ $review->product?->name ?? 'Produto removido' }}</strong>
                                        <small>{{ $review->store?->name }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="cell-title">
                                    <strong>{{ $review->user?->name ?? 'Cliente' }}</strong>
                                    <small>{{ $review->user?->email }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="dash-stars">{{ $stars($review->rating) }}</span>
                                @if ($review->title)
                                    <div class="cell-muted">{{ $review->title }}</div>
                                @endif
                            </td>
                            <td><x-dashboard.status-badge :status="$review->status" /></td>
                            <td class="cell-nowrap">{{ $review->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="table-actions">
                                    <button type="button" class="dash-btn dash-btn--outline dash-btn--sm" data-review-toggle="{{ $review->id }}">Ver</button>
                                </div>
                            </td>
                        </tr>
                        <tr class="review-detail-row" id="review-{{ $review->id }}" hidden>
                            <td colspan="6">
                                <div class="review-detail">
                                    <p>{{ $review->comment }}</p>

                                    @if ($review->seller_reply)
                                        <div class="review-reply">
                                            <strong><i class="bi bi-arrow-return-right"></i> Resposta do vendedor</strong>
                                            <p>{{ $review->seller_reply }}</p>
                                        </div>
                                    @endif

                                    <div class="table-actions">
                                        @foreach (['approved' => 'Aprovar', 'pending' => 'Pendente', 'rejected' => 'Rejeitar'] as $value => $label)
                                            @if ($review->status !== $value)
                                                <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ $value }}">
                                                    <button type="submit" class="dash-btn dash-btn--outline dash-btn--sm">{{ $label }}</button>
                                                </form>
                                            @endif
                                        @endforeach

                                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                                              onsubmit="return confirm('Eliminar esta avaliação?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dash-btn dash-btn--danger dash-btn--sm">Eliminar</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="dash-table__empty">Nenhuma avaliação encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 0 18px 18px">
            <x-dashboard.pagination :paginator="$reviews" />
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-review-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                var row = document.getElementById('review-' + button.dataset.reviewToggle);
                if (!row) return;
                row.hidden = !row.hidden;
                button.textContent = row.hidden ? 'Ver' : 'Fechar';
            });
        });
    </script>
@endpush
