@extends('layouts.app')

@section('content')
<div class="w-full overflow-x-hidden px-4 sm:px-6 lg:px-8 pt-2 pb-10"> {{-- added overflow-x-hidden --}}
    <div class="flex items-center justify-between mb-4">
    <div>
        <h1 class="text-3xl font-extrabold text-[#22314F] tracking-tight">Setup Schedule</h1>
         <p class="text-sm text-gray-500">Configure posting schedules for each Youtube channel</p>
    </div>
</div>
<div>
    <br>
    </div>
        @if($channels->isEmpty())
            <p class="text-gray-500 text-center py-10">No Youtube Channels connected yet to shcedule. Click <span class="font-medium text-pink-500">+ Add Account</span> to add.</p>
        @else
    <div x-data="{ selectedChannel: null }">
        {{-- Channel Cards --}}
        <div x-show="!selectedChannel" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($channels as $channel)
                <div 
                    @click="selectedChannel = '{{ $channel->id }}'" 
                    class="bg-white rounded-2xl shadow p-6 mb-8 border-[1.5px] border-gray-250 hover:shadow-lg transition space-y-4"
                >
                    {{-- Top section: Channel info --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ $channel->profile_pic ?? 'https://via.placeholder.com/150' }}" alt="Channel Picture" class="h-12 w-12 rounded-full object-cover">
                        
                        <div class="space-y-1">
                            {{-- Channel name with YouTube icon --}}
                            <div class="flex items-center gap-2">
                               <svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24"
                                viewBox="0 0 24 24"
                                class="h-5 w-5 text-red-600 fill-current">
                            <path d="M23.498 6.186a2.974 2.974 0 0 0-2.093-2.106C19.308 3.5 12 3.5 12 3.5s-7.308 0-9.405.58A2.974 2.974 0 0 0 .502 6.186 31.42 31.42 0 0 0 0 12a31.42 31.42 0 0 0 .502 5.814 2.974 2.974 0 0 0 2.093 2.106C4.692 20.5 12 20.5 12 20.5s7.308 0 9.405-.58a2.974 2.974 0 0 0 2.093-2.106A31.42 31.42 0 0 0 24 12a31.42 31.42 0 0 0-.502-5.814zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/>
                            </svg>
                                <h3 class="font-semibold text-lg">{{ $channel->channel_name }}</h3>
                            </div>
                            <div class="text-xs text-gray-400">{{ $channel->handle }}</div>
                            <span class="text-sm text-gray-500">{{ $channel->bulkSchedulesYt->count() }} bulk</span>
                            <span class="text-sm text-gray-500">{{ $channel->manualSchedulesYt->count() }} manual</span>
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
        {{-- Selected Channel Scheduling UI --}}
        @foreach ($channels as $index => $channel)
        <div x-show="selectedChannel === '{{ $channel->id }}'" class="cursor-pointer bg-white p-4 rounded-xl shadow hover:shadow-lg transition space-y-4">
            <div class="flex items-center justify-start gap-x-8 mb-6">
                {{-- Back Button --}}
                <button 
                    @click="selectedChannel = null" 
                    class="px-4 py-2 bg-gray-200 border border-gray-400 text-black-700 text-sm rounded-md hover:bg-gray-300 transition-all inline-flex items-center"
                >
                    ← Back to Channels
                </button>

                {{-- Channel Picture and Details --}}
                <div class="flex items-center gap-2">
                    <img src="{{ $channel->profile_pic ?? 'https://via.placeholder.com/150' }}" alt="Channel Picture" class="h-12 w-12 rounded-full object-cover">
                    <div>
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24"
                                viewBox="0 0 24 24"
                                class="h-5 w-5 text-red-600 fill-current">
                            <path d="M23.498 6.186a2.974 2.974 0 0 0-2.093-2.106C19.308 3.5 12 3.5 12 3.5s-7.308 0-9.405.58A2.974 2.974 0 0 0 .502 6.186 31.42 31.42 0 0 0 0 12a31.42 31.42 0 0 0 .502 5.814 2.974 2.974 0 0 0 2.093 2.106C4.692 20.5 12 20.5 12 20.5s7.308 0 9.405-.58a2.974 2.974 0 0 0 2.093-2.106A31.42 31.42 0 0 0 24 12a31.42 31.42 0 0 0-.502-5.814zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/>
                            </svg>
                            <h3 class="font-semibold text-lg">{{ $channel->channel_name }}</h3>
                        </div>
                        <p class="text-sm text-gray-500">Configure scheduling settings</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2 pt-2 border-t border-gray-400 mt-2"></div>

            {{-- Tabs --}}
            <div x-data="{ tab: 'bulk' }" class="cursor-pointer bg-white p-4 rounded-xl shadow hover:shadow-lg transition space-y-4">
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
                <div x-show="tab === 'bulk'" x-cloak>
                    <form action="{{ route('youtube.bulk.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @csrf
                        <input type="hidden" name="channel_id" value="{{ $channel->id }}">
                        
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
                                <div id="post-times-wrapper-{{ $channel->id }}">
                                    <div class="flex items-center gap-2 mb-2">
                                        <input type="time" name="post_times[]" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>
                                </div>
                                <button type="button" onclick="addPostTime('{{ $channel->id }}')" class="block text-sm font-medium text-blue-700">+ Add Another Time Slot</button>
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
                                            <input type="checkbox" name="days[]" value="{{ $day }}" class="accent-blue-600 rounded focus:ring-blue-500 focus:ring-2">
                                            <span>{{ ucfirst($day) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- RIGHT SIDE --}}
                        <div class="space-y-4">
                            {{-- Title Type Selection --}}
                      <div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Title Strategy
    </label>

    <div class="flex gap-6">
        <!-- Static Title -->
        <label class="inline-flex items-center space-x-2 text-sm text-gray-700 cursor-pointer">
            <input
                type="radio"
                name="title_type"
                value="static"
                class="title-type text-blue-600 focus:ring-blue-500"
                data-index="{{ $index }}"
                checked
            >
            <span>Static Title</span>
        </label>

        <!-- AI Title -->
        <label class="inline-flex items-center space-x-2 text-sm text-gray-700 cursor-pointer">
            <input
                type="radio"
                name="title_type"
                value="ai"
                class="title-type text-blue-600 focus:ring-blue-500"
                data-index="{{ $index }}"
            >
            <span>AI Title</span>
        </label>
    </div>
