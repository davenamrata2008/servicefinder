<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserProfileController extends Controller
{
    public function __invoke(): View
    {
        return $this->profileView();
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'address' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $destinationDir = public_path('uploads/users');

            if (!is_dir($destinationDir)) {
                mkdir($destinationDir, 0755, true);
            }

            $fileName = time().'_'.preg_replace('/\s+/', '_', $image->getClientOriginalName());
            $image->move($destinationDir, $fileName);
            $validated['image'] = 'uploads/users/'.$fileName;
        }

        if (($validated['email'] ?? null) !== $user->email) {
            $validated['email_verified_at'] = null;
        }

        $user->update($validated);

        return redirect()
            ->route('profile')
            ->with('success', 'Your profile has been updated successfully.');
    }

    private function profileView(): View
    {
        $user = Auth::user();
        $totalBookings = $user->bookings()->count();
        $approvedBookings = $user->bookings()->where('status', 'approved')->count();
        $finishedBookings = $user->bookings()->where('status', 'finished')->count();
        $latestBooking = $user->bookings()->with(['provider', 'providerService'])->latest()->first();

        return view('user.profile', compact(
            'user',
            'totalBookings',
            'approvedBookings',
            'finishedBookings',
            'latestBooking'
        ));
    }
}
