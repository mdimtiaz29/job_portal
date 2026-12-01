
@extends('layout.app')

@section('title', 'User-login')

@section('content')

<div class="flex justify-center items-center py-16 px-4 h-screen">
    <div class="bg-white shadow-xl border border-gray-100 rounded-3xl max-w-lg w-full p-8 sm:p-10 transition-all duration-300">
        
<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-0">
 @if(Session::has('errorAuth'))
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
            {{ Session::get('errorAuth') }}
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
</div>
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


        <!-- Form Header -->
        <div class="text-center mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">
                Login
            </h2>
            <p class="text-[16px] text-gray-500 mt-2">
                Join <span class="font-semibold text-gray-800">Career<span class="text-blue-600">Vibe</span></span> to find your dream job.
            </p>
        </div>
      @error('user')  <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        <form action="{{ url('/user-login') }}" method="POST" class="space-y-5">
               @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </span>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        placeholder="name@example.com" 
                        class="w-full pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                        required
                    >
                </div>
            </div>

           <!-- Password Field -->
<div>
    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
    <div class="relative">
        <!-- Left Lock Icon -->
        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </span>

        <!-- Password Input (changed pr-4 to pr-12 to make room for the eye icon) -->
        <input 
            type="password" 
            name="password" 
            id="password" 
            placeholder="••••••••" 
            class="w-full pl-12 pr-12 py-3 bg-white border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
            required
        >

        <!-- Right Eye Toggle Button -->
        <button 
            type="button" 
            id="togglePassword" 
            aria-label="Toggle password visibility"
            class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-blue-600 focus:outline-none transition-colors cursor-pointer"
        >
            <!-- Eye Icon (Show Password) -->
            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>

            <!-- Eye Off Icon (Hide Password - Hidden by default) -->
            <svg id="eyeOffIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
            </svg>
        </button>
    </div>
</div>



            <!-- Submit Button -->
            <div class="pt-2">
                <button 
                    type="submit" 
                    class="w-full inline-flex items-center justify-center py-3.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition-all duration-200 gap-2"
                >
                    Login
                </button>
            </div>

        </form>

        <!-- Footer link for existing users -->
        <div class="text-center mt-6">

            <p class="text-xs sm:text-sm text-gray-500">
                Do you have an account? 
                <a href="register" class="font-semibold text-blue-600 hover:underline">Register</a>
            </p>
                  @error('user')  <a href="#" class="text-gray-500 text-sm underline">Forgot Password?</p> @enderror
        </div>

    </div>
</div>

<!-- Toggle Script -->
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeOffIcon = document.getElementById('eyeOffIcon');

    togglePassword.addEventListener('click', () => {
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
        
        // Toggle icons
        eyeIcon.classList.toggle('hidden');
        eyeOffIcon.classList.toggle('hidden');
    });
</script>

@endsection
