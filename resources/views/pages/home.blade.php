@extends('layouts.app')

@section('title', 'Plieline Barre Studio')
@section('meta_description', 'Classical-inspired barre, posture clinics, and sculpt series with reserved bar spots Portland members can trust — packs and props tracked so classes never run short on balls or bands.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Plieline<br>Barre Studio</h1>
        <p>Classical-inspired barre, posture clinics, and sculpt series with reserved bar spots Portland members can trust — packs and props tracked so classes never run short on balls or bands.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a barre class</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Compare class series</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Plieline teaches classic barre, sculpt series, posture clinics, prenatal-friendly modifications, class packs, and private form sessions across Portland metro.</p>
        <div class="grid-3">
            @foreach([
                ['classic-barre','Classic Barre','Plies and pulses with reserved bar spots.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['sculpt-series','Sculpt Series','6-week progressive themes.','https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80'],
                ['posture-clinic','Posture Clinic','Alignment focus for desk bodies.','https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland chooses Plieline</h2>
        <p class="lede">Instructors who publish form cues and bar maps before the playlist starts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Reserved bar spots</h3>
                <p>Every booking locks a numbered barre position.</p>
            </div>
            <div class="panel">
                <h3>Prop inventory</h3>
                <p>Balls, bands, and weights stage against class size.</p>
            </div>
            <div class="panel">
                <h3>ERP-run memberships</h3>
                <p>Packs, series, and invoices sit next to the schedule.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Plieline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Weekly classes</div>
                    <div class="metric"><strong>$72k</strong> Pipeline</div>
                    <div class="metric"><strong>40</strong> Bar spots</div>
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
