@extends('layouts.app')

@section('content')
    <div class="w-full overflow-x-hidden px-4 sm:px-6 lg:px-8 pt-2 pb-10"> {{-- added overflow-x-hidden --}}
    <div class="flex items-center justify-between mb-4">
        
    <div>
        <h1 class="text-3xl font-extrabold text-[#22314F] tracking-tight">Dashboard</h1>
         <p class="text-sm text-gray-500">Overview of your social media automation</p>
    </div>
</div>
<br>
    <!-- Grid for 4 Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
       <!-- Card 1: Connected Pages -->
<div class="rounded-xl border-[1.5px] border-gray-300 bg-white/80 backdrop-blur-sm text-gray-700 shadow-sm transition-all duration-300 hover:shadow-md hover:scale-[1.02]">
    <div class="p-6 flex flex-row items-center justify-between">
        <h3 class="tracking-tight text-sm font-medium text-muted-foreground">Connected Pages</h3>
        <div class="h-9 w-9 rounded-lg bg-blue-50 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" 
     width="24" height="24" 
     viewBox="0 0 24 24" 
     fill="none" 
     stroke="currentColor" 
     stroke-width="2" 
     stroke-linecap="round" 
     stroke-linejoin="round" 
     class="lucide lucide-users-advanced h-5 w-5 flex-shrink-0">

  <!-- Main group -->
  <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
  <circle cx="9" cy="7" r="4" />

  <!-- Second user -->
  <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
  <path d="M16 3.13a4 4 0 0 1 0 7.75" />
  
</svg>

        </div>
    </div>
    <div class="px-6 pb-6">
        <div class="text-3xl font-bold text-black-600">{{ $totalConnected }}</div>
        <div class="text-xs text-gray-500 mt-1">
            Instagram: {{ $instagramCount }} • Facebook: {{ $facebookCount }} • YouTube: {{ $youtubeCount }}
        </div>
    </div>
</div>

<!-- Card 2: Total Schedules -->
<div class="rounded-xl border-[1.5px] border-gray-300 bg-white/80 backdrop-blur-sm text-gray-700 shadow-sm transition-all duration-300 hover:shadow-md hover:scale-[1.02]">
    <div class="p-6 flex flex-row items-center justify-between">
        <h3 class="tracking-tight text-sm font-medium text-muted-foreground">Total Schedules</h3>
        <div class="h-9 w-9 rounded-lg bg-purple-50 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" 
     width="24" height="24" 
     viewBox="0 0 24 24" 
     fill="none" 
     stroke="currentColor" 
     stroke-width="2" 
     stroke-linecap="round" 
     stroke-linejoin="round" 
     class="lucide lucide-calendar-advanced h-5 w-5 text-purple-500 flex-shrink-0">

  <!-- Calendar body -->
  <rect width="18" height="18" x="3" y="4" rx="2" />

  <!-- Calendar header (binding) -->
  <line x1="16" y1="2" x2="16" y2="6" />
  <line x1="8" y1="2" x2="8" y2="6" />
  <line x1="3" y1="10" x2="21" y2="10" />

  
</svg>

        </div>
    </div>
    <div class="px-6 pb-6">
        <div class="text-3xl font-bold text-black-600">{{ $totalSchedules }}</div>
        <div class="text-xs text-gray-500 mt-1">
            Bulk: {{ $bulkCount }} • Manual: {{ $manualCount }}
        </div>
    </div>
</div>

<!-- Card 3: Posted Videos -->
<div class="rounded-xl border-[1.5px] border-gray-300 bg-white/80 backdrop-blur-sm text-gray-700 shadow-sm transition-all duration-300 hover:shadow-md hover:scale-[1.02]">
    <div class="p-6 flex flex-row items-center justify-between">
        <h3 class="tracking-tight text-sm font-medium text-muted-foreground">Videos Posted</h3>
        <div class="h-9 w-9 rounded-lg bg-green-50 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" 
     width="24" height="24" 
     viewBox="0 0 24 24" 
     fill="none" 
     stroke="currentColor" 
     stroke-width="2" 
     stroke-linecap="round" 
     stroke-linejoin="round" 
     class="lucide lucide-video h-5 w-5 text-green-500">

  <!-- Screen -->
  <rect x="2" y="7" width="14" height="10" rx="2" />

  <!-- Play button -->
  <polygon points="23 7 16 12 23 17 23 7" />
</svg>

        </div>
    </div>
    <div class="px-6 pb-6">
        <div class="text-3xl font-bold text-black-600">{{ $totalPosted }}</div>
        <div class="text-xs text-gray-500 mt-1">
            Instagram: {{ $totalInstagram }} • Facebook: {{ $totalFacebook }} • YouTube: {{ $totalYouTube }}
        </div>
    </div>
</div>

