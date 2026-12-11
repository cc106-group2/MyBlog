@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">{{ $post->title }}</h3>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm float-right">Back</a>
        </div>
        <div class="card-body">
            <p><strong>Category:</strong> <span class="badge badge-info">{{ $post->category ?? 'General' }}</span></p>
            <p><strong>Author:</strong> {{ $post->user->name ?? 'Unknown' }}</p>
            <p><strong>Created:</strong> {{ $post->created_at }}</p>
            <hr>
            <p style="white-space: pre-line;">{{ $post->body }}</p>
            <hr>
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this post?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection