@extends('layouts.app')

@section('title', 'Lumenveil Salon')
@section('meta_description', 'Austin cuts, color, and blowouts with formula notes on every ticket — so your next visit starts from what worked, not a guess in the chair.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenveil<br>Salon</h1>
        <p>Austin cuts, color, and blowouts with formula notes on every ticket — so your next visit starts from what worked, not a guess in the chair.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a salon visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse salon services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenveil handles cuts, color, balayage, blowouts, bridal styling, and scalp treatments for Austin clients who want clear consults and calm chairs.</p>
        <div class="grid-3">
            @foreach([
                ['cut-style','Cut & Style','Consultation-led cuts with lasting shape.','https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1600&q=80'],
                ['color-service','Color Service','Formulas saved for every touch-up.','https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1600&q=80'],
                ['balayage-highlights','Balayage / Highlights','Hand-painted light with soft grow-out.','https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Austin books Lumenveil</h2>
        <p class="lede">Stylists who treat formulas, timing, and retail recommendations as part of the craft — tracked in one ops stack.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Formula memory</h3>
                <p>Color recipes stay on the client record so touch-ups match last season.</p>
            </div>
            <div class="panel">
                <h3>On-time chairs</h3>
                <p>Appointments are paced for real processing times — not wishful double-booking.</p>
            </div>
            <div class="panel">
                <h3>ERP-run floor</h3>
                <p>Retail, tickets, and stylist schedules live in Filament for the front desk.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenveil ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Open tickets</div>
                    <div class="metric"><strong>$68k</strong> Month book</div>
                    <div class="metric"><strong>210</strong> Color SKUs</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
