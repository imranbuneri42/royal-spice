@extends('layouts.admin')
@section('title', 'Reservations')
@section('content')
<div class="card-a">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3"><input type="date" name="date" value="{{ $date }}" class="form-control"></div>
        <div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>@foreach(['pending','confirmed','cancelled','completed'] as $s)<option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-outline-gold">Filter</button></div>
    </form>
    <div class="table-responsive"><table class="table table-a table-hover align-middle"><thead><tr><th>Guest</th><th>Date &amp; Time</th><th>Party</th><th>Requests</th><th colspan="2">Status &amp; Table</th>@if(auth()->user()->isAdmin())<th></th>@endif</tr></thead><tbody>
    @forelse($reservations as $r)
        <tr>
            <td>{{ $r->name }}<br><small class="muted">{{ $r->phone }}</small></td>
            <td>{{ $r->reservation_date->format('d M Y') }}<br><small class="muted">{{ \Carbon\Carbon::parse($r->reservation_time)->format('h:i A') }}</small></td>
            <td>{{ $r->guests }}</td><td class="muted" style="max-width:180px">{{ $r->special_requests ?: '-' }}</td>
            <td colspan="2"><form method="POST" action="{{ route('admin.reservations.update', $r) }}" class="d-flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="form-select form-select-sm" style="min-width:120px">@foreach(['pending','confirmed','cancelled','completed'] as $s)<option value="{{ $s }}" @selected($r->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
                <select name="restaurant_table_id" class="form-select form-select-sm" style="min-width:140px"><option value="">No table</option>@foreach($tables as $t)<option value="{{ $t->id }}" @selected($r->restaurant_table_id === $t->id)>{{ $t->table_number }} ({{ $t->capacity }} seats)</option>@endforeach</select>
                <button class="btn btn-gold btn-sm">Save</button></form></td>
            @if(auth()->user()->isAdmin())<td><form method="POST" action="{{ route('admin.reservations.destroy', $r) }}" data-confirm="Delete this reservation?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td>@endif
        </tr>
    @empty<tr><td colspan="7" class="muted">No reservations found.</td></tr>@endforelse
    </tbody></table></div>
    {{ $reservations->links() }}
</div>
@endsection
