@extends('layouts.admin')
@section('title', $food->exists ? 'Edit Food' : 'Add New Food')
@section('content')
<div class="card-a">
    <form method="POST" enctype="multipart/form-data" action="{{ $food->exists ? route('admin.foods.update', $food) : route('admin.foods.store') }}" class="row g-3">
        @csrf @if($food->exists) @method('PUT') @endif
        <div class="col-md-6"><label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $food->name) }}" required></div>
        <div class="col-md-6"><label class="form-label" for="category_id">Category</label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required><option value="">Select category</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $food->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label" for="price">Price (PKR)</label><input id="price" type="number" step="1" min="1" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $food->price ? (int) $food->price : '') }}" required></div>
        <div class="col-md-6"><label class="form-label" for="discount_price">Offer price (optional, must be lower)</label><input id="discount_price" type="number" step="1" min="1" name="discount_price" class="form-control @error('discount_price') is-invalid @enderror" value="{{ old('discount_price', $food->discount_price ? (int) $food->discount_price : '') }}"></div>
        <div class="col-12"><label class="form-label" for="description">Description</label><textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $food->description) }}</textarea></div>
        <div class="col-12"><label class="form-label" for="ingredients">Ingredients (comma separated)</label><input id="ingredients" name="ingredients" class="form-control" value="{{ old('ingredients', $food->ingredients) }}"></div>
        <div class="col-md-6"><label class="form-label" for="image">Food image (jpg, png, webp, max 2 MB)</label><input id="image" type="file" name="image" accept="image/*" data-preview="imgPreview" class="form-control @error('image') is-invalid @enderror"></div>
        <div class="col-md-6"><img id="imgPreview" src="{{ $food->exists ? $food->image_url : '' }}" class="thumb-sm {{ $food->exists ? '' : 'd-none' }}" style="width:90px;height:90px" alt="Preview"></div>
        <div class="col-md-6 form-check form-switch ms-3"><input class="form-check-input" type="checkbox" role="switch" name="is_available" id="is_available" value="1" @checked(old('is_available', $food->exists ? $food->is_available : true))><label class="form-check-label" for="is_available">Available</label></div>
        <div class="col-md-5 form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_popular" id="is_popular" value="1" @checked(old('is_popular', $food->is_popular))><label class="form-check-label" for="is_popular">Show in Popular Dishes</label></div>
        <div class="col-12"><button class="btn btn-gold">Save Food</button> <a href="{{ route('admin.foods.index') }}" class="btn btn-outline-gold">Cancel</a></div>
    </form>
</div>
@endsection
