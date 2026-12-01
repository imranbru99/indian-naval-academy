@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inawell offers Maritime Skills Diagnostic, Navigation Sciences Coaching, Naval Doctrine Review Block, Ezhimala Lab Studio, Graduate Naval Sciences Cohort, and Superintendent Progress Review across Ezhimala, Kannur, Thalassery, Kozhikode & North Kerala.</p>
        <div class="grid-3">
            @foreach([
                ['maritime-skills-diagnostic','Maritime Skills Diagnostic','https://images.unsplash.com/photo-1567427017940-514a48278001?auto=format&fit=crop&w=1600&q=80'],
                ['navigation-sciences-coaching','Navigation Sciences Coaching','https://images.unsplash.com/photo-1577966543297-9c5a3d0a5c0e?auto=format&fit=crop&w=1600&q=80'],
                ['naval-doctrine-review-block','Naval Doctrine Review Block','https://images.unsplash.com/photo-1439066888297-502e621af49b?auto=format&fit=crop&w=1600&q=80'],
                ['ezhimala-lab-studio','Ezhimala Lab Studio','https://images.unsplash.com/photo-1470071454178-30a27d6ab834?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-naval-sciences-cohort','Graduate Naval Sciences Cohort','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['superintendent-progress-review','Superintendent Progress Review','https://images.unsplash.com/photo-1540959733332-eab4de83b42e?auto=format&fit=crop&w=1600&q=80'],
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
