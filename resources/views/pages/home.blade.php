@extends('layouts.app')

@section('title', 'Brightgroove Hygiene Studio')
@section('meta_description', 'Independent hygiene visits with perio maintenance, sealants, and home-care coaching — charts, recalls, and invoices stay on one ERP patient record.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Brightgroove<br>Hygiene Studio</h1>
        <p>Independent hygiene visits with perio maintenance, sealants, and home-care coaching — charts, recalls, and invoices stay on one ERP patient record.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a hygiene visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View hygiene services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightgroove provides preventive cleanings, periodontal maintenance, fluoride and sealants, whitening trays, home-care coaching, and collaborative dentist referrals across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['preventive-cleaning','Preventive Cleaning','Unhurried prophy visits with coaching notes.','https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80'],
                ['periodontal-maintenance','Periodontal Maintenance','Perio recalls with pocket-focused plans.','https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80'],
                ['home-care-coaching','Home-Care Coaching','Technique plans patients can keep between visits.','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why patients choose Brightgroove</h2>
        <p class="lede">A hygienist-led studio that treats periodontal maintenance and coaching as the main event — not a rushed add-on.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Unhurried visits</h3>
                <p>Appointment lengths match perio needs, not a packed restorative board.</p>
            </div>
            <div class="panel">
                <h3>Clear coaching</h3>
                <p>Home-care plans patients can actually follow between recalls.</p>
            </div>
            <div class="panel">
                <h3>ERP-run recalls</h3>
                <p>Charts, products, and invoices sync so reappointments do not vanish.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Brightgroove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Open visits</div>
                    <div class="metric"><strong>$78k</strong> Pipeline</div>
                    <div class="metric"><strong>96</strong> Recall due</div>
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
