@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nioharbor offers Marine Science Skills Diagnostic, Ocean Data Coaching, Marine Survey Review Block, Dona Paula Lab Studio, Graduate Marine Science Cohort, and Institute Director Progress Review across Goa, Panaji, Vasco, Margao & Konkan Coast.</p>
        <div class="grid-3">
            @foreach([
                ['marine-science-skills-diagnostic','Marine Science Skills Diagnostic','https://images.unsplash.com/photo-1544551763-77f43693d310?auto=format&fit=crop&w=1600&q=80'],
                ['ocean-data-coaching','Ocean Data Coaching','https://images.unsplash.com/photo-1505142468614-3597a6c3163b?auto=format&fit=crop&w=1600&q=80'],
                ['marine-survey-review-block','Marine Survey Review Block','https://images.unsplash.com/photo-1559827260-4313c8078892?auto=format&fit=crop&w=1600&q=80'],
                ['dona-paula-lab-studio','Dona Paula Lab Studio','https://images.unsplash.com/photo-1540206390-9481c89a1f8f?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-marine-science-cohort','Graduate Marine Science Cohort','https://images.unsplash.com/photo-1493240634651-382db7e4564e?auto=format&fit=crop&w=1600&q=80'],
                ['institute-director-progress-review','Institute Director Progress Review','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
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
