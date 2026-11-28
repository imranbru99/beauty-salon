@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenveil handles cuts, color, balayage, blowouts, bridal styling, and scalp treatments for Austin clients who want clear consults and calm chairs.</p>
        <div class="grid-3">
            @foreach([
                ['cut-style','Cut & Style','https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1600&q=80'],
                ['color-service','Color Service','https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1600&q=80'],
                ['balayage-highlights','Balayage / Highlights','https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80'],
                ['blowout','Blowout','https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?auto=format&fit=crop&w=1600&q=80'],
                ['bridal-styling','Bridal Styling','https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?auto=format&fit=crop&w=1600&q=80'],
                ['scalp-treatment','Scalp Treatment','https://images.unsplash.com/photo-1634449577210-349e3c37b7c4?auto=format&fit=crop&w=1600&q=80'],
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
