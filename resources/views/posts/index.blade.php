@extends('layout')
@section('content')
<h1>All Posts</h1>
<a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Add Post</a>
@if(session('success')) <div>{{ session('success') }}</div> @endif

@foreach($posts as $post)
  <div class="card mb-2">
    <div class="card-body">
      <h5>{{ $post->title }}</h5>
      <p>{{ $post->content }}</p>
      <a href="{{ route('posts.show', $post->id) }}">View</a> |
      <a href="{{ route('posts.edit', $post->id) }}">Edit</a> |
      <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit">Delete</button>
      </form>
    </div>
  </div>
@endforeach
@endsection
