@extends('layouts.app')

@section('content')
<div class="w-full overflow-x-hidden px-4 sm:px-6 lg:px-8 pt-2 pb-10"> {{-- added overflow-x-hidden --}}
    <div class="flex items-center justify-between mb-4">
    <div>
        <h1 class="text-3xl font-extrabold text-[#22314F] tracking-tight">Setup Schedule</h1>
         <p class="text-sm text-gray-500">Configure posting schedules for each Facebook page</p>
        
    </div>
</div>
<div>
    <br>
    </div>
    
    @if($pages->isEmpty())
        <p class="text-gray-500 text-center py-10">No Facebook pages connected yet to schedule. Click <span class="font-medium text-blue-500">+ Add Account</span> to add.</p>          
    @else
    <div x-data="{ selectedPage: null }">
        {{-- Cards --}}
        <div x-show="!selectedPage" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($pages as $page)
        <div 
            @click="selectedPage = '{{ $page->id }}'" 
            class="bg-white rounded-2xl shadow p-6 mb-8 border-[1.5px] border-gray-250 hover:shadow-lg transition space-y-4">
        
            {{-- Top section: Profile pic + page name + username --}}
            <div class="flex items-center gap-3">
                <img src="{{ $page->profile_pic }}" alt="Profile Picture" class="h-12 w-12 rounded-full object-cover">
                
                <div class="space-y-1">
                    {{-- Page name with Instagram icon --}}
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24"
                            viewBox="0 0 24 24"
                            class="h-5 w-5 text-blue-600 fill-current">
                        <path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.092 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.356c0-3.007 1.792-4.668 4.532-4.668 1.312 0 2.686.235 2.686.235v2.953h-1.513c-1.492 0-1.956.926-1.956 1.874v2.249h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.092 24 12.073z"/>
                        </svg>
                        <h3 class="font-semibold text-lg">{{ $page->name }}</h3>
                    </div>

                    <div class="text-xs text-gray-400">Page ID: {{ $page->page_id }}</div>
                    <span class="text-sm text-gray-500">{{ $page->bulkSchedulesFb->count() }} bulk</span>
<span class="text-sm text-gray-500">{{ $page->manualSchedulesFb->count() }} manual</span>

                  
                </div>
            </div>

            
            {{-- Setup scheduling --}}
            <div class="flex items-center gap-2 pt-2 border-t border-gray-100 mt-2">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    width="24" 
                    height="24" 
                    viewBox="0 0 24 24" 
                    fill="none" 
                    stroke="currentColor" 
                    stroke-width="2" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    class="h-4 w-4 text-gray-400">
                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <span class="text-sm text-gray-500">Setup scheduling</span>
            </div>
        </div>
        
    @endforeach
</div>
    @endif

        {{-- No Active Schedules Message --}}
<!-- <div class="cursor-pointer bg-white p-4 rounded-xl shadow  hover:shadow-lg transition space-y-4">
             <p class="text-sm">No active schedules found.</p>
</div> -->
        {{-- Selected Account Scheduling UI --}}
        
        @foreach ($pages as $index => $page)

        <div x-show="selectedPage === '{{ $page->id }}'" class="cursor-pointer bg-white p-4 rounded-xl shadow hover:shadow-lg transition space-y-4">
            <div class="flex items-center justify-start gap-x-8 mb-6">
    {{-- Back Button --}}
    <button 
        @click="selectedPage = null" 
        class="px-4 py-2 bg-gray-200  border border-gray-400 text-black-700 text-sm rounded-md hover:bg-gray-300 transition-all inline-flex items-center"
    >
        ← Back to Pages
    </button>

    {{-- Profile Picture and Details --}}
    <div class="flex items-center gap-2">
        <img src="{{ $page->profile_pic }}" alt="Profile Picture" class="h-12 w-12 rounded-full object-cover">
        <div>
            {{-- Page name with Instagram icon --}}
                    <div class="flex items-center gap-2">
                         <svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24"
                            viewBox="0 0 24 24"
                            class="h-5 w-5 text-blue-600 fill-current">
                        <path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.092 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.356c0-3.007 1.792-4.668 4.532-4.668 1.312 0 2.686.235 2.686.235v2.953h-1.513c-1.492 0-1.956.926-1.956 1.874v2.249h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.092 24 12.073z"/>
                        </svg>
                        <h3 class="font-semibold text-lg">{{ $page->name }}</h3>
                    </div>
            <p class="text-sm text-gray-500">Configure scheduling settings</p>
        </div>
    </div>
