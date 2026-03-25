<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServicePlanRequest;
use App\Http\Requests\Admin\UpdateServicePlanRequest;
use App\Models\Services\ServicePage;
use App\Models\Services\ServicePlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServicePlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ServicePage $service): View
    {
        return view('admin.services.plans.index', ['servicePage' => $service]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(ServicePage $service): View
    {
        return view('admin.services.plans.create', ['servicePage' => $service]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServicePlanRequest $request, ServicePage $service): RedirectResponse
    {
        $service->plans()->create($request->validated());
        return redirect()->route('admin.services.edit', $service)->with('success', 'Paket berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ServicePlan $servicePlan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServicePlan $plan): View
    {
        return view('admin.services.plans.edit', ['plan' => $plan]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServicePlanRequest $request, ServicePlan $plan): RedirectResponse
    {
        $plan->update($request->validated());
        return redirect()->route('admin.services.edit', $plan->servicePage)->with('success', 'Paket berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServicePlan $plan): RedirectResponse
    {
        $servicePage = $plan->servicePage;
        $plan->delete();
        return redirect()->route('admin.services.edit', $servicePage)->with('success', 'Paket berhasil dihapus.');
    }
}
