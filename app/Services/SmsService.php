<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SmsService
{
    public function send(?string $to, string $message): void
    {
        if (blank($to)) {
            return;
        }

        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from = config('services.twilio.from');

        if (!$sid || !$token || !$from) {
            Log::info('SMS skipped because Twilio is not configured.', [
                'to' => $to,
                'message' => $message,
            ]);

            return;
        }

        try {
            Http::asForm()
                ->withBasicAuth($sid, $token)
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                    'From' => $from,
                    'To' => $to,
                    'Body' => $message,
                ])
                ->throw();
        } catch (Throwable $exception) {
            Log::warning('SMS sending failed.', [
                'to' => $to,
                'message' => $message,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