<!-- Card 4: Failed Uploads -->
<div class="rounded-xl border-[1.5px] border-gray-300 bg-white/80 backdrop-blur-sm text-gray-700 shadow-sm transition-all duration-300 hover:shadow-md hover:scale-[1.02]">
    <div class="p-6 flex flex-row items-center justify-between">
        <h3 class="tracking-tight text-sm font-medium text-muted-foreground">Failed Uploads</h3>
        <div class="h-9 w-9 rounded-lg bg-red-50 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" 
     width="24" height="24" 
     viewBox="0 0 24 24" 
     fill="none" 
     stroke="currentColor" 
     stroke-width="2" 
     stroke-linecap="round" 
     stroke-linejoin="round" 
     class="lucide lucide-alert-triangle h-5 w-5 text-red-500">

  <!-- Triangle -->
  <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />

  <!-- Exclamation -->
  <line x1="12" y1="9" x2="12" y2="13" />
  <line x1="12" y1="17" x2="12.01" y2="17" />
</svg>

        </div>
    </div>
    <div class="px-6 pb-6">
        <div class="text-3xl font-bold text-black-600">{{ $failedUploads }}</div>
        <div class="text-xs text-gray-500 mt-1">
            Instagram: {{ $failedInstagram }} • Facebook: {{ $failedFacebook }} • YouTube: {{ $failedYouTube }}
        </div>
    </div>
</div>

</div>

    </div>

    <!-- Tabs for Recent Activity and Upcoming Schedules -->



