<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Register broadcasting routes for auth
        Broadcast::routes([
            'middleware' => ['auth:sanctum'],
            'prefix' => 'api', // ✅ Add prefix here
        ]);


        // Load channel definitions
        require base_path('routes/channels.php');
    }
}
