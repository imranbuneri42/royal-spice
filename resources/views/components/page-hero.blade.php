@props(['title', 'subtitle' => null, 'image' => 'photo-1414235077428-338989a2e8c0'])
<section class="page-hero" style="background-image:url('https://images.unsplash.com/{{ $image }}?auto=format&fit=crop&w=1600&q=60')">
    <div class="container">
        <h1 data-aos="fade-up">{{ $title }}</h1>
        @if($subtitle)<p class="text-muted-soft mx-auto" style="max-width:560px" data-aos="fade-up" data-aos-delay="100">{{ $subtitle }}</p>@endif
    </div>
</section>
