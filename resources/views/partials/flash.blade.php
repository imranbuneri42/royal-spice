<div class="flash-fixed" id="flashBox">
    @if(session('success'))
        <div class="alert-rs success" role="alert"><button type="button" onclick="this.parentElement.remove()" aria-label="Close">&times;</button><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-rs error" role="alert"><button type="button" onclick="this.parentElement.remove()" aria-label="Close">&times;</button><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-rs error" role="alert"><button type="button" onclick="this.parentElement.remove()" aria-label="Close">&times;</button>
            <strong>Please fix the following:</strong>
            <ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
</div>
<script>setTimeout(function(){document.querySelectorAll('#flashBox .alert-rs').forEach(function(a){a.style.opacity=0;setTimeout(function(){a.remove()},500)})},9000)</script>
