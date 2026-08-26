<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\ProviderService;
use App\Models\Service;
use App\Services\BookingNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserBookingController extends Controller
{
    public function __construct(
        protected BookingNotificationService $notificationService
    ) {
    }

    public function create(ProviderService $providerService): View
    {
        abort_unless(
            $providerService->is_active && $providerService->provider && $providerService->provider->status === 'approved',
            404
        );

        $providerService->load('provider');

        return view('user.book_service', [
            'providerService' => $providerService,
        ]);
    }

    public function store(Request $request, ProviderService $providerService): RedirectResponse
    {
        abort_unless(
            $providerService->is_active && $providerService->provider && $providerService->provider->status === 'approved',
            404
        );

        $validated = $request->validate([
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_address' => ['required', 'string', 'max:1000'],
        ]);

        $category = Category::firstOrCreate(
            ['name' => $providerService->category],
            ['description' => $providerService->category, 'status' => 1]
        );

        $service = Service::firstOrCreate(
            [
                'name' => $providerService->title,
                'category_id' => $category?->id,
            ],
            [
                'description' => $providerService->description,
                'price' => $providerService->price,
            ]
        );

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'service_id' => $service->id,
            'provider_id' => $providerService->provider_id,
            'provider_service_id' => $providerService->id,
            'booking_date' => $validated['booking_date'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'status' => 'pending',
        ]);

        if ($providerService->provider) {
            $booking->loadMissing(['user', 'providerService']);
            $this->notificationService->notifyProviderOfNewBooking($providerService->provider, $booking);
        }

        return redirect()
            ->route('services.booking.create', $providerService)
            ->with('success', 'Your booking request has been sent to the provider.');
    }
}
