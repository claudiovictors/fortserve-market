@props(['status' => 'pending', 'label' => null])

@php
    $map = [
        // lojas / pedidos de loja
        'pending' => ['label' => 'Em análise', 'tone' => 'warning'],
        'approved' => ['label' => 'Aprovado', 'tone' => 'success'],
        'rejected' => ['label' => 'Rejeitado', 'tone' => 'danger'],
        'suspended' => ['label' => 'Suspenso', 'tone' => 'danger'],
        // produtos
        'active' => ['label' => 'Activo', 'tone' => 'success'],
        'draft' => ['label' => 'Rascunho', 'tone' => 'muted'],
        'inactive' => ['label' => 'Inactivo', 'tone' => 'muted'],
        // encomendas
        'confirmed' => ['label' => 'Confirmado', 'tone' => 'info'],
        'processing' => ['label' => 'Em preparação', 'tone' => 'info'],
        'shipped' => ['label' => 'Enviado', 'tone' => 'info'],
        'delivered' => ['label' => 'Entregue', 'tone' => 'success'],
        'cancelled' => ['label' => 'Cancelado', 'tone' => 'danger'],
        // pagamentos
        'paid' => ['label' => 'Pago', 'tone' => 'success'],
        'failed' => ['label' => 'Falhado', 'tone' => 'danger'],
        'refunded' => ['label' => 'Reembolsado', 'tone' => 'muted'],
        // utilizadores
        'admin' => ['label' => 'Administrador', 'tone' => 'info'],
        'superadmin' => ['label' => 'Super Administrador', 'tone' => 'info'],
        'seller' => ['label' => 'Vendedor', 'tone' => 'warning'],
        'customer' => ['label' => 'Cliente', 'tone' => 'muted'],
    ];

    $meta = $map[$status] ?? ['label' => ucfirst($status), 'tone' => 'muted'];
@endphp

<span class="status status--{{ $meta['tone'] }}">
    <span class="status__dot"></span>
    {{ $label ?? $meta['label'] }}
</span>
