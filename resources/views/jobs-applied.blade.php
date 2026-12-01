@extends("layout.app")
@section("title","applied-jobs")
@section("content")
<div class="container max-w-7xl mx-auto bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 space-y-6 my-5">
    
    <!-- Top Header: Title & Search Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-gray-100">
        
        <!-- Section Title with Icon -->
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">Your Applied Jobs</h2>
        </div>

        <!-- Search Input Bar -->
        <div class="w-full sm:w-72">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input 
                    type="text" 
                    placeholder="Search jobs..." 
                    class="w-full pl-11 pr-4 py-2.5 bg-white border border-gray-300 rounded-2xl text-gray-800 placeholder-gray-600 text-xs sm:text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors shadow-lg"
                >
            </div>
        </div>

    </div>

    <!-- Applied Jobs List Container -->
   <div class="space-y-4">
    @forelse($appliedJobs as $apply)
        <!-- Single Applied Job Card -->
        <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row items-start md:items-center justify-between gap-4 group">
            
            <div class="flex items-start space-x-4">
                <!-- Company Initial Badge / Logo Box -->
                <div class="w-14 h-14 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 font-bold text-xl flex-shrink-0 shadow-inner">
                    {{ strtoupper(substr($apply->job->company_name ?? 'C', 0, 1)) }}
                </div>

                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h3 class="text-base font-bold text-gray-900 tracking-tight">
                            {{ $apply->job->title }}
                        </h3>
                    </div>

                    <p class="text-xs sm:text-sm text-gray-600 font-medium">
                        {{ $apply->job->company_name }}
                    </p>

                    <!-- Job Meta Details (Location & Job Type) -->
                    <div class="flex flex-wrap items-center text-xs text-gray-500 gap-y-1 pt-0.5">
                        <!-- Location Icon & Text -->
                        <span class="flex items-center mr-3">
                            <svg class="w-3.5 h-3.5 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $apply->job->location }}
                        </span>

                        <span class="text-gray-300 mr-3">|</span>

                        <!-- Job Type Icon & Text -->
                        <span class="flex items-center mr-3">
                            <svg class="w-3.5 h-3.5 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            {{ ucfirst($apply->job->job_type) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right Section: Application Date & Action Buttons -->
            <div class="flex items-center justify-between md:justify-end w-full md:w-auto pt-3 md:pt-0 border-t md:border-t-0 border-gray-100 gap-4">
                
                <!-- Applied Date -->
                <div class="flex items-center text-xs text-gray-400 font-medium">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Applied on: {{ $apply->applied_date }}
                </div>

                <div class="flex items-center gap-2">
                    <!-- View Details Button -->
                    <a href="{{ url('job-detail/' . $apply->job->id) }}" class="inline-flex items-center px-3.5 py-2 bg-white hover:bg-gray-50 text-blue-600 border border-blue-200 text-xs font-semibold rounded-xl transition-colors gap-1 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Details
                    </a>

                    <!-- Cancel Application Button -->
                    <a href="/cancel-application/{{ $apply->id }}"
                       onclick="return confirm('Do you want to cancel this job application?')"
                       class="inline-flex items-center px-3.5 py-2 bg-white hover:bg-red-50 text-red-600 border border-red-200 text-xs font-semibold rounded-xl transition-colors gap-1 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </a>
                </div>

            </div>

        </div>

    @empty
        <!-- Empty State Container -->
        <div class="bg-white border border-gray-100 rounded-3xl p-10 text-center shadow-sm">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-900 tracking-tight">
                No Applied Jobs Yet!
            </h3>

            <p class="text-sm text-gray-500 mt-1 max-w-sm mx-auto">
                You haven't applied to any jobs yet. Explore available opportunities and apply to the ones that match your profile.
            </p>

            <a href="/explore-job" class="inline-flex items-center justify-center mt-5 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-md transition-all">
                Explore Jobs
            </a>
        </div>
    @endforelse
</div>

</div>

@endsection