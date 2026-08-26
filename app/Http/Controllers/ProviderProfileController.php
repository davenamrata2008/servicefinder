<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProviderProfileController extends Controller
{
    public function __invoke(): View
    {
        return $this->profileView();
    }

    public function update(Request $request): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('providers', 'email')->ignore($provider->id)],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:120'],
            'service' => ['required', 'string', 'max:255'],
            'experience' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $destinationDir = public_path('uploads/providers');

            if (!is_dir($destinationDir)) {
                mkdir($destinationDir, 0755, true);
            }

            $fileName = time().'_'.preg_replace('/\s+/', '_', $image->getClientOriginalName());
            $image->move($destinationDir, $fileName);
            $validated['image'] = 'uploads/providers/'.$fileName;
        }

        $provider->update($validated);

        return redirect()
            ->route('provider.profile')
            ->with('success', 'Your provider profile has been updated successfully.');
    }

    private function profileView(): View
    {
        $provider = Auth::guard('provider')->user();

        $provider->load([
            'bookings.user',
            'providerServices',
        ]);

        return view('provider.profile', [
            'provider' => $provider,
            'totalBookings' => $provider->bookings->count(),
            'approvedBookings' => $provider->bookings->where('status', 'approved')->count(),
            'finishedBookings' => $provider->bookings->where('status', 'finished')->count(),
            'liveServices' => $provider->providerServices->where('is_active', true)->count(),
            'latestBooking' => $provider->bookings->sortByDesc('created_at')->first(),
            'latestService' => $provider->providerServices->sortByDesc('created_at')->first(),
        ]);
    }
}
