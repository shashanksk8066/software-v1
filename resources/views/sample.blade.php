@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6 rounded-2xl shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Application Settings</h1>
                <p class="text-blue-100 mt-1">Manage your application configuration securely</p>
            </div>
            <div class="bg-white/10 p-3 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>
    </div>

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
    @endif

    {{-- Facebook App Section --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-full flex items-center justify-center bg-blue-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.5 3.44 9.5 5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Facebook App</h3>
                <span class="ml-auto bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Required</span>
            </div>
        </div>
        
        <form method="POST" action="{{ route('settings.facebook.update') }}" class="p-6 space-y-5" id="facebook-form">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">FB App ID</label>
                    <div class="relative">
                        <input type="text" name="fb_app_id" value="{{ old('fb_app_id', env('FACEBOOK_CLIENT_ID')) }}" 
                               class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                               placeholder="Enter Facebook App ID">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="bg-gray-100 text-gray-500 text-xs font-medium px-2 py-1 rounded">ID</span>
                        </div>
                    </div>
                    @error('fb_app_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">FB App Secret</label>
                    <div class="relative">
                        <input type="password" name="fb_app_secret" value="{{ old('fb_app_secret', env('FACEBOOK_CLIENT_SECRET')) }}" 
                               class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                               placeholder="Enter Facebook App Secret">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded">Secret</span>
                        </div>
                    </div>
                    @error('fb_app_secret')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <div class="flex items-center text-sm text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Encrypted and stored securely
                </div>
                <button type="submit" 
                        class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition font-medium flex items-center shadow-md hover:shadow-lg"
                        onclick="return confirm('Are you sure you want to update your Facebook App credentials?')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    {{-- Gemini API Section --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-full flex items-center justify-center bg-orange-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Gemini API</h3>
                <span class="ml-auto bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded-full">AI Service</span>
            </div>
        </div>
        
        <form method="POST" action="{{ route('settings.gemini.update') }}" class="p-6 space-y-5" id="gemini-form">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">API Key</label>
                <div class="relative">
                    <input type="password" name="google_gemini_api_key" value="{{ old('google_gemini_api_key', env('GOOGLE_GEMINI_API_KEY')) }}" 
                           class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                           placeholder="Enter your Gemini API Key">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded">Secret</span>
                    </div>
                </div>
                @error('google_gemini_api_key')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-sm text-gray-500">Your API key is used to access Google's Gemini AI services</p>
            </div>
            
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <div class="flex items-center text-sm text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Encrypted and stored securely
                </div>
                <button type="submit" 
                        class="bg-orange-500 text-white px-5 py-2.5 rounded-lg hover:bg-orange-600 transition font-medium flex items-center shadow-md hover:shadow-lg"
                        onclick="return confirm('Are you sure you want to update your Gemini API key?')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    {{-- Google OAuth Section --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-full flex items-center justify-center bg-red-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C5.47 2 0 7.47 0 14c0 4.42 2.31 8.3 5.78 10.5.09.06.18.11.28.15.2.08.41.13.63.13.45 0 .88-.15 1.25-.42.65-.48 1.07-1.22 1.07-2.03 0-.26-.05-.51-.15-.75-.10-.24-.24-.46-.42-.64-.28-.29-.68-.46-1.10-.46-.11 0-.22.01-.33.04-.44.09-.90.14-1.38.14-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6c0 1.03-.26 2-.72 2.85-.18.33-.28.70-.28 1.09 0 .77.42 1.45 1.04 1.82.25.15.53.23.82.23.44 0 .86-.15 1.20-.42.57-.45.94-1.14.94-1.93 0-.47-.13-.92-.36-1.31C21.85 9.96 22 8.50 22 7c0-5.53-5.47-10-10-10zm0 18c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Google OAuth</h3>
                <span class="ml-auto bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Authentication</span>
            </div>
        </div>
        
        <form method="POST" action="{{ route('settings.google-oauth.update') }}" class="p-6 space-y-5" id="google-oauth-form">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Google Client ID</label>
                    <div class="relative">
                        <input type="text" name="google_client_id" value="{{ old('google_client_id', env('GOOGLE_CLIENT_ID')) }}" 
                               class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                               placeholder="Enter Google Client ID">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="bg-gray-100 text-gray-500 text-xs font-medium px-2 py-1 rounded">ID</span>
                        </div>
                    </div>
                    @error('google_client_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Google Client Secret</label>
                    <div class="relative">
                        <input type="password" name="google_client_secret" value="{{ old('google_client_secret', env('GOOGLE_CLIENT_SECRET')) }}" 
                               class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                               placeholder="Enter Google Client Secret">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded">Secret</span>
                        </div>
                    </div>
                    @error('google_client_secret')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <div class="flex items-center text-sm text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Encrypted and stored securely
                </div>
                <button type="submit" 
                        class="bg-red-500 text-white px-5 py-2.5 rounded-lg hover:bg-red-600 transition font-medium flex items-center shadow-md hover:shadow-lg"
                        onclick="return confirm('Are you sure you want to update your Google OAuth credentials?')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    {{-- Google Service Account Section --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-full flex items-center justify-center bg-green-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Google Service Account</h3>
                <span class="ml-auto bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">File Upload</span>
            </div>
        </div>
        
        <form method="POST" action="{{ route('settings.google-service.update') }}" enctype="multipart/form-data" class="p-6 space-y-5" id="google-service-form">
            @csrf
            
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            Upload your <code class="bg-blue-100 px-1 py-0.5 rounded">service-account.json</code> file securely. This file contains sensitive credentials.
                        </p>
                    </div>
                </div>
            </div>
            
            <div id="drop-zone" 
                 class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer transition-all hover:border-green-400 hover:bg-green-50 group">
                <input type="file" id="google_service_account" name="google_service_account" class="hidden" accept=".json">
                
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400 group-hover:text-green-500 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                
                <p class="mt-3 text-sm font-medium text-gray-700 group-hover:text-green-700">Upload service account file</p>
                <p class="mt-1 text-xs text-gray-500">Drag & drop your JSON file or click to browse</p>
                
                <div id="file-name" class="mt-3 text-sm text-green-600 font-medium hidden"></div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Current file: <code class="bg-gray-100 px-1 py-0.5 rounded mx-1">storage/app/google/service_account.json</code>
                </p>
            </div>
            
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <div class="flex items-center text-sm text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    File contents are encrypted at rest
                </div>
                <button type="submit" 
                        class="bg-green-500 text-white px-5 py-2.5 rounded-lg hover:bg-green-600 transition font-medium flex items-center shadow-md hover:shadow-lg"
                        onclick="return confirm('Are you sure you want to upload a new service account file? This will replace the existing file.')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Upload File
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // File upload handling
    document.addEventListener('DOMContentLoaded', function() {
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('google_service_account');
        const fileName = document.getElementById('file-name');
        
        // Click on drop zone to trigger file input
        dropZone.addEventListener('click', function() {
            fileInput.click();
        });
        
        // Handle file selection
        fileInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                if (file.type === 'application/json') {
                    fileName.textContent = `Selected file: ${file.name}`;
                    fileName.classList.remove('hidden');
                    dropZone.classList.add('border-green-400', 'bg-green-50');
                } else {
                    alert('Please select a valid JSON file.');
                    this.value = '';
                }
            }
        });
        
        // Drag and drop handling
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            dropZone.classList.add('border-green-400', 'bg-green-50');
        }
        
        function unhighlight() {
            dropZone.classList.remove('border-green-400', 'bg-green-50');
        }
        
        dropZone.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length && files[0].type === 'application/json') {
                fileInput.files = files;
                fileName.textContent = `Selected file: ${files[0].name}`;
                fileName.classList.remove('hidden');
            } else {
                alert('Please drop a valid JSON file.');
            }
        }
    });
</script>
@endsection