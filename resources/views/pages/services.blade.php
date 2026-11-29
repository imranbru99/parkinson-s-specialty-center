@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stepvera runs movement-disorder consults, gait lab assessments, DBS programming follow-ups, medication titration clinics, physical/speech therapy coordination, and caregiver education across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['movement-disorder-consult','Movement-Disorder Consult','https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?auto=format&fit=crop&w=1600&q=80'],
                ['gait-lab-assessment','Gait Lab Assessment','https://images.unsplash.com/photo-1551836022-deb4988cc6c0?auto=format&fit=crop&w=1600&q=80'],
                ['dbs-programming-follow-up','DBS Programming Follow-up','https://images.unsplash.com/photo-1576091160550-2173dba07ef5?auto=format&fit=crop&w=1600&q=80'],
                ['medication-titration-clinic','Medication Titration Clinic','https://images.unsplash.com/photo-1551288049-bebda4e38f72?auto=format&fit=crop&w=1600&q=80'],
                ['pt-speech-coord','PT / Speech Coord','https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80'],
                ['caregiver-education-visit','Caregiver Education Visit','https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1600&q=80'],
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
