@extends('layouts.app')

@section('title', 'Inkstitch Studio')
@section('meta_description', 'Portland custom tattoos with design drafts, deposit tracking, and aftercare that stays on the job record — art that respects permanence.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Inkstitch<br>Studio</h1>
        <p>Portland custom tattoos with design drafts, deposit tracking, and aftercare that stays on the job record — art that respects permanence.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View studio services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inkstitch handles custom design consults, fine-line tattoos, blackwork, color pieces, touch-ups, and cover-up planning for Portland clients who want intentional permanence.</p>
        <div class="grid-3">
            @foreach([
                ['design-consult','Design Consult','Placement and style before any deposit.','https://images.unsplash.com/photo-1562962230-16e4623e36ed?auto=format&fit=crop&w=1600&q=80'],
                ['fine-line-tattoo','Fine-Line Tattoo','Delicate work built to heal clean.','https://images.unsplash.com/photo-1590245611991-59c0dd2fdedf?auto=format&fit=crop&w=1600&q=80'],
                ['cover-up-planning','Cover-Up Planning','Honest assessments before redesign.','https://images.unsplash.com/photo-1611501275019-9b5cda352bdd?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland books Inkstitch</h2>
        <p class="lede">Artists who treat references, placements, and sterile setup as craft — documented from consult to healed photos.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Design first</h3>
                <p>Consults and drafts happen before needle day — no rushed flash pressure.</p>
            </div>
            <div class="panel">
                <h3>Sterile rooms</h3>
                <p>Setup and aftercare guidance are part of every ticket.</p>
            </div>
            <div class="panel">
                <h3>Studio ERP</h3>
                <p>Deposits, sessions, and inventory live in Filament for a clear desk.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Inkstitch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Open sessions</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>64</strong> Ink / supply SKUs</div>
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
