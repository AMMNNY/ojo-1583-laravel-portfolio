@extends('layout')
@section('title', $project->exists ? 'Edit project' : 'Add project')
@section('content')
<h1>{{ $project->exists ? 'Edit project' : 'Add project' }}</h1>
<form class="editor" method="post" action="{{ $project->exists ? route('projects.update', $project->id) : route('projects.store') }}">
    @csrf
    @if ($project->exists) @method('PATCH') @endif
    <label>Title <input name="title" value="{{ old('title', $project->title) }}" maxlength="120" required></label>
    <label>Description <textarea name="description" maxlength="1500" rows="5" required>{{ old('description', $project->description) }}</textarea></label>
    <label>Status <select name="status">
        @foreach (\App\Models\Project::STATUSES as $status)
            <option @selected(old('status', $project->status) === $status)>{{ $status }}</option>
        @endforeach
    </select></label>
    <button>Save project</button> <a href="{{ route('profile') }}">Cancel</a>
</form>
@endsection
