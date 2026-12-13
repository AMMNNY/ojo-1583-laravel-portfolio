@extends('layout')
@section('content')
<article>
    <h1>{{ $developer->name }}</h1>
    <p>{{ $developer->job_title }}</p>
    <p>Skills: {{ implode(', ', $developer->skills) ?: 'No skills added' }}</p>
    <a class="button" href="{{ route('profile.edit') }}">Edit profile</a>
</article>
<h2>Projects</h2>
<a class="button" href="{{ route('projects.create') }}">Add project</a>
@forelse ($projects as $project)
    <article>
        <h3>{{ $project->title }}</h3>
        <p>{{ $project->description }}</p>
        <p>Status: {{ $project->status }}</p>
        <div class="actions">
            <a href="{{ route('projects.edit', $project->id) }}">Edit project</a>
            <form method="post" action="{{ route('projects.delete', $project->id) }}"
                onsubmit="return confirm('Delete this project?')">
                @csrf @method('DELETE')
                <button>Delete project</button>
            </form>
        </div>
    </article>
@empty
    <p>No projects yet.</p>
@endforelse
@endsection
