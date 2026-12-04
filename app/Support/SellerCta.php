<?php

namespace App\Support;

use App\Models\User;

/**
 * Resolve o destino real do convite para vender, de acordo com o estado
 * de autenticação e da loja/candidatura do utilizador.
 */
class SellerCta
{
    /**
     * @return array{state: string, url: string, label: string, hint: string}
     */
    public static function for(?User $user): array
    {
        if (! $user) {
            return [
                'state' => 'guest',
                'url' => route('login'),
                'label' => 'Abrir uma loja',
                'hint' => 'Inicia sessão ou cria uma conta para começar a candidatura.',
            ];
        }

        if ($user->hasApprovedStore()) {
            return [
                'state' => 'approved',
                'url' => route('seller.dashboard'),
                'label' => 'Ir para a minha loja',
                'hint' => 'A tua loja está aprovada e pronta a receber produtos.',
            ];
        }

        if ($user->latestStoreApplication?->isPending()) {
            return [
                'state' => 'pending',
                'url' => route('store-application.status'),
                'label' => 'Acompanhar candidatura',
                'hint' => 'A tua candidatura está em análise.',
            ];
        }

        return [
            'state' => 'new',
            'url' => route('store-application.create'),
            'label' => 'Abrir uma loja',
            'hint' => 'Apresenta o teu negócio e acompanha a candidatura.',
        ];
    }
}
