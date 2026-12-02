@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Diplomacwell offers Diplomacy Skills Diagnostic, Negotiation Analytics Coaching, Protocol Literacy Block, E St Embassy Skills Lab, Diplomatic Trainee Cohort, and Dean Progress Review across Arlington, Pentagon City, Rosslyn, Alexandria & Northern Virginia.</p>
        <div class="grid-3">
            @foreach([
                ['diplomacy-skills-diagnostic','Diplomacy Skills Diagnostic','https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1600&q=80'],
                ['negotiation-analytics-coaching','Negotiation Analytics Coaching','https://images.unsplash.com/photo-1573497013632-00c7dfda49ee?auto=format&fit=crop&w=1600&q=80'],
                ['protocol-literacy-block','Protocol Literacy Block','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['e-st-embassy-skills-lab','E St Embassy Skills Lab','https://images.unsplash.com/photo-1516321498417-b88ed373cc6b?auto=format&fit=crop&w=1600&q=80'],
                ['diplomatic-trainee-cohort','Diplomatic Trainee Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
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
