@extends('themes::themenangcuc.layout')


@php
    use Vsphim\Core\Models\Movie;
    $data = Cache::remember('site.movies.latest', setting('site_cache_ttl', 5 * 60), function () {
        $lists = preg_split('/[\n\r]+/', get_theme_option('latest'));
        $data = [];
        foreach ($lists as $list) {
            if (trim($list)) {
                $list = explode('|', $list);
                [$label, $description, $relation, $field, $val, $sortKey, $alg, $limit, $link] = array_merge($list, ['Phim mới cập nhật', '', '', 'type', 'series', 'created_at', 'desc', 8, '/']);
                try {
                    $data[] = [
                        'label' => $label,
                        'description' => $description,
                        'data' => Movie::when($relation, function ($query) use ($relation, $field, $val) {
                            $query->whereHas($relation, function ($rel) use ($field, $val) {
                                $rel->where($field, $val);
                            });
                        })
                            ->when(!$relation, function ($query) use ($field, $val) {
                                $query->where($field, $val);
                            })
                            ->orderBy($sortKey, $alg)
                            ->limit($limit)
                            ->get(),
                        'link' => $link ?: '#',
                    ];
                } catch (\Exception $e) {
                }
            }
        }
        return $data;
    });

@endphp

@section('content')
    <div id="main-wrapper">
        @include('themes::themenangcuc.inc.top_banner')
        <div class="container">
            @include('themes::themenangcuc.inc.main_search')
            <div class="block_area block_area_home section-id-02">
                @foreach ($data as $item)
                    @include('themes::themenangcuc.inc.section_movies')
                @endforeach
            </div>
            <div style="text-align: center">
                <a style="background: #ffba16;color: black;padding: 10px; border-radius: 10px" href="/danh-sach/phim-moi">Xem thêm</a>
            </div>
        </div>
    </div>
    <div id="footer-about">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="footer-left">
                        <p>{{env('APP_NAME')}} - Tinh hoa Ẩm thực 18+ | {{env('APP_NAME')}} là trang tổng hợp phim sex chọn lọc hay nhất Việt Nam. Chuyên trang cập nhật hàng ngày phim Sex JAV, Sex Trung Quốc, Sex Âu Mỹ, Sex Việt Sub của các diễn viên sex nổi tiếng và hơn thế nữa.Tất cả diễn viên đều trên 18 tuổi, kịch bản là hư cấu. Hãy xem phim để giải tỏa sinh lý, vui lòng không bắt chước theo.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="footer-right">
                        <p>© {{env('APP_NAME')}}. Tất cả thương hiệu và bản quyền trên trang web này đều thuộc sở hữu của các bên tương ứng, ý kiến thuộc về người đăng. Nắng Cực TV không chịu trách nhiệm về bản quyền của bất kỳ quốc gia nào. Nhà hàng chỉ dành cho người trên 18 tuổi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.body.classList.add('homepage');
</script>
<script src="{{ asset('/themes/nangcuc/js/swiper.js') }}"></script>
<script>var swiper=new Swiper(".swiper-banner",{slidesPerView:1,spaceBetween:0,effect:"fade",autoplay:{delay:2e3,disableOnInteraction:!1},loop:!0});const keywords=["JAV","Creampie","Doggy","Massage","Xinh gái","XXX","POV","thổi kèn","hot girl","threesome"],shuffled_keywords=keywords.sort(()=>.5-Math.random()),random_keywords=shuffled_keywords.slice(0,4);$(document).ready(function(){function e(){var e=$("#home-search-text").val();return(e=$.trim(e))&&(window.location.href="?search="+e),!1}$("#home-search-text").keypress(function(e){if(13==e.which)return $("#home-search-form").submit(),!1}),$("#home-search-form").submit(e),$("#home-search-button").click(function(){return e()});let r='<span class="keywords-callout d-none d-xl-inline-block">Các từ khóa hay được tìm kiếm: </span>';$.each(random_keywords,function(e,t){r+=`<div class="keyword-container"><a href="?search=${t}" class="keyword-item" title="#${t}" style="margin-right: .5rem">#${t}</a></div>`}),$(".keywords").html(r)}),document.querySelector(".select-trigger").addEventListener("click",function(){this.classList.toggle("open")}),document.querySelectorAll(".select-option").forEach(function(e){e.addEventListener("click",function(){this.getAttribute("data-value");var e=this.querySelector("img").getAttribute("src"),t=this.textContent.trim();document.querySelector(".select-trigger img").setAttribute("src",e),document.querySelector(".select-trigger span").textContent=t,document.querySelectorAll(".select-option").forEach(function(e){e.classList.remove("active")}),this.classList.add("active"),document.querySelector(".select-trigger").classList.remove("open"),window.location.href=this.getAttribute("data-url")})}),document.addEventListener("click",function(e){e.target.closest(".select-filter")||document.querySelector(".select-trigger").classList.remove("open")}),document.getElementById("filterButton").addEventListener("click",function(){var e,t=document.getElementById("list-filter");t.classList.contains("show")?(t.style.height=t.scrollHeight+"px",requestAnimationFrame(function(){t.style.height="0px"}),t.classList.remove("show"),this.setAttribute("aria-expanded","false")):(t.classList.add("show"),e=t.scrollHeight+"px",t.style.height="0px",requestAnimationFrame(function(){t.style.height=e}),this.setAttribute("aria-expanded","true")),t.addEventListener("transitionend",function(){t.classList.contains("show")||(t.style.height="")},{once:!0})})</script>
@endpush
