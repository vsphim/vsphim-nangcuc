<div class="flw-item">
    <div class="film-poster">
        <div class="pick sub">{{$movie->language}}</div>
        <div class="pick">{{$movie->quality}}</div>
        <div class="pick time">{{$movie->episode_time}}</div>
        <img data-original="{{ $movie->getPosterUrl() }}" class="film-poster-img lazy" title="{{$movie->name}}" alt="{{$movie->name}}">
        <a href="{{$movie->getUrl()}}" class="film-poster-ahref"><i class="fa fa-play"></i></a>
    </div>
    <div class="film-detail"><h3 class="film-name"><a href="{{$movie->getUrl()}}" title="{{$movie->name}}">{{$movie->name}}</a></h3></div>
</div>
