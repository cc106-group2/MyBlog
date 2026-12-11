@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    {{-- CREATE POST --}}
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">✍️ Create a Blog Post</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. My First Day in CC106" value="{{ old('title') }}" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        <option value="">Select Category</option>
                        <option value="General">General</option>
                        <option value="School">School</option>
                        <option value="Life">Life</option>
                        <option value="Tech">Tech</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Content</label>
                    <textarea name="body" rows="4" class="form-control" placeholder="Write your story here..." required>{{ old('body') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Publish Post →</button>
            </form>
        </div>
    </div>

    {{-- MY POSTS --}}
    <div class="card card-success card-outline">
        <div class="card-header">
            <h3 class="card-title">📝 My Posts</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myPosts ?? [] as $post)
                            <tr>
                                <td>{{ $post->title }}</td>
                                <td><span class="badge badge-info">{{ $post->category ?? 'General' }}</span></td>
                                <td>{{ $post->created_at }}</td>
                                <td>
                                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">You have not created any posts yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- COMMUNITY POSTS --}}
    <div class="card card-info card-outline">
        <div class="card-header">
            <h3 class="card-title">👥 Community Posts</h3>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($allPosts ?? [] as $post)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5>{{ $post->title }}</h5>
                                <small class="text-muted">By {{ $post->user->name ?? 'Unknown' }} • {{ $post->created_at }}</small>
                                <p class="mt-2">{{ Str::limit($post->body, 120) }}</p>
                                <a href="{{ route('posts.show', $post) }}" class="btn btn-primary btn-sm">Read More</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">No community posts yet.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection