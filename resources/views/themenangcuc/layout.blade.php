@extends('themes::layout')

@php
    $menu = \Vsphim\Core\Models\Menu::getTree();
@endphp

@push('header')
    <meta name="theme-color" content="#ffffff">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">
    <link href="{{ asset('/themes/nangcuc/css/swiper.css') }}" rel="stylesheet" />
    <link href="{{ asset('/themes/nangcuc/css/wrapper.css') }}" rel="stylesheet" />
    <link href="{{ asset('/themes/nangcuc/css/mobile.css') }}" rel="stylesheet" />
    <link href="{{ asset('/themes/nangcuc/css/player.css') }}" rel="stylesheet" />

    <script type="text/javascript">let hasWebP=!1;function lazyImg(r){return function(){let t,n=document.querySelectorAll("."+r);function o(e){e.onload=function(){e.classList.remove(r)},e.dataset.lazybackground&&(e.style.backgroundImage="url(".concat(e.dataset.lazybackground,")")),e.getAttribute("data-src")&&(e.src=(hasWebP,e.dataset.src),"IntersectionObserver"in window)&&t.unobserve(e)}if("IntersectionObserver"in window)t=new IntersectionObserver(function(e){e.forEach(function(e){0<e.intersectionRatio&&o(e.target)})},{rootMargin:"0px",threshold:.05}),n.forEach(function(e){t.observe(e)});else for(let e=0;e<n.length;e++)o(n[e])}}!function(){let e=new Image;e.onload=function(){hasWebP=!!(0<e.height&&0<e.width)},e.onerror=function(){hasWebP=!1},e.src="data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA"}()</script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <style type="text/css">#st-2 {
        font-family: "Helvetica Neue", Verdana, Helvetica, Arial, sans-serif;;
        -moz-transition: all 0.2s ease-in; -ms-transition: all 0.2s ease-in; -o-transition: all 0.2s ease-in; -webkit-transition: all 0.2s ease-in; transition: all 0.2s ease-in;
        backface-visibility: hidden;
        display: block;
        position: fixed;
        opacity: 1;
        text-align: left;
        top: 160px;
        z-index: 94034;
      }
      #st-2.st-left {
        left: 0px;
      }
      #st-2.st-hidden.st-left {
        left: -40px;
      }
      #st-2.st-hidden {
        width: 80px;
      }
      #st-2.st-preview {
        display: none!important;
        opacity: 0!important;
      }
      #st-2 > div {
        clear: left;
        float: left;
      }
      #st-2 .st-btn {
        -moz-box-sizing: border-box;
      -webkit-box-sizing: border-box;
      box-sizing: border-box;
        -moz-transition: all 0.2s ease-in; -ms-transition: all 0.2s ease-in; -o-transition: all 0.2s ease-in; -webkit-transition: all 0.2s ease-in; transition: all 0.2s ease-in;
        border: none;
        cursor: pointer;
        display: inline-block;
        font-size: 12px;
        height: 40px;
        line-height: 20px;
        margin-bottom: 0;
        opacity: 1;
        overflow: hidden;
        padding: 10px;
        position: relative;
        text-align: left;
        top: 0;
        vertical-align: top;
        white-space: nowrap;
        width: 40px;
      }
      #st-2 .st-btn.st-first {
        border-top: none;
        border-top-right-radius: 4px;
      }
      #st-2 .st-btn.st-last {
        border-bottom: none;
        border-bottom-right-radius: 4px;
      }
      #st-2 .st-btn > svg {
        -moz-transition: all 0.2s ease-in; -ms-transition: all 0.2s ease-in; -o-transition: all 0.2s ease-in; -webkit-transition: all 0.2s ease-in; transition: all 0.2s ease-in;
        height: 20px;
        margin-left: 0;
        vertical-align: top;
        width: 20px;
      }
      #st-2 .st-btn > img {
        -moz-transition: all 0.2s ease-in; -ms-transition: all 0.2s ease-in; -o-transition: all 0.2s ease-in; -webkit-transition: all 0.2s ease-in; transition: all 0.2s ease-in;
        height: 20px;
        margin-left: 0;
        vertical-align: top;
        width: 20px;
      }
      #st-2 .st-btn > span {
        -moz-transition: all 0.2s ease-in; -ms-transition: all 0.2s ease-in; -o-transition: all 0.2s ease-in; -webkit-transition: all 0.2s ease-in; transition: all 0.2s ease-in;
        color: #fff;
        display: inline-block;
        font-weight: 500;
        left: -35px;
        letter-spacing: 0.5px;
        opacity: 0;
        padding: 0 6px;
        position: relative;
        vertical-align: top;
        filter: alpha(opacity=0);
      }
      #st-2 .st-btn.st-hide-label > span {
        display: none !important;
      }
      #st-2 .st-total {
        -moz-transition: all 0.2s ease-in; -ms-transition: all 0.2s ease-in; -o-transition: all 0.2s ease-in; -webkit-transition: all 0.2s ease-in; transition: all 0.2s ease-in;
        background: #fff;
        color: #555;
        display: inline-block;
        font-weight: 500;
        line-height: 15px;
        margin-right: 0;
        min-height: 34px;
        max-width: 80px;
        opacity: 1;
        padding: 4px 0;
        text-align: center;
        width: 40px;
      }
      #st-2 .st-total.st-hidden {
        display: none;
      }
      #st-2 .st-total > span {
        display: block;
        font-size: 15px;
        line-height: 18px;
        padding: 0;
      }
      #st-2 .st-total > span.st-shares {
        font-size: 9px;
        line-height: 9px;
      }
      #st-2 .st-toggle {
        left: -40px;
        -moz-transition: all 0.2s ease-in; -ms-transition: all 0.2s ease-in; -o-transition: all 0.2s ease-in; -webkit-transition: all 0.2s ease-in; transition: all 0.2s ease-in;
        background: #ccc;
        border-bottom-right-radius: 4px;
        color: white;
        cursor: pointer;
        font-size: 20px;
        line-height: 20px;
        position: relative;
        text-align: center;
        width: 40px;
      }
      #st-2.st-hidden .st-toggle {
        border-top-right-radius: 4px;
      }
      #st-2.st-left .st-toggle .st-left {
        display: inline-block;
      }
      #st-2.st-left.st-hidden .st-toggle .st-left {
        display: none;
      }
      #st-2.st-left .st-toggle .st-right {
        display: none;
      }
      #st-2.st-left.st-hidden .st-toggle .st-right {
        display: inline-block;
      }#st-2:hover .st-toggle {
        left: 0;
      }
      #st-2.st-hidden:hover .st-toggle {
        left: 40px;
      }
      #st-2.st-toggleable:hover .st-btn.st-last {
        border-bottom-right-radius: 0;
      }
      #st-2.st-toggleable:hover .st-btn.st-last:hover {
        border-bottom-right-radius: 4px;
      }
      #st-2 .st-btn:hover {
        border-bottom-right-radius: 4px;
        border-top-right-radius: 4px;
      }
      #st-2.st-has-labels .st-btn:hover {
        width: 120px;
      }
      #st-2:not(.st-has-labels) .st-btn:hover {
        width: 52px;
      }
      #st-2 .st-btn.st-hide-label:hover {
        width: 52px;
      }
      #st-2 .st-btn:hover > svg {
        margin-left: 5px;
      }
      #st-2 .st-btn:hover > img {
        margin-left: 5px;
      }
      #st-2 .st-btn:hover > span {
        opacity: 1;
        display: inline-block;
        left: 0;
        filter: alpha(opacity=100);
      }
      @media (max-width: 1024px) {
        #st-2 .st-btn:hover > svg {
          margin-left: 0;
        }
        #st-2 .st-btn:hover > span {
          display: none;
        }
      }@media (max-width: 1024px) {
        #st-2 {
        bottom: 0;
        display: flex;
        left: 0;
        right: 0;
        top: auto;
        width: 100%;
      }
      #st-2.st-hidden {
        bottom: -40px;
        width: 100%;
      }
      #st-2.st-hidden.st-left {
        left: 0;
      }
      #st-2.st-hidden.st-right {
        right: 0;
      }
      #st-2 > div {
        -moz-flex: 1;
        -ms-flex: 1;
        -webkit-flex: 1;
        clear: none;
        flex: 1;
        float: none;
      }
      #st-2 .st-total {
        background: #fff;
        padding: 6px 8px;
      }
      #st-2 .st-btn {
        -moz-border-radius: 0 !important;
      -webkit-border-radius: 0 !important;
      border-radius: 0 !important;
        text-align: center;
        width: auto;
      }
      #st-2 .st-btn > span {
        display: none;
      }
      #st-2 .st-toggle {
        display: none;
      }body { padding-bottom: 48px; }
      }#st-2 .st-btn[data-network='twitter'] {
        background-color: #000000
      }
      #st-2 .st-btn[data-network='twitter'] img {
        filter:
      }
      #st-2 .st-btn[data-network='twitter'] > span {
        color: #fff
      }
      #st-2 .st-btn[data-network='facebook'] {
        background-color: #4267B2
      }
      #st-2 .st-btn[data-network='facebook'] img {
        filter:
      }
      #st-2 .st-btn[data-network='facebook'] > span {
        color: #fff
      }
      #st-2 .st-btn[data-network='messenger'] {
        background-color: #448AFF
      }
      #st-2 .st-btn[data-network='messenger'] img {
        filter:
      }
      #st-2 .st-btn[data-network='messenger'] > span {
        color: #fff
      }
      #st-2 .st-btn[data-network='telegram'] {
        background-color: #0088cc
      }
      #st-2 .st-btn[data-network='telegram'] img {
        filter:
      }
      #st-2 .st-btn[data-network='telegram'] > span {
        color: #fff
      }
      #st-2 .st-btn[data-network='pinterest'] {
        background-color: #CB2027
      }
      #st-2 .st-btn[data-network='pinterest'] img {
        filter:
      }
      #st-2 .st-btn[data-network='pinterest'] > span {
        color: #fff
      }
      #st-2 .st-btn[data-network='sharethis'] {
        background-color: #95D03A
      }
      #st-2 .st-btn[data-network='sharethis'] img {
        filter:
      }
      #st-2 .st-btn[data-network='sharethis'] > span {
        color: #fff
      }#st-2 .st-btn[data-network='snapchat'] > span {
        color: #333};
      }#st-2 .st-btn[data-network='copy']:hover {
        width: max-content;
      }
    </style>
@endpush

@section('body')
    <div id="sidebar_menu_bg" class=""></div>
    @include('themes::themenangcuc.inc.sidebar')
    <div id="wrapper">
        @include('themes::themenangcuc.inc.nav')
        @yield('content')
    </div>
@endsection

@push('scripts')
@endpush

@section('footer')
    {!! get_theme_option('footer') !!}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js" integrity="sha512-jNDtFf7qgU0eH/+Z42FG4fw3w7DM/9zbgNPe3wfJlCylVDTT3IgKW5r92Vy9IHa6U50vyMz5gRByIu4YIXFtaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function() {
            $("img.lazy").lazyload({
                effect: "fadeIn"
            });
        });
    </script>
    <script>$('a[href*="#"].smoothlink').not('[href="#"]').not('[href="#0"]').click(function(t){var e;location.pathname.replace(/^\//,"")==this.pathname.replace(/^\//,"")&&location.hostname==this.hostname&&(e=(e=$(this.hash)).length?e:$("[name="+this.hash.slice(1)+"]")).length&&(t.preventDefault(),$("html, body").animate({scrollTop:e.offset().top},300,function(){var t=$(e);if(t.focus(),t.is(":focus"))return!1;t.attr("tabindex","-1"),t.focus()}))})</script>
    <script type="text/javascript">document.addEventListener("DOMContentLoaded",lazyImg("lzl"))</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
    <script src="{{ asset('/themes/nangcuc/js/global.js') }}"></script>
    {!! setting('site_scripts_google_analytics') !!}
@endsection
