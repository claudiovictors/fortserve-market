<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\StoreApplication;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StoreApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = StoreApplication::with(['user', 'category'])
            ->when($request->filled('q'), fn ($q) => $q->where('store_name', 'like', '%'.$request->string('q').'%')->orWhere('owner_name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = StoreApplication::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard.admin.applications.index', compact('applications', 'counts'));
    }

    public function show(StoreApplication $application): View
    {
        $application->load(['user', 'store', 'category', 'reviewer']);

        return view('dashboard.admin.applications.show', compact('application'));
    }

    public function document(StoreApplication $application, string $type): StreamedResponse
    {
        $path = match ($type) {
            'photo' => $application->photo_path,
            'document' => $application->document_path,
            default => null,
        };

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    public function approve(Request $request, StoreApplication $application, NotificationService $notifications): RedirectResponse
    {
        abort_unless($application->isPending(), 403);

        DB::transaction(function () use ($request, $application) {
            $store = $application->store ?: Store::create([
                'user_id' => $application->user_id,
                'name' => $application->store_name,
                'slug' => Store::uniqueSlug($application->store_name),
                'status' => Store::STATUS_PENDING,
            ]);

            $store->update([
                'category_id' => $application->category_id,
                'name' => $application->store_name,
                'description' => $application->store_description,
                'phone' => $application->business_phone,
                'email' => $application->business_email,
                'province' => $application->province,
                'municipality' => $application->municipality,
                'address' => $application->store_address,
                'logo' => $application->logo_path ?: $store->logo,
                'banner' => $application->banner_path ?: $store->banner,
                'status' => Store::STATUS_APPROVED,
                'rejection_reason' => null,
                'reviewed_by' => $request->user()->id,
                'approved_at' => now(),
                'suspended_at' => null,
            ]);

            $application->update([
                'store_id' => $store->id,
                'status' => StoreApplication::STATUS_APPROVED,
                'rejection_reason' => null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            $application->user->update(['role' => User::ROLE_SELLER]);
        });

        $notifications->notifyUser(
            $application->user,
            'Loja aprovada',
            'Parabéns! A tua loja “'.$application->store_name.'” foi aprovada. Já podes publicar produtos.',
            route('seller.dashboard'),
            'bi-badge-check',
        );

        return redirect()->route('admin.store-applications.index')->with('success', 'Pedido aprovado e loja activada.');
    }

    public function reject(Request $request, StoreApplication $application, NotificationService $notifications): RedirectResponse
    {
        abort_unless($application->isPending(), 403);

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $application, $data) {
            $application->update([
                'status' => StoreApplication::STATUS_REJECTED,
                'rejection_reason' => $data['rejection_reason'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            $application->store?->update([
                'status' => Store::STATUS_REJECTED,
                'rejection_reason' => $data['rejection_reason'],
            ]);
        });

        $notifications->notifyUser(
            $application->user,
            'Pedido de loja rejeitado',
            'O pedido da loja “'.$application->store_name.'” foi rejeitado. Motivo: '.$data['rejection_reason'],
            route('store-application.status'),
            'bi-x-circle',
        );

        return redirect()->route('admin.store-applications.index')->with('success', 'Pedido rejeitado.');
    }
}
