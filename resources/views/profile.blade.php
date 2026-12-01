@extends("layout.app")

@section("title","user-profile")

@section("content")
<div class="w-full bg-slate-50 border-b border-gray-100 py-8 px-4 sm:px-6 lg:px-8 max-w-7xl container mx-auto">


 @if(Session::has('changepass'))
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
            {{ Session::get('changepass') }}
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




    <div class="container mx-auto max-w-7xl flex flex-col md:flex-row items-center justify-between">
        

                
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
                <span class="text-gray-800 font-semibold">Account Settings</span>
            </nav>

            <!-- Main Section Title -->
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">
                Account Settings
            </h1>

            <!-- Subtitle Description -->
            <p class="text-sm sm:text-base text-gray-500 font-normal">
                Manage your profile, security and preferences
            </p>

        </div>

        <!-- Right Side: Decorative Illustration / Profile Vector Badge -->
        <div class="hidden md:flex relative items-center justify-center">
            
    <!-- Background Soft Blue Glow / Shape -->
    <div class="absolute w-32 h-32 bg-blue-100/60 rounded-full blur-2xl -z-10"></div>

    <!-- Main Illustration Card Box -->
    <div class="relative bg-white/80 backdrop-blur-sm border border-blue-50 shadow-sm rounded-3xl p-5 flex items-center justify-center">
        
        <div class="relative w-24 h-24 sm:w-28 sm:h-28 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 shadow-inner">
            <!-- User Avatar Icon -->
            <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 21a8 8 0 1116 0H4z" clip-rule="evenodd"></path>
            </svg>

            <!-- Settings Cog Badge Overlay -->
            <div class="absolute -bottom-2 -right-2 w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-md border-2 border-white">
                <svg class="w-5 h-5 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
        </div>

    </div>
</div>

    </div>



            <!-- profile info -->
    <div class="grid md:grid-cols-3 grid-cols-1 mt-10 gap-5">
    <div class="bg-white border border-gray-100 rounded-3xl shadow-sm outline-0">

@include("components.personal-info")

    </div>
    <div class="bg-white outline-0 col-span-2">


<div class="w-full bg-white p-6 sm:p-8 lg:p-10 border border-gray-100 rounded-3xl shadow-sm">
    
    <!-- Section Header -->
    <div class="flex items-start space-x-4 pb-6 border-b border-gray-100 mb-8">
        <!-- User Icon Badge -->
        <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 21a8 8 0 1116 0H4z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">My Profile</h2>
            <p class="text-sm text-gray-500 mt-0.5">Update your personal information and professional details.</p>
        </div>
    </div>

    <!-- Profile Update Form -->
<form action="/user-update/{{$emp->id}}" method="POST" class="space-y-6">
        @csrf
        <!-- Row 1: Name & Email -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Name <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                     value="{{$emp->name}}"
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                    required
                >
                @error('name')
    <p class="text-red-500 text-sm">{{ $message }}</p>
@enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Email <span class="text-red-500">*</span>
                </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                              value="{{$emp->email}}"
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                    
                >
                @error('email')
    <p class="text-red-500 text-sm">{{ $message }}</p>
@enderror
            </div>
        </div>

        <!-- Row 2: Designation & Phone Number -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Designation -->
            <div>
                <label for="designation" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Designation <span class="text-red-500">*</span>
                </label>
      <input 
    type="text" 
    name="designation" 
    id="designation" 
    value="{{ old('designation', $emp->designation ?? '') }}"
    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
>
         
            </div>

            <!-- Phone Number -->
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Phone Number <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="mobile" 
                    id="phone" 
                         value="{{ old('moblie', $emp->mobile ?? '') }}"
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                    required
                >
         
            </div>
        </div>

        <!-- Row 3: Location & Bio -->
       <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
    
    <!-- Location -->
    <div>
        <label for="location" class="block text-sm font-semibold text-gray-700 mb-1.5">
            Location <span class="text-red-500">*</span>
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                <!-- Location Pin Icon -->
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </span>
            <input 
                type="text" 
                name="location" 
                id="location" 
                    value="{{ old('location', $emp->location ?? '') }}"
                class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                required
            >
         
        </div>
    </div>

    <!-- Bio -->
    <div>
        <label for="bio" class="block text-sm font-semibold text-gray-700 mb-1.5">Bio</label>
        <div class="relative">
          <textarea 
    name="bio" 
    id="bio" 
    rows="4" 
    maxlength="300"
    class="w-full p-4 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors resize-none"
>{{ old('bio', $emp->bio ?? '') }}</textarea>
            <!-- Character Counter -->
            <div class="text-right text-xs text-gray-400 mt-1">
                124/300
            </div>
        </div>
    </div>

