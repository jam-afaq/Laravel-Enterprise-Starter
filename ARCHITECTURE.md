# Laravel Repository Pattern - Architecture Documentation

## 📋 Table of Contents
- [Overview](#overview)
- [Project Structure](#project-structure)
- [Core Components](#core-components)
- [Design Patterns](#design-patterns)
- [Usage Examples](#usage-examples)
- [Best Practices](#best-practices)

## 🎯 Overview

This Laravel application implements a clean, scalable architecture using industry-standard design patterns and best practices. The architecture promotes:

- **Separation of Concerns**: Clear boundaries between layers
- **Testability**: Easy to mock and unit test
- **Maintainability**: Clean code that's easy to understand and modify
- **Scalability**: Architecture that grows with your application
- **Reusability**: DRY principle with reusable components

## 📁 Project Structure

```
app/
├── DTOs/                       # Data Transfer Objects
│   └── UserDTO.php            # User data container
├── Enums/                      # Type-safe enumerations
│   ├── UserRole.php           # User role enum
│   └── UserStatus.php         # User status enum
├── Events/                     # Event classes
│   ├── UserCreated.php        # Fired when user is created
│   ├── UserUpdated.php        # Fired when user is updated
│   └── UserDeleted.php        # Fired when user is deleted
├── Helpers/                    # Utility functions
│   └── helpers.php            # Global helper functions
├── Http/
│   ├── Controllers/           # Request handlers
│   │   └── UserController.php
│   └── Middleware/            # HTTP middleware
│       └── LogRequestMiddleware.php
├── Listeners/                  # Event listeners
│   ├── LogUserActivity.php    # Logs user activities
│   └── SendUserCreatedNotification.php
├── Models/                     # Eloquent models
│   └── User.php
├── Providers/                  # Service providers
│   ├── AppServiceProvider.php
│   └── RepositoryServiceProvider.php
├── Repositories/              # Data access layer
│   ├── Eloquent/             # Eloquent implementations
│   │   ├── BaseRepository.php
│   │   └── UserRepository.php
│   └── Interfaces/           # Repository contracts
│       ├── BaseRepositoryInterface.php
│       └── UserRepositoryInterface.php
├── Services/                  # Business logic layer
│   └── UserService.php
└── Traits/                    # Reusable traits
    ├── HasUuid.php           # UUID support
    └── Searchable.php        # Search functionality
```

## 🔧 Core Components

### 1. Repository Pattern

**Purpose**: Abstracts data access logic from business logic

**Files**:
- `app/Repositories/Interfaces/BaseRepositoryInterface.php`
- `app/Repositories/Eloquent/BaseRepository.php`
- `app/Repositories/Interfaces/UserRepositoryInterface.php`
- `app/Repositories/Eloquent/UserRepository.php`

**Benefits**:
- Decouples data access from business logic
- Easy to swap data sources (database, API, cache)
- Simplifies testing with mock repositories

**Example**:
```php
// Interface
interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email);
}

// Implementation
class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }
}
```

### 2. Service Layer

**Purpose**: Contains business logic and orchestrates repositories

**Files**:
- `app/Services/UserService.php`

**Benefits**:
- Centralizes business logic
- Coordinates multiple repositories
- Handles transactions and events
- Reusable across controllers

**Example**:
```php
class UserService
{
    public function createUser(array $data): mixed
    {
        $data['password'] = Hash::make($data['password']);
        $user = $this->userRepository->create($data);
        event(new UserCreated($user));
        return $user;
    }
}
```

### 3. Data Transfer Objects (DTOs)

**Purpose**: Type-safe data containers for transferring data between layers

**Files**:
- `app/DTOs/UserDTO.php`

**Benefits**:
- Type safety with PHP 8.1+ readonly properties
- Clear data structure
- Easy validation and transformation
- Prevents data leakage (e.g., passwords)

**Example**:
```php
$userDTO = UserDTO::fromArray($request->validated());
$user = $userService->createUser($userDTO->toCreateArray());
```

### 4. Enumerations

**Purpose**: Type-safe constants and status values

**Files**:
- `app/Enums/UserRole.php`
- `app/Enums/UserStatus.php`

**Benefits**:
- Type safety
- IDE autocomplete
- Prevents invalid values
- Centralized status/role management

**Example**:
```php
enum UserRole: string
{
    case ADMIN = 'admin';
    case USER = 'user';
    
    public function permissions(): array
    {
        return match($this) {
            self::ADMIN => ['create', 'read', 'update', 'delete'],
            self::USER => ['read', 'update'],
        };
    }
}

// Usage
if ($user->role === UserRole::ADMIN) {
    // Admin logic
}
```

### 5. Events & Listeners

**Purpose**: Decoupled event-driven architecture

**Files**:
- `app/Events/UserCreated.php`
- `app/Events/UserUpdated.php`
- `app/Events/UserDeleted.php`
- `app/Listeners/SendUserCreatedNotification.php`
- `app/Listeners/LogUserActivity.php`

**Benefits**:
- Decouples side effects from main logic
- Easy to add new listeners
- Can be queued for async processing
- Promotes single responsibility

**Example**:
```php
// Dispatch event
event(new UserCreated($user));

// Listener
class SendUserCreatedNotification implements ShouldQueue
{
    public function handle(UserCreated $event): void
    {
        // Send welcome email
        // Notify admins
        // Create user profile
    }
}
```

### 6. Helper Functions

**Purpose**: Reusable utility functions

**Files**:
- `app/Helpers/helpers.php`

**Available Helpers**:
- `format_user_name()` - Format user names
- `user_avatar_url()` - Get user avatar URL
- `user_initials()` - Get user initials
- `format_date()` - Format dates
- `time_ago()` - Get relative time
- `sanitize_input()` - Sanitize user input
- `mask_email()` - Mask email for privacy
- `truncate_text()` - Truncate long text
- `success_message()` - Flash success message
- `error_message()` - Flash error message

**Example**:
```php
// In views
{{ format_user_name($user->name) }}
{{ time_ago($user->created_at) }}
<img src="{{ user_avatar_url($user) }}" alt="Avatar">

// In controllers
success_message('User created successfully!');
```

### 7. Traits

**Purpose**: Reusable functionality for models

**Files**:
- `app/Traits/HasUuid.php` - UUID support
- `app/Traits/Searchable.php` - Search functionality

**Example**:
```php
class User extends Model
{
    use HasUuid, Searchable;
    
    protected $searchable = ['name', 'email'];
}

// Usage
User::search('john')->get();
User::filter(['status' => 'active'])->get();
```

### 8. Middleware

**Purpose**: HTTP request/response filtering

**Files**:
- `app/Http/Middleware/LogRequestMiddleware.php`

**Example**:
```php
// Logs all incoming requests and responses
// Tracks request duration
// Useful for debugging and monitoring
```

## 🎨 Design Patterns

### 1. Repository Pattern
- Abstracts data access
- Provides consistent API
- Easy to test and mock

### 2. Service Pattern
- Encapsulates business logic
- Coordinates repositories
- Handles transactions

### 3. Observer Pattern (Events)
- Decouples side effects
- Promotes single responsibility
- Easy to extend

### 4. Dependency Injection
- Loose coupling
- Easy to test
- Flexible implementations

### 5. Factory Pattern (DTOs)
- Creates objects from various sources
- Consistent object creation
- Type safety

## 💡 Usage Examples

### Creating a User

```php
// Controller
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
    ]);

    $user = $this->userService->createUser($validated);
    
    success_message('User created successfully!');
    return redirect()->route('users.index');
}

// Service (automatically dispatches UserCreated event)
public function createUser(array $data): mixed
{
    $data['password'] = Hash::make($data['password']);
    $user = $this->userRepository->create($data);
    event(new UserCreated($user)); // Triggers listeners
    return $user;
}
```

### Using DTOs

```php
// Create DTO from request
$userDTO = UserDTO::fromArray($request->validated());

// Use DTO
$user = $userService->createUser($userDTO->toCreateArray());

// Create DTO from model
$userDTO = UserDTO::fromModel($user);

// Convert to array
$data = $userDTO->toArray();
```

### Using Enums

```php
// Check role
if ($user->role === UserRole::ADMIN) {
    // Admin logic
}

// Get permissions
$permissions = UserRole::ADMIN->permissions();

// Get all options for dropdown
$roles = UserRole::options();
```

### Using Events

```php
// Service dispatches events automatically
$user = $userService->createUser($data); // Fires UserCreated
$user = $userService->updateUser($id, $data); // Fires UserUpdated
$userService->deleteUser($id); // Fires UserDeleted

// Listeners handle side effects
// - Log activity
// - Send notifications
// - Update related records
// - Clear cache
```

## ✅ Best Practices

### 1. Controller Best Practices
- Keep controllers thin
- Delegate to services
- Validate input
- Return appropriate responses

### 2. Service Best Practices
- Single responsibility
- Use repositories for data access
- Handle transactions
- Dispatch events

### 3. Repository Best Practices
- Implement interfaces
- Keep methods simple
- Return models or collections
- No business logic

### 4. DTO Best Practices
- Use readonly properties
- Provide factory methods
- Include transformation methods
- Never expose sensitive data

### 5. Event Best Practices
- Keep events simple
- Use ShouldQueue for heavy tasks
- Log important events
- Handle failures gracefully

### 6. Testing Best Practices
- Mock repositories in service tests
- Mock services in controller tests
- Test events are dispatched
- Test listeners independently

## 🚀 Getting Started

1. **Install dependencies**:
```bash
composer install
npm install
```

2. **Setup environment**:
```bash
cp .env.example .env
php artisan key:generate
```

3. **Run migrations**:
```bash
php artisan migrate
```

4. **Compile assets**:
```bash
npm run dev
```

5. **Start server**:
```bash
php artisan serve
```

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Repository Pattern](https://designpatternsphp.readthedocs.io/en/latest/More/Repository/README.html)
- [Service Layer Pattern](https://martinfowler.com/eaaCatalog/serviceLayer.html)
- [PHP Enums](https://www.php.net/manual/en/language.enumerations.php)
- [Laravel Events](https://laravel.com/docs/events)

## 📝 License

This project is open-sourced software licensed under the MIT license.
