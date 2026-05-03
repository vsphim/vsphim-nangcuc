<div id="main-search">
    <div class="search-content">
        <form id="home-search-form" method="GET" action="/" id="form" target="_self">
            <input id="home-search-text" class="form-control search-input" type="text" name="search"
                placeholder="Thể loại, Diễn viên, Code, ..." autocomplete="off" value="{{ request('search') }}">
            <button id="home-search-button" type="submit" class="search-icon">
                <span>Tìm kiếm</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M10.3637 2.99707C8.90728 2.99707 7.4836 3.42894 6.27267 4.23806C5.06173 5.04718 4.11792 6.19722 3.56058 7.54274C3.00325 8.88826 2.85743 10.3688 3.14155 11.7972C3.42568 13.2256 4.12699 14.5377 5.15681 15.5675C6.18663 16.5973 7.4987 17.2986 8.92709 17.5828C10.3555 17.8669 11.8361 17.7211 13.1816 17.1637C14.5271 16.6064 15.6771 15.6626 16.4863 14.4517C17.2954 13.2407 17.7273 11.817 17.7273 10.3607C17.7271 8.40776 16.9513 6.53487 15.5704 5.15395C14.1895 3.77304 12.3166 2.99719 10.3637 2.99707V2.99707Z" stroke="#111111" stroke-width="1.5" stroke-miterlimit="10"></path><path d="M15.8573 15.8562L21 20.9989" stroke="#111111" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"></path></svg>
            </button>
        </form>
    </div>
    <div class="keywords" style="text-align:left;margin-top:16px"><span class="keywords-callout d-none d-xl-inline-block">Các từ khóa hay được tìm kiếm: </span></div>
    <div class="search-suggestion" style="display:none"></div>
</div>
<div class="main-filter">
    <div class="of-mobile">
        <ul class="list-cat">
            <li><img loading="lazy" src="/themes/nangcuc/images/list-cat.webp?v=4" class="d-none d-md-block" alt="" width="99" height="16"></li>
            <li class="c-item"><a href="/the-loai/hiep-dam" title=""><img loading="lazy" src="/themes/nangcuc/images/i-hapdiem.webp?v=4">Hấp diêm</a></li>
            <li class="c-item"><a href="/the-loai/khong-che" title=""><img loading="lazy" src="/themes/nangcuc/images/i-khongche.webp?v=4">Không che</a></li>
            <li class="c-item"><a href="/the-loai/loan-luan" title=""><img loading="lazy" src="/themes/nangcuc/images/i-loanluan.webp?v=4">Loạn luân</a></li>
            <li class="c-item"><a href="/the-loai/viet-sub" title=""><img loading="lazy" src="/themes/nangcuc/images/i-viet.webp?v=4">Vietsub</a></li>
            <li><img loading="lazy" src="/themes/nangcuc/images/list-cat.webp?v=4" class="d-none d-md-block" alt="" width="99" height="16"></li>
        </ul>
    </div>
    <div class="select-filter" style="visibility:hidden">
        <div class="select-trigger"><img src="/themes/nangcuc/images/i-new.webp?v=4" loading="lazy" alt="Mới nhất"> <span>Mới nhất</span> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M5.25012 8.62061L12.0001 15.3706L18.7501 8.62061" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>
        <div class="select-options">
            <div class="select-option active" data-value="new" data-url="/moi-nhat"><img src="/themes/nangcuc/images/i-new.webp?v=4" alt="Mới nhất"> Mới nhất</div>
            <div class="select-option" data-value="hot" data-url="/hay-nhat"><img src="/themes/nangcuc/images/i-hot.webp?v=4" alt="Hay nhất"> Hay nhất</div>
        </div>
    </div>
    <div id="more-filter">
        <a id="filterButton" class="btn" data-bs-toggle="collapse" href="javascript:void(0);" role="button" aria-expanded="false" aria-controls="list-filter" style="visibility:hidden">
            <span>Phân loại</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M3 11.9978H6.75M17.25 5.9978H21H17.25ZM3 5.9978H14.25H3ZM17.25 17.9978H21H17.25ZM3 17.9978H14.25H3ZM9.75 11.9978H21H9.75Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M15.75 7.49683C16.5784 7.49683 17.25 6.82525 17.25 5.99683C17.25 5.1684 16.5784 4.49683 15.75 4.49683C14.9216 4.49683 14.25 5.1684 14.25 5.99683C14.25 6.82525 14.9216 7.49683 15.75 7.49683Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M8.25 13.5005C9.07843 13.5005 9.75 12.8289 9.75 12.0005C9.75 11.1721 9.07843 10.5005 8.25 10.5005C7.42157 10.5005 6.75 11.1721 6.75 12.0005C6.75 12.8289 7.42157 13.5005 8.25 13.5005Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M15.75 19.4951C16.5784 19.4951 17.25 18.8235 17.25 17.9951C17.25 17.1667 16.5784 16.4951 15.75 16.4951C14.9216 16.4951 14.25 17.1667 14.25 17.9951C14.25 18.8235 14.9216 19.4951 15.75 19.4951Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </a>
    </div>
</div>
