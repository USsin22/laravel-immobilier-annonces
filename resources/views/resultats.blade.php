@extends('layouts.app')

@section('content')

    <div class="row justify-content-center">
        <div class="col-md-6">

            <h4 class="text-center mb-2">Liste des notes</h4>

            <form action="{{ route('resultats') }}" method="GET" class="d-flex justify-content-center mb-3">
                <input type="text" name="nom" class="form-control me-2" style="max-width: 200px;"
                       placeholder="Entrez un nom" value="{{ request('nom') }}">
                <button type="submit" class="btn btn-secondary btn-sm">Rechercher</button>
            </form>

            <table class="table table-bordered table-sm text-center">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($eleves as $eleve)
                        <tr>
                            <td>{{ $eleve['nom'] }}</td>
                            <td>{{ $eleve['note'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-muted">Aucun résultat trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

@endsection
