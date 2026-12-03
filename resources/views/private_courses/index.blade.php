@extends('layouts.master')

@section('title', 'Cours particuliers')

@section('content')
<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-8">
            <h4>Cours particuliers</h4>
            <p class="text-muted">Suivi des cours, des séances et des paiements.</p>
        </div>

        <div class="col-md-4 text-right">
            @if(in_array(Auth::user()->user_type, ['admin', 'super_admin', 'accountant']))
                <a href="{{ route('private-courses.create') }}" class="btn btn-primary">
                    <i class="icon-plus"></i> Nouveau cours
                </a>
            @endif
        </div>
    </div>

    

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Élève</th>
                        <th>Matière</th>
                        <th>Enseignant</th>
                        <th>Tarification</th>
                        <th>Statut</th>
                        <th class="text-center">Détails</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ optional($course->student)->name }}</td>

                            <td>{{ $course->subject }}</td>

                            <td>{{ optional($course->teacher)->name }}</td>

                            <td>
                                @if($course->pricing_type === 'fixed')
                                    Prix fixe :
                                    {{ number_format($course->total_price, 2) }}
                                @else
                                    Tarif horaire :
                                    {{ number_format($course->hourly_rate, 2) }} / heure
                                @endif
                            </td>

                            <td>
                                @if($course->status === 'active')
                                    <span class="badge badge-success">Actif</span>
                                @elseif($course->status === 'completed')
                                    <span class="badge badge-primary">Terminé</span>
                                @else
                                    <span class="badge badge-secondary">Annulé</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('private-courses.show', $course->id) }}"
                                   class="btn btn-sm btn-info">
                                    Voir les détails
                                </a>
                            </td>
                            <td class="text-center">
                                @if(in_array(Auth::user()->user_type, ['admin', 'super_admin', 'accountant', 'teacher']))
                                    <form action="{{ route('private-courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours particulier ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Supprimer
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Aucun cours particulier trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $courses->links() }}
            </div>
        </div>
    </div>

</div>
@endsection