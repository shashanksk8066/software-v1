<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedulr Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Additional CSS to fix sidebar scrolling */
        .flex.min-h-screen {
            overflow: hidden;
            height: 100vh;
        }
        
        aside {
            position: sticky;
            top: 0;
            height: 100vh;
        }
        
        main {
            flex: 1;
            overflow-y: auto;
            height: 100vh;
        }
        
        .max-w-7xl {
            max-width: 100%;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-card border-r border-border shadow-lg z-40 flex flex-col">
        <!-- Scrollable Content (Logo + Navigation) -->
        <div class="flex-1 overflow-y-auto px-6 py-4 flex flex-col">
            <!-- Logo Section -->
            <div class="mb-6 flex flex-col items-center justify-center">
                <h3 class="flex items-center gap-2 text-xl font-extrabold tracking-tight bg-gradient-to-r from-[#22314F] to-orange-300 bg-clip-text text-transparent transition-transform duration-300">
                    <svg width="32" height="32" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M40 104L216 40L128 128L40 104Z" fill="#AAB8D3"/>
                        <path d="M128 128L216 40L160 216L128 128Z" fill="#3E5A8A"/>
                        <path d="M40 104L128 128L104 152L40 104Z" fill="#22314F"/>
                    </svg>
                    Schedulr Pro
                </h3>
                <p class="text-xs text-muted-foreground">Social Media Automation</p>
            </div>
            <!-- Separator line with spacing -->
<div class="border-t border-gray-300 -mx-6 -mt-2 mb-6"></div>

            <!-- Navigation -->
            <div >
    
                @php
$currentUrl = url()->current();
$socialItems = [
    [
        'label' => 'Instagram',
        'icon' => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>',
        'children' => [
            ['url' => '/instagram-accounts', 'label' => 'Add Account', 'icon' => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>'],
            ['url' => route('schedules.index'), 'label' => 'Setup Scheduling', 'icon' => '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>'],
            ['url' => '/instagram-posts', 'label' => 'Posts Logs', 'icon' => '<circle cx="12" cy="12" r="10"></circle><path d="M8 12h8M12 8v8"></path>'],
        ]
    ],
    [
        'label' => 'Facebook',
        'icon' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>',
        'children' => [
            ['url' => '/facebook-accounts', 'label' => 'Add Account', 'icon' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>'],
            ['url' => route('facebook.schedules'), 'label' => 'Setup Scheduling', 'icon' => '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>'],
            ['url' => '/facebook-posts', 'label' => 'Posts Logs', 'icon' => '<circle cx="12" cy="12" r="10"></circle><path d="M8 12h8M12 8v8"></path>'],
        ]
    ],
    [
        'label' => 'YouTube',
        'icon' => '<path d="m10 15 5-3-5-3v6z"></path><rect x="2" y="5" width="20" height="14" rx="2"></rect>',
        'children' => [
            ['url' => '/youtube', 'label' => 'Add Account', 'icon' => '<path d="m10 15 5-3-5-3v6z"></path><rect x="2" y="5" width="20" height="14" rx="2"></rect>'],
            ['url' => '/youtube_schedules', 'label' => 'Setup Scheduling', 'icon' => '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>'],
            ['url' => '/youtube-posts', 'label' => 'Posts Logs', 'icon' => '<circle cx="12" cy="12" r="10"></circle><path d="M8 12h8M12 8v8"></path>'],
        ]
    ],
];


$navItems = [
    ['url' => '/dashboard', 'label' => 'Dashboard', 'icon' => '<path d="M3 10l9-7 9 7v11a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-6H9v6a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V10z"></path>'],
    ['url' => '/settings', 'label' => 'Settings', 'icon' => '<circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2v-1a2 2 0 0 1 2-2h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2v1a2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>'],
    ['url' => '/start', 'label' => 'Get Started', 'icon' => '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line>'],
];
@endphp

            <nav class="space-y-3 flex-1">
    {{-- Regular Links --}}
    <div class="text-xs font-bold text-gray-500 uppercase tracking-widest px-4 pb-1">
        Pages
    </div>

    @foreach($navItems as $item)
        @php
            $isActive = $currentUrl === url($item['url']);
        @endphp
        <a href="{{ $item['url'] }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold tracking-wide w-full transition-all duration-200 ease-in-out group
                  {{ $isActive ? 'bg-[#22314F] text-white shadow-md scale-[1.02]' : 'text-gray-700 hover:bg-[#2F446B] hover:text-white hover:shadow-md' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="lucide lucide-house h-5 w-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110">
                {!! $item['icon'] !!}
            </svg>
            <span class="transition-colors duration-200">{{ $item['label'] }}</span>
        </a>
    @endforeach

    {{-- Social Platforms --}}
    <div class="pt-5">
        <div class="text-xs font-bold text-gray-500 uppercase tracking-widest px-4 pb-2">
            Social Platforms
        </div>
        <div class="space-y-2">
            @foreach($socialItems as $item)
                @php
                    $isActiveParent = collect($item['children'])->contains(fn($child) => $currentUrl === url($child['url']));
                @endphp
                <div x-data="{ open: {{ $isActiveParent ? 'true' : 'false' }} }" class="space-y-1">
                    {{-- Parent Button --}}
                    <button @click="open = !open" type="button"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold tracking-wide w-full transition-all duration-200 ease-in-out group
                                   {{ $isActiveParent ? 'bg-[#22314F] text-white shadow-md scale-[1.02]' : 'text-gray-700 hover:bg-[#2F446B] hover:text-white hover:shadow-md' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide h-5 w-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110">
                            {!! $item['icon'] !!}
                        </svg>
                        <span class="flex-1 text-left">{{ $item['label'] }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide h-4 w-4 flex-shrink-0 transition-transform duration-200"
                             :class="open ? 'rotate-180' : ''">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>

                    {{-- Dropdown --}}
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="ml-8 mt-2 space-y-1 overflow-hidden">
                        @foreach($item['children'] as $child)
                            @php
                                $isChildActive = $currentUrl === url($child['url']);
                            @endphp
                            <a href="{{ $child['url'] }}"
                               class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm w-full transition-all duration-200 ease-in-out group
                                      {{ $isChildActive ? 'bg-[#22314F] text-white shadow-md' : 'text-gray-700 hover:bg-[#2F446B] hover:text-white hover:shadow-md' }}">
                                {{-- Add icon before label --}}
                                @if(Str::contains(strtolower($child['label']), 'add'))
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                         class="lucide lucide-user-plus h-4 w-4 flex-shrink-0 group-hover:scale-110 transition-transform duration-200">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <line x1="19" x2="19" y1="8" y2="14"></line>
                                        <line x1="22" x2="16" y1="11" y2="11"></line>
                                    </svg>
                                @elseif(Str::contains(strtolower($child['label']), 'setup'))
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                         class="lucide lucide-calendar h-4 w-4 flex-shrink-0 group-hover:scale-110 transition-transform duration-200">
                                        <path d="M8 2v4"></path>
                                        <path d="M16 2v4"></path>
                                        <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                        <path d="M3 10h18"></path>
                                    </svg>
                                @elseif(Str::contains(strtolower($child['label']), 'posts'))
                                    {{-- Posts Logs icon --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                         class="lucide lucide-logbook h-4 w-4 flex-shrink-0 group-hover:scale-110 transition-transform duration-200">
                                        <path d="M4 2h12l4 4v16H4z"></path>
                                        <path d="M16 2v4h4"></path>
                                        <line x1="7" y1="9" x2="17" y2="9"></line>
                                        <line x1="7" y1="13" x2="17" y2="13"></line>
                                        <line x1="7" y1="17" x2="17" y2="17"></line>
                                    </svg>
                                @endif
                                <span>{{ $child['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</nav>

            </div>
        </div>

        <!-- Logout button at bottom -->
        <div class="px-6 py-4 border-t border-gray-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-[#22314F] text-white font-semibold hover:bg-[#22314F] px-3 py-2 rounded-lg shadow-sm transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 space-y-6 overflow-x-hidden">
        <div class="@yield('container-class', 'max-w-7xl mx-auto')">
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
