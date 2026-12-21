@props(['title', 'subtitle' => null, 'center' => false])
<div class="section-title {{ $center ? 'text-center' : '' }}" data-aos="fade-up">
    <h2>{{ $title }}</h2>
    <span class="rule"></span>
    @if($subtitle)<p>{{ $subtitle }}</p>@endif
</div>
