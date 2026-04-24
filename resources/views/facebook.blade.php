@extends('layouts.app')

@section('title', 'Facebook Pages')
@section('container-class', 'w-full') {{-- Ensures full width like Instagram page --}}

@section('content')

<div class="w-full overflow-x-hidden px-4 sm:px-6 lg:px-8 pt-2 pb-10">

    {{-- Header with Connect Button --}}
    <div class="flex items-center justify-between mb-4"> {{-- items-center for vertical alignment --}}
        <div>
            <h1 class="text-3xl font-extrabold text-[#22314F] tracking-tight">Facebook Pages</h1>
         <p class="text-sm text-gray-500">Manage and connect your Facebook pages easily</p>
        </div>
        <a href="{{ route('facebook.login', ['from' => 'facebook']) }}" 
class="-mt-2 px-6 py-3 bg-[#22314F] text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-300"
>            + Connect Facebook pages
        </a>
    </div>

<br>

    {{-- Success Message --}}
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
    

    {{-- Connected Facebook Pages Section --}}
    <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold text-xl text-[#22314F]">Connected Facebook Pages</h3>
            </div>
            @if(!$fbPages->isEmpty())
                <span class="text-sm text-gray-500">{{ count($fbPages) }} pages connected</span>
            @endif
        </div>

        @if($fbPages->isEmpty())
            <p class="text-gray-500 text-center py-10">No Facebook pages connected yet. Click <span class="font-medium text-blue-500">+ Connect</span> to add.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($fbPages as $page)
                    <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 p-5 flex flex-col gap-4 group">

                        {{-- Profile Section --}}
                        <div class="flex items-center gap-4">
                            <img src="{{ $page->profile_pic ?? 'https://via.placeholder.com/50' }}" 
                                 alt="Profile Pic" 
                                 class="w-14 h-14 rounded-full object-cover border border-gray-200 shadow-sm">
                            <div>
                                <div class="flex items-center gap-2">
                                    {{-- Facebook Icon --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-blue-600">
                                        <path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.092 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.356c0-3.007 1.792-4.668 4.532-4.668 1.312 0 2.686.235 2.686.235v2.953h-1.513c-1.492 0-1.956.926-1.956 1.874v2.249h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.092 24 12.073z"/>
                                    </svg>
                                    <h3 class="font-semibold text-lg text-gray-800">{{ $page->name }}</h3>
                                </div>
                                <div class="text-xs text-gray-400">Page ID: {{ $page->page_id }}</div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex justify-end">
                            <form action="{{ route('facebook.delete', $page->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Facebook page?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-500 text-white text-sm rounded-lg shadow-sm hover:bg-red-600 hover:shadow-md transition duration-200">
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
