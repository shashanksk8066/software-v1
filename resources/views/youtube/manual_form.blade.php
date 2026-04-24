@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Manual YouTube Schedule</h2>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <form method="POST" action="{{ route('youtube.manual.store') }}">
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
            <label>Video URL</label>
            <input type="text" name="video_url" class="form-control">
        </div>

         <div class="mb-3">
            <label>Title</label>
            <textarea name="title" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Schedule Date & Time</label>
            <input type="datetime-local" name="schedule_datetime" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>
@endsection