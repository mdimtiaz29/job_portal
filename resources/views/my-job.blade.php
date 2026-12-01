@extends("layout.app")
@section("title","my-job")
@section("content")
<div class="w-full bg-slate-50 border-b border-gray-100 py-8 px-4 sm:px-6 lg:px-8 container mx-auto max-w-7xl ">
    <div class="flex flex-col md:flex-row items-center justify-between">
        
        <!-- Left Side: Breadcrumb & Headings -->
        <div class="space-y-3 text-center md:text-left mb-6 md:mb-0">
            
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center justify-center md:justify-start space-x-2 text-sm text-gray-500 font-medium">
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 transition-colors">
                    <!-- Home Icon -->
                    <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Home
                </a>
                <span class="text-gray-400">/</span>
                <span class="text-gray-800 font-semibold">My Jobs</span>
            </nav>

            <!-- Main Section Title -->
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">
                My Jobs
            </h1>

            <!-- Subtitle Description -->
            <p class="text-sm sm:text-base text-gray-500 font-normal">
                Manage your posted jobs and track applications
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



    <div class="mt-10">
    
  <div class="bg-white outline-0 col-span-2">

<div class="w-full flex flex-col md:flex-row items-center justify-between gap-4 py-4">
    
    <!-- Left: Filter Pills (All Jobs, Active, Closed) -->
    <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
        <!-- Active Filter Pill -->
        <a href="/my-job/{{session('user.id')}}" class="px-5 py-2.5 text-gray-600 hover:bg-blue-50/60 text-xs sm:text-sm font-semibold rounded-full shadow-lg transition-all border border-blue-100">
            All Jobs ({{$totalJobs}})
</a>
        <!-- Inactive Filter Pill -->
        <a href="/active-job/{{session('user.id')}}" class="px-5 py-2.5 bg-white hover:bg-blue-50/60 text-gray-600 border border-blue-100 text-xs sm:text-sm font-semibold rounded-full transition-colors shadow-lg">
            Active ({{$activeJobs}})
</a>
        <!-- Inactive Filter Pill -->
        <a href="/close-job/{{session('user.id')}}" class="px-5 py-2.5 bg-white hover:bg-blue-50/60 text-gray-600 border border-blue-100 text-xs sm:text-sm font-semibold rounded-full transition-colors shadow-lg">
             Closed ({{ $closeJobs > 0 ? $closeJobs : 0 }})
        </a>
    </div>

    <!-- Right: Search Input Bar -->
    <div class="w-full md:w-72 lg:w-80">
        <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                <!-- Search Icon -->
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input 
                type="text" 
                name="search_jobs" 
                placeholder="Search your jobs..." 
                class="w-full pl-11 pr-4 py-2.5 bg-white border border-blue-100 rounded-full text-gray-800 placeholder-gray-400 text-xs sm:text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors shadow-sm"
            >
        </div>
    </div>

</div>


<div class="w-full bg-white border border-gray-100 rounded-3xl shadow-sm overflow-auto">
    
    <!-- Table Header / Title Bar -->
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-base sm:text-lg font-bold text-gray-900 tracking-tight">Posted Jobs Overview</h3>
        <span class="text-xs font-semibold text-gray-500 bg-gray-50 px-3 py-1.5 rounded-xl border border-gray-100">Total: {{$totalJobs}} Jobs</span>
    </div>

    <!-- Responsive Table Container -->
    <div class="overflow-x-auto overflow-y-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/70 border-b border-gray-100 text-sm font-semibold text-gray-500 uppercase tracking-wider">
                <tr>
                    <th scope="col" class="py-4 px-6">Title</th>
                    <th scope="col" class="py-4 px-6">Job Created</th>
                    <th scope="col" class="py-4 px-6">Applicants</th>
                    <th scope="col" class="py-4 px-6">Status</th>
                    <th scope="col" class="py-4 px-6 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                


    @forelse($job as $jobs)

        <tr class="hover:bg-blue-50/30 transition-colors">

            {{-- Job Information --}}
            <td class="py-4 px-6">
                <div class="font-bold text-gray-900">
                    {{ $jobs->title }}
                </div>

                <div class="text-xs text-gray-400 mt-0.5">
                    {{ $jobs->job_type }} &bull; {{ $jobs->location }}
                </div>
            </td>

            {{-- Posted Date --}}
            <td class="py-4 px-6 text-sm text-gray-500 font-medium">
                {{ $jobs->created_at->format('d M, Y') }}
            </td>

            {{-- Total Applications --}}
            <td class="py-4 px-6">
                <a href="/view-applicant/{{$jobs->id}}" class="inline-flex items-center text-sm font-semibold text-gray-700 hover:font-medium bg-gray-50 px-2.5 py-1 rounded-lg hover:underline">
                    {{ $jobs->applications_count }} Applications
</a>
            </td>

            {{-- Job Status --}}
            <td class="py-4 px-6">
                @if($jobs->status == 1)

                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-semibold bg-emerald-50 text-emerald-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                        Active
                    </span>

                @else

                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-semibold bg-red-50 text-red-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span>
                        Inactive
                    </span>

                @endif
            </td>

            {{-- Dropdown Actions --}}
            <td class="py-4 px-6 text-right relative">

                <div class="inline-block text-left">

                    <button type="button"
                        class="p-2 text-gray-400 hover:text-blue-600 rounded-xl hover:bg-gray-100 transition-colors focus:outline-none"
                        onclick="toggleDropdown(this)">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                        </svg>

                    </button>

                    <div class="dropdown-menu hidden absolute right-6 mt-1 w-36 bg-white border border-gray-100 rounded-2xl shadow-xl py-1.5 z-20 text-xs">

                        {{-- View --}}
                        <a href="{{ url('/job-detail/'.$jobs->id) }}"
                            class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 font-medium transition-colors">
                            View
                        </a>

                        {{-- Edit --}}
                        <a href="{{ url('/edit-job/'.$jobs->id) }}"
                            class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 font-medium transition-colors">
                            Edit
                        </a>

                        {{-- Remove --}}
                        <a href="{{ url('/delete-job/'.$jobs->id) }}"
                            onclick="return confirm('Are you sure you want to delete this job?')"
                            class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 font-medium transition-colors">
                            Remove
                        </a>

                    </div>

                </div>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="5" class="text-center py-10 text-gray-600">
                You haven't posted any jobs yet.
            </td>
        </tr>

    @endforelse



            </tbody>
        </table>
    </div>
</div>





  </div>
</div>

</div>

<!-- Simple Vanilla JS for Action Dropdown Toggle -->
<script>
    function toggleDropdown(button) {
        const menu = button.nextElementSibling;
        // Close all other open dropdowns first
        document.querySelectorAll('.dropdown-menu').forEach(m => {
            if (m !== menu) m.classList.add('hidden');
        });
        menu.classList.toggle('hidden');
    }

    // Close dropdowns when clicking outside
    window.addEventListener('click', function(e) {
        if (!e.target.closest('button')) {
            document.querySelectorAll('.dropdown-menu').forEach(m => {
                m.classList.add('hidden');
            });
        }
    });
</script>

@endsection
