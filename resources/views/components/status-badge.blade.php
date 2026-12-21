@props(['status'])
<span class="badge-status st-{{ $status }}">{{ \App\Models\Order::STATUS_LABELS[$status] ?? ucfirst($status) }}</span>
