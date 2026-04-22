<!DOCTYPE html>
<html>
<head>
  <title>Laravel Blog</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h2>Create New Post</h2>
    <form action="{{ route('posts.store') }}" method="POST">
    @csrf
    Title: <input type="text" name="title" class="form-control" required><br>
    Content: <textarea name="content" class="form-control" required></textarea><br>
    <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
</body>
</html>
