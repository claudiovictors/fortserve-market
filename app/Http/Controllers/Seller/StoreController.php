<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function __construct(private readonly UploadService $uploads)
    {
    }

    public function edit(Request $request): View
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        return view('dashboard.seller.store', compact('store'));
    }

    public function update(Request $request, UploadService $uploads): RedirectResponse
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'province' => ['required', 'string', 'max:80'],
            'municipality' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('logo')) {
            $uploads->deletePublic($store->logo);
            $data['logo'] = $uploads->storePublic($request->file('logo'), 'stores/logos');
        }

        if ($request->hasFile('banner')) {
            $uploads->deletePublic($store->banner);
            $data['banner'] = $uploads->storePublic($request->file('banner'), 'stores/banners');
        }

        $store->update($data);

        return back()->with('success', 'Informações da loja actualizadas.');
    }
}
