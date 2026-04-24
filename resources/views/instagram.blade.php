@extends('layouts.app')

@section('title', 'Instagram Accounts')
@section('container-class', 'w-full') {{-- Ensures full width without touching other pages --}}

@section('content')

<div class="w-full overflow-x-hidden px-4 sm:px-6 lg:px-8 pt-2 pb-10"> {{-- added overflow-x-hidden --}}

    {{-- Header with Connect Button --}}
<div class="flex items-center justify-between mb-4">
    <div>
         <h1 class="text-3xl font-extrabold text-[#22314F] tracking-tight">Instagram Accounts</h1>
         <p class="text-sm text-gray-500">Manage and connect your Instagram pages easily</p>
    </div>
    <a href="{{ route('facebook.login', ['from' => 'instagram']) }}" 
class="-mt-2 px-6 py-3 bg-[#22314F] text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-300"
>        + Connect Instagram pages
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

    {{-- Connected Accounts Section --}}
    <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold text-xl text-[#22314F]">Connected Instagram Pages</h3>
            </div>
            @if(!$accounts->isEmpty())
                <span class="text-sm text-gray-500">{{ count($accounts) }} accounts connected</span>
            @endif
        </div>

        @if($accounts->isEmpty())
            <p class="text-gray-500 text-center py-10">No Instagram accounts connected yet. Click <span class="font-medium text-pink-500">+ Connect</span> to add.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($accounts as $account)
                    <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 p-5 flex flex-col gap-4 group">
                        
                        {{-- Profile Section --}}
                        <div class="flex items-center gap-4">
                            <img src="{{ $account->profile_pic ?? 'https://via.placeholder.com/50' }}" 
                                 alt="Profile Pic" 
                                 class="w-14 h-14 rounded-full object-cover border border-gray-200 shadow-sm">
                            <div>
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="h-5 w-5 text-pink-500">
                                        <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                                    </svg>
                                    <h3 class="font-semibold text-lg text-gray-800">{{ $account->page_name }}</h3>
                                </div>
                                <div class="text-sm text-gray-600">{{ '@' . $account->username }}</div>
                                <div class="text-xs text-gray-400">ID: {{ $account->ig_user_id }}</div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex justify-end">
                            <form action="{{ route('instagram.delete', $account->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Instagram page?');">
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