</div>


                            {{-- Static Title Field --}}
                           <div id="staticTitleField_{{ $index }}" class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Video Title
    </label>
    <input
        id="static_title_{{ $index }}"
        type="text"
        name="title"
        placeholder="Enter video title"
        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm"
    >
</div>


                            
                            {{-- AI Title Field --}}
                            <div id="aiTitleField_{{ $index }}" class="mb-4 hidden">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        AI Title Prompt
    </label>
    <textarea
        id="ai_title_{{ $index }}"
        name="title_prompt"
        rows="3"
        disabled
        placeholder="e.g. Brainstorming"
        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm resize-none"
    ></textarea>
</div>



                            {{-- Description Type Selection --}}
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Description Strategy</label>
                                <div class="flex flex-wrap gap-6">
                                    <label class="inline-flex items-center space-x-2 text-sm text-gray-700">
                                        <input type="radio" name="description_type_{{ $index }}" value="static" class="description-type text-blue-600 focus:ring-blue-500" checked data-index="{{ $index }}">
                                        <span>Static Description</span>
                                    </label>
                                    <label class="inline-flex items-center space-x-2 text-sm text-gray-700">
                                        <input type="radio" name="description_type_{{ $index }}" value="ai" class="description-type text-blue-600 focus:ring-blue-500" data-index="{{ $index }}">
                                        <span>AI Description</span>
                                    </label>
                                </div>
                            </div>

                            {{-- Static Description Field --}}
                            <div id="staticDescriptionField_{{ $index }}" class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Video Description</label>
                                <textarea name="static_caption" rows="4" placeholder="Enter video description" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"></textarea>
                            </div>
                            
                            {{-- AI Description Field --}}
                            <div id="aiDescriptionField_{{ $index }}" class="mb-4 hidden">
                                <div x-data="{ 
    topic: '', 
    mode: 'static', 
    emoji: 'yes', 
    hashtags: 'yes', 
    trending: 'yes', 
    generatePrompt() { 
        let prompt = '';
        if (this.mode === 'static') { 
            prompt = `Write a YouTube video description about ${this.topic}.`;
            if (this.emoji === 'yes') { prompt += ' Include relevant emojis.'; } 
            if (this.hashtags === 'yes') { prompt += ` Include 3-5 hashtags about ${this.topic}.`; } 
            if (this.trending === 'yes') { prompt += ' Include 3-5 trending hashtags.'; } 
        } else if (this.mode === 'ai') { 
            prompt = `Write a YouTube video description similar to: ${this.topic}.`;
            if (this.emoji === 'yes') { prompt += ' Include relevant emojis.'; } 
            if (this.hashtags === 'yes') { prompt += ' Include 3-5 relevant hashtags.'; } 
            if (this.trending === 'yes') { prompt += ' Include 3-5 trending hashtags.'; } 
        } 
        prompt += ' Keep it engaging and under 150 words.';
        this.$refs.promptField.value = prompt; 
    } 
}" x-init="generatePrompt()" class="space-y-6">

    {{-- Description Type --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">AI Description Mode</label>
        <div class="flex flex-wrap gap-6">
            <label class="inline-flex items-center text-sm text-gray-700">
                <input type="radio" name="description_mode" value="static" x-model="mode" class="text-blue-600 focus:ring-blue-500" checked @change="generatePrompt()">
                <span class="ml-2">Generate by topic</span>
            </label>
            <label class="inline-flex items-center text-sm text-gray-700">
                <input type="radio" name="description_mode" value="ai" x-model="mode" class="text-blue-600 focus:ring-blue-500" @change="generatePrompt()">
                <span class="ml-2">Generate from example</span>
            </label>
        </div>
    </div>

    {{-- Description Topic or Template --}}
    <div x-show="mode === 'static'" x-transition>
        <label class="block text-sm font-medium text-gray-700 mb-1">Video Topic</label>
        <input type="text" name="video_topic" x-model="topic" @input="generatePrompt()" placeholder="e.g. tech reviews, cooking tutorials" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
    </div>
    <div x-show="mode === 'ai'" x-transition>
        <label class="block text-sm font-medium text-gray-700 mb-1">Example Description</label>
        <input type="text" name="example_description" x-model="topic" @input="generatePrompt()" placeholder="e.g. In today's video we're unboxing the latest smartphone..." class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
    </div>

    {{-- Options Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Emoji Option --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Add Emojis?</label>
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

        {{-- Hashtag Option --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Include Topic Hashtags?</label>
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

        {{-- Trending Hashtag Option --}}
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
    </div>

    {{-- Hidden Prompt Field --}}
    <input type="hidden" name="ai_caption_prompt" x-ref="promptField">
</div>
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
                    <form action="{{ route('youtube.manual.store') }}" id="manualScheduleForm_{{ $channel->id }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @csrf
                        <input type="hidden" name="channel_id" value="{{ $channel->id }}">
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Video File URL (Google Drive or direct link)</label>
                                <input 
                                    type="url" 
                                    name="video_url"  
                                    id="video_url"
                                    placeholder="https://drive.google.com/drive/folders/..." 
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                            {{-- Video File Upload --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Video</label>
    <div class="relative w-full">
        <input 
            type="file" 
            name="video_file" 
            id="video_file_{{ $channel->id }}"
            accept="video/*"
            class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition cursor-pointer"
        >
                                
        <input type="hidden" name="video_path" id="video_path_{{ $channel->id }}">
    </div>
    <p class="text-xs text-gray-400 mt-1">You can upload a video file directly (optional if URL is provided).</p>
</div>
<div class="w-full mt-2 hidden" id="progress_wrapper_{{ $channel->id }}">
    <div class="w-full bg-gray-200 rounded-full h-1">
        <div 
            id="progress_bar_{{ $channel->id }}" 
            class="bg-blue-600 h-1 rounded-full transition-all duration-300" 
            style="width: 0%">
        </div>
    </div>
    <p class="text-xs text-gray-500 mt-1" id="progress_text_{{ $channel->id }}">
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
                                <label class="block text-sm font-medium text-gray-700 mb-1">Video Title</label>
                                <input type="text" name="title" required placeholder="Enter video title" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Video Description</label>
                                <textarea 
                                    name="description" 
                                    rows="4" 
                                    required
                                    placeholder="Write your video description here..."
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none"></textarea>
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <button 
                                type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-3 rounded-lg transition duration-300 shadow-sm hover:shadow-md">
                                Schedule YouTube Video
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            {{-- JS Validation --}}

            {{-- Bulk Schedule Table --}}
            <div class="cursor-pointer bg-white p-4 border border-black-300 rounded-xl shadow-sm">
                <h3 class="text-lg font-semibold mb-4">Bulk Schedules</h3>
                @if ($channel->bulkSchedulesYt->isNotEmpty())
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
                                @foreach ($channel->bulkSchedulesYt as $schedule)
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
                                                {{-- Drive Link --}}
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
                                            <form method="POST" action="{{ route('youtube.schedules.bulk.delete', $schedule->id) }}">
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
            <div class="cursor-pointer bg-white p-4 border border-black-300 rounded-xl shadow-sm">
                <h3 class="text-lg font-semibold mb-4">Manual Schedules</h3>
                @if ($channel->manualSchedulesYt->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-2 border">Schedule Time</th>
                                    <th class="p-2 border">Title</th>
                                    <th class="p-2 border">Video URL</th>
                                    <th class="p-2 border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($channel->manualSchedulesYt as $schedule)
                                    <tr class="border-t">
                                        <td class="px-4 py-2 text-center border">{{ \Carbon\Carbon::parse($schedule->schedule_datetime)->format('d M Y, h:i A') }}</td>
                                        
                                        <td class="px-4 py-2 text-center border">{{ $schedule->title }}</td>
                                        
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
                                                <form method="POST" action="{{ route('youtube.schedules.manual.delete', $schedule->id) }}">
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

    {{-- Summary Section --}}
    @php
    $groupedSchedules = $channels->map(function ($channel) {
        return [
            'profile_pic' => $channel->profile_pic ?? 'https://via.placeholder.com/150',
            'channel_name' => $channel->channel_name,
            'bulk_times' => $channel->bulkSchedulesYt->flatMap(fn($s) =>
                collect($s->post_times)->map(fn($t) =>
                    \Carbon\Carbon::createFromFormat('H:i', $t)->format('h:i A')
                )
            )->unique()->sort()->values()->all(),
            'manual_times' => $channel->manualSchedulesYt->map(fn($s) =>
                \Carbon\Carbon::parse($s->schedule_datetime)->format('d/m/Y h:i A')
            )->sort()->values()->all(),
        ];
    });

    // Filter channels that actually have schedules
    $channelsWithSchedules = $groupedSchedules->filter(fn($channel) => 
        !empty($channel['bulk_times']) || !empty($channel['manual_times'])
    );
@endphp

@if ($channelsWithSchedules->isNotEmpty())
    <div class="bg-white shadow rounded-lg mt-10 p-6 border border-gray-200">
        <h3 class="text-xl font-semibold mb-6 flex items-center gap-2">
            <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 6v6l4 2"></path>
                <circle cx="12" cy="12" r="10"></circle>
            </svg>
            Active YouTube Schedules Summary
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($channelsWithSchedules as $channel)
                <div class="border rounded-lg p-4 space-y-3 bg-gray-50">
                    {{-- Channel Header --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ $channel['profile_pic'] }}" class="w-8 h-8 rounded-full">
                        <div>
                            <p class="font-semibold">{{ $channel['channel_name'] }}</p>
                        </div>
                    </div>

                    {{-- Bulk Times --}}
                    @if (!empty($channel['bulk_times']))
                        <div>
                            <div class="text-xs text-gray-500 mb-1">Bulk Times</div>
                            <div class="flex flex-wrap gap-1">
                                @foreach ($channel['bulk_times'] as $time)
                                    <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded">
                                        {{ $time }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Manual Schedule Dates --}}
                    @if (!empty($channel['manual_times']))
                        <div>
                            <div class="text-xs text-gray-500 mb-1">Manual Dates</div>
                            <div class="flex flex-wrap gap-1">
                                @foreach ($channel['manual_times'] as $datetime)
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

@endif

</div>

{{-- Scripts --}}
<script>
function addPostTime(channelId) {
    const wrapper = document.getElementById(`post-times-wrapper-${channelId}`);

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

// Preset buttons
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.select-everyday').forEach(button => {
        button.addEventListener('click', () => {
            button.closest('form').querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = true);
        });
    });
    document.querySelectorAll('.select-weekdays').forEach(button => {
        button.addEventListener('click', () => {
            const weekdays = ['monday','tuesday','wednesday','thursday','friday'];
            button.closest('form').querySelectorAll('input[type="checkbox"]').forEach(cb => {
                cb.checked = weekdays.includes(cb.value);
            });
        });
    });
});

// Toggle fields based on selection
document.addEventListener('DOMContentLoaded', function () {
    const titleRadios = document.querySelectorAll('.title-type');
    const descriptionRadios = document.querySelectorAll('.description-type');

    function toggleTitleFields(index) {
    // Find the title radio group for this index and determine the selected value
    const radios = document.querySelectorAll(`input.title-type[data-index="${index}"]`);
    const checked = Array.from(radios).find(r => r.checked);
    const selectedType = checked ? checked.value : 'static';

    const staticWrapper = document.getElementById(`staticTitleField_${index}`);
    const aiWrapper = document.getElementById(`aiTitleField_${index}`);

    const staticInput = document.getElementById(`static_title_${index}`);
    const aiInput = document.getElementById(`ai_title_${index}`);

    if (selectedType === 'ai') {
        staticWrapper.classList.add('hidden');
        aiWrapper.classList.remove('hidden');

        if (staticInput) staticInput.disabled = true;
        if (aiInput) aiInput.disabled = false;

        // Clear static input so it won't be submitted
        if (staticInput) staticInput.value = '';
    } else {
        staticWrapper.classList.remove('hidden');
        aiWrapper.classList.add('hidden');

        if (staticInput) staticInput.disabled = false;
        if (aiInput) aiInput.disabled = true;

        // Clear AI prompt so it won't be submitted
        if (aiInput) aiInput.value = '';
    }
}


    function toggleDescriptionFields(index) {
        const selectedRadio = document.querySelector(`input[name="description_type_${index}"]:checked`);
        const selectedType = selectedRadio ? selectedRadio.value : 'static';
        const staticDescriptionField = document.getElementById(`staticDescriptionField_${index}`);
        const aiDescriptionField = document.getElementById(`aiDescriptionField_${index}`);

        staticDescriptionField.classList.toggle('hidden', selectedType !== 'static');
        aiDescriptionField.classList.toggle('hidden', selectedType !== 'ai');

        // Find the inputs inside each wrapper to enable/disable and clear values
        const staticTextarea = staticDescriptionField ? staticDescriptionField.querySelector('textarea[name="static_caption"]') : null;
        const aiPromptInput = aiDescriptionField ? aiDescriptionField.querySelector('input[name="ai_caption_prompt"]') : null;

        if (selectedType === 'ai') {
            if (staticTextarea) {
                staticTextarea.disabled = true;
                staticTextarea.value = '';
            }
            if (aiPromptInput) aiPromptInput.disabled = false;
        } else {
            if (staticTextarea) staticTextarea.disabled = false;
            if (aiPromptInput) {
                aiPromptInput.disabled = true;
                aiPromptInput.value = '';
            }
        }
    }

    // Initialize toggle behavior for title radio groups
    titleRadios.forEach(radio => {
        const index = radio.getAttribute('data-index');
        radio.addEventListener('change', () => toggleTitleFields(index));
        // Set initial state
        toggleTitleFields(index);
    });

    // Initialize toggle behavior for description radio groups
    descriptionRadios.forEach(radio => {
        const index = radio.getAttribute('data-index');
        radio.addEventListener('change', () => toggleDescriptionFields(index));
        // Set initial state
        toggleDescriptionFields(index);
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('form[id^="manualScheduleForm_"]').forEach(form => {

        let isUploading = false;

        const channelId = form.id.split('_')[1];

        const fileInput = document.getElementById('video_file_' + channelId);
        const videoPathInput = document.getElementById('video_path_' + channelId);
        const urlInput = form.querySelector('input[name="video_url"]');
        const button = form.querySelector('button[type="submit"]');

        const progressWrapper = document.getElementById('progress_wrapper_' + channelId);
        const progressBar = document.getElementById('progress_bar_' + channelId);
        const progressText = document.getElementById('progress_text_' + channelId);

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

            xhr.open('POST', '/upload-video/youtube', true);
            xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

            // 📊 PROGRESS TRACKING
            xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable) {
                    const percent = Math.round((e.loaded / e.total) * 100);

                    progressBar.style.width = percent + '%';
                    progressText.innerText = `Uploading: ${percent}%`;
                }
            });

            // ✅ SUCCESS
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const data = JSON.parse(xhr.responseText);

                    videoPathInput.value = data.path;

                    button.disabled = false;
                    button.innerText = "Schedule YouTube Video";
                    isUploading = false;

                    progressText.innerText = "Upload complete ✓";
                } else {
                    alert("Upload failed ❌");
                    reset();
                }
            };

            // ❌ ERROR
            xhr.onerror = function() {
                alert("Upload error ❌");
                reset();
            };

            function reset() {
                isUploading = false;
                button.disabled = false;
                button.innerText = "Schedule YouTube Video";
                progressWrapper.classList.add('hidden');
            }

            xhr.send(formData);
        });

        // ✅ FINAL VALIDATION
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