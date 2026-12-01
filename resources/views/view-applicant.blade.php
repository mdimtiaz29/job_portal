@extends('layout.app')
@section('title','view-applicant')
@section('content')


    <div class="container mx-auto max-w-7xl bg-slate-50 border-b border-gray-100 py-8 px-4 sm:px-6 lg:px-8 my-5">
        <div class="flex flex-col md:flex-row items-center justify-between">
            
            <!-- Left Side: Breadcrumb & Headings -->
            <div class="space-y-3 text-center md:text-left mb-6 md:mb-0">
                
                <!-- Breadcrumb Navigation -->
                <nav class="flex items-center justify-center md:justify-start space-x-2 text-sm text-gray-500 font-medium">
                    <a href="/" class="flex items-center text-gray-600 hover:text-blue-600 transition-colors">
                        <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Home
                    </a>
                    <span class="text-gray-400">/</span>
                    <a href="javascript:history.back()" class="text-gray-600 hover:text-blue-600 transition-colors">My Jobs</a>
                    <span class="text-gray-400">/</span>
                    <span class="text-gray-800 font-semibold">Applicants</span>
                </nav>

                <!-- Main Section Title -->
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3">
                    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">
                        Job Applicants
                    </h1>
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">
                        {{ $job->applications->count() }} Total
                    </span>
                </div>

                <!-- Subtitle Description -->
                <p class="text-sm sm:text-base text-gray-500 font-normal">
                    Reviewing candidates who applied for <span class="font-semibold text-gray-800">{{ $job->title }}</span>
                </p>

            </div>

            <!-- Right Side: Decorative Candidates Illustration Badge -->
            <div class="hidden md:flex relative items-center justify-center">
                
                <!-- Background Soft Blue Glow -->
                <div class="absolute w-32 h-32 bg-blue-100/60 rounded-full blur-2xl -z-10"></div>

                <!-- Main Illustration Card Box -->
                <div class="relative bg-white/80 backdrop-blur-sm border border-blue-50 shadow-sm rounded-3xl p-5 flex items-center justify-center">
                    <div class="relative w-24 h-24 sm:w-28 sm:h-28 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 shadow-inner">
                        <!-- Users Group Icon -->
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>

                        <!-- Checkmark Badge Overlay -->
                        <div class="absolute -bottom-2 -right-2 w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-md border-2 border-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

        </div>

<div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden my-10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                
                <thead class="bg-slate-50/80 border-b border-gray-100 text-xs font-bold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Applicant</th>
                        <th class="px-6 py-4">Email Address</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4">Applied Date</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($job->applications as $application)
                        <tr class="hover:bg-blue-50/40 transition-colors group">
                            
                            <!-- Applicant Name with Dynamic Avatar Initials -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm flex-shrink-0 shadow-inner">
                                        {{ strtoupper(substr($application->user->name ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                            {{ $application->user->name ?? 'N/A' }}
                                        </p>
                                        <span class="text-xs text-gray-400">Candidate</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Email Address -->
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $application->user->email ?? 'N/A' }}</span>
                                </div>
                            </td>

                            <!-- Phone Number -->
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span>{{ $application->user->mobile ?? 'N/A' }}</span>
                                </div>
                            </td>

                            <!-- Applied Date -->
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                <div class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-50 border border-gray-100 text-xs font-medium text-gray-600">
                                    <svg class="w-3.5 h-3.5 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $application->applied_date ?? 'N/A' }}
                                </div>
                            </td>
                            
                            <!-- Action Review Button -->
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @if($application->user)
                                    <a href="{{ url('/applicant-detail/'.$application->id) }}" 
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm transition-all gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Review Profile
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400 italic">Unavailable</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <!-- Empty State Row -->
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                    <div class="w-16 h-16 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 tracking-tight">No Applicants Yet</h3>
                                    <p class="text-sm text-gray-500 mt-1">
                                        No candidates have applied for <span class="font-medium text-gray-700">{{ $job->title }}</span> yet. Check back later!
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>


    </div>


<!-- Main Content Table Section -->
<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


    <!-- Applicants Data Table Container -->
    

</div>

@endsection