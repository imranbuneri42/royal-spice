@extends('layouts.admin')
@section('title', $table->exists ? 'Edit Table' : 'Add Table')
@section('content')
<div class="card-a" style="max-width:560px">
    <form method="POST" action="{{ $table->exists ? route('admin.tables.update', $table) : route('admin.tables.store') }}" class="vstack gap-3">
        @csrf @if($table->exists) @method('PUT') @endif
        <div><label class="form-label" for="table_number">Table number</label><input id="table_number" name="table_number" class="form-control @error('table_number') is-invalid @enderror" value="{{ old('table_number', $table->table_number) }}" required></div>
        <div><label class="form-label" for="capacity">Seating capacity</label><input id="capacity" type="number" min="1" max="50" name="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity', $table->capacity) }}" required></div>
        <div><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select">@foreach(['available' => 'Available', 'occupied' => 'Occupied'] as $k => $l)<option value="{{ $k }}" @selected(old('status', $table->status ?? 'available') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div><button class="btn btn-gold">Save</button> <a href="{{ route('admin.tables.index') }}" class="btn btn-outline-gold">Cancel</a></div>
    </form>
</div>
@endsection
