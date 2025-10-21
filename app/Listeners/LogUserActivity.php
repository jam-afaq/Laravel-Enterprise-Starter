<?php

namespace App\Listeners;

use App\Events\UserCreated;
use App\Events\UserUpdated;
use App\Events\UserDeleted;
use Illuminate\Support\Facades\Log;

class LogUserActivity
{
    /**
     * @param UserCreated $event
     * @return void
     */
    public function handleUserCreated(UserCreated $event): void
    {
        Log::channel('user_activity')->info('User created', [
            'user_id' => $event->user->id,
            'email' => $event->user->email,
            'timestamp' => now(),
        ]);
    }

    /**
     * @param UserUpdated $event
     * @return void
     */
    public function handleUserUpdated(UserUpdated $event): void
    {
        Log::channel('user_activity')->info('User updated', [
            'user_id' => $event->user->id,
            'email' => $event->user->email,
            'timestamp' => now(),
        ]);
    }

    /**
     * @param UserDeleted $event
     * @return void
     */
    public function handleUserDeleted(UserDeleted $event): void
    {
        Log::channel('user_activity')->warning('User deleted', [
            'user_id' => $event->user->id,
            'email' => $event->user->email,
            'timestamp' => now(),
        ]);
    }

    /**
     * @param $events
     * @return string[]
     */
    public function subscribe($events): array
    {
        return [
            UserCreated::class => 'handleUserCreated',
            UserUpdated::class => 'handleUserUpdated',
            UserDeleted::class => 'handleUserDeleted',
        ];
    }
}
