@php
    $logo = setting('site_logo', '');
    $brand = setting('site_brand', '');
    $title = isset($title) ? $title : setting('site_homepage_title', '');
@endphp
<div id="header">
    <div class="container" itemscope itemtype="https://schema.org/Organization">
        <div id="mobile_menu" class=""><i class="fa fa-bars"></i></div>
        <a itemprop="url" href="/" id="logo" title="">
            @if ($logo)
                {!! $logo !!}
            @else
                {!! $brand !!}
            @endif
            <div class="clearfix"></div>
        </a>
        <div id="header_menu">
            <ul class="nav header_menu-list">
                @foreach ($menu as $item)
                    @if (count($item['children']))
                        <li class="nav-item">
                            <a href="{{ $item['link'] }}">{{ $item['name'] }} <i class="fas fa-angle-down ml-1"></i></a>
                            <div class="header_menu-sub" style="display:none">
                                <ul class="sub-menu">
                                @foreach ($item['children'] as $children)
                                    <li>
                                        <a href="{{ $children['link'] }}">{{ $children['name'] }}</a>
                                    </li>
                                @endforeach
                                </ul>
                                <div class="clear"></div>
                            </div>
                        </li>
                    @else
                        <li class="nav-item"><a href="{{ $item['link'] }}">{{ $item['name'] }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>
            <div class="clearfix"></div>
        </div>
        <div id="header_right">
            <div id="mobile_search" class="d-block d-xl-none"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M10.3636 2.99707C8.90722 2.99707 7.48354 3.42894 6.2726 4.23806C5.06167 5.04718 4.11786 6.19722 3.56052 7.54274C3.00319 8.88826 2.85737 10.3688 3.14149 11.7972C3.42562 13.2256 4.12693 14.5377 5.15675 15.5675C6.18657 16.5973 7.49863 17.2986 8.92703 17.5828C10.3554 17.8669 11.836 17.7211 13.1815 17.1637C14.527 16.6064 15.6771 15.6626 16.4862 14.4517C17.2953 13.2407 17.7272 11.817 17.7272 10.3607C17.7271 8.40776 16.9512 6.53487 15.5703 5.15395C14.1894 3.77304 12.3165 2.99719 10.3636 2.99707V2.99707Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"></path><path d="M15.8574 15.8562L21.0001 20.9989" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"></path></svg></div>
            <div id="search-header" class="">
                <form id="search-form" method="get">
                    <input id="search-text" type="text" class="form-control search-input" placeholder="Tìm kiếm món ăn..." onfocus="&quot;Tìm kiếm...&quot;==this.value&amp;&amp;(this.value=&quot;&quot;)" onblur="&quot;Tìm kiếm...&quot;==this.value&amp;&amp;(this.value=&quot;&quot;)">
                    <button id="search-button-desktop" type="button" class="search-icon d-none d-xl-flex"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M10.3636 2.99707C8.90722 2.99707 7.48354 3.42894 6.2726 4.23806C5.06167 5.04718 4.11786 6.19722 3.56052 7.54274C3.00319 8.88826 2.85737 10.3688 3.14149 11.7972C3.42562 13.2256 4.12693 14.5377 5.15675 15.5675C6.18657 16.5973 7.49863 17.2986 8.92703 17.5828C10.3554 17.8669 11.836 17.7211 13.1815 17.1637C14.527 16.6064 15.6771 15.6626 16.4862 14.4517C17.2953 13.2407 17.7272 11.817 17.7272 10.3607C17.7271 8.40776 16.9512 6.53487 15.5703 5.15395C14.1894 3.77304 12.3165 2.99719 10.3636 2.99707V2.99707Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"></path><path d="M15.8574 15.8562L21.0001 20.9989" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"></path></svg></button>
                    <button id="search-button-mobile" type="button" class="d-flex d-xl-none search-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M10.3636 2.99707C8.90722 2.99707 7.48354 3.42894 6.2726 4.23806C5.06167 5.04718 4.11786 6.19722 3.56052 7.54274C3.00319 8.88826 2.85737 10.3688 3.14149 11.7972C3.42562 13.2256 4.12693 14.5377 5.15675 15.5675C6.18657 16.5973 7.49863 17.2986 8.92703 17.5828C10.3554 17.8669 11.836 17.7211 13.1815 17.1637C14.527 16.6064 15.6771 15.6626 16.4862 14.4517C17.2953 13.2407 17.7272 11.817 17.7272 10.3607C17.7271 8.40776 16.9512 6.53487 15.5703 5.15395C14.1894 3.77304 12.3165 2.99719 10.3636 2.99707V2.99707Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"></path><path d="M15.8574 15.8562L21.0001 20.9989" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"></path></svg></button>
                </form>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
