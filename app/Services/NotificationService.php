<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\MarketplaceNotification;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function notifyAdmins(string $title, string $message, ?string $url = null, string $icon = 'bi-shield-check'): void
    {
        $admins = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_SUPERADMIN])->get();

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new MarketplaceNotification($title, $message, $url, $icon));
        }
    }

    public function notifyUser(User $user, string $title, string $message, ?string $url = null, string $icon = 'bi-bell'): void
    {
        $user->notify(new MarketplaceNotification($title, $message, $url, $icon));
    }
}
