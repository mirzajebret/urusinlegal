<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServicePageRequest;
use App\Http\Requests\Admin\UpdateServicePageRequest;
use App\Models\Services\ServicePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServicePageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $servicePages = ServicePage::latest()->paginate(10);
        return view('admin.services.index', compact('servicePages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $servicePages = ServicePage::all();
        return view('admin.services.create', compact('servicePages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServicePageRequest $request): RedirectResponse
    {
        ServicePage::create($request->validated());

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ServicePage $service)
    {
        return redirect()->route('admin.services.edit', $service);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServicePage $service): View
    {
        $parentPages = ServicePage::where('id', '!=', $service->id)->get();
        return view('admin.services.edit', [
            'servicePage' => $service,
            'parentPages' => $parentPages
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServicePageRequest $request, ServicePage $service): RedirectResponse
    {
        $service->update($request->validated());

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServicePage $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
