@extends('layout')
@section('title', 'Edit profile')
@section('content')
<h1>Edit profile</h1>
<form class="editor" method="post" action="{{ route('profile.update') }}">
    @csrf @method('PATCH')
    <label>Name <input name="name" value="{{ old('name', $developer->name) }}" maxlength="100" required></label>
    <label>Job title <input name="job_title" value="{{ old('job_title', $developer->job_title) }}" maxlength="120" required></label>
    <label>Skills, separated by commas <input name="skills" value="{{ old('skills', implode(', ', $developer->skills)) }}" maxlength="500"></label>
    <button>Save profile</button> <a href="{{ route('profile') }}">Cancel</a>
</form>
@endsection
