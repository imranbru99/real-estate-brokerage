@extends('layouts.app')

@section('title', 'Deedspan Realty')
@section('meta_description', 'Denver brokerage for buyers, sellers, and listing launches — comps, showings, and transaction checklists live in one ERP instead of scattered texts.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Deedspan<br>Realty</h1>
        <p>Denver brokerage for buyers, sellers, and listing launches — comps, showings, and transaction checklists live in one ERP instead of scattered texts.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a strategy call</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse brokerage services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Deedspan offers buyer representation, seller listing, relocation desks, investment property search, transaction coordination, and CMA market briefs across the Denver Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['buyer-representation','Buyer Representation','Tour plans and offer strategy.','https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80'],
                ['seller-listing','Seller Listing','Pricing, prep, and launch desks.','https://images.unsplash.com/photo-1582407947304-fd86f028f716?auto=format&fit=crop&w=1600&q=80'],
                ['transaction-coordination','Transaction Coordination','Inspection-to-close task boards.','https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Front Range clients choose Deedspan</h2>
        <p class="lede">A brokerage that treats listing prep, offer strategy, and closing coordination as one pipeline — not three apps and a sticky note.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Listing readiness desks</h3>
                <p>Photos, repairs, and launch dates sit on one job before the sign goes up.</p>
            </div>
            <div class="panel">
                <h3>Buyer tour boards</h3>
                <p>Showing feedback and offer drafts stay attached to the same client record.</p>
            </div>
            <div class="panel">
                <h3>ERP closing trackers</h3>
                <p>Inspections, appraisal, and wire timelines stay visible to the team.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Deedspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Active deals</div>
                    <div class="metric"><strong>$4.2M</strong> Pipeline</div>
                    <div class="metric"><strong>12</strong> Showings due</div>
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
