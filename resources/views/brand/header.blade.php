@push('head')
    <link
        href="/favicon.ico"
        id="icon"
        rel="icon"
    >
    @vite(['resources/scss/app.scss'])
    @vite(['resources/js/app.js'])
@endpush

<p class="h2 n-m font-thin v-center">
    <span class="m-l d-none d-sm-block">
        VideoPoster
        <!--<img src="/logo.svg" alt="Giperposter">-->
    </span>
</p>
