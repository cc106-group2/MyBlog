@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card card-warning card-outline">
        <div class="card-header">
            <h3 class="card-title">Edit Post</h3>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm float-right">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('posts.update', $post) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $post->category) }}" placeholder="e.g. General">
                </div>

                <div class="form-group">
                    <label>Body</label>
                    <textarea name="body" rows="6" class="form-control" required>{{ old('body', $post->body) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Post</button>
                <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection