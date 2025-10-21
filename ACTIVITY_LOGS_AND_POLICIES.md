# Activity Logs & Policies Documentation

## 📋 Overview

This document explains the implementation of **Spatie Activity Log** for tracking user activities and **Laravel Policies** for authorization.

---

## 🔐 User Policies

### Location
`app/Policies/UserPolicy.php`

### Authorization Rules

| Action | Rule | Description |
|--------|------|-------------|
| **viewAny** | ✅ All authenticated users | Can view user list |
| **view** | ✅ All authenticated users | Can view user details |
| **create** | ✅ All authenticated users | Can create new users |
| **update** | ✅ All authenticated users | Can update users |
| **delete** | ⚠️ Cannot delete self | Can delete other users |
| **restore** | ✅ All authenticated users | Can restore deleted users |
| **forceDelete** | ⚠️ Cannot delete self | Can permanently delete users |

### Usage in Controllers

```php
// Check authorization before action
$this->authorize('viewAny', User::class);
$this->authorize('view', $user);
$this->authorize('create', User::class);
$this->authorize('update', $user);
$this->authorize('delete', $user);
```

### Usage in Blade Templates

```blade
@can('update', $user)
    <a href="{{ route('users.edit', $user) }}">Edit</a>
@endcan

@can('delete', $user)
    <button>Delete</button>
@endcan
```

### Customizing Policies

To add role-based authorization, modify the policy methods:

```php
public function create(User $user): bool
{
    // Only admins can create users
    return $user->role === 'admin';
}

public function delete(User $user, User $model): bool
{
    // Admins can delete anyone except themselves
    if ($user->id === $model->id) {
        return false;
    }
    
    return $user->role === 'admin';
}
```

---

## 📊 Activity Logs (Spatie Activity Log)

### Installation

```bash
composer require spatie/laravel-activitylog
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-config"
php artisan migrate
```

### Configuration

**Location:** `config/activitylog.php`

Key settings:
- **enabled**: Enable/disable activity logging
- **delete_records_older_than_days**: Auto-cleanup old logs
- **default_log_name**: Default log channel name
- **subject_returns_soft_deleted_models**: Log soft-deleted models

### User Model Configuration

The `User` model is configured to log activities:

```php
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use LogsActivity;
    
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email'])      // Only log these fields
            ->logOnlyDirty()                   // Only log changed values
            ->dontSubmitEmptyLogs()            // Skip empty logs
            ->setDescriptionForEvent(fn(string $eventName) => "User has been {$eventName}");
    }
}
```

### What Gets Logged

Automatically logged events:
- ✅ **Created** - When a user is created
- ✅ **Updated** - When user details are modified (name, email)
- ✅ **Deleted** - When a user is deleted

### Activity Log Structure

Each activity log contains:
- **description**: Human-readable description
- **subject**: The User model instance
- **causer**: Who performed the action (if authenticated)
- **properties**: Old and new values
- **event**: created, updated, deleted
- **created_at**: Timestamp

### Viewing Activity Logs

#### In Controller

```php
// Get all activities for a user
$activities = $user->activities()->latest()->paginate(10);

// Get activities by event type
$createdActivities = $user->activities()->where('event', 'created')->get();
$updatedActivities = $user->activities()->where('event', 'updated')->get();
```

#### In Blade Template

```blade
@foreach($activities as $activity)
    <div>
        <p>{{ $activity->description }}</p>
        <p>{{ $activity->created_at->diffForHumans() }}</p>
        
        @if($activity->properties->has('old'))
            <p>Old: {{ json_encode($activity->properties->get('old')) }}</p>
        @endif
        
        <p>New: {{ json_encode($activity->properties->get('attributes')) }}</p>
    </div>
@endforeach
```

### Activity Logs Tab

The user detail page (`users.show`) now includes an **Activity Logs** tab that displays:

- 📝 **Activity timeline** with icons
- 🎨 **Color-coded events** (green=created, blue=updated, red=deleted)
- 📅 **Timestamps** with human-readable format
- 🔍 **Expandable details** showing old vs new values
- 📄 **Pagination** for large activity lists
- 🎯 **Event badges** for quick identification