</div>

        <!-- Skills Section -->
     <div>
    <label class="block text-sm font-bold text-gray-900 mb-2">
        Skills
    </label>

    <!-- Skills Container (Pills + Add Button) -->
    <div id="skills-container" class="flex flex-wrap items-center gap-2.5">

        @if(!empty($emp->skills))
            @foreach(explode(',', $emp->skills) as $skill)
                @if(trim($skill) !== '')
                    <span class="inline-flex items-center px-4 py-2 bg-blue-50/80 border border-blue-100 text-blue-900 text-xs sm:text-sm font-semibold rounded-full shadow-sm group">
                        <span class="mr-2">{{ trim($skill) }}</span>
                        <button type="button" class="text-blue-400 hover:text-red-500 transition-colors focus:outline-none remove-skill-btn" data-skill="{{ trim($skill) }}">
                            &times;
                        </button>
                    </span>
                @endif
            @endforeach
        @endif

        <!-- Add Skill Pill Button -->
        <button id="open-modal-btn" type="button" class="inline-flex items-center px-4 py-2 bg-blue-50/80 hover:bg-blue-100/80 border border-blue-100 text-blue-600 text-xs sm:text-sm font-semibold rounded-full transition-colors shadow-sm gap-1.5">
            <span>+</span>
            <span>Add Skill</span>
        </button>

    </div>

    <!-- Hidden Input bound to Database value -->
    <input 
        type="hidden" 
        name="skills" 
        id="skills-input"
        value="{{ old('skills', $emp->skills ?? '') }}"
    >
</div>

<!-- Add Skill Modal Dialog (Hidden by Default) -->
<div id="skill-modal" class="fixed inset-0 z-[9999] flex items-center justify-center bg-gray-900/50 backdrop-blur-sm hidden">
    <div class="bg-white border border-gray-100 rounded-3xl shadow-xl max-w-md w-full p-6 sm:p-8 m-4 transform transition-all">
        
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900">Add New Skill</h3>
            <button id="close-modal-btn" type="button" class="text-gray-400 hover:text-gray-600 focus:outline-none text-xl font-semibold">&times;</button>
        </div>

        <p class="text-sm text-gray-500 mb-4">Type the name of the skill you want to add to your profile.</p>

        <!-- Skill Input Form -->
        <div class="space-y-4">
            <div>
                <input 
                    type="text" 
                    id="new-skill-input" 
                    placeholder="" 
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                >
            </div>

            <!-- Modal Action Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-2">
                <button id="cancel-modal-btn" type="button" class="px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-semibold text-xs rounded-xl transition-colors">
                    Cancel
                </button>
                <button id="confirm-add-skill-btn" type="button" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-md transition-all">
                    Add Skill
                </button>
            </div>
        </div>

    </div>
</div>

        <!-- Form Action Buttons -->
        <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
            <!-- Save Changes Button -->
            <button 
                type="submit" 
                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition-all duration-200"
            >
                Save Changes
            </button>
            <!-- Cancel Button -->
            <button 
                type="reset" 
                class="px-6 py-3 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-semibold text-sm rounded-xl transition-colors"
            >
                Cancel
            </button>
        </div>

    </form>
</div>


<div class="w-full bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 lg:p-10 mt-10">
    
    <!-- Section Header -->
    <div class="flex items-start space-x-4 pb-6 border-b border-gray-100 mb-8">
        <!-- Lock Icon Badge -->
        <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </div>
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">Change Password</h2>
            <p class="text-sm text-gray-500 mt-0.5">Keep your account secure with a strong password.</p>
        </div>
    </div>

<!-- Password Change Form -->
    <form action="/change-password" method="post" class="space-y-8 collectsvg">
        @csrf
        <!-- 3-Column Password Inputs Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Current Password -->
           <div>
    <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-1.5">
        Current Password <span class="text-red-500">*</span>
    </label>
    <div class="relative">
        <input 
            type="password" 
            name="current_password" 
            id="current_password" 
            placeholder="Enter current password" 
            minlength="8"
            class="w-full pl-4 pr-11 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
            required
        >
        <!-- Toggle Visibility Button -->
        <button 
            type="button" 
            id="toggle-current-password" 
            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600 focus:outline-none"
            aria-label="Toggle password visibility"
        >
            <!-- Eye Icon (Default: Password Hidden) -->
            <svg id="eye-icon-current" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
        </button>
    </div>
</div>
            <!-- New Password -->
            <div>
                <label for="new_password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    New Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        name="new_password" 
                        id="new_password" 
                        placeholder="Enter new password" 
                        minlength="8"
                        class="w-full pl-4 pr-11 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                        required
                    >
                    <button 
                        type="button" 
                        id="toggle-new-password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600 focus:outline-none"
                        aria-label="Toggle password visibility"
                    >
                        <!-- Eye Icon -->
                        <svg id="eye-icon-new" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>
                @error('new_password')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="confirm_password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Confirm Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        name="new_password_confirmation"
                        id="confirm_password" 
                        placeholder="Confirm new password" 
                        minlength="8"
                        class="w-full pl-4 pr-11 py-3 bg-white border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                        required
                    >
                    <button 
                        type="button" 
                        id="toggle-confirm-password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600 focus:outline-none"
                        aria-label="Toggle password visibility"
                    >
                        <!-- Eye Icon -->
                        <svg id="eye-icon-confirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>
            </div>

        </div>

        <!-- Submit Button -->
        <div class="mt-5"> 
            <button 
                type="submit" 
                class="px-6 py-5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition-all duration-200"
            >
                Update Password
            </button>
        </div>

    </form>
