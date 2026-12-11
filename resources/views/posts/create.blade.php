@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card card-success card-outline">
        <div class="card-header">
            <h3 class="card-title">Create Post</h3>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm float-right">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="e.g. General" required>
                </div>
                <div class="form-group">
                    <label>Body</label>
                    <textarea name="body" rows="6" class="form-control" required>{{ old('body') }}</textarea>
                </div>
                <button type="submit" class="btn btn-success">Create Post</button>
            </form>
        </div>
    </div>
</div>
@endsection