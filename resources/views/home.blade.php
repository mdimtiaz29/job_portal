@extends('layout.app')

@section('title', 'Home')

@section('content')

<!-- Session Messages Container -->
<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-0">
    @if(Session::has('addmsg'))
    <div id="add-message" class="w-full bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-500 ease-in-out opacity-100 transform translate-y-0 mb-6">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <p class="text-xs sm:text-sm font-semibold tracking-tight">
                {{ Session::get('addmsg') }}
            </p>
        </div>
        <button type="button" onclick="dismissElement('add-message')" class="text-emerald-500 hover:text-emerald-800 p-1.5 rounded-lg hover:bg-emerald-100/60 transition-colors focus:outline-none">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
    @endif

</div>

<script>
    function dismissElement(elementId) {
        const message = document.getElementById(elementId);
        if (message) {
            message.classList.add('opacity-0', '-translate-y-2');
            setTimeout(() => {
                message.style.display = 'none';
            }, 500);
        }
    }

    setTimeout(() => {
        dismissElement('add-message');
        
    }, 3000);
</script>

<style>
   
</style>

<section class="w-full">
    <div class="container mx-auto max-w-7xl relative min-h-[480px] lg:min-h-[520px] flex items-center overflow-hidden">
        <!-- Hero Image with subtle zoom-out settle -->
        <img 
            src="{{ asset('image/hero.png') }}" 
            alt="Hero Banner" 
            class="absolute inset-0 w-full h-full object-cover object-center z-0 animate-ken-burns"
        >
        <div class="absolute inset-0 bg-slate-900/45 z-10"></div>

        <div class="relative z-20 w-full px-4 sm:px-6 lg:px-8 py-16">
            <div class="max-w-xl">
                <!-- Staggered Title with Shimmer Effect on "dream job" -->
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight animate-fade-up delay-100">
                    Find your <span class="text-shimmer inline-block">dream job</span>
                </h1>

                <!-- Staggered Subtitle -->
                <p class="mt-4 text-base sm:text-xl text-gray-200 font-normal animate-fade-up delay-250">
                    Thousands of jobs available.
                </p>

                <!-- Staggered CTA Button -->
                <div class="mt-8 animate-fade-up delay-400">
                    <a href="/explore-job" class="inline-flex items-center justify-center px-6 py-3.5 text-base font-semibold text-white bg-blue-600 rounded-full hover:bg-blue-700 hover:scale-105 active:scale-95 transition-all duration-300 shadow-lg hover:shadow-blue-500/30 group">
                        Explore Now 
                        <span class="inline-block transition-transform duration-300 group-hover:translate-x-1.5 ml-1">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Job Search Bar Container -->
<section class="w-full bg-white container mx-auto max-w-7xl">
    <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Wrapper handles entrance animation so Tailwind's -translate-y-10 stays intact -->
        <div class="animate-fade-up delay-550 relative z-30">
            <form action="" method="GET" class="w-full bg-white shadow-xl rounded-2xl p-4 flex flex-col md:flex-row items-center gap-4 -translate-y-10 border border-gray-100">
                
                <!-- Keywords Input -->
                <div class="relative flex-1 w-full group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none transition-transform duration-200 group-focus-within:scale-110">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        id="search" 
                        placeholder="Keywords" 
                        class="w-full pl-12 pr-4 py-3.5 bg-white border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 transition-all"
                    >
                </div>

                <!-- Location Input -->
                <div class="relative flex-1 w-full group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none transition-transform duration-200 group-focus-within:scale-110">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </span>
                    <input 
                        type="text" 
                        name="location" 
                        id="location" 
                        placeholder="Location" 
                        class="w-full pl-12 pr-4 py-3.5 bg-white border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 transition-all"
                    >
                </div>

                <!-- Category Select -->
                <div class="relative flex-1 w-full group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none transition-transform duration-200 group-focus-within:scale-110">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                    </span>
                    <select 
                        name="category" 
                        id="category" 
                        class="w-full pl-12 pr-10 py-3.5 bg-white border border-gray-200 rounded-xl text-gray-700 text-sm focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 appearance-none cursor-pointer transition-all"
                    >
                        <option value="">Select a Category</option>
                        <option value="engineering">Engineering</option>
                        <option value="accountant">Accountant</option>
                        <option value="it">Information Technology</option>
                        <option value="healthcare">Health Care</option>
                        <option value="Education">Education</option>
                        <option value="Sales and Marketing">Sales and Marketing</option>
                    </select>
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-500 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </span>
                </div>

                <!-- Search Button -->
                <div class="w-full md:w-auto">
                    <button 
                        type="submit" 
                        class="w-full md:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-medium text-sm rounded-xl shadow-md hover:shadow-blue-600/30 transition-all duration-200 gap-2 cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- Popular Categories Section -->
