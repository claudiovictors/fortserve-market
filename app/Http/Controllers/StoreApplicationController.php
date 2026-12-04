<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\Category;
use App\Models\Store;
use App\Models\StoreApplication;
use App\Services\NotificationService;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StoreApplicationController extends Controller
{
    public function __construct(
        private readonly UploadService $uploads,
        private readonly NotificationService $notifications,
    ) {
    }

    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasApprovedStore()) {
            return redirect()->route('seller.dashboard');
        }

        $application = $user->latestStoreApplication;

        if ($application?->isPending()) {
            return redirect()->route('store-application.status');
        }

        $categories = Category::active()->orderBy('sort_order')->get();

        return view('dashboard.store-application.create', compact('application', 'categories'));
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $existing = $user->latestStoreApplication;

        if ($existing?->isPending()) {
            return redirect()->route('store-application.status');
        }

        if (! $request->hasFile('photo') && ! $existing?->photo_path) {
            throw ValidationException::withMessages(['photo' => 'A fotografia do responsável é obrigatória.']);
        }

        if (! $request->hasFile('document') && ! $existing?->document_path) {
            throw ValidationException::withMessages(['document' => 'A cópia do documento é obrigatória.']);
        }

        $application = DB::transaction(function () use ($request, $data, $user, $existing) {
            $store = Store::firstOrNew(['user_id' => $user->id]);

            $store->fill([
                'category_id' => $data['category_id'],
                'name' => $data['store_name'],
                'description' => $data['store_description'],
                'phone' => $data['business_phone'],
                'email' => $data['business_email'],
                'province' => $data['province'],
                'municipality' => $data['municipality'],
                'address' => $data['store_address'],
                'status' => Store::STATUS_PENDING,
                'rejection_reason' => null,
                'reviewed_by' => null,
                'approved_at' => null,
                'suspended_at' => null,
            ]);

            if (blank($store->slug)) {
                $store->slug = Store::uniqueSlug($data['store_name']);
            }

            if ($request->hasFile('logo')) {
                $this->uploads->deletePublic($store->logo);
                $store->logo = $this->uploads->storePublic($request->file('logo'), 'stores/logos');
            }

            if ($request->hasFile('banner')) {
                $this->uploads->deletePublic($store->banner);
                $store->banner = $this->uploads->storePublic($request->file('banner'), 'stores/banners');
            }

            $store->save();

            $application = $existing ?: new StoreApplication(['user_id' => $user->id]);
            $application->fill([
                'user_id' => $user->id,
                'store_id' => $store->id,
                'category_id' => $data['category_id'],
                'applicant_type' => $data['applicant_type'],
                'owner_name' => $data['owner_name'],
                'document_type' => $data['document_type'],
                'document_number' => strtoupper($data['document_number']),
                'store_name' => $data['store_name'],
                'store_description' => $data['store_description'],
                'business_phone' => $data['business_phone'],
                'business_email' => $data['business_email'],
                'province' => $data['province'],
                'municipality' => $data['municipality'],
                'store_address' => $data['store_address'],
                'logo_path' => $store->logo,
                'banner_path' => $store->banner,
                'terms_accepted' => true,
                'terms_accepted_at' => now(),
                'status' => StoreApplication::STATUS_PENDING,
                'rejection_reason' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'submitted_at' => now(),
            ]);

            if ($request->hasFile('photo')) {
                $this->uploads->deletePrivate($application->photo_path);
                $application->photo_path = $this->uploads->storePrivate($request->file('photo'), 'store-applications/'.$user->id);
            }

            if ($request->hasFile('document')) {
                $this->uploads->deletePrivate($application->document_path);
                $application->document_path = $this->uploads->storePrivate($request->file('document'), 'store-applications/'.$user->id);
            }

            $application->save();

            return $application;
        });

        $this->notifications->notifyAdmins(
            'Novo pedido de abertura de loja',
            $user->name.' submeteu o pedido para a loja “'.$application->store_name.'”.',
            route('admin.store-applications.show', $application),
            'bi-shop',
        );

        return redirect()->route('store-application.status')->with('success', 'Pedido enviado com sucesso. Vamos analisar os teus dados.');
    }

    public function status(Request $request): View|RedirectResponse
    {
        $application = $request->user()->latestStoreApplication;

        if (! $application) {
            return redirect()->route('store-application.create');
        }

        if ($request->user()->hasApprovedStore()) {
            return redirect()->route('seller.dashboard');
        }

        return view('dashboard.store-application.status', compact('application'));
    }
}
