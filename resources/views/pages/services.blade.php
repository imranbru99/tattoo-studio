@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inkstitch handles custom design consults, fine-line tattoos, blackwork, color pieces, touch-ups, and cover-up planning for Portland clients who want intentional permanence.</p>
        <div class="grid-3">
            @foreach([
                ['design-consult','Design Consult','https://images.unsplash.com/photo-1562962230-16e4623e36ed?auto=format&fit=crop&w=1600&q=80'],
                ['fine-line-tattoo','Fine-Line Tattoo','https://images.unsplash.com/photo-1590245611991-59c0dd2fdedf?auto=format&fit=crop&w=1600&q=80'],
                ['blackwork-session','Blackwork Session','https://images.unsplash.com/photo-1611501275019-9b5cda352bdd?auto=format&fit=crop&w=1600&q=80'],
                ['color-piece','Color Piece','https://images.unsplash.com/photo-1611162616475-46b635cb495f?auto=format&fit=crop&w=1600&q=80'],
                ['healed-touch-up','Healed Touch-Up','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['cover-up-planning','Cover-Up Planning','https://images.unsplash.com/photo-1568515387631-8b650bbcdb90?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