</div>





    </div>



    
</div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById('skill-modal');
        const openModalBtn = document.getElementById('open-modal-btn');
        const closeModalBtn = document.getElementById('close-modal-btn');
        const cancelModalBtn = document.getElementById('cancel-modal-btn');
        const confirmAddBtn = document.getElementById('confirm-add-skill-btn');
        const newSkillInput = document.getElementById('new-skill-input');
        const skillsContainer = document.getElementById('skills-container');
        const skillsInput = document.getElementById('skills-input');

        // Open Modal
        openModalBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
            newSkillInput.value = '';
            newSkillInput.focus();
        });

        // Close Modal Helpers
        function closeModal() {
            modal.classList.add('hidden');
        }

        closeModalBtn.addEventListener('click', closeModal);
        cancelModalBtn.addEventListener('click', closeModal);

        // Close when clicking backdrop
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        // Helper to get current skills array from hidden input
        function getSkillsArray() {
            const val = skillsInput.value.trim();
            if (!val) return [];
            return val.split(',').map(s => s.trim()).filter(s => s.length > 0);
        }

        // Helper to update hidden input string
        function updateHiddenInput(skillsArr) {
            skillsInput.value = skillsArr.join(',');
        }

        // Render skill tags inside the container dynamically
        function renderSkills() {
            const skills = getSkillsArray();
            
            // Clear existing pill elements before the add button
            const existingPills = skillsContainer.querySelectorAll('.skill-pill');
            existingPills.forEach(p => p.remove());

            // Insert pills right before the "+ Add Skill" button
            skills.forEach(skill => {
                const pill = document.createElement('span');
                pill.className = 'skill-pill inline-flex items-center px-4 py-2 bg-blue-50/80 border border-blue-100 text-blue-900 text-xs sm:text-sm font-semibold rounded-full shadow-sm group';
                pill.innerHTML = `
                    <span class="mr-2">${escapeHtml(skill)}</span>
                    <button type="button" class="text-blue-400 hover:text-red-500 transition-colors focus:outline-none remove-skill-btn" data-skill="${escapeHtml(skill)}">
                        &times;
                    </button>
                `;
                skillsContainer.insertBefore(pill, openModalBtn);
            });
        }

        // Confirm Add Skill
        function addSkill() {
            const skillName = newSkillInput.value.trim();
            if (!skillName) return;

            let skills = getSkillsArray();
            // Prevent duplicates (case-insensitive check)
            if (!skills.some(s => s.toLowerCase() === skillName.toLowerCase())) {
                skills.push(skillName);
                updateHiddenInput(skills);
                renderSkills();
            }

            closeModal();
        }

        confirmAddBtn.addEventListener('click', addSkill);
        newSkillInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                addSkill();
            }
        });

        // Remove Skill via Event Delegation
        skillsContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-skill-btn') || e.target.closest('.remove-skill-btn')) {
                const btn = e.target.closest('.remove-skill-btn');
                const skillToRemove = btn.getAttribute('data-skill');

                let skills = getSkillsArray();
                skills = skills.filter(s => s !== skillToRemove);
                
                updateHiddenInput(skills);
                renderSkills();
            }
        });

        // HTML Escape helper for security
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
    function setupPasswordToggle(toggleId, inputId, iconId) {
        const toggleBtn = document.getElementById(toggleId);
        const passwordInput = document.getElementById(inputId);
        const iconSvg = document.getElementById(iconId);

        if (!toggleBtn || !passwordInput || !iconSvg) return;

        toggleBtn.addEventListener('click', function () {
            // Toggle input type
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';

            // Toggle SVG paths between regular eye and eye-slash (hidden)
            if (isPassword) {
                // Eye-slash icon (Password Visible)
                iconSvg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.03 10.03 0 012.238-3.924m3.056-2.226A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                `;
            } else {
                // Regular eye icon (Password Hidden)
                iconSvg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                `;
            }
        });
    }

    // Initialize for all three fields
    setupPasswordToggle('toggle-current-password', 'current_password', 'eye-icon-current');
    setupPasswordToggle('toggle-new-password', 'new_password', 'eye-icon-new');
    setupPasswordToggle('toggle-confirm-password', 'confirm_password', 'eye-icon-confirm');
});
</script>

@endsection