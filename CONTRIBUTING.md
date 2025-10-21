# Contributing to Laravel Enterprise Starter

First off, thank you for considering contributing to Laravel Enterprise Starter! It's people like you that make this project such a great tool.

## 📋 Table of Contents

- [Code of Conduct](#code-of-conduct)
- [How Can I Contribute?](#how-can-i-contribute)
- [Development Setup](#development-setup)
- [Coding Standards](#coding-standards)
- [Commit Guidelines](#commit-guidelines)
- [Pull Request Process](#pull-request-process)

---

## 🤝 Code of Conduct

This project and everyone participating in it is governed by our Code of Conduct. By participating, you are expected to uphold this code. Please report unacceptable behavior to the project maintainers.

### Our Standards

- Be respectful and inclusive
- Accept constructive criticism gracefully
- Focus on what is best for the community
- Show empathy towards other community members

---

## 💡 How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check existing issues to avoid duplicates. When you create a bug report, include as many details as possible:

- **Use a clear and descriptive title**
- **Describe the exact steps to reproduce the problem**
- **Provide specific examples**
- **Describe the behavior you observed**
- **Explain which behavior you expected to see instead**
- **Include screenshots if applicable**
- **Include your environment details** (PHP version, Laravel version, OS, etc.)

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion, include:

- **Use a clear and descriptive title**
- **Provide a detailed description of the suggested enhancement**
- **Explain why this enhancement would be useful**
- **List some examples of how it would be used**

### Your First Code Contribution

Unsure where to begin? You can start by looking through `beginner` and `help-wanted` issues:

- **Beginner issues** - issues which should only require a few lines of code
- **Help wanted issues** - issues which should be a bit more involved

---

## 🛠️ Development Setup

### Prerequisites

- PHP >= 8.2
- Composer >= 2.0
- Node.js >= 18.x
- MySQL/PostgreSQL
- Git

### Setup Steps

1. **Fork the repository**

2. **Clone your fork**
   ```bash
   git clone https://github.com/YOUR_USERNAME/laravel-enterprise-starter.git
   cd laravel-enterprise-starter
   ```

3. **Add upstream remote**
   ```bash
   git remote add upstream https://github.com/ORIGINAL_OWNER/laravel-enterprise-starter.git
   ```

4. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

5. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

6. **Configure database**
   - Update `.env` with your database credentials
   - Run migrations: `php artisan migrate`

7. **Build assets**
   ```bash
   npm run dev
   ```

8. **Create a new branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```

---

## 📝 Coding Standards

### PHP Code Style

This project follows **PSR-12** coding standards. We use **Laravel Pint** for automatic code formatting.

#### Before Committing

Run Pint to format your code:

```bash
./vendor/bin/pint
```

#### Key Standards

- Use 4 spaces for indentation (not tabs)
- Opening braces for classes and methods go on the next line
- Use type hints where possible
- Add PHPDoc blocks for all methods
- Keep methods small and focused

#### Example

```php
<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

class UserService
{
    /**
     * Get all active users
     *
     * @return Collection
     */
    public function getActiveUsers(): Collection
    {
        return User::where('active', true)->get();
    }
}
```

### JavaScript Code Style

- Use ES6+ syntax
- Use 2 spaces for indentation
- Use single quotes for strings
- Add semicolons at the end of statements

### Blade Templates

- Use 4 spaces for indentation
- Keep logic minimal in templates
- Use components for reusable UI elements
- Follow TailwindCSS utility-first approach

---

## 📦 Commit Guidelines

We follow **Conventional Commits** specification for commit messages.

### Commit Message Format

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Types

- **feat**: A new feature
- **fix**: A bug fix
- **docs**: Documentation only changes
- **style**: Changes that don't affect code meaning (formatting, etc.)
- **refactor**: Code change that neither fixes a bug nor adds a feature
- **perf**: Performance improvement
- **test**: Adding or updating tests
- **chore**: Changes to build process or auxiliary tools

### Examples

```bash
feat(user): add user profile page

Add a new user profile page with edit functionality.
Includes avatar upload and bio section.

Closes #123
```

```bash
fix(auth): resolve login redirect issue

Fixed an issue where users were not redirected to dashboard
after successful login.

Fixes #456
```

```bash
docs(readme): update installation instructions

Updated the installation section with clearer steps
for beginners.
```

### Best Practices

- Use the imperative mood ("Add feature" not "Added feature")
- Keep the subject line under 50 characters
- Capitalize the subject line
- Don't end the subject line with a period
- Separate subject from body with a blank line
- Wrap the body at 72 characters
- Use the body to explain what and why, not how

---

## 🔄 Pull Request Process

### Before Submitting

1. **Update your fork**
   ```bash
   git fetch upstream
   git rebase upstream/main
   ```

2. **Run tests**
   ```bash
   php artisan test
   ```

3. **Format code**
   ```bash
   ./vendor/bin/pint
   ```

4. **Build assets**
   ```bash
   npm run build
   ```

5. **Update documentation** if needed

### Submitting a Pull Request

1. **Push to your fork**
   ```bash
   git push origin feature/your-feature-name
   ```

2. **Create Pull Request** on GitHub

3. **Fill in the PR template** with:
   - Description of changes
   - Related issue number
   - Type of change (bug fix, new feature, etc.)
   - Testing done
   - Screenshots (if applicable)

### PR Title Format

Use the same format as commit messages:

```
feat(user): add user profile page
fix(auth): resolve login redirect issue
docs(readme): update installation instructions
```

### PR Description Template

```markdown
## Description
Brief description of what this PR does.

## Related Issue
Closes #123

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
Describe the tests you ran and how to reproduce them.

## Screenshots (if applicable)
Add screenshots to help explain your changes.

## Checklist
- [ ] My code follows the project's style guidelines
- [ ] I have performed a self-review of my code
- [ ] I have commented my code where necessary
- [ ] I have updated the documentation
- [ ] My changes generate no new warnings
- [ ] I have added tests that prove my fix/feature works
- [ ] New and existing tests pass locally
```

### Review Process

1. **Automated checks** will run (tests, code style)
2. **Maintainers will review** your code
3. **Address feedback** if requested
4. **Approval** - Once approved, your PR will be merged

### After Your PR is Merged

1. **Delete your branch**
   ```bash
   git branch -d feature/your-feature-name
   git push origin --delete feature/your-feature-name
   ```

2. **Update your fork**
   ```bash
   git checkout main
   git pull upstream main
   git push origin main
   ```

---

## 🧪 Testing Guidelines

### Writing Tests

- Write tests for all new features
- Update tests when modifying existing features
- Aim for high test coverage
- Use descriptive test names

### Test Structure

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_new_user(): void
    {
        $userData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/users', $userData);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
        ]);
    }
}
```

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/UserManagementTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter=it_can_create_a_new_user
```

---

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)
- [Conventional Commits](https://www.conventionalcommits.org/)
- [How to Write a Git Commit Message](https://chris.beams.io/posts/git-commit/)

---

## ❓ Questions?

If you have questions, feel free to:

- Open a [GitHub Discussion](https://github.com/YOUR_USERNAME/laravel-enterprise-starter/discussions)
- Create an [Issue](https://github.com/YOUR_USERNAME/laravel-enterprise-starter/issues)

---

## 🙏 Thank You!

Your contributions to open source, large or small, make projects like this possible. Thank you for taking the time to contribute!

---

<div align="center">
  <p>Made with ❤️ by the community</p>
</div>
