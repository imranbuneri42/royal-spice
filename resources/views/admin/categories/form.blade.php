@extends('layouts.admin')
@section('title', $category->exists ? 'Edit Category' : 'Add Category')
@section('content')
<div class="card-a" style="max-width:560px">
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="vstack gap-3">
        @csrf @if($category->exists) @method('PUT') @endif
        <div><label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $category->exists ? $category->is_active : true))><label class="form-check-label" for="is_active">Active (visible on website)</label></div>
        <div><button class="btn btn-gold">Save</button> <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-gold">Cancel</a></div>
    </form>
</div>
@endsection
