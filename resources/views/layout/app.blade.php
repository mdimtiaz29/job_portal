<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','default-title')</title>
    @vite(['resources/css/app.css'])
    <link rel="icon" type="image/png" href="{{ asset('image/favicon.ico') }}">
    <!-- Animation Keyframes & Utility Helpers (Add to your CSS file or style block) -->
<style>
    
     @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(24px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes kenBurns {
        0% {
            transform: scale(1.12);
        }
        100% {
            transform: scale(1.03);
        }
    }

    @keyframes shimmerText {
        0% {
            background-position: -200% center;
        }
        100% {
            background-position: 200% center;
        }
    }

    .animate-ken-burns {
        animation: kenBurns 8s cubic-bezier(0.25, 1, 0.5, 1) forwards;
    }

    .animate-fade-up {
        opacity: 0;
        animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .delay-100 { animation-delay: 100ms; }
    .delay-250 { animation-delay: 250ms; }
    .delay-400 { animation-delay: 400ms; }
    .delay-550 { animation-delay: 550ms; }

    .text-shimmer {
        background: linear-gradient(
            90deg, 
            #93c5fd 0%, 
            #ffffff 45%, 
            #60a5fa 70%, 
            #93c5fd 100%
        );
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shimmerText 4s linear infinite;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes subtleZoom {
        0% { transform: scale(1); }
        50% { transform: scale(1.03); }
        100% { transform: scale(1); }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .animate-fade-in-down {
        animation: fadeInDown 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .animate-subtle-zoom {
        animation: subtleZoom 20s infinite ease-in-out;
    }

    .animation-delay-200 {
        animation-delay: 0.2s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .animation-delay-400 {
        animation-delay: 0.4s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    
    /* Initial hidden state for scroll animation */
    .animate-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }

    /* Active state when element enters viewport */
    .animate-on-scroll.is-visible {
        opacity: 1;
        transform: translateY(0);
    }



    #uploadbox {
    position: fixed !important;

    /* Center horizontally and vertically */
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;

    margin: auto !important;
    transform: none !important;

    width: 90%;
    max-width: 420px;
    height: fit-content;

    padding: 25px;
    border: none;
    border-radius: 20px;

    background: white;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

/* Dark overlay covering the entire page */
#uploadbox::backdrop {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(3px);
}

</style>
</head>
<body class="h-screen bg-gray-200">
<header class="w-full bg-white border-0 shadow-sm mt-0 sm:mt-10 container mx-auto max-w-7xl">
    <div class="max-w-7xl px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex items-center justify-between">
            
            <!-- Logo -->
            <div class="flex items-center animate-fade-in-down">
                <a href="/" class="text-2xl font-bold text-gray-900 tracking-tight">
                    Career<span class="text-blue-600">Vibe</span>
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <ul class="hidden md:flex items-center space-x-8 font-medium text-sm animate-fade-in-down links">
                <li>
                    <a href="/" class="hover:text-blue-600 pb-1 transition-colors">Home</a>
                </li>
                <li>
                    <a href="/find-jobs" class="hover:text-blue-600 transition-colors">Find Jobs</a>
                </li>
            </ul>

            <!-- Desktop Auth Buttons -->
              

               
            <div class="hidden md:flex items-center space-x-3 animate-fade-in-down">

            <a href="{{ session('user.id') ? '/profile-notification/'.session('user.id') : '#' }}" class="relative inline-flex items-center justify-center p-2 text-blue-900 hover:bg-blue-100 rounded-full transition-colors focus:outline-none" aria-label="Notifications">
    <!-- Navy Blue Outline Bell SVG -->
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
    </svg>

    <!-- Red Unread Indicator Dot -->
    <span class="absolute top-1.5 right-1.5 block w-2.5 h-2.5 rounded-full bg-rose-600 ring-2 ring-white"></span>
</a>

                 @if(session()->has('user'))
 <!-- User Profile Dropdown Container -->
<div class="relative inline-block text-left group">
    
    <!-- User Profile Trigger -->
    <a href="/user-profile/{{session('user.id')}}" class="flex items-center space-x-3 py-1.5 px-3 rounded-full hover:bg-gray-50 transition-colors">
        <div class="w-10 h-10 rounded-full bg-blue-100 overflow-hidden flex items-center justify-center border border-blue-200 shadow-sm flex-shrink-0">
 @if(session('user-photo.image'))

    <img src="{{ asset('storage/' . session('user-photo.image')) }}"
         alt=""
         class="w-full h-full object-cover">

@else

    <img src="{{ asset('image/default-avatar.png') }}"
         alt="Default Avatar"
         class="w-full h-full object-cover">

@endif
        </div>
        <span class="text-sm font-bold text-gray-900 group-hover:text-blue-600 transition-colors tracking-tight">
            {{ ucfirst(session('user.name')) }}
        </span>
        <svg class="w-4 h-4 text-blue-600 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
        </svg>
    </a>

    <!-- Dropdown Menu -->
    <div class="absolute right-0 top-full mt-2 w-48 bg-white border border-gray-100 rounded-2xl shadow-2xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right z-[99999]">
        <a href="/user-profile/{{session('user.id')}}" class="flex items-center px-4 py-2.5 text-xs sm:text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 font-medium transition-colors">
            <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            My Profile
        </a>

        <div class="h-px bg-gray-100 my-1"></div>

        <a href="/userlogout" class="flex items-center px-4 py-2.5 text-xs sm:text-sm text-red-600 hover:bg-red-50 font-medium transition-colors">
            <svg class="w-4 h-4 mr-2.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            Log out
        </a>
    </div>
</div>
@else
    <!-- Login Button -->
    <a href="user-login" class="px-5 py-2.5 text-sm font-semibold text-blue-600 border border-blue-600 rounded-xl hover:bg-blue-50 transition-colors shadow-sm">
        Login
    </a>
@endif
                <a href="/post-job" class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                    Post a Job
                </a>
            </div>

            <!-- Mobile Menu Toggle Button -->
            <div class="flex md:hidden">
                <button id="menu-btn" type="button" class="text-gray-600 hover:text-gray-900 focus:outline-none p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden md:hidden pt-4 pb-3 border-t border-gray-100 mt-3 space-y-3">
            <a href="/" class="block text-blue-600 font-medium px-2 py-1">Home</a>
            <a href="find-jobs" class="block text-gray-600 hover:text-blue-600 font-medium px-2 py-1">Find Jobs</a>
            <div class="pt-2 flex flex-col space-y-2">
                @if(session()->has('user'))
    <!-- Logged-In User Profile Pill with Avatar and Dropdown Arrow -->
    <div class="relative inline-block text-left">
        <a href="/user-profile/{{session('user.id')}}" class="flex items-center space-x-3 py-1.5 px-3 rounded-full hover:bg-gray-50 transition-colors group">
            <!-- User Avatar Circle -->
            <div class="w-10 h-8 rounded-full bg-blue-500 overflow-hidden flex items-center justify-center border border-blue-200 shadow-sm flex-shrink-0">
              @if(session('user-photo.image'))

    <img src="{{ asset('storage/' . session('user-photo.image')) }}"
         alt=""
         class="w-full h-full object-cover">

@else

<span class="text-white font-bold text-4xl tracking-wider select-none">
            {{ strtoupper(substr(session('user.name') ?? 'A', 0, 1)) }}
        </span>

@endif
            </div>
            
            <!-- User Name -->
            <span class="text-sm font-bold text-gray-900 group-hover:text-blue-600 transition-colors tracking-tight">
                {{ ucfirst(session('user.name')) }}
            </span>

            <!-- Dropdown Arrow Icon -->
            <svg class="w-4 h-4 text-blue-600 transition-transform group-hover:translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
            </svg>
        </a>
    </div>
@else
    <!-- Login Button -->
    <a href="user-login" class="px-5 py-2.5 text-sm font-semibold text-blue-600 border border-blue-600 rounded-xl hover:bg-blue-50 transition-colors shadow-sm">
        Login
    </a>
@endif
                <a href="#" class="w-full text-center px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 shadow-sm">
                    Post a Job
                </a>
            </div>
        </div>
    </div>
    
 
</header>





<main>
    @yield('content')
   
</main>

    <footer class="w-full bg-[#0b132b] text-white py-10 px-4 sm:px-6 lg:px-8 border-t border-slate-800 max-w-7xl container mx-auto">
    <div class="container mx-auto max-w-7xl flex flex-col md:flex-row items-center justify-between gap-6">
        
        <!-- Left Section: Logo & Copyright -->
        <div class="flex flex-col items-center md:items-start text-center md:text-left space-y-2">
            <!-- Footer Logo -->
            <a href="/" class="text-2xl font-bold tracking-tight text-white">
                Career<span class="text-blue-500">Vibe</span>
            </a>
            <!-- Copyright Notice -->
            <p class="text-xs sm:text-sm text-gray-400">
                &copy; 2026 xyz company, all rights reserved
            </p>
        </div>

        <!-- Right Section: Social Media Icons -->
        <div class="flex items-center space-x-3">
            <!-- Facebook -->
            <a href="#" class="w-10 h-10 rounded-full bg-slate-800 hover:bg-blue-600 flex items-center justify-center text-gray-300 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd"></path>
                </svg>
            </a>

            <!-- Twitter / X -->
            <a href="#" class="w-10 h-10 rounded-full bg-slate-800 hover:bg-blue-400 flex items-center justify-center text-gray-300 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path>
                </svg>
            </a>

            <!-- LinkedIn -->
            <a href="#" class="w-10 h-10 rounded-full bg-slate-800 hover:bg-blue-700 flex items-center justify-center text-gray-300 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd"></path>
                </svg>
            </a>

           <a href="#" class="w-10 h-10 rounded-full bg-slate-800 hover:bg-pink-600 flex items-center justify-center text-gray-300 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" clip-rule="evenodd"></path>
                </svg>
            </a>

            <!-- YouTube -->
            <a href="#" class="w-10 h-10 rounded-full bg-slate-800 hover:bg-red-600 flex items-center justify-center text-gray-300 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd" d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" clip-rule="evenodd"></path>
                </svg>
            </a>
        </div>

    </div>
</footer>
@if(session()->has('user'))
 <dialog id="uploadbox" class="w-[90%] max-w-md rounded-2xl p-0 shadow-2xl backdrop:bg-black/50">
    
   <form action="{{ route('user.uploadImage', session('user.id')) }}"
      method="POST"
      enctype="multipart/form-data"
      class="p-6">

    @csrf

    <h2 class="text-xl font-bold text-gray-900 mb-2">
        Change Profile Picture
    </h2>

    <p class="text-sm text-gray-500 mb-5">
        Select a new profile picture from your device.
    </p>

    <input
        type="file"
        name="image"
        id="image"
        accept="image/jpeg,image/png,image/jpg,image/webp"
        required
        class="w-full text-sm border border-gray-200 rounded-xl p-3"
    >

    @error('image')
        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
    @enderror

    <div class="flex justify-end gap-3 mt-6">
        <button type="button" id="cancel"
            class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700">
            Cancel
        </button>

        <button type="submit"
            class="px-5 py-2.5 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
            Upload
        </button>
    </div>
</form>
</dialog>
@endif

<!-- Simple Script for Mobile Toggle Functionality -->
<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    const links=document.querySelectorAll("ul.links li")

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });

   links.forEach((link)=>{
link.addEventListener("click",(e)=>{
//console.log(e.target.outerHTML)
e.target.classList.add(
    "text-blue-600",
    "border-b-2",
    "border-blue-600"
);
})
    
   }) 


</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const uploadphoto = document.getElementById("uploadphoto");
    const uploadbox = document.getElementById("uploadbox");
    const cancel = document.getElementById("cancel");

    if (uploadphoto && uploadbox) {
        uploadphoto.addEventListener("click", function () {
            uploadbox.showModal();
        });
    }

    if (cancel && uploadbox) {
        cancel.addEventListener("click", function () {
            uploadbox.close();
        });
    }

});
</script>
</body>
</html>