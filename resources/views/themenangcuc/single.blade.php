@extends('themes::themenangcuc.layout')

@php
    $watchUrl = '#';
@endphp

@section('content')
    <div id="main-wrapper" class="layout-page page-watch">
        <div class="watch-block">
            <div class="container">
                <div class="prebreadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
                            <li class="breadcrumb-item"><a href="{{ $currentMovie->regions->first()->getUrl() }}">{{ $currentMovie->regions->first()->name }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{$currentMovie->name}}</li>
                        </ol>
                    </nav>
                </div>
                <div class="watch-block-area">
                    <div class="watch-block-player">
                        <div class="player-area" id="pembed">
                            <div class="loading-relative"><div class="loading"><div class="span1"></div><div class="span2"></div><div class="span3"></div></div></div>
                        </div>
                    </div>
                    <div class="watch-block-bottom">
                        <div id="watch-block" class="film-servers" style="margin-top:12px">
                            <ul class="list_link ulclear fss-list">
                                @foreach ($currentMovie->episodes->where('slug', $episode->slug)->where('server', $episode->server) as $server)
                                    <li onclick="chooseStreamingServer(this)" class="pu-link" data-id="{{ $server->id }}" data-link="{{ $server->link }}" data-type="{{ $server->type }}">
                                        <a class="btn btn-block btn-play">
                                            <i class="fas fa-play-circle"></i>
                                            <span class="title"><span class="sv-name">Server {{ $loop->index + 1 }}</span></span>
                                        </a>
                                    </li>
                                @endforeach
                                <div class="clearfix"></div>
                            </ul>
                            <div class="clearfix"></div>
                        </div>
                        <div class="watch-block-right">
                            <a href="" class="block-view">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M11.9841 5.24756C8.33067 5.24756 4.58301 7.36209 1.6327 11.5912C1.54849 11.7132 1.50234 11.8575 1.50009 12.0057C1.49783 12.154 1.53958 12.2996 1.62004 12.4241C3.88692 15.9726 7.58442 18.7476 11.9841 18.7476C16.336 18.7476 20.1094 15.9641 22.3805 12.4077C22.4591 12.2856 22.5009 12.1435 22.5009 11.9983C22.5009 11.8531 22.4591 11.7109 22.3805 11.5888C20.1043 8.07318 16.3032 5.24756 11.9841 5.24756Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 15.7493C14.0711 15.7493 15.75 14.0703 15.75 11.9993C15.75 9.9282 14.0711 8.24927 12 8.24927C9.92893 8.24927 8.25 9.9282 8.25 11.9993C8.25 14.0703 9.92893 15.7493 12 15.7493Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"></path></svg>
                                <span>{{$currentMovie->view_total}} lượt xem</span>
                            </a>
                        </div>
                    </div>
                    <div class="video-intro">
                        <h1 class="video-title">{{$currentMovie->name}}</h1>
                        <div class="mb-3"></div>
                        <div class="about mb-3"><span>{!! $currentMovie->content !!}</span></div>
                        <div class="genres mb-4">
                            <span class="if-head">Thể loại:</span>
                            {!! $currentMovie->categories->map(function ($category) {
                                return '<a href="' .
                                    $category->getUrl() .
                                    '" tite="Phim ' .
                                    $category->name .
                                    ' rel="tag"">' .
                                    $category->name .
                                    '</a>';
                            })->implode(' , ') !!}
                        </div>
                        <div class="d-stars">
                            {!! $currentMovie->actors->map(function ($actor) {
                                $actorHtml = '<a class="c-star" href="' .
                                                $actor->getUrl() .
                                                '" title="Diễn viên ' .
                                                $actor->name .
                                                '" rel="tag">' .
                                                '<span>' . $actor->name . '</span>';

                                if (!empty($actor->thumb_url)) {
                                    $actorHtml = '<a class="c-star" href="' .
                                                    $actor->getUrl() .
                                                    '" title="Diễn viên ' .
                                                    $actor->name .
                                                    '" rel="tag">' .
                                                    '<div class="star-img">' .
                                                    '<img src="' . $actor->thumb_url . '" alt="' . $actor->name . '" title="' . $actor->name . '">' .
                                                    '</div>' .
                                                    '<span>' . $actor->name . '</span>';
                                }

                                $actorHtml .= '</a>';
                                return $actorHtml;
                            })->implode(', ') !!}
                        </div>
                        <div class="detail-keywords">
                            <div class="keywords">
                                {!! $currentMovie->tags->map(function ($tag) {
                                    return '<div class="keyword-container"><a class="keyword-item" href="' . $tag->getUrl() . '" tite="#' . $tag->name . ' rel="tag"">#' . $tag->name . '</a></div>';
                                })->implode('') !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('themes::themenangcuc.inc.section_related')
    </div>
@endsection

@push('scripts')
    {!! setting('site_scripts_facebook_sdk') !!}
    <script src="/themes/nangcuc/player/js/p2p-media-loader-core.min.js"></script>
    <script src="/themes/nangcuc/player/js/p2p-media-loader-hlsjs.min.js"></script>
    <script src="/js/jwplayer-8.9.3.js"></script>
    <script src="/js/hls.min.js"></script>
    <script src="/js/jwplayer.hlsjs.min.js"></script>
    <script>
        var episode_id = {{ $episode->id }};
        const wrapper = document.getElementById('pembed');
        const vastAds = "{{ Setting::get('jwplayer_advertising_file') }}";

        function chooseStreamingServer(el) {
            const type = el.dataset.type;
            const link = el.dataset.link.replace(/^http:\/\//i, 'https://');
            const id = el.dataset.id;

            const newUrl =
                location.protocol +
                "//" +
                location.host +
                location.pathname.replace(`-${episode_id}`, `-${id}`);

            history.pushState({
                path: newUrl
            }, "", newUrl);
            episode_id = id;


            Array.from(document.getElementsByClassName('pu-link')).forEach(server => {
                server.classList.remove('active');
            })
            el.classList.add('active');

            renderPlayer(type, link, id);
        }

        function renderPlayer(type, link, id) {
            if (type == 'embed') {
                if (vastAds) {
                    wrapper.innerHTML = `<div id="fake_jwplayer" style="height: 100%"></div>`;
                    const fake_player = jwplayer("fake_jwplayer");
                    const objSetupFake = {
                        key: "{{ Setting::get('jwplayer_license') }}",
                        aspectratio: "16:9",
                        width: "100%",
                        height: "100%",
                        file: "/themes/nangcuc/player/1s_blank.mp4",
                        volume: 100,
                        mute: false,
                        autostart: true,
                        advertising: {
                            tag: "{{ Setting::get('jwplayer_advertising_file') }}",
                            client: "vast",
                            vpaidmode: "insecure",
                            skipoffset: {{ (int) Setting::get('jwplayer_advertising_skipoffset') ?: 5 }}, // Bỏ qua quảng cáo trong vòng 5 giây
                            skipmessage: "Bỏ qua sau xx giây",
                            skiptext: "Bỏ qua"
                        }
                    };
                    fake_player.setup(objSetupFake);
                    fake_player.on('complete', function(event) {
                        $("#fake_jwplayer").remove();
                        wrapper.innerHTML =
                            `<iframe src="${link}" frameborder="0" scrolling="no" allowfullscreen="" allow='autoplay'></iframe>`
                        fake_player.remove();
                    });

                    fake_player.on('adSkipped', function(event) {
                        $("#fake_jwplayer").remove();
                        wrapper.innerHTML =
                            `<iframe src="${link}" frameborder="0" scrolling="no" allowfullscreen="" allow='autoplay'></iframe>`
                        fake_player.remove();
                    });

                    fake_player.on('adComplete', function(event) {
                        $("#fake_jwplayer").remove();
                        wrapper.innerHTML =
                            `<iframe src="${link}" frameborder="0" scrolling="no" allowfullscreen="" allow='autoplay'></iframe>`
                        fake_player.remove();
                    });
                } else {
                    if (wrapper) {
                        wrapper.innerHTML =
                            `<iframe src="${link}" frameborder="0" scrolling="no" allowfullscreen="" allow='autoplay'></iframe>`
                    }
                }
                return;
            }

            if (type == 'm3u8' || type == 'mp4') {
                wrapper.innerHTML = `<div id="jwplayer"></div>`;
                const player = jwplayer("jwplayer");
                const objSetup = {
                    key: "{{ Setting::get('jwplayer_license') }}",
                    aspectratio: "16:9",
                    width: "100%",
                    height: "100%",
                    image: "{{ $currentMovie->getPosterUrl() }}",
                    file: link,
                    playbackRateControls: true,
                    playbackRates: [0.25, 0.75, 1, 1.25],
                    sharing: {
                        sites: [
                            "reddit",
                            "facebook",
                            "twitter",
                            "googleplus",
                            "email",
                            "linkedin",
                        ],
                    },
                    volume: 100,
                    mute: false,
                    autostart: true,
                    logo: {
                        file: "{{ Setting::get('jwplayer_logo_file') }}",
                        link: "{{ Setting::get('jwplayer_logo_link') }}",
                        position: "{{ Setting::get('jwplayer_logo_position') }}",
                    },
                    advertising: {
                        tag: "{{ Setting::get('jwplayer_advertising_file') }}",
                        client: "vast",
                        vpaidmode: "insecure",
                        skipoffset: {{ (int) Setting::get('jwplayer_advertising_skipoffset') ?: 5 }}, // Bỏ qua quảng cáo trong vòng 5 giây
                        skipmessage: "Bỏ qua sau xx giây",
                        skiptext: "Bỏ qua"
                    }
                };

                if (type == 'm3u8') {
                    const segments_in_queue = 50;

                    var engine_config = {
                        debug: !1,
                        segments: {
                            forwardSegmentCount: 50,
                        },
                        loader: {
                            cachedSegmentExpiration: 864e5,
                            cachedSegmentsCount: 1e3,
                            requiredSegmentsPriority: segments_in_queue,
                            httpDownloadMaxPriority: 9,
                            httpDownloadProbability: 0.06,
                            httpDownloadProbabilityInterval: 1e3,
                            httpDownloadProbabilitySkipIfNoPeers: !0,
                            p2pDownloadMaxPriority: 50,
                            httpFailedSegmentTimeout: 500,
                            simultaneousP2PDownloads: 20,
                            simultaneousHttpDownloads: 2,
                            // httpDownloadInitialTimeout: 12e4,
                            // httpDownloadInitialTimeoutPerSegment: 17e3,
                            httpDownloadInitialTimeout: 0,
                            httpDownloadInitialTimeoutPerSegment: 17e3,
                            httpUseRanges: !0,
                            maxBufferLength: 300,
                            // useP2P: false,
                        },
                    };
                    if (Hls.isSupported() && p2pml.hlsjs.Engine.isSupported()) {
                        var engine = new p2pml.hlsjs.Engine(engine_config);
                        player.setup(objSetup);
                        jwplayer_hls_provider.attach();
                        p2pml.hlsjs.initJwPlayer(player, {
                            liveSyncDurationCount: segments_in_queue, // To have at least 7 segments in queue
                            maxBufferLength: 300,
                            loader: engine.createLoaderClass(),
                        });
                    } else {
                        player.setup(objSetup);
                    }
                } else {
                    player.setup(objSetup);
                }


                const resumeData = 'OPCMS-PlayerPosition-' + id;
                player.on('ready', function() {
                    if (typeof(Storage) !== 'undefined') {
                        if (localStorage[resumeData] == '' || localStorage[resumeData] == 'undefined') {
                            var currentPosition = 0;
                        } else {
                            if (localStorage[resumeData] == "null") {
                                localStorage[resumeData] = 0;
                            } else {
                                var currentPosition = localStorage[resumeData];
                            }
                        }
                        player.once('play', function() {
                            console.log('Checking position cookie!');
                            console.log(Math.abs(player.getDuration() - currentPosition));
                            if (currentPosition > 180 && Math.abs(player.getDuration() - currentPosition) >
                                5) {
                                player.seek(currentPosition);
                            }
                        });
                        window.onunload = function() {
                            localStorage[resumeData] = player.getPosition();
                        }
                    } else {
                        console.log('Your browser is too old!');
                    }
                });

                player.on('complete', function() {
                    if (typeof(Storage) !== 'undefined') {
                        localStorage.removeItem(resumeData);
                    } else {
                        console.log('Your browser is too old!');
                    }
                })

                function formatSeconds(seconds) {
                    var date = new Date(1970, 0, 1);
                    date.setSeconds(seconds);
                    return date.toTimeString().replace(/.*(\d{2}:\d{2}:\d{2}).*/, "$1");
                }
            }
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const episode = '{{ $episode->id }}';
            let playing = document.querySelector(`[data-id="${episode}"]`);
            if (playing) {
                playing.click();
                return;
            }

            const servers = document.getElementsByClassName('pu-link');
            if (servers[0]) {
                servers[0].click();
            }
        });
    </script>
@endpush