</div>
<div class="flex items-center gap-2 pt-2 border-t border-gray-400 mt-2">
</div>

            {{-- Tabs --}}
            <div x-data="{ tab: 'bulk' }" class="cursor-pointer bg-white p-4 rounded-xl shadow hover:shadow-lg transition space-y-4" >
              <div class="w-full bg-white border border-black-300 rounded-xl shadow-sm">
    <div class="flex w-full overflow-hidden rounded-t-xl">
        <button 
            @click="tab = 'bulk'" 
            :class="[
                'flex-1 px-4 py-3 text-sm font-semibold text-center transition-all duration-300',
                tab === 'bulk'
                    ? 'bg-[rgba(31,41,55,0.15)] text-gray-900 rounded-t-lg'
                    : 'bg-white text-gray-600 hover:bg-gray-50 hover:text-black-900'
            ]">
            <div class="flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-clock h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span>Bulk Scheduling</span>
            </div>
        </button>

        <button 
            @click="tab = 'manual'" 
            :class="[
                'flex-1 px-4 py-3 text-sm font-semibold text-center transition-all duration-300',
                tab === 'manual'
                    ? 'bg-[rgba(31,41,55,0.15)] text-gray-900 rounded-t-lg'
                    : 'bg-white text-gray-600 hover:bg-gray-50 hover:text-gray-900'
            ]">
            <div class="flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-calendar h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path d="M8 2v4"></path>
                    <path d="M16 2v4"></path>
                    <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                    <path d="M3 10h18"></path>
                </svg>
                <span>Manual Scheduling</span>
            </div>
        </button>
    </div>
