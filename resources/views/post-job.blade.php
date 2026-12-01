@extends("layout.app")
@section("title","post-job")
@section("content")
<div class="w-full bg-slate-50 border-b border-gray-100 py-8 px-4 sm:px-6 lg:px-8 container mx-auto max-w-7xl">
     @if(Session::has('posted'))
<div id="success-message" class="w-full bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-500 ease-in-out opacity-100 transform translate-y-0 mb-6">
    
    <!-- Left: Icon & Alert Text -->
    <div class="flex items-center space-x-3">
        <!-- Checkmark Circle Icon -->
        <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <p class="text-xs sm:text-sm font-semibold tracking-tight">
            {{ Session::get('posted') }}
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
                <span class="text-gray-800 font-semibold">Post a Job</span>
            </nav>

            <!-- Main Section Title -->
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">
                Post a Job
            </h1>

            <!-- Subtitle Description -->
            <p class="text-sm sm:text-base text-gray-500 font-normal">
                Find the right talent for your company
            </p>

        </div>

        <!-- Right Side: Decorative Illustration / Briefcase Vector Badge -->
        <div class="relative flex items-center justify-center">
            
            <!-- Background Soft Blue Glow / Shape -->
            <div class="absolute w-32 h-32 bg-blue-100/60 rounded-full blur-2xl -z-10"></div>

            <!-- Main Illustration Card Box -->
            <div class="relative bg-white/80 backdrop-blur-sm border border-blue-50 shadow-sm rounded-3xl p-5 flex items-center justify-center">
                
                <div class="relative w-24 h-24 sm:w-28 sm:h-28 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 shadow-inner">
                    <!-- Briefcase Icon -->
                    <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>

                    <!-- Plus Badge Overlay -->
                    <div class="absolute -bottom-2 -right-2 w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-md border-2 border-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                </div>

            </div>
        </div>

    </div>


 <div class="grid md:grid-cols-3 grid-cols-1 mt-10 gap-5">
    <div class="bg-white border border-gray-100 rounded-3xl shadow-sm outline-0">

@include("components.personal-info")

    </div>
    <div class="bg-white outline-0 col-span-2">

    <div class="w-full bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 lg:p-10">
    
    <!-- Section Header with Briefcase Badge -->
    <div class="flex items-start space-x-4 pb-6 border-b border-gray-100 mb-8">
        <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
        </div>
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">Job Details</h2>
            <p class="text-sm text-gray-500 mt-0.5">Provide the details about the job you want to post.</p>
        </div>
    </div>

    <!-- Job Details Form -->
    <form action="/job-store/{{session('user.id')}}" method="POST" class="space-y-6">
        
        <!-- Row 1: Title & Category -->
        <div class="space-y-6">
    <!-- Row 1: Title & Category -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Title -->
        <div>
            <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Title <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <input 
                    type="text" 
                    name="title" 
                    id="title" 
                    placeholder="Enter job title" 
                    value="{{old('title')}}"
                    class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                    " "
                >
            </div>
        </div>

        <!-- Category -->
      <div>
    <label for="category" class="block text-sm font-semibold text-gray-700 mb-1.5">
        Category <span class="text-red-500">*</span>
    </label>

    <div class="relative">
        <!-- Left Icon: Categories / Folder Grid -->
        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
            </svg>
        </span>

        <select
            name="category"
            id="category"
            class="w-full pl-11 pr-10 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 appearance-none cursor-pointer transition-colors"
        
        >
            <option value="">Select a Category</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach

        </select>

        <!-- Right Dropdown Arrow Icon -->
        <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 pointer-events-none">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </span>
    </div>
                              @error('category')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
