<?php

namespace App\Listeners;

use App\Events\UserCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendUserCreatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * @param UserCreated $event
     * @return void
     */
    public function handle(UserCreated $event): void
    {
        Log::info('New user created', [
            'user_id' => $event->user->id,
            'user_email' => $event->user->email,
            'user_name' => $event->user->name,
        ]);

        // Here you can add:
        // - Send welcome email
        // - Send notification to admins
        // - Create user profile
        // - Assign default role
        // - etc.
    }
}
