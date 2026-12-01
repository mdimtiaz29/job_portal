@extends('layout.app')
@section('title','notification')
@section('content')

<div class="container max-w-7xl mx-auto">
<div class="relative w-full overflow-hidden bg-gradient-to-r from-[#f4f8ff] via-[#eef4ff] to-[#e4edff] px-6 py-8 md:px-14 md:py-10">
  
  <!-- Decorative Right Background Shapes & Leaves -->
  <div class="pointer-events-none absolute inset-y-0 right-0 w-1/2 overflow-hidden">
    <!-- Large Soft Curved Backdrop -->
    <div class="absolute -right-24 -top-24 h-[380px] w-[520px] rounded-full bg-gradient-to-bl from-[#dbe8ff]/80 to-[#e8f0ff]/30"></div>
    
    <!-- Subtle Blob Shape -->
    <div class="absolute bottom-0 right-44 h-28 w-24 rounded-t-full bg-[#d3e2ff]/60 blur-[1px]"></div>

    <!-- Decorative Botanical Leaves SVG -->
    <svg class="absolute bottom-0 right-10 h-44 w-64 text-[#c8dbff]/70" viewBox="0 0 240 160" fill="currentColor">
      <!-- Left Leaf Stem -->
      <path d="M95 160 C95 115, 108 75, 128 42" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round"/>
      <ellipse cx="128" cy="36" rx="6" ry="13" transform="rotate(28 128 36)"/>
      <ellipse cx="107" cy="62" rx="6" ry="14" transform="rotate(-35 107 62)"/>
      <ellipse cx="126" cy="70" rx="6" ry="14" transform="rotate(42 126 70)"/>
      <ellipse cx="97" cy="92" rx="6" ry="15" transform="rotate(-40 97 92)"/>
      <ellipse cx="118" cy="100" rx="6" ry="15" transform="rotate(45 118 100)"/>
      <ellipse cx="90" cy="124" rx="6" ry="14" transform="rotate(-45 90 124)"/>
      <ellipse cx="110" cy="130" rx="6" ry="14" transform="rotate(48 110 130)"/>

      <!-- Right Leaf Stem -->
      <path d="M178 160 C182 125, 195 95, 215 70" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round"/>
      <ellipse cx="216" cy="64" rx="5.5" ry="12" transform="rotate(35 216 64)"/>
      <ellipse cx="195" cy="84" rx="5.5" ry="13" transform="rotate(-30 195 84)"/>
      <ellipse cx="212" cy="95" rx="5.5" ry="13" transform="rotate(48 212 95)"/>
      <ellipse cx="185" cy="112" rx="5.5" ry="14" transform="rotate(-35 185 112)"/>
      <ellipse cx="203" cy="122" rx="5.5" ry="14" transform="rotate(50 203 122)"/>
      <ellipse cx="177" cy="140" rx="5.5" ry="13" transform="rotate(-40 177 140)"/>
    </svg>
  </div>

  <!-- Main Content Container -->
  <div class="relative z-10 mx-auto flex max-w-7xl items-center justify-between">
    
    <!-- Left Column: Breadcrumb, Title & Subtitle -->
    <div class="space-y-3">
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
                <span class="text-gray-800 font-semibold">Notifications</span>
            </nav>

      <!-- Main Heading -->
      <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">
        Notifications
      </h1>

      <!-- Subtitle -->
      <p class="mt-2 text-sm text-[#4a6299] sm:text-base">
        Stay updated with your job applications and activities
      </p>
    </div>

    <!-- Right Column: 3D-Style Blue Bell Illustration with Notification Badge -->
    <div class="relative mr-2 hidden sm:block md:mr-14">
      <div class="relative h-28 w-28 rotate-[12deg] drop-shadow-[0_14px_20px_rgba(37,99,235,0.22)]">
        <!-- 3D Styled Bell SVG -->
        <svg viewBox="0 0 120 120" class="h-full w-full overflow-visible">
          <defs>
            <!-- Bell Body 3D Gradient -->
            <radialGradient id="bellBody" cx="35%" cy="25%" r="75%">
              <stop offset="0%" stop-color="#8bb8ff" />
              <stop offset="45%" stop-color="#2b7fff" />
              <stop offset="100%" stop-color="#0b57d0" />
            </radialGradient>
            <!-- Bell Rim Gradient -->
            <linearGradient id="bellRim" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#70a7ff" />
              <stop offset="50%" stop-color="#2575fc" />
              <stop offset="100%" stop-color="#0948b3" />
            </linearGradient>
            <!-- Clapper Gradient -->
            <radialGradient id="clapperGrad" cx="40%" cy="40%" r="60%">
              <stop offset="0%" stop-color="#4d94ff" />
              <stop offset="100%" stop-color="#063994" />
            </radialGradient>
          </defs>

          <!-- Top Ring -->
          <circle cx="60" cy="18" r="7" fill="none" stroke="url(#bellRim)" stroke-width="5" />

          <!-- Clapper (Bottom Ball) -->
          <circle cx="60" cy="97" r="11" fill="url(#clapperGrad)" />

          <!-- Main Bell Dome -->
          <path d="M60 22 C38 22, 27 38, 25 63 C24 72, 18 77, 16 81 C14 85, 18 90, 25 90 L95 90 C102 90, 106 85, 104 81 C102 77, 96 72, 95 63 C93 38, 82 22, 60 22 Z" fill="url(#bellBody)" />

          <!-- Bell Bottom Lip / Rim Highlight -->
          <rect x="15" y="79" width="90" height="13" rx="6.5" fill="url(#bellRim)" />

          <!-- Soft Glossy Specular Highlight -->
          <path d="M36 45 C38 34, 46 29, 53 28" stroke="#ffffff" stroke-opacity="0.45" stroke-width="4" stroke-linecap="round" fill="none" />
        </svg>

        <!-- Red Notification Badge ("3") -->
        <span class="absolute right-2 top-3 flex h-7 w-7 -rotate-[12deg] items-center justify-center rounded-full bg-[#ff2e4c] text-xs font-bold text-white shadow-md ring-2 ring-white/40">
          3
        </span>
      </div>
    </div>

  </div>
