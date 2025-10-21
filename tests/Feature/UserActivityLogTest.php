<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class UserActivityLogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that user creation is logged
     */
    public function test_user_creation_is_logged(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'event' => 'created',
        ]);

        $activity = Activity::where('subject_id', $user->id)
            ->where('event', 'created')
            ->first();

        $this->assertNotNull($activity);
        $this->assertEquals('User has been created', $activity->description);
    }

    /**
     * Test that user update is logged
     */
    public function test_user_update_is_logged(): void
    {
        $user = User::create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
            'password' => bcrypt('password'),
        ]);

        // Clear creation activity
        Activity::where('subject_id', $user->id)->delete();

        $user->update([
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);

        $activity = Activity::where('subject_id', $user->id)
            ->where('event', 'updated')
            ->first();

        $this->assertNotNull($activity);
        $this->assertEquals('User has been updated', $activity->description);
        
        // Check old values
        $this->assertEquals('Original Name', $activity->properties['old']['name']);
        $this->assertEquals('original@example.com', $activity->properties['old']['email']);
        
        // Check new values
        $this->assertEquals('Updated Name', $activity->properties['attributes']['name']);
        $this->assertEquals('updated@example.com', $activity->properties['attributes']['email']);
    }

    /**
     * Test that user deletion is logged
     */
    public function test_user_deletion_is_logged(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $userId = $user->id;
        $user->delete();

        $activity = Activity::where('subject_id', $userId)
            ->where('event', 'deleted')
            ->first();

        $this->assertNotNull($activity);
        $this->assertEquals('User has been deleted', $activity->description);
    }

    /**
     * Test that only specified fields are logged
     */
    public function test_only_specified_fields_are_logged(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $activity = Activity::where('subject_id', $user->id)
            ->where('event', 'created')
            ->first();

        $attributes = $activity->properties['attributes'];

        // Should log name and email
        $this->assertArrayHasKey('name', $attributes);
        $this->assertArrayHasKey('email', $attributes);

        // Should NOT log password
        $this->assertArrayNotHasKey('password', $attributes);
    }
}
