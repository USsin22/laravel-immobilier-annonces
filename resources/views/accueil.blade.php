@extends('layouts.app')

@section('hero')
    <div class="hero-banner">
        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1200&q=80" alt="Bannière école">
        <div class="hero-text">Le chemin vers l'excellence</div>
    </div>
@endsection

@section('content')
    <div class="text-center mb-4">
        <h4 class="fw-bold">Présentation de l'école la plume</h4>
        <p class="text-muted">
            Lorem ipsum dolor sit, amet consectetur adipisicing elit. Laboriosam nihil dicta vero
            atque ipsam, ut nam pariatur voluptatum hic optio error dolores aliquid, consectetur eius
            quidem, praesentium volupate delectus earum!
        </p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <x-article image="https://images.unsplash.com/photo-1472162072942-cd5147eb3902?w=400&q=80"
                titre="Première activité"
                texte="Lorem ipsum dolor sit, amet consectetur adipisicing elit. Laboriosam nihil dicta vero..."
                url="#" />
        </div>
        <div class="col-md-4">
            <x-article image="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=400&q=80"
                titre="Deuxième activité"
                texte="Lorem ipsum dolor sit, amet consectetur adipisicing elit. Laboriosam nihil dicta vero..."
                url="#" />
        </div>
        <div class="col-md-4">
            <x-article image="https://images.unsplash.com/photo-1513258496099-48168024aec0?w=400&q=80"
                titre="Troisième activité"
                texte="Lorem ipsum dolor sit, amet consectetur adipisicing elit. Laboriosam nihil dicta vero..."
                url="#" />
        </div>
    </div>
@endsection
