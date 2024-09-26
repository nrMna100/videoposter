@if (isset($theme))
    <div class="theme">
    @if ($theme['template'] === 1)
        @php ($departure_background = $theme['departure_background'] ?? 'transparent')
        @if ($departure_background != 'transparent' && $theme['departure_background_transparency'] != 100)
            @php($departure_background = $departure_background . $theme['departure_background_transparency'])
        @endif

        @php ($date_background = $theme['date_background'] ?? 'transparent')
        @if ($date_background != 'transparent' && $theme['date_background_transparency'] != 100)
            @php($date_background = $date_background . $theme['date_background_transparency'])
        @endif

        @php ($price_background = $theme['price_background'] ?? 'transparent')
        @if ($price_background != 'transparent' && $theme['price_background_transparency'] != 100)
            @php($price_background = $price_background . $theme['price_background_transparency'])
        @endif

        <div class="template--first">
            <div class="title"
                 style="
                    color: {{$theme['title_color'] ?? '#000'}}
                ">
                Черногория
            </div>
            <div class="description"
                 style="
                    color: {{$theme['description_color'] ?? '#000'}}
                ">
                *Цены указаны на одного человека при DBL размещении
            </div>
            <div class="cities">
                <div class="city">
                    <div class="name"
                         style="
                            background-color: {{ $departure_background }};
                            color: {{ $theme['departure_color'] ?? '#000' }};
                        ">
                        Вылет из Астаны
                    </div>
                    <div class="nights"
                         style="
                            background-color: {{ $date_background }};
                            color: {{$theme['date_color'] ?? '#000'}};
                        ">
                        15.08 на 7 ночей
                    </div>
                    <div class="price"
                         style="
                            background-color: {{$price_background}};
                            color: {{$theme['price_color'] ?? '#000'}};
                        ">
                        от 350 000 ₸
                    </div>
                </div>
                <div class="city">
                    <div class="name"
                         style="
                            background-color: {{$departure_background}};
                            color: {{$theme['departure_color'] ?? '#000'}};
                         ">
                        Вылет из Алматы
                    </div>
                    <div class="nights"
                         style="
                            background-color: {{$date_background}};
                            color: {{$theme['date_color'] ?? '#000'}};
                         ">
                        17.08 на 7 ночей
                    </div>
                    <div class="price"
                         style="
                            background-color: {{$price_background}};
                            color: {{$theme['price_color'] ?? '#000'}};
                         ">
                        от 424 000 ₸
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if ($theme['template'] === 2)
        <div class="template--second">
            <div class="title">Черногория</div>
            <div class="city">Вылеты из Алматы</div>
            <div class="prices">
                <div class="price">
                    <div class="nights">10.08 на 6 ночей</div>
                    <div class="value">от 350 000 ₸</div>
                </div>
                <div class="price">
                    <div class="nights">17.08 на 7 ночей</div>
                    <div class="value">от 454 000 ₸</div>
                </div>
            </div>
            <div class="description">*Цены указаны на одного человека при DBL размещении</div>
        </div>
    @endif
</div>
@endif
