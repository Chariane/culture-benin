@php
    $variant = $variant ?? 'admin';
    $start = $slides->isEmpty() ? 0 : $start % $slides->count();
@endphp

@if($slides->isNotEmpty())
    <section class="culture-carousel culture-carousel--{{ $variant }}" data-cultural-carousel role="region" aria-roledescription="diaporama" aria-label="Récits publiés" tabindex="0">
        @foreach($slides as $index => $slide)
            @php
                $active = $index === $start;
                $media = $slide->medias->first(fn ($item) => strtolower($item->typeMedia->nom_media ?? '') === 'image');
                $imageUrl = $media->url;
            @endphp
            <article class="culture-carousel__slide {{ $active ? 'is-active' : '' }}" data-carousel-slide role="group" aria-roledescription="diapositive" aria-label="{{ $index + 1 }} sur {{ $slides->count() }}" aria-hidden="{{ $active ? 'false' : 'true' }}">
                <img src="{{ $imageUrl }}" alt="{{ $slide->titre }}" @if($active) fetchpriority="high" @else loading="lazy" @endif>
                <div class="culture-carousel__caption">
                    <span class="culture-carousel__eyebrow"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>{{ $slide->region->nom_region ?? 'Bénin' }}</span>
                    <h2>{{ $slide->titre }}</h2>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($slide->texte), 180) }}</p>
                    @if($media->description)
                        <span class="culture-carousel__credit">{{ $media->description }}</span>
                    @endif
                </div>
            </article>
        @endforeach
    </section>
@endif
