<?php

if (!function_exists('format_user_name')) {
    /**
     * Format user name with title case
     */
    function format_user_name(?string $name): string
    {
        if (!$name) {
            return 'N/A';
        }
        return ucwords(strtolower($name));
    }
}

if (!function_exists('user_avatar_url')) {
    /**
     * Get user avatar URL or generate initials
     */
    function user_avatar_url($user, int $size = 200): string
    {
        // If user has avatar, return it
        if (isset($user->avatar) && $user->avatar) {
            return asset('storage/' . $user->avatar);
        }

        // Generate Gravatar URL
        $hash = md5(strtolower(trim($user->email)));
        return "https://www.gravatar.com/avatar/{$hash}?s={$size}&d=mp";
    }
}

if (!function_exists('user_initials')) {
    /**
     * Get user initials from name
     */
    function user_initials($user): string
    {
        $name = $user->name ?? 'User';
        $words = explode(' ', $name);
        
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        
        return strtoupper(substr($name, 0, 2));
    }
}

if (!function_exists('format_date')) {
    /**
     * Format date in a human-readable way
     */
    function format_date($date, string $format = 'M d, Y'): string
    {
        if (!$date) {
            return 'N/A';
        }

        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }

        return $date->format($format);
    }
}

if (!function_exists('time_ago')) {
    /**
     * Get time ago string
     */
    function time_ago($date): string
    {
        if (!$date) {
            return 'Never';
        }

        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }

        return $date->diffForHumans();
    }
}

if (!function_exists('sanitize_input')) {
    /**
     * Sanitize user input
     */
    function sanitize_input(?string $input): string
    {
        if (!$input) {
            return '';
        }

        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('generate_username')) {
    /**
     * Generate username from email
     */
    function generate_username(string $email): string
    {
        $username = explode('@', $email)[0];
        return preg_replace('/[^a-zA-Z0-9_]/', '', $username);
    }
}

if (!function_exists('is_valid_email')) {
    /**
     * Validate email address
     */
    function is_valid_email(?string $email): bool
    {
        if (!$email) {
            return false;
        }

        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (!function_exists('mask_email')) {
    /**
     * Mask email address for privacy
     */
    function mask_email(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }

        $name = $parts[0];
        $domain = $parts[1];

        $nameLength = strlen($name);
        if ($nameLength <= 2) {
            $maskedName = str_repeat('*', $nameLength);
        } else {
            $maskedName = substr($name, 0, 2) . str_repeat('*', $nameLength - 2);
        }

        return $maskedName . '@' . $domain;
    }
}

if (!function_exists('generate_random_color')) {
    /**
     * Generate random color for user avatar
     */
    function generate_random_color(string $seed = ''): string
    {
        $colors = [
            'bg-red-500',
            'bg-blue-500',
            'bg-green-500',
            'bg-yellow-500',
            'bg-purple-500',
            'bg-pink-500',
            'bg-indigo-500',
            'bg-teal-500',
        ];

        if ($seed) {
            $index = ord($seed[0]) % count($colors);
            return $colors[$index];
        }

        return $colors[array_rand($colors)];
    }
}

if (!function_exists('truncate_text')) {
    /**
     * Truncate text to specified length
     */
    function truncate_text(?string $text, int $length = 100, string $suffix = '...'): string
    {
        if (!$text) {
            return '';
        }

        if (strlen($text) <= $length) {
            return $text;
        }

        return substr($text, 0, $length) . $suffix;
    }
}

if (!function_exists('format_bytes')) {
    /**
     * Format bytes to human readable size
     */
    function format_bytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}

if (!function_exists('active_route')) {
    /**
     * Check if current route matches pattern
     */
    function active_route(string $route, string $activeClass = 'active'): string
    {
        return request()->routeIs($route) ? $activeClass : '';
    }
}

if (!function_exists('success_message')) {
    /**
     * Flash success message
     */
    function success_message(string $message): void
    {
        session()->flash('success', $message);
    }
}

if (!function_exists('error_message')) {
    /**
     * Flash error message
     */
    function error_message(string $message): void
    {
        session()->flash('error', $message);
    }
}
