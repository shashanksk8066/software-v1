@extends('layouts.app')

@section('title', 'Facebook Posts')
@section('container-class', 'w-full') {{-- Full-width layout like Instagram/Facebook --}}

@section('content')


<div class="w-full overflow-x-hidden px-4 sm:px-6 lg:px-8 pt-2 pb-10"> {{-- added overflow-x-hidden --}}

    {{-- Header with Connect Button --}}
   <div class="flex items-center justify-between mb-6"> {{-- increased bottom margin --}}
        <div>
            <h1 class="text-3xl font-extrabold text-[#22314F] tracking-tight">Facebook Posts</h1>
            <p class="text-sm text-gray-500">Manage your all scheduled posts</p>
        </div>
    </div>

    <div class="overflow-x-auto bg-white shadow-md rounded-xl border border-gray-200">
        <table class="min-w-full text-sm text-gray-700">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-3 text-left">ID</th>
                    <th class="px-4 py-3 text-left">Page</th>
                    <th class="px-4 py-3 text-left">Post type</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Response</th>
                    <th class="px-4 py-3 text-left">Posted At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $index => $post)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">{{ $post->facebookPage->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ ucfirst($post->post_type ?? 'N/A') }}</td>
                       <td class="px-4 py-2">
                        <span class="inline-block px-2 py-1 text-xs font-medium rounded bg-green-100 text-green-800 {{ $post->status !== 'posted' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($post->status) }}
                        </span>
                    </td>
                        <td class="px-4 py-3 text-xs text-gray-500">{{ Str::limit($post->response, 100) }}</td>
                      <td class="px-4 py-3 text-xs text-gray-600">
                        {{ $post->posted_at ? $post->posted_at->format('Y-m-d h:i A') : '-' }}
                    </td>

                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-6 text-gray-500">No Facebook posts found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $posts->links() }}
    </div>
</div>
@endsection
