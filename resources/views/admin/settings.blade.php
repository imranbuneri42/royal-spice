@extends('layouts.admin')
@section('title', 'Website Settings')
@section('content')
<div class="card-a">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
        @csrf @method('PUT')
        @php
            $fields = [
                ['restaurant_name', 'Restaurant name', 6, 'text'], ['tagline', 'Tagline', 6, 'text'],
                ['phone', 'Phone', 4, 'text'], ['email', 'Email', 4, 'email'], ['opening_hours', 'Opening hours', 4, 'text'],
                ['address', 'Address', 12, 'text'], ['tax_percent', 'Tax percent (%)', 3, 'number'], ['years_experience', 'Years of experience', 3, 'number'],
                ['facebook', 'Facebook URL', 6, 'url'], ['instagram', 'Instagram URL', 6, 'url'], ['twitter', 'X / Twitter URL', 6, 'url'],
                ['map_embed_url', 'Google Maps embed URL', 12, 'url'],
            ];
        @endphp
        @foreach($fields as [$key, $label, $col, $type])
            <div class="col-md-{{ $col }}"><label class="form-label" for="{{ $key }}">{{ $label }}</label><input id="{{ $key }}" type="{{ $type }}" @if($type === 'number') step="any" min="0" @endif name="{{ $key }}" class="form-control @error($key) is-invalid @enderror" value="{{ old($key, $values[$key] ?? '') }}"></div>
        @endforeach
        <div class="col-12"><small class="muted">Map tip: on Google Maps choose Share &rarr; Embed a map, and paste only the URL inside <code>src="..."</code>.</small></div>
        <div class="col-12"><button class="btn btn-gold">Save Settings</button></div>
    </form>
</div>
@endsection
