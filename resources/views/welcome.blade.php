@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="space-y-6">
    <!-- Animated Quote Section -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-8 text-center">
            <svg class="w-12 h-12 text-white/30 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
            </svg>
            <blockquote id="quote" class="text-xl md:text-2xl font-medium text-white mb-4 animate-fade-in"></blockquote>
            <p id="author" class="text-indigo-200 font-semibold animate-fade-in"></p>
        </div>
    </div>

    <!-- Hero Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-8 bg-gradient-to-r from-indigo-50 via-purple-50 to-pink-50 border-b border-gray-200">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl shadow-lg mb-6">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                    </svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Laravel Repository Pattern</h1>
                <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                    Enterprise-grade Laravel application with Repository Pattern, Service Layer, DTOs, Activity Logs, Policies, Events, Enums, and Helper Functions.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('users.index') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        User Management
                    </a>
                    <a href="{{ route('activity-logs.index') }}" class="inline-flex items-center px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 font-semibold rounded-xl shadow-lg hover:shadow-xl border-2 border-gray-200 transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Activity Logs
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Repository Pattern -->
        <div class="group bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-xl hover:border-blue-300 hover:-translate-y-1 transition-all duration-300 cursor-pointer">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-300">Repository Pattern</h3>
            <p class="text-gray-600 text-sm group-hover:text-gray-700 transition-colors duration-300">Abstracts data access logic from business logic for better separation of concerns.</p>
        </div>

        <!-- Service Layer -->
        <div class="group bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-xl hover:border-purple-300 hover:-translate-y-1 transition-all duration-300 cursor-pointer">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition-colors duration-300">Service Layer</h3>
            <p class="text-gray-600 text-sm group-hover:text-gray-700 transition-colors duration-300">Contains business logic and orchestrates repositories for complex operations.</p>
        </div>

        <!-- DTOs -->
        <div class="group bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-xl hover:border-green-300 hover:-translate-y-1 transition-all duration-300 cursor-pointer">
            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-green-600 transition-colors duration-300">Data Transfer Objects</h3>
            <p class="text-gray-600 text-sm group-hover:text-gray-700 transition-colors duration-300">Type-safe data containers for transferring data between layers.</p>
        </div>

        <!-- Events -->
        <div class="group bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-xl hover:border-amber-300 hover:-translate-y-1 transition-all duration-300 cursor-pointer">
            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-amber-600 transition-colors duration-300">Events & Listeners</h3>
            <p class="text-gray-600 text-sm group-hover:text-gray-700 transition-colors duration-300">Decoupled event-driven architecture for handling side effects.</p>
        </div>

        <!-- Enums -->
        <div class="group bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-xl hover:border-red-300 hover:-translate-y-1 transition-all duration-300 cursor-pointer">
            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-red-600 transition-colors duration-300">Enumerations</h3>
            <p class="text-gray-600 text-sm group-hover:text-gray-700 transition-colors duration-300">Type-safe constants and status values using PHP 8.1+ enums.</p>
        </div>

        <!-- Helpers -->
        <div class="group bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-xl hover:border-indigo-300 hover:-translate-y-1 transition-all duration-300 cursor-pointer">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors duration-300">Helper Functions</h3>
            <p class="text-gray-600 text-sm group-hover:text-gray-700 transition-colors duration-300">Reusable utility functions for common operations across the app.</p>
        </div>
    </div>

    <!-- Architecture Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
            <h2 class="text-2xl font-bold text-gray-900">Project Structure</h2>
            <p class="text-sm text-gray-600 mt-1">Complete Laravel application architecture</p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                        </svg>
                        Core Components
                    </h3>
                    <div class="space-y-3 font-mono text-sm">
                        <div class="flex items-start">
                            <span class="text-gray-400 mr-2">📁</span>
                            <div class="flex-1">
                                <span class="text-gray-900 font-medium">app/Http/Controllers/</span>
                                <p class="text-gray-500 text-xs mt-0.5">Request handlers & routing logic</p>
                            </div>
                        </div>
                        <div class="flex items-start ml-4">
                            <span class="text-gray-400 mr-2">📁</span>
                            <div class="flex-1">
                                <span class="text-gray-900 font-medium">app/Services/</span>
                                <p class="text-gray-500 text-xs mt-0.5">Business logic layer</p>
                            </div>
                        </div>
                        <div class="flex items-start ml-4">
                            <span class="text-gray-400 mr-2">📁</span>
                            <div class="flex-1">
                                <span class="text-gray-900 font-medium">app/Repositories/</span>
                                <p class="text-gray-500 text-xs mt-0.5">Data access abstraction</p>
                            </div>
                        </div>
                        <div class="flex items-start ml-8">
                            <span class="text-gray-400 mr-2">📄</span>
                            <span class="text-gray-700">Interfaces/</span>
                        </div>
                        <div class="flex items-start ml-8">
                            <span class="text-gray-400 mr-2">📄</span>
                            <span class="text-gray-700">Eloquent/</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        Supporting Layers
                    </h3>
                    <div class="space-y-3 font-mono text-sm">
                        <div class="flex items-start">
                            <span class="text-gray-400 mr-2">📁</span>
                            <div class="flex-1">
                                <span class="text-gray-900 font-medium">app/DTOs/</span>
                                <p class="text-gray-500 text-xs mt-0.5">Data Transfer Objects</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <span class="text-gray-400 mr-2">📁</span>
                            <div class="flex-1">
                                <span class="text-gray-900 font-medium">app/Enums/</span>
                                <p class="text-gray-500 text-xs mt-0.5">Type-safe enumerations</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <span class="text-gray-400 mr-2">📁</span>
                            <div class="flex-1">
                                <span class="text-gray-900 font-medium">app/Events/</span>
                                <p class="text-gray-500 text-xs mt-0.5">Event classes</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <span class="text-gray-400 mr-2">📁</span>
                            <div class="flex-1">
                                <span class="text-gray-900 font-medium">app/Listeners/</span>
                                <p class="text-gray-500 text-xs mt-0.5">Event handlers</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <span class="text-gray-400 mr-2">📁</span>
                            <div class="flex-1">
                                <span class="text-gray-900 font-medium">app/Helpers/</span>
                                <p class="text-gray-500 text-xs mt-0.5">Utility functions</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Benefits -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl p-6 border border-blue-200">
            <div class="text-blue-600 mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">Maintainability</h4>
            <p class="text-sm text-gray-600">Clean separation of concerns makes code easy to maintain</p>
        </div>
        <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-200">
            <div class="text-purple-600 mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">Testability</h4>
            <p class="text-sm text-gray-600">Easy to mock and unit test with dependency injection</p>
        </div>
        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border border-green-200">
            <div class="text-green-600 mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">Scalability</h4>
            <p class="text-sm text-gray-600">Architecture grows with your application needs</p>
        </div>
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-6 border border-amber-200">
            <div class="text-amber-600 mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">Reusability</h4>
            <p class="text-sm text-gray-600">DRY principle with reusable components</p>
        </div>
    </div>
