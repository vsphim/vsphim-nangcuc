<div class="container">
    <section class="block_area block_area-related">
        <div class="block_area-header"><div class="float-left bah-heading mr-3"><h2 class="cat-heading">Phim tương tự</h2></div><div class="clearfix"></div></div>
        <div class="block_area-content block_area-list film_list film_list-grid">
            <div class="film_list-wrap" data-include="grid-12">
                @foreach ($movie_related as $movie)
                    @include('themes::themenangcuc.inc.section_movies_item')
                @endforeach
            </div>
        </div>
    </section>
</div>
