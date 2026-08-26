<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProviderService;

class ProviderServiceController extends Controller
{
    // ✅ Show all services (deleted hide automatically)
    public function index()
    {
        $services = ProviderService::latest()->get();
        return view('admin.provider_service', compact('services'));
    }

    // ✅ Store new service
    public function store(Request $request)
    {
        $validated = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'city' => 'required|string|max:120',
            'service_area' => 'nullable|string|max:255',
            'availability' => 'nullable|string|max:255',
        ]);

        ProviderService::create($validated);

        return back()->with('success', 'Service added successfully');
    }

    // ✅ Update service
    public function update(Request $request, $id)
    {
        $service = ProviderService::findOrFail($id);

        $validated = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'city' => 'required|string|max:120',
            'service_area' => 'nullable|string|max:255',
            'availability' => 'nullable|string|max:255',
        ]);

        $service->update($validated);

        return back()->with('success', 'Service updated successfully');
    }

    // ✅ Soft Delete (IMPORTANT 🔥)
    public function destroy($id)
    {
        $service = ProviderService::findOrFail($id);
        $service->delete(); // 👉 ye soft delete karega (agar model me SoftDeletes hai)

        return back()->with('success', 'Service deleted (moved to trash)');
    }

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL (Future use - abhi zaruri nahi)
    |--------------------------------------------------------------------------
    */

    // Trash list
    public function trash()
    {
        $services = ProviderService::onlyTrashed()->get();
        return view('admin.provider_service_trash', compact('services'));
    }

    // Restore service
    public function restore($id)
    {
        $service = ProviderService::withTrashed()->findOrFail($id);
        $service->restore();

        return back()->with('success', 'Service restored successfully');
    }

    // Permanent delete
    public function forceDelete($id)
    {
        $service = ProviderService::withTrashed()->findOrFail($id);
        $service->forceDelete();

        return back()->with('success', 'Service permanently deleted');
    }
}