</div>

<style>
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.8s ease-out;
}
</style>

<script>
const quotes = [
    {
        text: "Code is like humor. When you have to explain it, it's bad.",
        author: "Cory House"
    },
    {
        text: "First, solve the problem. Then, write the code.",
        author: "John Johnson"
    },
    {
        text: "Clean code always looks like it was written by someone who cares.",
        author: "Robert C. Martin"
    },
    {
        text: "Any fool can write code that a computer can understand. Good programmers write code that humans can understand.",
        author: "Martin Fowler"
    },
    {
        text: "The best error message is the one that never shows up.",
        author: "Thomas Fuchs"
    },
    {
        text: "Simplicity is the soul of efficiency.",
        author: "Austin Freeman"
    },
    {
        text: "Make it work, make it right, make it fast.",
        author: "Kent Beck"
    },
    {
        text: "Programming isn't about what you know; it's about what you can figure out.",
        author: "Chris Pine"
    },
    {
        text: "The only way to learn a new programming language is by writing programs in it.",
        author: "Dennis Ritchie"
    },
    {
        text: "Experience is the name everyone gives to their mistakes.",
        author: "Oscar Wilde"
    },
    {
        text: "Code never lies, comments sometimes do.",
        author: "Ron Jeffries"
    },
    {
        text: "Perfection is achieved not when there is nothing more to add, but rather when there is nothing more to take away.",
        author: "Antoine de Saint-Exupery"
    },
    {
        text: "Testing leads to failure, and failure leads to understanding.",
        author: "Burt Rutan"
    },
    {
        text: "Good code is its own best documentation.",
        author: "Steve McConnell"
    },
    {
        text: "The most disastrous thing that you can ever learn is your first programming language.",
        author: "Alan Kay"
    }
];

function displayRandomQuote() {
    const quoteElement = document.getElementById('quote');
    const authorElement = document.getElementById('author');
    
    // Remove animation class
    quoteElement.classList.remove('animate-fade-in');
    authorElement.classList.remove('animate-fade-in');
    
    // Get random quote
    const randomQuote = quotes[Math.floor(Math.random() * quotes.length)];
    
    // Small delay to restart animation
    setTimeout(() => {
        quoteElement.textContent = `"${randomQuote.text}"`;
        authorElement.textContent = `— ${randomQuote.author}`;
        
        // Add animation class back
        quoteElement.classList.add('animate-fade-in');
        authorElement.classList.add('animate-fade-in');
    }, 50);
}

// Display quote on page load
displayRandomQuote();
</script>
@endsection
