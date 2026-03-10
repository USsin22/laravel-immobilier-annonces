{{-- Composant Article --}}
{{-- Paramètres : $image, $titre, $texte, $url --}}

<div class="card h-100 border-0 shadow-sm text-center" style="max-width: 280px; margin: auto;">
    <img src="{{ $image }}" class="card-img-top"
         alt="{{ $titre }}" style="height: 180px; object-fit: cover;">
    <div class="card-body text-start">
        <h6 class="card-title fw-bold">{{ $titre }}</h6>
        <p class="card-text" style="font-size: 0.85rem;">{{ $texte }}</p>
        <a href="{{ $url }}" class="btn btn-primary btn-sm">Lire la suite</a>
    </div>
</div>
