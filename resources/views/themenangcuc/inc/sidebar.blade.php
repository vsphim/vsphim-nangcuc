@php
    $logo = setting('site_logo', '');
    $brand = setting('site_brand', '');
    $title = isset($title) ? $title : setting('site_homepage_title', '');
@endphp
<div id="sidebar_menu">
    <a href="/" id="logo" title="">
        @if ($logo)
            {!! $logo !!}
        @else
            {!! $brand !!}
        @endif
        <div class="clearfix"></div>
    </a>
    <button class="btn btn-circle btn-warning toggle-sidebar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M15.375 5.24927L8.625 11.9993L15.375 18.7493" stroke="#111111" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
    <ul class="nav sidebar_menu-list">
        @foreach ($menu as $item)
            <li class="nav-item"><a class="nav-link" href="{{ $item['link'] }}">{{ $item['name'] }}</a>
            </li>
        @endforeach
    </ul>
    <div class="clearfix"></div>
</div>
