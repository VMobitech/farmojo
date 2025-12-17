<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $twilio;

    public function __construct()
    {
        $this->twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
    }

    public function sendSms(string $phoneNumber, string $message)
    {
        try {
            // Remove this check if you want real SMS even in local
            // if (app()->environment('local', 'testing')) {
            //     Log::info("SMS would be sent in production: Number: {$phoneNumber}, Message: {$message}");
            //     return true;
            // }

            $this->twilio->messages->create(
                $phoneNumber,
                [
                    'from' => config('services.twilio.from'),
                    'body' => $message,
                ]
            );

            Log::info("SMS sent successfully to {$phoneNumber}");
            return true;
        } catch (\Exception $e) {
            Log::error("SMS sending failed: " . $e->getMessage());
            return false;
        }
    }
}
