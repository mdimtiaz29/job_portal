@extends('layout.app')

@section('title', 'registration')

@section('content')
<div class="flex justify-center items-center py-16 px-4 h-screen">
    <div class="bg-white shadow-xl border border-gray-100 rounded-3xl max-w-lg w-full p-8 sm:p-10 transition-all duration-300">
        
        <!-- Form Header -->
        <div class="text-center mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">
                Create an account
            </h2>
            <p class="text-[16px] text-gray-500 mt-2">
                Join <span class="font-semibold text-gray-800">Career<span class="text-blue-600">Vibe</span></span> to find your dream job.
            </p>
        </div>

        <form action="/register" method="post" class="space-y-5">
            @csrf
            <!-- Name Field -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </span>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        placeholder="Imtiaz123" 
                        pattern="[A-Za-z][A-Za-z0-9_ ]{2,49}"
                        class="w-full pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                        required
                    >
                </div>
                <p id="on" class="text-[14px] text-red-400 mt-1"></p>
                @error('name')
    <p class="text-red-500 text-sm">{{ $message }}</p>
@enderror
            </div>

            <!-- Email Field -->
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
                         pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
                        class="w-full pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                        required
                    >
                </div>
                <p id="oe" class="text-[14px] text-red-400 mt-1"></p>
@error('email')
    <p class="text-red-500 text-sm">{{ $message }}</p>
@enderror
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </span>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        placeholder="••••••••"
                        pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{5,}" 
                        class="w-full pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                        required
                    >
                </div>
                                <p id="op" class="text-[14px] text-red-400 mt-1"></p>
@error('password')
    <p class="text-red-500 text-sm">{{ $message }}</p>
@enderror
            </div>

            <!-- Confirm Password Field -->
            <div>
                <label for="confirm_password" class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-600 pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </span>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        id="confirm_password" 
                        placeholder="••••••••" 
                        class="w-full pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                        required
                    >
                </div>
                              <p id="oc" class="text-[14px] text-red-400 mt-1"></p>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button 
                    type="submit" 
                    class="w-full inline-flex items-center justify-center py-3.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition-all duration-200 gap-2"
                >
                    Register Account
                </button>
            </div>

        </form>

        <!-- Footer link for existing users -->
        <div class="text-center mt-6">
            <p class="text-xs sm:text-sm text-gray-500">
                Already have an account? 
                <a href="user-login" class="font-semibold text-blue-600 hover:underline">Log in</a>
            </p>
        </div>

    </div>
</div>
<script>
    const un=document.getElementById("name")
    const em=document.getElementById("email")
    const pass=document.getElementById("password")
    const on=document.getElementById("on")
    const oe=document.getElementById("oe")
    const op=document.getElementById("op")
    const cp=document.getElementById("confirm_password")
    const oc=document.getElementById("oc")
    un.addEventListener("input",()=>{
         if (un.value === "") {
        on.textContent = "Username cannot be empty";
    } else if (!un.checkValidity()) {
        on.textContent = "Must start with a letter and follow the username rules";
    } else {
        on.textContent = "";
    }
    })


    em.addEventListener("input",()=>{
         if (em.value === "") {
        oe.textContent = "Email cannot be empty";
    } else if (!em.checkValidity()) {
        oe.textContent = "Must start with a letter, nummber and follow the email rules";
    } else {
        oe.textContent = "";
    }
    })

    pass.addEventListener("input",()=>{
         if (pass.value === "") {
        op.textContent = "Password cannot be empty";
    } else if (!pass.checkValidity()) {
        op.textContent = "Password must contain at least 5 characters, one uppercase letter, one lowercase letter, one number, and one special character";
    } else {
        op.textContent = "";
    }
    })

    cp.addEventListener("input",()=>{
if(cp.value!==pass.value){
        oc.textContent="Password did not match"
    } else{
        oc.textContent=""
    }
    })
    
</script>
@endsection

