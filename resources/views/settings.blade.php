@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
    <div>
        <h1 class="text-3xl font-extrabold text-[#22314F] tracking-tight">App Settings</h1>
        <p class="text-sm text-gray-500">Manage all your integration credentials in one place</p>
    </div>
</div>

<br>

<div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100">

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

    {{-- Error Message --}}
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10A8 8 0 11.001 9.999 8 8 0 0118 10zm-8-3a1 1 0 00-1 1v3a1 1 0 002 0V8a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">
                        {{ session('error') }}
                    </p>
                </div>
            </div>
        </div>
        <br>
    @endif

    {{-- Settings Sections --}}
    @php
        $sections = [
            [
                'id' => 'fb',
                'title' => 'Facebook App Credentials',
                'fields' => [
                    ['label' => 'Facebook Client ID', 'name' => 'facebook_client_id', 'value' => $settings->facebook_client_id ?? ''],
                    ['label' => 'Facebook Client Secret', 'name' => 'facebook_client_secret', 'value' => $settings->facebook_client_secret ?? '']
                ]
            ],
            [
                'id' => 'gemini',
                'title' => 'Gemini API Key',
                'fields' => [
                    ['label' => 'Gemini API Key', 'name' => 'google_gemini_api_key', 'value' => $settings->google_gemini_api_key ?? '']
                ]
            ],
            [
                'id' => 'google',
                'title' => 'Google OAuth Credentials',
                'fields' => [
                    ['label' => 'Google Client ID', 'name' => 'google_client_id', 'value' => $settings->google_client_id ?? ''],
                    ['label' => 'Google Client Secret', 'name' => 'google_client_secret', 'value' => $settings->google_client_secret ?? '']
                ]
            ],
        ];
    @endphp

    @foreach($sections as $section)
        <form method="POST" action="{{ route('settings.update') }}" id="{{ $section['id'] }}Form" class="border border-gray-200 rounded-xl p-6 shadow-sm space-y-5 mb-6">
            @csrf
            <div class="flex justify-between items-center">
                <h3 class="font-semibold text-lg text-[#22314F]">{{ $section['title'] }}</h3>
            </div>

            <div class="space-y-4">
                @foreach($section['fields'] as $field)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $field['label'] }}</label>
                        <input type="text" 
                               name="{{ $field['name'] }}" 
                               id="{{ $field['name'] }}" 
                               value="{{ $field['value'] }}"
                               class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-orange-300"
                               @if(!empty($field['value'])) readonly @endif>
                    </div>
                @endforeach
            </div>

            <button type="button" 
                class="px-5 py-2.5 bg-[#22314F] text-white rounded-lg hover:bg-orange-400 transition-all shadow-sm" 
                id="{{ $section['id'] }}Btn">
                {{ collect($section['fields'])->contains(fn($f) => !empty($f['value'])) ? 'Edit' : 'Submit' }}
            </button>
        </form>
    @endforeach

    {{-- Google Drive Integration Section --}}
<form action="{{ route('settings.uploadServiceAccount') }}" 
      method="POST" 
      enctype="multipart/form-data" 
      class="border border-gray-200 rounded-xl p-6 shadow-sm space-y-5 mb-6">
    @csrf

    <div class="flex justify-between items-center">
        <h3 class="font-semibold text-lg text-[#22314F]">Google Drive Integration</h3>
    </div>

    <p class="text-sm text-gray-500">
        Upload your <code>service_account.json</code> file to enable Google Drive API access for bulk uploads.
    </p>

    {{-- Drag and Drop Upload Box --}}
    <div 
        id="drop-zone"
        class="relative flex flex-col items-center justify-center w-full border-2 border-dashed border-gray-300 rounded-xl p-8 bg-gray-50 hover:border-[#22314F] transition-colors cursor-pointer"
        onclick="document.getElementById('service_account').click()"
        ondragover="event.preventDefault(); this.classList.add('border-[#22314F]', 'bg-gray-100');"
        ondragleave="this.classList.remove('border-[#22314F]', 'bg-gray-100');"
        ondrop="handleDrop(event)"
    >
       <svg xmlns="http://www.w3.org/2000/svg"
     viewBox="0 0 24 24"
     fill="none"
     stroke="currentColor"
     stroke-width="1.8"
     stroke-linecap="round"
     stroke-linejoin="round"
     class="w-12 h-12 text-[#22314F] mb-4 transition-transform duration-300 group-hover:scale-110 group-hover:text-orange-400">
  <!-- Cloud outline -->
  <path d="M7.5 18a4.5 4.5 0 0 1 0-9 5 5 0 0 1 9.5-1.5A4 4 0 0 1 18.5 18H7.5z"/>
  <!-- Upload arrow -->
  <path d="M12 12v6m0-6l-3 3m3-3l3 3"/>
</svg>

        <p class="text-sm text-gray-700 font-medium">Drag & drop your <code>service_account.json</code> here</p>
        <p class="text-xs text-gray-500 mt-1">or click to browse</p>

        <input id="service_account" 
               name="service_account" 
               type="file" 
               accept=".json" 
               required 
               class="hidden"
               onchange="showFileName(event)">
    </div>

    <p id="file-name" class="text-sm text-gray-600 mt-2 hidden"></p>

    {{-- File Status --}}
    @if (file_exists(storage_path('app/google/service_account.json')))
    @else
        <p class="text-yellow-600 text-sm mt-2">⚠️ No service account file found.</p>
    @endif

    <button type="submit"
        class="px-5 py-2.5 bg-[#22314F] text-white rounded-lg hover:bg-orange-400 transition-all shadow-sm">
        Upload JSON File
    </button>
</form>

{{-- Inline Script for Drag and Drop --}}
<script>
function handleDrop(event) {
    event.preventDefault();
    const fileInput = document.getElementById('service_account');
    const dropZone = document.getElementById('drop-zone');
    dropZone.classList.remove('border-[#22314F]', 'bg-gray-100');

    if (event.dataTransfer.files.length) {
        fileInput.files = event.dataTransfer.files;
        showFileName({ target: fileInput });
    }
}

function showFileName(event) {
    const file = event.target.files[0];
    const fileNameDisplay = document.getElementById('file-name');
    if (file) {
        fileNameDisplay.textContent = `📄 Selected File: ${file.name}`;
        fileNameDisplay.classList.remove('hidden');
    } else {
        fileNameDisplay.textContent = '';
        fileNameDisplay.classList.add('hidden');
    }
}
</script>


    {{-- Password Update Section --}}
    <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100">
        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>
</div>

{{-- Script to handle edit/submit --}}
<script>
function toggleSection(buttonId, formId, fields) {
    const btn = document.getElementById(buttonId);
    const form = document.getElementById(formId);
    btn.addEventListener('click', function() {
        if (btn.innerText === 'Edit') {
            fields.forEach(id => document.getElementById(id).removeAttribute('readonly'));
            btn.innerText = 'Submit';
        } else {
            form.submit();
        }
    });
}

toggleSection('fbBtn', 'fbForm', ['facebook_client_id','facebook_client_secret']);
toggleSection('geminiBtn', 'geminiForm', ['google_gemini_api_key']);
toggleSection('googleBtn', 'googleForm', ['google_client_id','google_client_secret']);
</script>
@endsection
