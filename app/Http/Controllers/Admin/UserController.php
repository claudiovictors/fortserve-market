<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::withCount(['orders', 'storeApplications'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($inner) => $inner->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->string('role')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $user->load(['store', 'orders', 'storeApplications', 'reviews']);

        return view('dashboard.admin.users.show', compact('user'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_SUPERADMIN, User::ROLE_SELLER, User::ROLE_CUSTOMER])],
        ]);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Não podes alterar o teu próprio papel.');
        }

        $user->update(['role' => $data['role']]);

        return back()->with('success', 'Papel do utilizador actualizado.');
    }

    public function toggleStatus(Request $request, User $user, NotificationService $notifications): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Não podes suspender a tua própria conta.');
        }

        $user->update(['status' => $user->status === 'active' ? 'suspended' : 'active']);

        $notifications->notifyUser(
            $user,
            $user->status === 'active' ? 'Conta reactivada' : 'Conta suspensa',
            $user->status === 'active'
                ? 'A tua conta foi reactivada. Já podes voltar a utilizar a plataforma.'
                : 'A tua conta foi suspensa. Contacta o suporte para mais informações.',
            route('home.index'),
            'bi-person-check',
        );

        return back()->with('success', 'Estado da conta actualizado.');
    }
}
