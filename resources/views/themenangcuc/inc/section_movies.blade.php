{{-- <section style="margin-top: 8vh;">
    @if ($item['link'] !== '' && $item['link'] !== '#')
        <div class="text-center" style="margin-top: 3vh;">
            <a class="btn btn-outline-warning" type="button" href="{{ $item['link'] }}"
                style="margin-right: 1vw;padding-right: 15px;padding-left: 15px;padding-top: 5px;padding-bottom: 5px;font-size: calc(0.6rem + 0.4vw);margin-bottom: 1vh;">
                <b>Xem Thêm</b>
            </a>
        </div>
    @endif
</section> --}}
<div class="block_area-header">
    <div class="bah-heading mr-3">
        <h1 class="cat-heading">{{ $item['label'] }}</h1>
    </div>
</div>
<div class="block_area-content block_area-list film_list film_list-grid">
    <div class="film_list-wrap">
        @foreach ($item['data'] as $movie)
            @include('themes::themenangcuc.inc.section_movies_item')
        @endforeach
    </div>
</div>
