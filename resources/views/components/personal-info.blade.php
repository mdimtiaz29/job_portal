<div class="w-full max-w-sm bg-white p-6 flex flex-col">
    
    <!-- Profile Header Section -->
<div class="flex flex-col items-center text-center pb-6 border-b border-gray-100">
    
    <!-- Profile Avatar with Camera Badge Overlay -->
    <div class="relative mb-4">
        
        <!-- Avatar Container -->
        <div class="w-28 h-28 rounded-full overflow-hidden border-2 border-white shadow-md bg-blue-600 flex items-center justify-center">
    @if(!empty($emp->image))
        <img src="{{ asset('storage/' . $emp->image) }}" alt="Profile Picture" class="w-full h-full object-cover">
    @else
        <span class="text-white font-bold text-4xl tracking-wider select-none">
            {{ strtoupper(substr($emp->name ?? 'A', 0, 1)) }}
        </span>
    @endif
</div>

        <!-- Camera Quick Action Button with 'group' wrapper for hover state -->
        <div class="absolute bottom-0 -right-2 inline-block group">
            
            <!-- Camera Trigger Button -->
            <button type="button" class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-md hover:bg-blue-700 transition-colors border-2 border-white focus:outline-none cursor-pointer" title="Change Photo">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </button>

            <!-- Dropdown Menu (Revealed on hover of the group container) -->
            <div class="absolute left-1/2 -translate-x-1/2 bottom-full mb-2 w-36 bg-white border border-gray-100 rounded-2xl shadow-xl py-1.5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[9999]">
                
                <a href="/profile-photo/delete/{{ session('user.id') }}" class="flex items-center px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors">
                    <svg class="w-4 h-4 mr-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Delete Photo
                </a>

            </div>

        </div>

    </div>

</div>

        <!-- User Name & Role -->
        <h2 class="text-xl font-bold text-gray-900 tracking-tight">{{$emp->name}}</h2>
        <p class="text-sm text-gray-500 font-normal mt-0.5">{{$emp->designation}}</p>

        <!-- Change Profile Picture Button -->
        <div class="w-full mt-5">
            <button type="button" id="uploadphoto" class="w-full inline-flex items-center justify-center py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-all duration-200 gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Change Profile Picture
            </button>
        </div>

    
    <!-- Navigation Menu List -->
    <nav class="mt-6 space-y-1.5">
        
        <!-- Active Link: Account Settings (with active blue highlight & left bar indicator) -->
        <a href="/user-profile/{{session('user.id')}}" class="relative flex items-center px-4 py-3 text-gray-600 rounded-2xl hover:text-gray-900 hover:bg-gray-50 font-semibold text-sm transition-colors group">
            
            <svg class="w-5 h-5 mr-3 text-blue-600 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Account Settings
        </a>

        <!-- Post a Job -->
        <a href="/post-job" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-2xl font-medium text-sm transition-colors group">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            Post a Job
        </a>

        <!-- My Jobs -->
        <a href="/my-job/{{session('user.id')}}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-2xl font-medium text-sm transition-colors group">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            My Jobs
        </a>

        <!-- Jobs Applied -->
        <a href="/jobs-applied" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-2xl font-medium text-sm transition-colors group">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
            </svg>
            Jobs Applied
        </a>

        <!-- Saved Jobs -->
        <a href="/saved-jobs" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-2xl font-medium text-sm transition-colors group">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
            </svg>
            Saved Jobs
        </a>
            <!-- Log out -->
<a href="/userlogout" class="flex items-center px-4 py-3 text-gray-600 rounded-2xl font-medium text-sm transition-colors group hover:text-red-500">
    <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
    </svg>
    Log out
</a>
    </nav>

<div class="w-full max-w-sm bg-blue-50/60 border border-blue-100 rounded-3xl p-6 sm:p-8 flex flex-col items-start shadow-sm mt-20">
    
    <!-- Top Content Layout (Rocket Icon & Headings Side-by-Side) -->
    <div class="flex items-start space-x-4 mb-6">
        
        <!-- Rocket Icon Container -->
        <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-blue-600 shadow-sm flex-shrink-0">
            <svg class="w-8 h-8 transform rotate-45" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.636 8.41m5.954 5.96l-5.954-5.96M5.72 13.04l2.12-2.12m5.66 5.66l-2.12-2.12M13 10V3L4 12h7v7l9-9h-7z"></path>
            </svg>
        </div>

        <!-- Heading & Subtitle -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 tracking-tight">Grow Your Business</h3>
            <p class="text-xs sm:text-sm text-gray-500 mt-1 leading-relaxed">
                Post a job and find the best talent for your team.
            </p>
        </div>

    </div>

    <!-- Need Help? Action Button -->
    <div class="w-full">
        <a href="#" class="w-full inline-flex items-center justify-center py-2.5 px-4 bg-white hover:bg-blue-600 text-blue-600 hover:text-white text-sm font-semibold border border-blue-200 rounded-xl shadow-sm transition-all duration-200">
            Need Help?
        </a>
    </div>

</div>

</div>
