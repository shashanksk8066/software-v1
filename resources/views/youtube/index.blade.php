@extends('layouts.app')

@section('title', 'YouTube Channels')
@section('container-class', 'w-full') {{-- Full-width layout like Instagram/Facebook --}}

@section('content')


<div class="w-full overflow-x-hidden px-4 sm:px-6 lg:px-8 pt-2 pb-10"> {{-- added overflow-x-hidden --}}

    {{-- Header with Connect Button --}}
   <div class="flex items-center justify-between mb-4"> {{-- items-center for vertical alignment --}}
        <div>
            <h1 class="text-3xl font-extrabold text-[#22314F] tracking-tight">YouTube Channels</h1>
         <p class="text-sm text-gray-500">Manage and connect your YouTube channels easily</p>
        
        </div>
        <a href="{{ route('youtube.add') }}" 
class="-mt-2 px-6 py-3 bg-[#22314F] text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-300">            + Connect YouTube Channels
        </a>
    </div>
    <br>

     @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        </div>
        <br>
    @endif

    {{-- Connected YouTube Channels Section --}}
    <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold text-xl text-[#22314F]">Connected YouTube Channels</h3>
            </div>
            @if(!$channels->isEmpty())
                <span class="text-sm text-gray-500">{{ count($channels) }} channels connected</span>
            @endif
        </div>

        @if($channels->isEmpty())
            <p class="text-gray-500 text-center py-10">No YouTube channels connected yet. Click <span class="font-medium text-red-500">+ Connect</span> to add.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($channels as $channel)
                    <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 p-5 flex flex-col gap-4 group">

                        {{-- Profile Section --}}
                        <div class="flex items-center gap-4">
                            <img src="{{ $channel->profile_pic ?? 'https://via.placeholder.com/50' }}" 
                                 alt="Profile Pic" 
                                 class="w-14 h-14 rounded-full object-cover border border-gray-200 shadow-sm">

                            <div>
                                <div class="flex items-center gap-2">
                                    {{-- YouTube Icon --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-red-600">
                                        <path d="M23.498 6.186a2.974 2.974 0 0 0-2.093-2.106C19.308 3.5 12 3.5 12 3.5s-7.308 0-9.405.58A2.974 2.974 0 0 0 .502 6.186 31.42 31.42 0 0 0 0 12a31.42 31.42 0 0 0 .502 5.814 2.974 2.974 0 0 0 2.093 2.106C4.692 20.5 12 20.5 12 20.5s7.308 0 9.405-.58a2.974 2.974 0 0 0 2.093-2.106A31.42 31.42 0 0 0 24 12a31.42 31.42 0 0 0-.502-5.814zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/>
                                    </svg>
                                    <h3 class="font-semibold text-lg text-gray-800">{{ $channel->channel_name }}</h3>
                                </div>
                                <div class="text-sm text-gray-600">{{ $channel->handle }}</div>
                                <div class="text-xs text-gray-400">ID: {{ $channel->channel_id }}</div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex justify-end">
                            <form action="{{ route('youtube.delete', $channel->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Youtube channel?');">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1.5 bg-red-500 text-white text-sm rounded-lg shadow-sm hover:bg-red-600 hover:shadow-md transition duration-200">
                                    Delete
                                </button>
                            </form>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

@endsection