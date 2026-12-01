@extends("layout.app")
@section("title","job-details")
@section("content")
<div class="container max-w-7xl mx-auto bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 lg:p-10 space-y-8 my-5">

<!-- Session Messages Container -->
<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-0">
 @if(Session::has('applicantCount'))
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
            {{ Session::get('applicantCount') }}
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


<!-- Session Messages Container -->
<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-0">
 @if(Session::has('applicant'))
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
            {{ Session::get('applicant') }}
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


<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-0">
 @if(Session::has('applyFail'))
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
            {{ Session::get('applyFail') }}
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




    <a href="javascript:history.back()" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors gap-2 group">
    <!-- Left Arrow Icon -->
    <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
    </svg>
    <span>Back to Jobs</span>
</a>


    <!-- Top Header: Logo, Title, Location, Type, Date, Save & Apply -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-8 border-b border-gray-100 mt-5">
        
        <div class="flex items-start space-x-4">
            
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gray-900 flex items-center justify-center text-white font-bold text-2xl sm:text-3xl flex-shrink-0 shadow-inner">
                 {{ strtoupper(substr($job->company_name ?? 'C', 0, 1)) }}
            </div>

            <div class="space-y-1.5">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">{{$job->title}}</h1>
                
<div class="flex flex-wrap items-center text-xs sm:text-sm text-gray-500 gap-x-4 gap-y-1">
    <!-- Location -->
    <span class="flex items-center">
        <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        {{ $job->location }}
    </span>

    <!-- Job Type -->
    <span class="flex items-center pl-4 border-l border-gray-200">
        <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
        {{ $job->job_type }}  
    </span>

    <!-- Posted Date -->
    <span class="flex items-center text-gray-500 pl-4 border-l border-gray-200">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Posted on: {{ $job->created_at->format('M d, Y') }}
    </span>

    <!-- Vacancy -->
    <span class="flex items-center text-gray-500 pl-4 border-l border-gray-200">
        <span class="mr-1">📅</span> Vacancy: {{ $job->vacancy }}
    </span>
</div>
            </div>
        </div>
        <!-- Action Buttons: Save & Apply -->
        <div class="flex items-center space-x-3">
          @if($savedJobs == 2)
    {{-- Job already saved --}}
    <a href="/save-job/{{ $jobid }}"
       class="p-3 bg-blue-50 hover:bg-red-50 text-red-600 border border-red-200 rounded-2xl transition-colors shadow-sm"
       title="Remove Saved Job">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>

        <!-- Your heart SVG -->
    </a>
@else
    {{-- Job not saved --}}
    <a href="/save-job/{{ $jobid }}"
       class="p-3 bg-white hover:bg-blue-50 text-blue-600 border border-blue-200 rounded-2xl transition-colors shadow-sm"
       title="Save Job">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>

        <!-- Your heart SVG -->
    </a>
@endif
            <a href="/apply-job/{{$jobid}}" class="inline-flex items-center justify-center px-6 py-3 w-[200px] max-w-xs bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-2xl shadow-md transition-all gap-2">
                Apply Now &rarr;
            </a>
        </div>

    </div>

    <!-- Quick Stats Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x-3 divide-white bg-blue-100/50 p-4 rounded-2xl border border-gray-100">
        <div class="flex items-center space-x-3 p-2">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <div class="text-sm font-bold text-gray-900">{{ $jobCount->applications_count }}</div>
                <div class="text-xs text-gray-500">Applicants</div>
            </div>
        </div>

        <div class="flex items-center space-x-3 p-2 sm:pl-6">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-sm font-bold text-gray-900">{{ $job->created_at->diffForHumans() }}</div>
                <div class="text-xs text-gray-500">Posted</div>
            </div>
        </div>

        <div class="flex items-center space-x-3 p-2 sm:pl-6">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <div class="text-sm font-bold text-gray-900">{{ $job->company_name }}</div>
                <div class="text-xs text-gray-500">Company</div>
            </div>
        </div>
    </div>

<div class="space-y-2 mb-3">
    <!-- Header with centered icon and text -->
    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>Salary</span>
    </h2>

    <!-- Indented salary value with proper text styling -->
    <p class="text-base font-semibold text-gray-700 pl-7">
        {{ $job->salary }}
    </p>
</div>


<div class="space-y-2 mb-3">
    <!-- Header with centered icon and text -->
    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
        </svg>
        <span>Experience</span>
    </h2>

    <!-- Modern Badge Layout aligned perfectly under the text -->
    <div class="ml-7">
        <span class="inline-flex items-center px-3 py-1 text-sm font-medium text-blue-700 bg-blue-50 rounded-full border border-blue-100 shadow-sm">
            {{ $job->experience }}
        </span>
    </div>
</div>


    <!-- Job Description Section -->
    <div class="space-y-3 mb-3">
        <h2 class="text-lg font-bold text-gray-900 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Job Description
        </h2>
        <p class="text-sm text-gray-600 leading-relaxed">
           {{$job->description}}
        </p>
    </div>

    <!-- Qualifications -->
    <div class="space-y-3 mb-3">
        <h2 class="text-lg font-bold text-gray-900 flex items-center">
              <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>         Job Qualification
        </h2>
        <p class="text-sm text-gray-600 leading-relaxed">
           {{$job->qualification}}
        </p>
    </div>
       


 <div class="space-y-3">
        <h3 class="text-lg font-bold text-gray-900 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
            Benefits
        </h3>
         <p class="text-sm text-gray-600 leading-relaxed">
           {{$job->benefits}}
        </p>
    </div>

  
<div class="bg-slate-100 border border-gray-100 rounded-2xl pt-6">
        <h3 class="text-base font-bold text-gray-900 flex items-center">
      <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Company Details
        </h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
            <div>
                <div class="text-xs font-semibold text-gray-600 mb-1">Company Name</div>
                <div class="text-sm font-bold text-gray-900">{{$job->company_name}}</div>
            </div>
            <div>
                <div class="text-xs text-gray-600 font-semibold mb-1">Location</div>
                <div class="text-sm font-medium text-gray-700 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{$job->location}}
                </div>
            </div>
            <div>
                <div class="text-xs text-gray-600 font-semibold mb-1">Website</div>
                <a href="https://www.techcorp.com" target="_blank" class="text-sm font-semibold text-blue-600 hover:underline flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                   {{$job->website}}
                </a>
            </div>
        </div>
    </div>

    </div>


</div>

@endsection