</div>






              {{-- Bulk Scheduling Form --}}
              <div class="cursor-pointer bg-white p-4 border border-black-300 rounded-xl shadow-sm ">
{{-- Bulk Scheduling Form --}}
<div x-show="tab === 'bulk'" x-cloak>
    <form action="{{ route('facebook.bulk.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @csrf
                <input type="hidden" name="facebook_page_id" value="{{ $page->id }}">
        {{-- LEFT SIDE --}}
        <div class="space-y-4">
            {{-- Google Drive Link --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Google Drive Folder (Video Uploads)</label>
                <input type="url" name="drive_link" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="https://drive.google.com/drive/folders/..." required>
            </div>

            {{-- Post Times --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Preferred Posting Times</label>
                <div id="post-times-wrapper-{{ $page->id }}">
                    <div class="flex items-center gap-2 mb-2">
                        <input type="time" name="post_times[]" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                </div>
                <button type="button" onclick="addPostTime('{{ $page->id }}')" class="block text-sm font-medium text-blue-700">+ Add Another Time Slot</button>
            </div>

            {{-- Select Days --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Choose Posting Days</label>
                <div class="flex flex-wrap gap-2 mt-3">
                    <button type="button" class="select-everyday px-4 py-1.5 text-sm font-medium border border-gray-600 text-gray-600 rounded-full hover:bg-blue-50 transition">Everyday</button>
                    <button type="button" class="select-weekdays px-4 py-1.5 text-sm font-medium border border-gray-500 text-gray-700 rounded-full hover:bg-blue-100 transition">Weekdays</button>
                </div>
                <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @php $days = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday']; @endphp
                    @foreach ($days as $day)
                        <label class="flex items-center space-x-2 text-sm font-medium text-gray-800">
                            <input type="checkbox" name="days[]" value="{{ $day }}" class="accent-blue-600 rounded focus:ring-blue-500 focus:ring-2" >
                            <span>{{ ucfirst($day) }}</span>
                        </label>
                    @endforeach
                </div>
            </div>


        </div>

        {{-- RIGHT SIDE --}}
       <div class="space-y-4">
        {{-- Caption Type Selection --}}
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Caption Strategy</label>
            <div class="flex flex-wrap gap-6">
                <label class="inline-flex items-center space-x-2 text-sm text-gray-700">
                    <input type="radio" name="caption_type_{{ $index }}" value="static" class="caption-type text-blue-600 focus:ring-blue-500" checked data-index="{{ $index }}">
                    <span>Static Caption</span>
                </label>
                <label class="inline-flex items-center space-x-2 text-sm text-gray-700">
                    <input type="radio" name="caption_type_{{ $index }}" value="ai" class="caption-type text-blue-600 focus:ring-blue-500" data-index="{{ $index }}">
                    <span>AI Caption</span>
                </label>
                <label class="inline-flex items-center space-x-2 text-sm text-gray-700">
                    <input type="radio" name="caption_type_{{ $index }}" value="none" class="caption-type text-blue-600 focus:ring-blue-500" data-index="{{ $index }}">
                    <span>No Caption</span>
                </label>
            </div>
        </div>

        {{-- Static Caption Field --}}
        <div id="staticCaptionField_{{ $index }}" class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Single Static Caption for All Posts</label>
            <textarea name="static_caption" rows="4" placeholder="e.g. travel tips, funny pet moments" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none resize-none"></textarea>
        </div>
            
            {{-- AI Caption Field --}}
        <div id="aiCaptionField_{{ $index }}" class="mb-4 hidden">
                <div x-data="{ topic: '', mode: 'static', emoji: 'yes', hashtags: 'yes', trending: 'yes', generatePrompt() { let prompt = ''; if (this.mode === 'static') { prompt = `Write 1 short Instagram caption for a reel about a topic ${this.topic}.`; if (this.emoji === 'yes') { prompt += ' Add emojis.'; } if (this.hashtags === 'yes') { prompt += ` Add 5 hashtags about ${this.topic}.`; } if (this.trending === 'yes') { prompt += ' Add 5 trending hashtags.'; } } else if (this.mode === 'ai') { prompt = `Write 1 short Instagram caption for a reel same as ${this.topic}.`; if (this.emoji === 'yes') { prompt += ' Add emojis.'; } if (this.hashtags === 'yes') { prompt += ` Add 5 hashtags about ${this.topic}.`; } if (this.trending === 'yes') { prompt += ' Add 5 trending hashtags.'; } } prompt += ' Keep it under 25 words.'; this.$refs.promptField.value = prompt; } }" x-init="generatePrompt()" class="space-y-6">

                    {{-- Reel Caption Type --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">AI Caption Mode</label>
                        <div class="flex flex-col gap-2">
                            <label class="inline-flex items-center text-sm text-gray-700">
                                <input type="radio" name="reel_caption_type" value="static" x-model="mode" class="text-blue-600 focus:ring-blue-500" checked>
                                <span class="ml-2">Generate AI caption by topic</span>
                            </label>
                            <label class="inline-flex items-center text-sm text-gray-700">
                                <input type="radio" name="reel_caption_type" value="ai" x-model="mode" class="text-blue-600 focus:ring-blue-500">
                                <span class="ml-2">Generate AI caption by template</span>
                            </label>
                        </div>
                    </div>

                    {{-- Caption Topic or Template --}}
                    <div x-show="mode === 'static'" x-transition>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Topic for AI-Generated Caption</label>
                        <input type="text" name="reel_static_caption" x-model="topic" @input="generatePrompt()" placeholder="e.g. travel tips, funny pet moments"  class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div x-show="mode === 'ai'" x-transition>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Inspiration Caption Example</label>
                        <input type="text" name="reel_ai_caption" x-model="topic" @input="generatePrompt()" placeholder="e.g. Dive into the world of fashion with me!"  class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>

                   <!-- Emoji Option -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Add Emojis to Captions?</label>
    <div class="flex gap-4">
        <label class="inline-flex items-center space-x-2 text-sm">
            <input type="radio" x-model="emoji" value="yes" @change="generatePrompt()" 
                class="form-radio h-4 w-4 text-blue-600 focus:ring-blue-500">
            <span>Yes</span>
        </label>
        <label class="inline-flex items-center space-x-2 text-sm">
            <input type="radio" x-model="emoji" value="no" @change="generatePrompt()" 
                class="form-radio h-4 w-4 text-blue-600 focus:ring-blue-500">
            <span>No</span>
        </label>
    </div>
</div>

<!-- Hashtag Option -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Include Topic-Based Hashtags?</label>
    <div class="flex gap-4">
        <label class="inline-flex items-center space-x-2 text-sm">
            <input type="radio" x-model="hashtags" value="yes" @change="generatePrompt()" 
                class="form-radio h-4 w-4 text-blue-600 focus:ring-blue-500">
            <span>Yes</span>
        </label>
        <label class="inline-flex items-center space-x-2 text-sm">
            <input type="radio" x-model="hashtags" value="no" @change="generatePrompt()" 
                class="form-radio h-4 w-4 text-blue-600 focus:ring-blue-500">
            <span>No</span>
        </label>
    </div>
</div>

<!-- Trending Hashtag Option -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Add Trending Hashtags?</label>
    <div class="flex gap-4">
        <label class="inline-flex items-center space-x-2 text-sm">
            <input type="radio" x-model="trending" value="yes" @change="generatePrompt()" 
                class="form-radio h-4 w-4 text-blue-600 focus:ring-blue-500">
            <span>Yes</span>
        </label>
        <label class="inline-flex items-center space-x-2 text-sm">
            <input type="radio" x-model="trending" value="no" @change="generatePrompt()" 
                class="form-radio h-4 w-4 text-blue-600 focus:ring-blue-500">
            <span>No</span>
        </label>
    </div>
</div>



                    {{-- Hidden Prompt Field --}}
                    <input type="hidden" name="ai_caption_prompt" x-ref="promptField">
                </div>
            </div>

            
        </div>
        <!-- Post Type -->
<div class="mb-4">
  <label class="block text-sm font-medium text-gray-700 mb-2">Post Type</label>
  <div class="flex gap-4">
    <label class="inline-flex items-center space-x-2">
      <input 
        type="radio" 
        name="post_type" 
        value="reel" 
        class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
      >
      <span class="text-sm">Reel</span>
    </label>
    <label class="inline-flex items-center space-x-2">
      <input 
        type="radio" 
        name="post_type" 
        value="video" 
        class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
      >
      <span class="text-sm">Video</span>
    </label>
  </div>
</div>

        {{-- Submit Button --}}
            <div class="lg:col-span-2">
                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-3 rounded-lg transition duration-300 shadow-sm hover:shadow-md">
                    Save Bulk Posting Schedule
                </button>
            </div>
    </form>
</div>


            
                {{-- Manual Scheduling Form --}}
                <div x-show="tab === 'manual'" x-cloak>
                    <form 
    id="manualScheduleForm_{{ $page->id }}"
    action="{{ route('facebook.manual.store') }}" 
    method="POST" 
    enctype="multipart/form-data" 
    class="grid grid-cols-1 lg:grid-cols-2 gap-6"
>
                        @csrf
                        <input type="hidden" name="facebook_page_id" value="{{ $page->id }}">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Video File URL (Google Drive or direct .mp4 link)</label>
                                 <input 
                    type="url" 
                    id="video_url_{{ $page->id }}"
                    name="video_url"  
                    placeholder="https://drive.google.com/drive/folders/..." 
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
{{-- Video File Upload --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Video</label>
    <div class="relative w-full">
        <input 
            type="file" 
            id="video_file_{{ $page->id }}"
            accept="video/*"
            class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition cursor-pointer"
        >
        <input type="hidden" name="video_path" id="video_path_{{ $page->id }}">
    </div>
    <p class="text-xs text-gray-400 mt-1">You can upload a video file directly (optional if URL is provided).</p>
</div>
<div class="w-full mt-2 hidden" id="progress_wrapper_{{ $page->id }}">
    <div class="w-full bg-gray-200 rounded-full h-1">
        <div 
            id="progress_bar_{{ $page->id }}" 
            class="bg-blue-600 h-1 rounded-full transition-all duration-300"
            style="width: 0%">
        </div>
    </div>
    <p class="text-xs text-gray-500 mt-1" id="progress_text_{{ $page->id }}">
        Uploading: 0%
    </p>
</div>
                            <div>
                               <label class="block text-sm font-medium text-gray-700 mb-1">Post Scheduled Date & Time</label>
                                <input 
                    type="datetime-local" 
                    name="schedule_datetime" 
                    required 
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                            
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Caption</label>
                                <textarea 
                    name="description" 
                    rows="4" 
                    placeholder="Write your Instagram caption here..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none"
                ></textarea>
                            </div>
                            
                        </div>
                        <!-- Post Type -->
                        <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Post Type</label>
                        <div class="flex gap-4">
                            <label class="inline-flex items-center space-x-2">
                            <input 
                                type="radio" 
                                name="post_type" 
                                value="reel" 
                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                            >
                            <span class="text-sm">Reel</span>
                            </label>
                            <label class="inline-flex items-center space-x-2">
                            <input 
                                type="radio" 
                                name="post_type" 
                                value="video" 
                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                            >
                            <span class="text-sm">Video</span>
                            </label>
                        </div>
                        </div>

                        <div class="lg:col-span-2">
                                <button 
                    type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-3 rounded-lg transition duration-300 shadow-sm hover:shadow-md">Schedule Facebook Post</button>
                            </div>
                    </form>
                </div>
            </div>
</div>

{{-- JS Validation --}}

         {{-- Bulk Schedule Table --}}
<div class="cursor-pointer bg-white p-4 border border-black-300 rounded-xl shadow-sm ">
    <h3 class="text-lg font-semibold mb-4">Bulk Schedules</h3>
    @if ($page->bulkSchedulesFb->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 border">Days</th>
                        <th class="p-2 border">Times</th>
                        <th class="p-2 border">Drive Link</th>
                        <th class="p-2 border">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($page->bulkSchedulesFb as $schedule)
                        <tr class="border-t">
                            
                            {{-- Days (JSON) --}}
                            <td class="p-2 border">
                                <div class="flex justify-center items-center gap-2">
                                @php
                                    $allDays = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
                                    $days = is_array($schedule->days) ? $schedule->days : json_decode($schedule->days, true) ?? [];
                                    $days = array_map('strtolower', $days);
                                @endphp
                                {{ count($days) === 7 && empty(array_diff($allDays, $days)) 
                                    ? 'Everyday' 
                                    : implode(', ', array_map('ucfirst', $days)) }}
                            </div>
                            </td>

                            {{-- Times (JSON) --}}
                            <td class="px-4 py-2 text-center border">
                                @php
                                    $times = is_array($schedule->post_times) ? $schedule->post_times : json_decode($schedule->post_times, true) ?? [];
                                @endphp
                                {{ implode(', ', array_map(fn($t) => \Carbon\Carbon::createFromFormat('H:i', $t)->format('h:i A'), $times)) }}
                            </td>

                            {{-- Drive Link --}}
                            <td class="p-2 border">
                                <div class="flex justify-center items-center gap-2">
                                @if ($schedule->drive_link)
                                    <a href="{{ $schedule->drive_link }}" target="_blank" class="text-blue-600 hover:underline flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path d="m6 14 1.5-2.9A2 2 0 0 1 9.24 10H20a2 2 0 0 1 1.94 2.5l-1.54 6a2 2 0 0 1-1.95 1.5H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3.9a2 2 0 0 1 1.69.9l.81 1.2a2 2 0 0 0 1.67.9H18a2 2 0 0 1 2 2v2" />
                                        </svg>
                                        Drive Folder
                                    </a>
                                @else
                                    <span class="text-gray-400">No link</span>
                                @endif
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td class="p-2 border">
                                <div class="flex justify-center items-center gap-2">
                                <form method="POST" action="{{ route('facebook.bulk.delete', $schedule->id) }}">
                                    @csrf @method('DELETE')
                                    <button class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-black bg-gray-100 rounded-md hover:bg-gray-200 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path d="M3 6h18" />
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            <line x1="10" y1="11" x2="10" y2="17" />
                                            <line x1="14" y1="11" x2="14" y2="17" />
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-500 text-sm">No bulk schedules available.</p>
    @endif
</div>
{{-- Manual Schedule Table --}}
             <div class="cursor-pointer bg-white p-4 border border-black-300 rounded-xl shadow-sm ">
                <h3 class="text-lg font-semibold mb-4">Manual Schedules</h3>
                @if ($page->manualSchedulesFb->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-2 border">Schedule Time</th>
                                    <th class="p-2 border">Caption</th>
                                    <th class="p-2 border">Video URL</th>
                                    <th class="p-2 border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($page->manualSchedulesFb as $schedule)
                                    <tr class="border-t">
                                        <td class="px-4 py-2 text-center border">{{ \Carbon\Carbon::parse($schedule->schedule_datetime)->format('d M Y, h:i A') }}</td>
                                        
                                        <td class="px-4 py-2 text-center border">{{ $schedule->description }}</td>
                                        
                                        <td class="p-2 border break-all">
                                            <div class="flex flex-col justify-center items-center gap-2">
                                                {{-- Video URL --}}
                                                @if($schedule->video_url)
                                                    <a href="{{ $schedule->video_url }}" target="_blank" class="text-blue-600 hover:underline flex items-center gap-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path d="m6 14 1.5-2.9A2 2 0 0 1 9.24 10H20a2 2 0 0 1 1.94 2.5l-1.54 6a2 2 0 0 1-1.95 1.5H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3.9a2 2 0 0 1 1.69.9l.81 1.2a2 2 0 0 0 1.67.9H18a2 2 0 0 1 2 2v2" />
                                                        </svg>
                                                        <span class="text-sm text-blue-600 hover:underline cursor-pointer">Video URL</span>
                                                    </a>
                                                @endif

                                                {{-- Video Path --}}
                                                @if(!$schedule->video_url && $schedule->video_path)
                                                    <a href="{{ Storage::url($schedule->video_path) }}" target="_blank" class="text-blue-600 hover:underline flex items-center gap-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path d="m6 14 1.5-2.9A2 2 0 0 1 9.24 10H20a2 2 0 0 1 1.94 2.5l-1.54 6a2 2 0 0 1-1.95 1.5H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3.9a2 2 0 0 1 1.69.9l.81 1.2a2 2 0 0 0 1.67.9H18a2 2 0 0 1 2 2v2" />
                                                        </svg>
                                                        <span class="text-sm text-blue-600 hover:underline cursor-pointer">Uploaded Video</span>
                                                    </a>
                                                @endif

                                                {{-- Neither exists --}}
                                                @if(!$schedule->video_url && !$schedule->video_path)
                                                    <span class="text-gray-400 italic text-sm">No video available</span>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="p-2 border">
                                            <div class="flex justify-center items-center gap-2">
                                            <form method="POST" action="{{ route('facebook.manual.delete', $schedule->id) }}">
                                                @csrf @method('DELETE')
                                                <button class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-black bg-gray-100 rounded-md hover:bg-gray-200 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                    <line x1="10" y1="11" x2="10" y2="17" />
                                                    <line x1="14" y1="11" x2="14" y2="17" />
                                                </svg>
                                                Delete
                                                </button>

                                            </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-sm">No manual schedules available.</p>
                @endif
            </div>
        </div>
        @endforeach

    </div>
   @php
    $groupedSchedules = $pages->map(function ($page) {
        return [
            'profile_pic' => $page->profile_pic,
            'page_name' => $page->name,
            'bulk_times' => $page->bulkSchedulesFb->flatMap(function ($s) {
                return collect($s->post_times)->map(function ($t) {
                    return \Carbon\Carbon::createFromFormat('H:i', $t)->format('h:i A');
                });
            })->unique()->sort()->values()->all(),
            'manual_times' => $page->manualSchedulesFb->map(function ($s) {
                return \Carbon\Carbon::parse($s->schedule_datetime)->format('d/m/Y h:i A');
            })->sort()->values()->all(),
        ];
    });

    // Filter pages that actually have schedules
    $pagesWithSchedules = $groupedSchedules->filter(function ($page) {
        return !empty($page['bulk_times']) || !empty($page['manual_times']);
    });
@endphp

@if ($pagesWithSchedules->isNotEmpty())
    <div class="bg-white shadow rounded-lg mt-10 p-6 border border-gray-200">
        <h3 class="text-xl font-semibold mb-6 flex items-center gap-2">
            <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="M12 6v6l4 2"></path>
                <circle cx="12" cy="12" r="10"></circle>
            </svg>
            Active Facebook Schedules Summary
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($pagesWithSchedules as $page)
                <div class="border rounded-lg p-4 space-y-3 bg-gray-50">
                    {{-- Page Header --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ $page['profile_pic'] }}" class="w-8 h-8 rounded-full">
                        <div>
                            <p class="font-semibold">{{ $page['page_name'] }}</p>
                        </div>
                    </div>

                    {{-- Bulk Times --}}
                    @if (!empty($page['bulk_times']))
                        <div>
                            <div class="text-xs text-gray-500 mb-1">Bulk Times</div>
                            <div class="flex flex-wrap gap-1">
                                @foreach ($page['bulk_times'] as $time)
                                    <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded">
                                        {{ $time }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Manual Schedule Dates --}}
                    @if (!empty($page['manual_times']))
                        <div>
                            <div class="text-xs text-gray-500 mb-1">Manual Dates</div>
                            <div class="flex flex-wrap gap-1">
                                @foreach ($page['manual_times'] as $datetime)
                                    <span class="bg-purple-100 text-purple-800 text-xs px-2 py-0.5 rounded">
                                        {{ $datetime }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@else
    <!-- <div class="text-center text-gray-500 py-10">
        <svg class="h-8 w-8 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path d="M12 6v6l4 2"></path>
            <circle cx="12" cy="12" r="10"></circle>
        </svg>
        <p class="text-sm">No active Facebook schedules found.</p>
    </div> -->
@endif

</div>


{{-- Scripts --}}
<script>
function addPostTime(accountId) {
    const wrapper = document.getElementById(`post-times-wrapper-${accountId}`);

    const timeDiv = document.createElement('div');
    timeDiv.className = 'flex items-center gap-2 mb-2';

    const timeInput = document.createElement('input');
    timeInput.type = 'time';
    timeInput.name = 'post_times[]';
    timeInput.required = true;
    timeInput.className = 'w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500';

    const deleteBtn = document.createElement('button');
    deleteBtn.type = 'button';
    deleteBtn.innerHTML = `
         <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                    <line x1="10" y1="11" x2="10" y2="17" />
                                                    <line x1="14" y1="11" x2="14" y2="17" />
                                                </svg>
    `;
    deleteBtn.onclick = () => wrapper.removeChild(timeDiv);

    timeDiv.appendChild(timeInput);
    timeDiv.appendChild(deleteBtn);
    wrapper.appendChild(timeDiv);
}
</script>



<script>
    document.addEventListener('DOMContentLoaded', function () {
        const radios = document.querySelectorAll('.caption-type');

        function toggleFields(index) {
            const selected = document.querySelector(`input[name="caption_type_${index}"]:checked`);
            const type = selected ? selected.value : null;

            const staticField = document.getElementById(`staticCaptionField_${index}`);
            const aiField = document.getElementById(`aiCaptionField_${index}`);

            // Hide all and disable inputs
            staticField.classList.add('hidden');
            aiField.classList.add('hidden');
            staticField.querySelectorAll('input, textarea, select').forEach(el => el.disabled = true);
            aiField.querySelectorAll('input, textarea, select').forEach(el => el.disabled = true);

            // Show and enable relevant field
            if (type === 'static') {
                staticField.classList.remove('hidden');
                staticField.querySelectorAll('input, textarea, select').forEach(el => el.disabled = false);
            } else if (type === 'ai') {
                aiField.classList.remove('hidden');
                aiField.querySelectorAll('input, textarea, select').forEach(el => el.disabled = false);
            }
        }

        // Initialize toggle behavior for each radio group
        radios.forEach(radio => {
            const index = radio.getAttribute('data-index');
            radio.addEventListener('change', () => toggleFields(index));
            toggleFields(index); // set on page load
        });
    });
</script>



<script>
document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('form[id^="manualScheduleForm_"]').forEach(form => {

        let isUploading = false;

        const pageId = form.id.split('_')[1];

        const fileInput = document.getElementById('video_file_' + pageId);
        const videoPathInput = document.getElementById('video_path_' + pageId);
        const urlInput = document.getElementById('video_url_' + pageId);
        const button = form.querySelector('button[type="submit"]');

        const progressWrapper = document.getElementById('progress_wrapper_' + pageId);
        const progressBar = document.getElementById('progress_bar_' + pageId);
        const progressText = document.getElementById('progress_text_' + pageId);

        // 📤 Upload handling (XHR for progress)
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            isUploading = true;
            button.disabled = true;
            button.innerText = "Uploading... ⏳";

            progressWrapper.classList.remove('hidden');

            const formData = new FormData();
            formData.append('video', file);

            const xhr = new XMLHttpRequest();

            xhr.open('POST', '/upload-video/facebook', true);
            xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

            // 📊 Progress tracking
            xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable) {
                    const percent = Math.round((e.loaded / e.total) * 100);

                    progressBar.style.width = percent + '%';
                    progressText.innerText = `Uploading: ${percent}%`;
                }
            });

            // ✅ Success
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const data = JSON.parse(xhr.responseText);

                    videoPathInput.value = data.path;

                    isUploading = false;
                    button.disabled = false;
                    button.innerText = "Schedule Facebook Post";

                    progressText.innerText = "Upload complete ✓";
                } else {
                    fail();
                }
            };

            // ❌ Error
            xhr.onerror = function() {
                fail();
            };

            function fail() {
                isUploading = false;
                button.disabled = false;
                button.innerText = "Schedule Facebook Post";

                progressWrapper.classList.add('hidden');
                alert("Upload failed ❌");
            }

            xhr.send(formData);
        });

        // ✅ Final validation
        form.addEventListener('submit', function(e) {

            if (isUploading) {
                e.preventDefault();
                alert("Wait for upload to finish");
                return;
            }

            const url = urlInput.value.trim();
            const path = videoPathInput.value;

            if (!url && !path) {
                e.preventDefault();
                alert("Provide video URL or upload");
                return;
            }

            if (url && path) {
                e.preventDefault();
                alert("Choose only one (URL OR Upload)");
                return;
            }
        });

    });

});
</script>

@endsection