### Manual Activity Logging

You can manually log activities:

```php
use Spatie\Activitylog\Facades\Activity;

// Log custom activity
activity()
    ->performedOn($user)
    ->causedBy(auth()->user())
    ->withProperties(['key' => 'value'])
    ->log('Custom activity description');

// Log without subject
activity()
    ->log('User logged in');

// Log with custom properties
activity()
    ->performedOn($user)
    ->withProperties([
        'ip' => request()->ip(),
        'user_agent' => request()->userAgent()
    ])
    ->log('User accessed profile');
```

### Querying Activity Logs

```php
// Get all activities
$activities = Activity::all();

// Get activities for specific model
$activities = Activity::forSubject($user)->get();

// Get activities by causer
$activities = Activity::causedBy(auth()->user())->get();

// Get activities in date range
$activities = Activity::inLog('default')
    ->whereBetween('created_at', [$startDate, $endDate])
    ->get();

// Get recent activities
$recentActivities = Activity::latest()->take(10)->get();
```

### Advanced Configuration

#### Log Additional Fields

```php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['name', 'email', 'phone', 'address'])
        ->logOnlyDirty();
}
```

#### Custom Log Name

```php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->useLogName('user_activities')
        ->logOnly(['name', 'email']);
}
```

#### Log All Attributes

```php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logAll()
        ->logOnlyDirty();
}
```

#### Exclude Attributes

```php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logAll()
        ->logExcept(['password', 'remember_token'])
        ->logOnlyDirty();
}
```

---

## 🎯 Features Implemented

### 1. **Authorization Middleware**
- All user routes protected with `auth` middleware
- Policy checks on every CRUD operation
- Prevents unauthorized access

### 2. **Activity Logging**
- Automatic logging of create, update, delete events
- Tracks what changed (old vs new values)
- Timestamps and human-readable descriptions

### 3. **Activity Logs UI**
- Beautiful tabbed interface on user detail page
- Color-coded activity cards
- Expandable change details
- Pagination support
- Empty state handling

### 4. **Self-Protection**
- Users cannot delete themselves
- Prevents accidental account deletion
- Enforced at policy level

---

## 🔧 Customization Examples

### Add Role-Based Access

```php
// In UserPolicy.php
public function viewAny(User $user): bool
{
    return in_array($user->role, ['admin', 'manager']);
}

public function create(User $user): bool
{
    return $user->role === 'admin';
}
```

### Log Custom Events

```php
// In your service or controller
activity()
    ->performedOn($user)
    ->causedBy(auth()->user())
    ->withProperties([
        'action' => 'password_reset',
        'ip' => request()->ip()
    ])
    ->log('User password was reset');
```

### Create Activity Log Dashboard

```php
// In a new controller
public function activityDashboard()
{
    $recentActivities = Activity::latest()->paginate(20);
    return view('admin.activities', compact('recentActivities'));
}
```

---

## 📚 Resources

- [Spatie Activity Log Documentation](https://spatie.be/docs/laravel-activitylog)
- [Laravel Authorization Documentation](https://laravel.com/docs/authorization)
- [Laravel Policies](https://laravel.com/docs/authorization#creating-policies)

---

## ✅ Testing

### Test Policies

```php
// Test in tinker
php artisan tinker

$user = User::first();
$otherUser = User::find(2);

// Test authorization
Gate::allows('view', $user);
Gate::allows('delete', $user, $otherUser);
Gate::denies('delete', $user, $user); // Should be true (denied)
```

### Test Activity Logs

```php
// Create a user and check logs
$user = User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password')
]);

// Check activities
$user->activities; // Should show 'created' event

// Update user
$user->update(['name' => 'Updated Name']);

// Check activities again
$user->activities; // Should show 'updated' event with old/new values
```

---

## 🎉 Summary

Your Laravel application now has:
- ✅ **Complete authorization system** with policies
- ✅ **Automatic activity logging** for all user actions
- ✅ **Beautiful activity logs UI** with tabs
- ✅ **Self-protection** preventing users from deleting themselves
- ✅ **Detailed change tracking** showing what was modified
- ✅ **Extensible architecture** for custom logging needs
