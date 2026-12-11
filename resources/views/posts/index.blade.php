@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">All Posts</h3>
            <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm float-right">Create Post</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Body</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td>{{ $post->title }}</td>
                                <td>{{ Str::limit($post->body, 50) }}</td>
                                <td><span class="badge badge-info">{{ $post->category ?? 'General' }}</span></td>
                                <td>{{ $post->user->name ?? 'Unknown' }}</td>
                                <td>{{ $post->created_at }}</td>
                                <td>
                                    <a href="{{ route('posts.show', $post) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No posts found. Create your first post!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection