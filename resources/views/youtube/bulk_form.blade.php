@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Bulk YouTube Schedule</h2>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <form method="POST" action="{{ route('youtube.bulk.store') }}">
        @csrf
        <div class="mb-3">
            <label>Channel</label>
            <select name="channel_id" class="form-control">
                @foreach($channels as $channel)
                    <option value="{{ $channel->id }}">{{ $channel->channel_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Drive Link</label>
            <input type="text" name="drive_link" class="form-control">
        </div>

        <div class="mb-3">
            <label>Post Times (comma separated)</label>
            <input type="text" name="post_times[]" class="form-control" placeholder="e.g. 10:00,14:00">
        </div>

        <div class="mb-3">
            <label>Days (comma separated)</label>
            <input type="text" name="days[]" class="form-control" placeholder="e.g. Monday,Wednesday">
        </div>

         <div class="mb-3">
            <label>Title</label>
            <textarea name="title" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Prompt for title</label>
            <textarea name="title_prompt" class="form-control"></textarea>

        <div class="mb-3">
            <label>Static Caption</label>
            <textarea name="static_caption" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>AI Caption Prompt</label>
            <textarea name="ai_caption_prompt" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>
@endsection