</div>
    </div>

    <!-- Row 2: Job Type & Experience Level -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Job Type -->
        <div>
            <label for="job_type" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Job Type <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <select 
                    name="job_type" 
                    id="job_type" 
                    class="w-full pl-11 pr-10 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 appearance-none cursor-pointer transition-colors"
                
                >
                    <option value="">Select Job Type</option>
                    <option value="full-time" {{ old('job_type') == "full-time" ? 'selected' : '' }}>Full Time</option>
                    <option value="part-time" {{ old('job_type') == "part-time" ? 'selected' : '' }}>Part Time</option>
                    <option value="remote" {{ old('job_type') == "remote" ? 'selected' : '' }}>Remote</option>
                    <option value="internship">Internship</option>
                </select>
                <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </span>
            </div>
                                                    @error('job_type')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
        </div>

        <!-- Experience Level -->
        <div>
            <label for="experience" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Experience Level <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
                <select 
                    name="experience" 
                    id="experience" 
                    class="w-full pl-11 pr-10 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 appearance-none cursor-pointer transition-colors"
                
                >
                    <option value="">Select Experience Level</option>
                    <option value="Entry Level" {{ old('experience') == "Entry level" ? 'selected' : '' }}>Entry Level (0-1 Years)</option>
                    <option value="Mid Level" {{ old('experience') == "Mid Level" ? 'selected' : '' }}>Mid Level (2-4 Years)</option>
                    <option value="Senior Level" {{ old('experience') == "Senior Level" ? 'selected' : '' }}>Senior Level (5+ Years)</option>
                </select>
                <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </span>
            </div>
                                        @error('experience')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
        </div>
    </div>

    <!-- Row 3: Salary Range & Location -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Salary Range -->
        <div>
            <label for="salary" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Salary Range <span class="text-gray-400 font-normal">(Optional)</span>
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <input 
                    type="text" 
                    name="salary" 
                    id="salary" 
                    placeholder="e.g. 2–4 Lacs PA" 
                    value="{{old('salary')}}"
                    class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                >
            </div>
                            @error('salary')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
        </div>

        <!-- Location -->
        <div>
            <label for="location" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Location <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                <input 
                    type="text" 
                    name="location" 
                    id="location" 
                    placeholder="Enter location (e.g. Noida)" 
                    value="{{old('locaion')}}"
                    class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                
                >
            </div>
                            @error('location')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
        </div>

    </div>

    <!-- Row 4: Vacation & Vacancy -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        

        <!-- Vacancy -->
        <div>
            <label for="vacancy" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Vacancy <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </span>
                <input 
                    type="number" 
                    name="vacancy" 
                    id="vacancy" 
                    placeholder="e.g. 5" 
                    min="1"
                    value="{{old('vacancy')}}"
                    class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                
                >
            </div>
                                  @error('vacancy')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
        </div>
    </div>

    <!-- Row 5: Benefits & Qualifications -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
        <!-- Benefits -->
        <div>
            <label for="benefits" class="block text-sm font-semibold text-gray-700 mb-1">
                Benefits
            </label>
            <p class="text-xs text-gray-400 mb-1.5">Mention key benefits of this job.</p>
            <div class="relative">
                <textarea 
                    name="benefits" 
                    id="benefits" 
                    rows="4" 
                    maxlength="500"
                    placeholder="e.g. Health insurance, flexible hours, remote work..." 
                    value="{{old('benefits')}}"
                    class="w-full p-4 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors resize-none"
                ></textarea>
                <div class="text-right text-xs text-gray-400 mt-1">
                    0/500
                </div>
            </div>
                      @error('benefits')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
        </div>

        <!-- Qualifications -->
        <div>
            <label for="qualifications" class="block text-sm font-semibold text-gray-700 mb-1">
                Qualifications
            </label>
            <p class="text-xs text-gray-400 mb-1.5">Specify the qualifications.</p>
            <div class="relative">
                <textarea 
                    name="qualification" 
                    id="qualifications" 
                    rows="4" 
                    maxlength="500"
                    placeholder="e.g. Bachelor's degree, relevant experience..." 
                    value="{{old('qualification')}}"
                    class="w-full p-4 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors resize-none"
                ></textarea>
                <div class="text-right text-xs text-gray-400 mt-1">
                    0/500
                </div>
            </div>
                                    @error('qualification')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
        </div>
    </div>

    <!-- Row 6: Job Description -->
    <div>
        <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">
            Job Description
        </label>
        <p class="text-xs text-gray-400 mb-1.5">Provide a detailed overview of the role, responsibilities, and expectations.</p>
        <div class="relative">
            <textarea 
                name="description" 
                id="description" 
                rows="5" 
                maxlength="2000"
                placeholder="Enter job description..." 
                value="{{old('description')}}"
                class="w-full p-4 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors resize-none"
            
            ></textarea>
            <div class="text-right text-xs text-gray-400 mt-1">
                0/2000
            </div>
        </div>
                        @error('description')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
    </div>
</div>

        <!-- Row 5: Keywords -->
        <div>
            <label for="keywords" class="block text-sm font-semibold text-gray-700 mb-1">
                Keywords
            </label>
            <p class="text-xs text-gray-400 mb-1.5">Add relevant keywords (separated by commas).</p>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </span>
                <input 
                    type="text" 
                    name="keywords" 
                    id="keywords" 
                    placeholder="e.g. React, Node.js, Marketing, Accountant" 
                    value="{{old('keywords')}}"
                    class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                >
            </div>
                @error('keywords')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror 
        </div>


        <div class="w-full bg-blue-50/60 border border-blue-100 rounded-3xl shadow-sm p-6 sm:p-8 lg:p-10">
    
    <!-- Section Header with Building Badge -->
    <div class="flex items-start space-x-4 pb-6 border-b border-gray-100 mb-8">
        <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">Company Details</h2>
            <p class="text-sm text-gray-500 mt-0.5">Tell us about your company.</p>
        </div>
    </div>

   
        
        <!-- 3-Column Layout for Company Fields -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Company Name -->
            <div>
                <label for="company_name" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Company Name <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </span>
                    <input 
                        type="text" 
                        name="company_name" 
                        id="company_name" 
                        placeholder="Enter company name" 
                        value="{{old('company_name')}}"
                        class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                    
                    >
                </div>
                       @error('company_name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror  
            </div>

            <!-- Company Location -->
            <div>
                <label for="company_location" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Company Location <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </span>
                    <input 
                        type="text" 
                        name="company_location" 
                        id="company_location" 
                        placeholder="Enter company location" 
                        value="{{old('company_location')}}"
                        class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                        
                    >
                </div>
                                  @error('company_location')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror  
            </div>

            <!-- Website -->
            <div>
                <label for="website" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Website <span class="text-gray-400 font-normal">(Optional)</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                        </svg>
                    </span>
                    <input 
                        type="url" 
                        name="website" 
                        id="website" 
                        placeholder="https://www.yourcompany.com" 
                        class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                    >
                </div>
                  @error('website')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror  
            </div>

        </div>

    
</div>

<button 
    type="submit" 
    class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition-all duration-200 gap-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
>
    <!-- Save / Floppy Disk Icon -->
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
    </svg>
    <span>Save Job</span>
</button>

    </form>
</div>


    
</div>





</div>


@endsection