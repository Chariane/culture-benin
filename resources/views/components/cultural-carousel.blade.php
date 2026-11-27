@php
    $variant = $variant ?? 'admin';
    $start = $start ?? 0;
    $slides = [
        [
            'image' => 'images/culture-beninoise.jpg',
            'title' => 'Les Amazones du Dahomey',
            'description' => 'La mémoire d’un royaume et de femmes dont le courage marque encore l’histoire.',
            'place' => 'Royaume du Dahomey',
            'credit' => null,
        ],
        [
            'image' => 'images/culture/abomey.jpg',
            'title' => 'Les palais royaux d’Abomey',
            'description' => 'Un patrimoine architectural qui garde la trace de l’histoire du royaume du Dahomey.',
            'place' => 'Abomey · patrimoine mondial',
            'credit' => ['Karalyn Monteil / UNESCO', 'https://commons.wikimedia.org/wiki/File:Royal_Palaces_of_Abomey-133475.jpg', 'CC BY-SA 3.0 IGO', 'https://creativecommons.org/licenses/by-sa/3.0/igo/'],
        ],
        [
            'image' => 'images/culture/ganvie.jpg',
            'title' => 'Ganvié, la vie au fil de l’eau',
            'description' => 'Sur le lac Nokoué, l’ingéniosité des habitants a façonné un paysage et un mode de vie singuliers.',
            'place' => 'Ganvié · lac Nokoué',
            'credit' => ['Semako64 / Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Ganvi%C3%A9_sur_le_lac_Nokou%C3%A9_-_B%C3%A9nin.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
        ],
        [
            'image' => 'images/culture/ouidah.jpg',
            'title' => 'Ouidah, mémoire et transmission',
            'description' => 'Un lieu de mémoire qui invite à reconnaître l’histoire et à transmettre avec dignité.',
            'place' => 'Ouidah · Atlantique',
            'credit' => ['Francisco Anzola / Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Door_of_no_return.jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'],
        ],
        [
            'image' => 'images/culture/pendjari.jpg',
            'title' => 'La Pendjari, richesse du vivant',
            'description' => 'Au nord du pays, les paysages et la faune rappellent la diversité des patrimoines béninois.',
            'place' => 'Parc national de la Pendjari',
            'credit' => ['Marc Auer / Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Elephants_Pendjari.jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'],
        ],
    ];
@endphp

<section class="culture-carousel culture-carousel--{{ $variant }}" data-cultural-carousel role="region" aria-roledescription="diaporama" aria-label="Patrimoines du Bénin" tabindex="0">
    @foreach($slides as $index => $slide)
        @php($active = $index === $start)
        <article class="culture-carousel__slide {{ $active ? 'is-active' : '' }}" data-carousel-slide role="group" aria-roledescription="diapositive" aria-label="{{ $index + 1 }} sur {{ count($slides) }}" aria-hidden="{{ $active ? 'false' : 'true' }}">
            <img src="{{ asset($slide['image']) }}" alt="{{ $slide['title'] }} — {{ $slide['place'] }}" @if($active) fetchpriority="high" @else loading="lazy" @endif>
            <div class="culture-carousel__caption">
                <span class="culture-carousel__eyebrow"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>{{ $slide['place'] }}</span>
                <h2>{{ $slide['title'] }}</h2>
                <p>{{ $slide['description'] }}</p>
                @if($slide['credit'])
                    <span class="culture-carousel__credit">Photo : <a href="{{ $slide['credit'][1] }}" target="_blank" rel="noreferrer noopener">{{ $slide['credit'][0] }}</a> · <a href="{{ $slide['credit'][3] }}" target="_blank" rel="noreferrer noopener">{{ $slide['credit'][2] }}</a> · version redimensionnée<span class="visually-hidden"> (liens dans un nouvel onglet)</span></span>
                @endif
            </div>
        </article>
    @endforeach
</section>
