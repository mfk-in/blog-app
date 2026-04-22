@extends('layout')
@section('content')
<h2>Edit Post</h2>
<form action="{{ route('posts.update', $post->id) }}" method="POST">
  @csrf @method('PUT')
  Title: <input type="text" name="title" value="{{ $post->title }}" class="form-control"><br>
  Content: <textarea name="content" class="form-control">{{ $post->content }}</textarea><br>
  <button type="submit" class="btn btn-warning">Update</button>
</form>
@endsection