<section class="bg-white py-12 container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">
                Popular Categories
            </h2>
            <a href="#" class="flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors group">
                View all
                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Card 1 -->
            <a href="#" class="group flex items-center justify-between p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-200">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Design & Creative</h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">50 Available position</p>
                    </div>
                </div>
                <div class="text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>

            <!-- Card 2 -->
            <a href="#" class="group flex items-center justify-between p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-200">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Finance</h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">50 Available position</p>
                    </div>
                </div>
                <div class="text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>

            <!-- Card 3 -->
            <a href="#" class="group flex items-center justify-between p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-200">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-full bg-sky-100 flex items-center justify-center text-sky-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Banking</h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">50 Available position</p>
                    </div>
                </div>
                <div class="text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>

            <!-- Card 4 -->
            <a href="#" class="group flex items-center justify-between p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-200">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Data Science</h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">50 Available position</p>
                    </div>
                </div>
                <div class="text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>

            <!-- Card 5 -->
            <a href="#" class="group flex items-center justify-between p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-200">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Marketing</h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">50 Available position</p>
                    </div>
                </div>
                <div class="text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>

            <!-- Card 6 -->
            <a href="#" class="group flex items-center justify-between p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-200">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-full bg-violet-100 flex items-center justify-center text-violet-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Information Technology</h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">50 Available position</p>
                    </div>
                </div>
                <div class="text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>

        </div>
    
</section>

<!-- Featured Jobs Section -->

    <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 bg-white py-10 border-t border-slate-200">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-2">
                <span class="text-2xl">🔥</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">
                    Featured Jobs
                </h2>
            </div>
            <a href="/find-jobs" class="flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors group">
                View all
                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <!-- Featured Jobs Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($features as $job)
            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-xl hover:shadow-2xl transition-all duration-200 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs font-semibold rounded-full">
                            Featured
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $job->title }}</h3>
                    <p class="text-sm text-gray-500 mb-6 line-clamp-2">
                        {{ Str::before($job->description, '.') }}.
                    </p>

                    <div class="space-y-2.5 mb-6 text-sm text-gray-600">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>{{ $job->location }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0"></path>
                            </svg>
                            <span>{{ $job->job_type }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ $job->salary }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <a href="/job-detail/{{ $job->id }}" class="w-full inline-flex items-center justify-center py-2.5 px-4 text-sm font-semibold text-blue-600 border border-blue-200 rounded-xl hover:bg-blue-50 transition-colors">
                        Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>


<!-- Latest Jobs Section -->

    <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 bg-white py-10 border-t border-slate-200">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-3">
                <div class="text-blue-600">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">
                    Latest Jobs
                </h2>
            </div>
            <a href="/find-jobs" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors group">
                View all
                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <!-- Latest Jobs Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latest as $job)
            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-xl hover:shadow-2xl transition-all duration-200 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs font-semibold rounded-full">
                            New
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $job->title }}</h3>
                    <p class="text-sm text-gray-500 mb-6 line-clamp-2">
                        {{ Str::before($job->description, '.') }}.
                    </p>

                    <div class="space-y-2.5 mb-6 text-sm text-gray-600">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>{{ $job->location }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0"></path>
                            </svg>
                            <span>{{ $job->job_type }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ $job->salary }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <a href="/job-detail/{{ $job->id }}" class="w-full inline-flex items-center justify-center py-2.5 px-4 text-sm font-semibold text-blue-600 border border-blue-200 rounded-xl hover:bg-blue-50 transition-colors">
                        Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>


@endsection