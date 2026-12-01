@extends("layout.app")
@section("title","find-job")
@section("content")

<div class="w-full bg-slate-50 border-b border-gray-100 py-8 px-4 sm:px-6 lg:px-8 container mx-auto max-w-7xl">

<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-0">
 @if(Session::has('exploremsg'))
<div id="success-message" class="w-full bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-500 ease-in-out opacity-100 transform translate-y-0 mb-6">
    
    <!-- Left: Icon & Alert Text -->
    <div class="flex items-center space-x-3">
        <!-- Checkmark Circle Icon -->
        <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <p class="text-xs sm:text-lg font-semibold tracking-tight">
            {{ Session::get('exploremsg') }}
        </p>
    </div>

    <!-- Right: Manual Dismiss / Close Button -->
    <button type="button" onclick="dismissAlert()" class="text-emerald-500 hover:text-emerald-800 p-1.5 rounded-lg hover:bg-emerald-100/60 transition-colors focus:outline-none">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

</div>
@endif

<script>
    function dismissAlert() {
        const message = document.getElementById('success-message');
        if (message) {
            // Apply fade-out and slide-up classes
            message.classList.add('opacity-0', '-translate-y-2');
            
            // Remove element completely after transition completes
            setTimeout(() => {
                message.style.display = 'none';
            }, 500);
        }
    }

    // Auto-dismiss after 3 seconds with smooth transition
    setTimeout(() => {
        dismissAlert();
    }, 3000);
</script>

 <div class="flex flex-col md:flex-row items-center justify-between">
        
        <!-- Left Side: Breadcrumb & Headings -->
        <div class="space-y-3 text-center md:text-left mb-6 md:mb-0">
            
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center justify-center md:justify-start space-x-2 text-sm text-gray-500 font-medium">
                <a href="/" class="flex items-center text-gray-600 hover:text-blue-600 transition-colors">
                    <!-- Home Icon -->
                    <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Home
                </a>
                <span class="text-gray-400">/</span>
                <span class="text-gray-800 font-semibold">Find Jobs</span>
            </nav>

            <!-- Main Section Title -->
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">
                Find Jobs
            </h1>

            <!-- Subtitle Description -->
            <p class="text-sm sm:text-base text-gray-500 font-normal">
                Search your favourite jobs and apply for job
            </p>

        </div>

        <!-- Right Side: Decorative Briefcase & Document Illustration Badge -->
        <div class="relative flex items-center justify-center">
            
            <!-- Background Soft Blue Glow / Shape -->
            <div class="absolute w-32 h-32 bg-blue-100/60 rounded-full blur-2xl -z-10"></div>

            <!-- Main Illustration Card Box -->
            <div class="relative bg-white/80 backdrop-blur-sm border border-blue-50 shadow-sm rounded-3xl p-5 flex items-center justify-center">
                
                <div class="relative w-28 h-28 sm:w-32 sm:h-32 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 shadow-inner">
                    <!-- Briefcase Icon -->
                    <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>

                    <!-- Document List Badge Overlay -->
                    <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-white rounded-xl flex items-center justify-center text-blue-600 shadow-md border border-blue-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>

            </div>
        </div>

    </div>

<!-- Include this custom CSS block in your head or stylesheet for smooth keyframes -->

<div class="col-span-1 md:col-span-2 lg:col-span-3 w-full mt-10">
    <div class="job_listing_area">
        <div class="job_lists">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                @foreach($jobs as $index => $job)
               <div class="animate-on-scroll bg-white border border-gray-100 p-6 rounded-3xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between" style="transition-delay: {{ ($index + 1) * 100 }}ms;">
    <div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $job['title'] }}</h3>
        <p class="text-sm text-gray-500 mb-4 leading-relaxed">{{ $job['description'] }}</p>
        
        <div class="bg-slate-50 p-4 rounded-2xl border border-gray-100 space-y-2 mb-6">
            <!-- Location (Map Pin SVG) -->
            <p class="mb-0 flex items-center text-xs text-gray-600 font-medium">
                <span class="text-blue-600 mr-2 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </span>
                <span>{{ $job['location'] }}</span>
            </p>

            <!-- Job Type (Briefcase / Employment Type SVG) -->
            <p class="mb-0 flex items-center text-xs text-gray-600 font-medium">
                <span class="text-blue-600 mr-2 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </span>
                <span>{{ ucfirst($job['job_type']) }}</span>
            </p>

            <!-- Salary / Compensation (Wallet / Banknote SVG) -->
            <p class="mb-0 flex items-center text-xs text-gray-600 font-medium">
                <span class="text-blue-600 mr-2 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
                <span>{{ $job['salary'] }}</span>
            </p>
        </div>
    </div>

    <div>
        <a href="/job-detail/{{ $job->id }}" class="w-full inline-flex items-center justify-center py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition-all">
            Details
        </a>
    </div>
</div>
                @endforeach

            </div>
        </div>
    </div>
</div>


</div>



<script>
    document.addEventListener("DOMContentLoaded", function () {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1 // Triggers when 10% of the card is visible
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target); // Animate only once per load
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach(card => {
            observer.observe(card);
        });
    });
</script>
@endsection

