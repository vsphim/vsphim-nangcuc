@extends('themes::themenangcuc.layout')
@section('content')
    <div id="main-wrapper" class="layout-page page-category">
        <div class="top-banner">
            <div class="container"></div>
            <div class="top-fixed">
                <h1>{{ $section_name }}</h1>
                <p class="d-none d-md-block">Tổng hợp các {{ $section_name }} mới nhất hiện nay</p>
                <p class="d-block d-md-none">Tổng hợp các {{ $section_name }} mới nhất hiện nay</p>
            </div>
            @include('themes::themenangcuc.inc.slider')
        </div>
        <div class="container">
            <div class="block_area block_area_category">
                <div class="block_area-header"><div class="bah-heading mr-3"></div></div>
                <div class="block_area-content block_area-list film_list film_list-grid">
                    <div class="film_list-wrap">
                        @foreach ($data as $movie)
                            @include('themes::themenangcuc.inc.section_movies_item')
                        @endforeach
                    </div>
                </div>
                <div>
                    {{ $data->appends(request()->all())->links('themes::themenangcuc.inc.pagination') }}
                </div>
            </div>
        </div>
    </div>
@endsection