<div x-data="{ tab: 'activity' }" class="w-full">
  <!-- Tab Headers -->
  <div class="flex justify-center mb-6 space-x-6">
    <button 
      @click="tab = 'activity'" 
      :class="tab === 'activity' 
              ? 'text-primary border-b-2 border-gray-800' 
              : 'text-gray-500 hover:text-gray-700'" 
      class="px-4 py-2 text-lg font-semibold transition-all duration-300">
      Recent Activity
    </button>
    <button 
      @click="tab = 'schedules'" 
      :class="tab === 'schedules' 
              ? 'text-primary border-b-2 border-gray-800' 
              : 'text-gray-500 hover:text-gray-700'" 
      class="px-4 py-2 text-lg font-semibold transition-all duration-300">
      Upcoming Schedules
    </button>
  </div>

  <!-- Tab Content -->
  <div class="relative">
    <!-- Recent Activity -->
    <div x-show="tab === 'activity'" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0 translate-y-4" 
         x-transition:enter-end="opacity-100 translate-y-0" 
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100 translate-y-0" 
         x-transition:leave-end="opacity-0 translate-y-4"
        class="bg-white rounded-2xl shadow p-6 mb-8 border-[1.5px] border-gray-300">

      <h2 class="text-lg font-semibold mb-4">Recent Activity</h2>
        <div class="space-y-3">
        @forelse ($recent as $post)
            <div class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                
                <!-- Left Clock Icon -->
                 @if ($post['status'] == 'posted')
                <div class="inline-flex items-center justify-center rounded-full bg-green-100 p-2">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    viewBox="0 0 24 24" 
                    fill="none" 
                    stroke="currentColor" 
                    stroke-width="2" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    class="h-4 w-4 text-green-600">
                    <path d="M21.801 10A10 10 0 1 1 17 3.335" />
                    <path d="m9 11 3 3L22 4" />
                </svg>
                </div>


                @elseif ($post['status'] == 'failed')
                <div class="inline-flex items-center justify-center rounded-full bg-red-100 p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                        viewBox="0 0 24 24" 
                        fill="none" 
                        stroke="currentColor" 
                        stroke-width="2" 
                        stroke-linecap="round" 
                        stroke-linejoin="round" 
                        class="h-4 w-4 text-red-600">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m15 9-6 6" />
                        <path d="m9 9 6 6" />
                    </svg>
                    </div>
                    @endif
                

                <!-- Schedule Info -->
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        @if ($post['platform'] == 'YouTube')
                            <!-- YouTube Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                viewBox="0 0 24 24" 
                                fill="none" 
                                stroke="currentColor" 
                                stroke-width="2" 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                class="h-4 w-4 text-muted-foreground">
                            <path d="M2.5 17a24.12 24.12 0 0 1 0-10 
                                    2 2 0 0 1 1.4-1.4 
                                    49.56 49.56 0 0 1 16.2 0 
                                    A2 2 0 0 1 21.5 7 
                                    a24.12 24.12 0 0 1 0 10 
                                    2 2 0 0 1-1.4 1.4 
                                    49.55 49.55 0 0 1-16.2 0 
                                    A2 2 0 0 1 2.5 17" />
                            <path d="m10 15 5-3-5-3z" />
                            </svg>

                            <p class="text-sm font-medium">
                                Posted <span class="font-semibold">Shorts</span> on 
                                <span class="text-sm font-medium">{{ $post['page_name'] }}</span> (YouTube)
                            </p>

                        @elseif ($post['platform'] == 'Instagram')
                            <!-- Instagram Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                fill="none" viewBox="0 0 24 24" 
                                stroke="currentColor" stroke-width="2" 
                                class="h-4 w-4 text-muted-foreground">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                                <circle cx="12" cy="12" r="4"></circle>
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                            </svg>
                            <p class="text-sm font-medium">
                                Posted <span class="font-semibold">Reels</span> on 
                                <span class="text-sm font-medium">{{ $post['page_name'] }}</span> (Instagram) 
                            </p>

                        @elseif ($post['platform'] == 'Facebook')
                            <!-- Facebook Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                viewBox="0 0 24 24" 
                                fill="none" 
                                stroke="currentColor" 
                                stroke-width="2" 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                class="h-4 w-4 text-muted-foreground">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                            </svg>

                            <p class="text-sm font-medium">
                                Posted <span class="font-semibold">Video/Reels</span> on 
                                <span class="text-sm font-medium">{{ $post['page_name'] }}</span> (Facebook) 
                            </p>
                        @endif
                    </div>
                </div>
                @if ($post['status'] == 'posted')
                    <div 
                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 
                                text-xs font-semibold transition-colors 
                                focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 
                                border-transparent bg-green-100 text-green-700 hover:bg-green-200">
                        success
                        </div>

                    @elseif ($post['status'] == 'failed')
                        <div 
                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 
                                text-xs font-semibold transition-colors 
                                focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 
                                border-transparent bg-red-100 text-red-700 hover:bg-red-200">
                        failed
                        </div>
                    @endif

                <!-- Right Side: Date -->
                <div class="flex items-center">
                    
                    <!-- Display formatted date -->
                    <span class="text-xs font-medium">
                        {{ \Carbon\Carbon::parse( $post['posted_at'] )->format('d M, h:i A') }}
                    </span>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500 text-sm">No upcoming schedules</p>
        @endforelse
    </div>
    </div>

    <!-- Upcoming Schedules -->
    <div x-show="tab === 'schedules'" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0 translate-y-4" 
         x-transition:enter-end="opacity-100 translate-y-0" 
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100 translate-y-0" 
         x-transition:leave-end="opacity-0 translate-y-4"
         class="bg-white rounded-2xl shadow p-6 mb-8 border-[1.5px] border-gray-300">

      <h2 class="text-lg font-semibold mb-4">Upcoming Schedules</h2>
       <div class="space-y-3">
        @forelse ($upcoming as $item)
            <div class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                
                <!-- Left Clock Icon -->
                <div class="h-8 w-8 rounded-full flex items-center justify-center bg-orange-100">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                        viewBox="0 0 24 24" 
                        fill="none" 
                        stroke="currentColor" 
                        stroke-width="2" 
                        stroke-linecap="round" 
                        stroke-linejoin="round" 
                        class="h-4 w-4 text-orange-500">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>

                <!-- Schedule Info -->
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        @if ($item->platform === 'BulkYt' || $item->platform === 'ManualYt')
                            <!-- YouTube Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                viewBox="0 0 24 24" 
                                fill="none" 
                                stroke="currentColor" 
                                stroke-width="2" 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                class="h-4 w-4 text-muted-foreground">
                            <path d="M2.5 17a24.12 24.12 0 0 1 0-10 
                                    2 2 0 0 1 1.4-1.4 
                                    49.56 49.56 0 0 1 16.2 0 
                                    A2 2 0 0 1 21.5 7 
                                    a24.12 24.12 0 0 1 0 10 
                                    2 2 0 0 1-1.4 1.4 
                                    49.55 49.55 0 0 1-16.2 0 
                                    A2 2 0 0 1 2.5 17" />
                            <path d="m10 15 5-3-5-3z" />
                            </svg>

                            <p class="text-sm font-medium">
                                Scheduled <span class="font-semibold">Shorts</span> for 
                                <span class="text-sm font-medium">{{ $item->page_name }}</span> (YouTube)
                            </p>

                        @elseif ($item->platform === 'BulkSchedule' || $item->platform === 'ManualSchedule')
                            <!-- Instagram Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                fill="none" viewBox="0 0 24 24" 
                                stroke="currentColor" stroke-width="2" 
                                class="h-4 w-4 text-muted-foreground">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                                <circle cx="12" cy="12" r="4"></circle>
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                            </svg>
                            <p class="text-sm font-medium">
                                Scheduled <span class="font-semibold">Reels</span> for 
                                <span class="text-sm font-medium">{{ $item->page_name }}</span> (Instagram) 
                            </p>

                        @elseif ($item->platform === 'BulkFb' || $item->platform === 'ManualFb')
                            <!-- Facebook Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                viewBox="0 0 24 24" 
                                fill="none" 
                                stroke="currentColor" 
                                stroke-width="2" 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                class="h-4 w-4 text-muted-foreground">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                            </svg>

                            <p class="text-sm font-medium">
                                Scheduled <span class="font-semibold">Video/Reels</span> for 
                                <span class="text-sm font-medium">{{ $item->page_name }}</span> (Facebook) 
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Right Side: Date -->
                <div class="flex items-center">
                    <span class="text-xs font-medium">
                        {{ \Carbon\Carbon::parse($item->schedule_time)->format('d M, h:i A') }}
                    </span>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500 text-sm">No upcoming schedules</p>
        @endforelse
    </div>
    </div>
  </div>
</div>











</div>
@endsection