</div>



<div class="p-6 bg-slate-50/70 rounded-2xl">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-100/80 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-900">Notifications</h2>
                <p class="text-sm text-slate-500">Here are your latest updates</p>
            </div>
        </div>

        <button type="button" class="inline-flex items-center gap-2 px-4 py-2 cursor-pointer bg-white border border-slate-200 rounded-lg text-sm font-medium text-blue-600 hover:bg-blue-50 transition shadow-xs self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            Mark all as read
        </button>
    </div>

    <!-- Notifications List -->
    <div class="space-y-3">
        @forelse($notifications as $notification)
            @php
                $jobTitle = $notification->job->title ?? 'Job no longer available';
                $companyName = $notification->job->company_name ?? 'N/A';
                $status = $notification->status;

                // Determine card styles, icons, and text based on status
                $cardBg = match($status) {
                    1 => 'bg-emerald-50/60 border-emerald-100',
                    2 => 'bg-rose-50/50 border-rose-100',
                    default => 'bg-white border-slate-100',
                };

                $leftBar = match($status) {
                    1 => 'bg-emerald-500',
                    2 => 'bg-rose-500',
                    default => 'hidden',
                };
            @endphp

            <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 sm:px-6 rounded-xl border {{ $cardBg }} shadow-2xs hover:shadow-sm transition overflow-hidden">
                <!-- Left Colored Accent Bar for Unread/Status Highlights -->
                <div class="absolute left-0 top-1 bottom-1 w-1 rounded-r-full {{ $leftBar }}"></div>

                <!-- Left Content: Icon + Text -->
                <div class="flex items-start sm:items-center gap-4">
                    @if($status == 1)
                        <!-- Accepted Icon -->
                        <div class="w-11 h-11 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                            <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Your application has been accepted!</h3>
                            <p class="text-sm text-slate-600 mt-0.5">
                                Congratulations! Your application for <span class="font-medium text-slate-700">{{ $jobTitle }}</span> at <span class="font-medium text-slate-700">{{ $companyName }}</span> has been accepted.
                            </p>
                        </div>

                    @elseif($status == 2)
                        <!-- Declined Icon -->
                        <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                            <div class="w-7 h-7 rounded-full bg-rose-500 text-white flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Your application was declined</h3>
                            <p class="text-sm text-slate-600 mt-0.5">
                                We regret to inform you that your application for <span class="font-medium text-slate-700">{{ $jobTitle }}</span> at <span class="font-medium text-slate-700">{{ $companyName }}</span> has been declined.
                            </p>
                        </div>

                    @else
                        <!-- Default / Applied Icon -->
                        <div class="w-11 h-11 rounded-xl bg-blue-100/80 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Application submitted</h3>
                            <p class="text-sm text-slate-600 mt-0.5">
                                Your application for <span class="font-semibold text-slate-700">{{ $jobTitle }}</span> at <span class="font-semibold text-slate-700">{{ $companyName }}</span> has been submitted.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Right Content: Time, Badge & Chevron -->
                <div class="flex items-center justify-between sm:justify-end gap-4 pl-15 sm:pl-0 shrink-0">
                    <span class="text-xs font-medium text-slate-500">
                        {{ \Carbon\Carbon::parse($notification->applied_date)->diffForHumans() }}
                    </span>

                    <div class="flex items-center gap-3">
                        @if($status == 1)
                            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                Accepted
                            </span>
                        @elseif($status == 2)
                            <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-semibold">
                                Declined
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-600 text-xs font-semibold">
                                Applied
                            </span>
                        @endif
                        <a href="" class="text-black hover:text-blue-400">
                            <svg class="w-5 h-7 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                        </a>
                        
                    </div>
                </div>
            </div>

        @empty
            <div class="bg-white border border-slate-100 rounded-xl p-10 text-center">
                <p class="text-slate-500 text-sm">
                    No application notifications found.
                </p>
            </div>
        @endforelse
    </div>
</div>

</div>





@endsection