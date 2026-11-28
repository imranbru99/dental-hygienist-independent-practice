@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightgroove provides preventive cleanings, periodontal maintenance, fluoride and sealants, whitening trays, home-care coaching, and collaborative dentist referrals across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['preventive-cleaning','Preventive Cleaning','https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80'],
                ['periodontal-maintenance','Periodontal Maintenance','https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80'],
                ['fluoride-sealants','Fluoride & Sealants','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['whitening-tray-fit','Whitening Tray Fit','https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1600&q=80'],
                ['home-care-coaching','Home-Care Coaching','https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80'],
                ['collaborative-referral','Collaborative Referral','https://images.unsplash.com/photo-1629909615040-9b0b4c0c8b8a?auto=format&fit=crop&w=1600&q=80'],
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
