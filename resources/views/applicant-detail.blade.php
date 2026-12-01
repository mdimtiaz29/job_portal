@extends('layout.app')
@section('title', 'Applicant Details - ' . ($applicant->name ?? 'Candidate'))
@section('content')


<!-- Main Content Container -->
<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">

    <!-- Top Back Link -->
    <div class="mb-6 flex items-center justify-between">
        <a href="javascript:history.back()" class="inline-flex items-center text-xs sm:text-sm font-semibold text-gray-600 hover:text-blue-600 transition-colors gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Applicants List
        </a>
    </div>

    <!-- Main Profile Card Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left Column: Candidate Identity & Contact Summary Card -->
        <div class="lg:col-span-1">
            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-sm text-center">
                
                <!-- Candidate Avatar / Initials -->
                <div class="relative inline-block mb-4">
                    <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-blue-50 shadow-md bg-blue-600 flex items-center justify-center mx-auto">
                        @if(!empty($applicant->image))
                            <img src="{{ asset('storage/' . $applicant->image) }}" alt="{{ $applicant->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-white font-bold text-4xl tracking-wider">
                                {{ strtoupper(substr($applicant->name ?? 'A', 0, 1)) }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Name & Designation -->
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">
                    {{ $applicant->name }}
                </h2>
                
                <div class="mt-1.5 mb-5">
                    <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 border border-blue-100">
                        {{ $applicant->designation ?? 'Candidate' }}
                    </span>
                </div>

                <div class="border-t border-gray-100 pt-5 space-y-3.5 text-left text-sm">
                    
                    <!-- Email -->
                    <div class="flex items-center text-gray-600">
                        <div class="w-9 h-9 rounded-xl bg-slate-50 border border-gray-100 flex items-center justify-center text-blue-600 mr-3 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Email Address</p>
                            <p class="font-medium text-gray-800 truncate">{{ $applicant->email ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Mobile / Phone -->
                    <div class="flex items-center text-gray-600">
                        <div class="w-9 h-9 rounded-xl bg-slate-50 border border-gray-100 flex items-center justify-center text-blue-600 mr-3 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Phone Number</p>
                            <p class="font-medium text-gray-800">{{ $applicant->mobile ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="flex items-center text-gray-600">
                        <div class="w-9 h-9 rounded-xl bg-slate-50 border border-gray-100 flex items-center justify-center text-blue-600 mr-3 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Location</p>
                            <p class="font-medium text-gray-800">{{ $applicant->location ?? 'Not specified' }}</p>
                        </div>
                    </div>

                    <!-- Member Since -->
                    <div class="flex items-center text-gray-600">
                        <div class="w-9 h-9 rounded-xl bg-slate-50 border border-gray-100 flex items-center justify-center text-blue-600 mr-3 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Profile Joined</p>
                            <p class="font-medium text-gray-800">
                                {{ $applicant->created_at ? \Carbon\Carbon::parse($applicant->created_at)->format('M d, Y') : 'N/A' }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Right Column: Detailed Bio, Skills & Hiring Decision -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- About / Bio Card -->
            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 tracking-tight">About Candidate</h3>
                </div>
                
                <div class="bg-slate-50/70 border border-gray-100 rounded-2xl p-5">
                    <p class="text-sm text-gray-700 leading-relaxed">
                        {{ $applicant->bio ?? 'This candidate has not provided a biography yet.' }}
                    </p>
                </div>
            </div>

            <!-- Skills & Expertise Card -->
            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 tracking-tight">Skills & Expertise</h3>
                </div>

                @if(!empty($applicant->skills))
                    <div class="flex flex-wrap items-center gap-2.5">
                        @foreach(explode(',', $applicant->skills) as $skill)
                            @if(trim($skill) !== '')
                                <span class="inline-flex items-center px-4 py-2 bg-blue-50/80 border border-blue-100 text-blue-900 text-xs sm:text-sm font-semibold rounded-full shadow-sm">
                                    {{ trim($skill) }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400 italic">No specific skills listed by the candidate.</p>
                @endif
            </div>

            <!-- Application Decision Card (Accept / Decline Actions) -->
            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-gray-900 tracking-tight">Application Decision</h3>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                        Take action on {{ $applicant->name }}'s application status.
                    </p>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <!-- Decline Button -->
                    <form action="{{ route('applicant.decline', $application->id) }}"
      method="POST"
      onsubmit="return confirm('Are you sure you want to decline this applicant?')">

    @csrf

    <button type="submit"
        class="flex-1 sm:flex-initial inline-flex items-center justify-center px-5 py-2.5 bg-white hover:bg-red-50 text-red-600 border border-red-200 text-xs sm:text-sm font-semibold rounded-xl transition-all gap-2 shadow-sm">

        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"/>
        </svg>

        Decline
    </button>
</form>

                    <!-- Accept Button -->
                    <form action="{{ route('applicant.accept', $application->id) }}"
      method="POST"
      onsubmit="return confirm('Are you sure you want to accept this applicant?')">

    @csrf

    <button type="submit"
        class="flex-1 sm:flex-initial inline-flex items-center justify-center px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-md transition-all gap-2">

        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M5 13l4 4L19 7"/>
        </svg>

        Accept
    </button>
</form>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection