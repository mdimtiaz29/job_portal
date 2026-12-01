<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Applicant Details - {{ $jobTitle }}</title>
    @vite(['resources/css/app.css'])
    <link rel="icon" type="image/png" href="{{ asset('image/favicon.ico') }}">
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4 font-sans antialiased text-slate-800">

    <!-- Main Card Container -->
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl border border-slate-200/80 overflow-hidden">
        
        <!-- Top Accent Banner -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 text-white">
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/20 backdrop-blur-sm text-white">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    New Application Received
                </span>
            </div>
            <h1 class="mt-4 text-2xl font-bold tracking-tight">Applicant Details</h1>
            <p class="mt-1 text-blue-100 text-sm">Review the candidate's contact information below.</p>
        </div>

        <!-- Card Body -->
        <div class="p-8 space-y-6">
            
            <!-- Applied Position Box -->
            <div class="bg-slate-50 border border-slate-200/75 rounded-xl p-4 flex items-start gap-3.5">
                <div class="p-2.5 bg-blue-100 text-blue-600 rounded-lg shrink-0">
                    <!-- Briefcase Icon -->
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Applied Position</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $jobTitle }}</p>
                </div>
            </div>

            <!-- Candidate Profile Header -->
            <div class="flex items-center gap-4 pt-1">
                <!-- Dynamic Initials Avatar -->
                <div class="w-14 h-14 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl font-bold shrink-0 border-2 border-indigo-200">
                    {{ strtoupper(substr($userName, 0, 1)) }}
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Candidate Name</p>
                    <h2 class="text-xl font-bold text-slate-900">{{ $userName }}</h2>
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- Contact Information List -->
            <div class="space-y-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Contact Information</p>

                <!-- Email Row -->
                <div class="group flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/30 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="p-2 bg-slate-100 text-slate-600 rounded-lg group-hover:bg-blue-100 group-hover:text-blue-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="truncate">
                            <p class="text-xs text-slate-500">Email Address</p>
                            <a href="mailto:{{ $userEmail }}" class="text-sm font-semibold text-slate-900 hover:text-blue-600 truncate block">
                                {{ $userEmail }}
                            </a>
                        </div>
                    </div>
                    <button onclick="copyText('{{ $userEmail }}', this)" class="ml-2 px-2.5 py-1.5 text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition shrink-0" title="Copy Email">
                        Copy
                    </button>
                </div>

                <!-- Mobile Row -->
                <div class="group flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="p-2 bg-slate-100 text-slate-600 rounded-lg group-hover:bg-emerald-100 group-hover:text-emerald-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div class="truncate">
                            <p class="text-xs text-slate-500">Mobile Number</p>
                            <a href="tel:{{ $userMobile }}" class="text-sm font-semibold text-slate-900 hover:text-emerald-600 truncate block">
                                {{ $userMobile }}
                            </a>
                        </div>
                    </div>
                    <button onclick="copyText('{{ $userMobile }}', this)" class="ml-2 px-2.5 py-1.5 text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition shrink-0" title="Copy Number">
                        Copy
                    </button>
                </div>
            </div>

            <!-- Direct Action Buttons -->
            <div class="grid grid-cols-2 gap-3 pt-2">
                <a href="mailto:{{ $userEmail }}?subject=Regarding your application for {{ urlencode($jobTitle) }}" 
                   class="flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Send Email
                </a>
                <a href="tel:{{ $userMobile }}" 
                   class="flex items-center justify-center gap-2 px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    Call Now
                </a>
            </div>

        </div>

        <!-- Footer Navigation -->
        <div class="bg-slate-50 px-8 py-4 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-500">
            <span>Employer Dashboard</span>
            <a href="javascript:history.back()" class="font-semibold text-blue-600 hover:text-blue-800 transition">
                &larr; Go Back
            </a>
        </div>
    </div>

    <!-- Copy to Clipboard Script -->
    <script>
        function copyText(text, btn) {
            navigator.clipboard.writeText(text).then(() => {
                const originalText = btn.innerText;
                btn.innerText = 'Copied!';
                btn.classList.add('bg-emerald-100', 'text-emerald-700');
                setTimeout(() => {
                    btn.innerText = originalText;
                    btn.classList.remove('bg-emerald-100', 'text-emerald-700');
                }, 2000);
            });
        }
    </script>
</body>
</html>