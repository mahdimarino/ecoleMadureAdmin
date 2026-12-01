@extends('layouts.master')

@section('title', 'Détails du cours particulier')

@section('content')
<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-8">
            <h4>Cours particulier : {{ $course->subject }}</h4>
            <p class="text-muted">
                Suivi des séances et des paiements.
            </p>
        </div>

        <div class="col-md-4 text-right">
            <a href="{{ route('private-courses.index') }}" class="btn btn-secondary">
                Retour aux cours
            </a>
        </div>
    </div>

   

    {{-- Course Information --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Informations générales</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>Élève :</strong>
                    {{ optional($course->student)->name }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Enseignant :</strong>
                    {{ optional($course->teacher)->name }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Matière :</strong>
                    {{ $course->subject }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Type de tarification :</strong>

                    @if($course->pricing_type === 'fixed')
                        Prix fixe
                    @else
                        Tarif horaire
                    @endif
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Date de début :</strong>
                    {{ $course->start_date ? \Carbon\Carbon::parse($course->start_date)->format('d/m/Y') : '-' }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Date de fin :</strong>
                    {{ $course->end_date ? \Carbon\Carbon::parse($course->end_date)->format('d/m/Y') : '-' }}
                </div>

                <div class="col-md-12 mb-3">
                    <strong>Description :</strong>
                    {{ $course->description ?: '-' }}
                </div>

                <div class="col-md-12">
                    <strong>Remarques :</strong>
                    {{ $course->remarks ?: '-' }}
                </div>

            </div>
        </div>
    </div>

    {{-- Financial Summary --}}
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Coût total</h6>
                    <h4>{{ number_format($course->course_cost, 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Montant payé</h6>
                    <h4 class="text-success">
                        {{ number_format($course->total_paid, 2) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Reste à payer</h6>
                    <h4 class="text-danger">
                        {{ number_format($course->remaining_balance, 2) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Heures effectuées</h6>
                    <h4>{{ number_format($course->completed_hours, 2) }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Pricing Details --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Détails de la tarification</h5>
        </div>

        <div class="card-body">
            @if($course->pricing_type === 'fixed')
                <p>
                    <strong>Prix convenu :</strong>
                    {{ number_format($course->total_price, 2) }}
                </p>
            @else
                <p>
                    <strong>Tarif par heure :</strong>
                    {{ number_format($course->hourly_rate, 2) }}
                </p>

                <p>
                    <strong>Heures effectuées :</strong>
                    {{ number_format($course->completed_hours, 2) }}
                </p>

                <p>
                    <strong>Calcul :</strong>
                    {{ number_format($course->completed_hours, 2) }}
                    ×
                    {{ number_format($course->hourly_rate, 2) }}
                    =
                    {{ number_format($course->course_cost, 2) }}
                </p>
            @endif

            <small class="text-muted">
                Pour les cours facturés à l'heure, seules les séances terminées
                sont prises en compte dans le calcul.
            </small>
        </div>
    </div>

    {{-- Sessions --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Historique des séances</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Durée</th>
                        <th>Enseignant</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Remarques</th>

                        @if(in_array(Auth::user()->user_type, ['admin', 'super_admin', 'accountant', 'teacher']))
                            <th>Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($course->sessions as $session)
                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($session->session_date)->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ number_format($session->duration_minutes / 60, 2) }} h
                            </td>

                            <td>
                                {{ optional($session->teacher)->name }}
                            </td>

                            <td>
                                {{ $session->course_type === 'online' ? 'En ligne' : 'Présentiel' }}
                            </td>

                            <td>
                                @if($session->status === 'completed')
                                    <span class="badge badge-success">Terminée</span>
                                @elseif($session->status === 'cancelled')
                                    <span class="badge badge-danger">Annulée</span>
                                @else
                                    <span class="badge badge-warning">Programmée</span>
                                @endif
                            </td>

                            <td>{{ $session->remarks ?: '-' }}</td>

                            @if(in_array(Auth::user()->user_type, ['admin', 'super_admin', 'accountant', 'teacher']))
                                <td>
                                    <form method="POST"
                                          action="{{ route('private-courses.sessions.update', $session->id) }}">

                                        @csrf
                                        @method('PUT')

                                        <select name="status"
                                                class="form-control form-control-sm mb-2"
                                                required>
                                            <option value="scheduled"
                                                {{ $session->status === 'scheduled' ? 'selected' : '' }}>
                                                Programmée
                                            </option>

                                            <option value="completed"
                                                {{ $session->status === 'completed' ? 'selected' : '' }}>
                                                Terminée
                                            </option>

                                            <option value="cancelled"
                                                {{ $session->status === 'cancelled' ? 'selected' : '' }}>
                                                Annulée
                                            </option>
                                        </select>

                                        <input type="text"
                                               name="remarks"
                                               class="form-control form-control-sm mb-2"
                                               value="{{ $session->remarks }}"
                                               placeholder="Remarques">

                                        <button type="submit" class="btn btn-sm btn-primary">
                                            Enregistrer
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Aucune séance enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    {{-- Add Session --}}
    @if(in_array(Auth::user()->user_type, ['admin', 'super_admin', 'accountant', 'teacher']))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Ajouter une séance</h5>
            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('private-courses.sessions.store', $course->id) }}">

                    @csrf

                    <div class="row">

                        <div class="col-md-4 form-group">
                            <label>Date et heure</label>

                            <input type="datetime-local"
                                   name="session_date"
                                   class="form-control"
                                   value="{{ old('session_date') }}"
                                   required>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Durée (minutes)</label>

                            <input type="number"
                                   name="duration_minutes"
                                   class="form-control"
                                   min="1"
                                   max="1440"
                                   value="{{ old('duration_minutes', 120) }}"
                                   required>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Type de cours</label>

                            <select name="course_type" class="form-control" required>
                                <option value="in_person">Présentiel</option>
                                <option value="online">En ligne</option>
                            </select>
                        </div>

                        <div class="col-md-12 form-group">
                            <label>Remarques</label>

                            <textarea name="remarks"
                                      class="form-control"
                                      rows="2">{{ old('remarks') }}</textarea>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        Ajouter la séance
                    </button>

                </form>

            </div>
        </div>
    @endif

    {{-- Payments --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Historique des paiements</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Date du paiement</th>
                        <th>Montant</th>
                        <th>Méthode</th>
                        <th>Enregistré par</th>
                        <th>Notes</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($course->payments as $payment)
                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y') }}
                            </td>

                            <td>{{ number_format($payment->amount, 2) }}</td>

                            <td>{{ $payment->payment_method ?: '-' }}</td>

                            <td>{{ optional($payment->recorder)->name }}</td>

                            <td>{{ $payment->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Aucun paiement enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    {{-- Add Payment --}}
    @if(in_array(Auth::user()->user_type, ['admin', 'super_admin', 'accountant']))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Enregistrer un paiement</h5>
            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('private-courses.payments.store', $course->id) }}">

                    @csrf

                    <div class="row">

                        <div class="col-md-4 form-group">
                            <label>Montant</label>

                            <input type="number"
                                   name="amount"
                                   class="form-control"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('amount') }}"
                                   required>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Date du paiement</label>

                            <input type="date"
                                   name="paid_at"
                                   class="form-control"
                                   value="{{ old('paid_at', date('Y-m-d')) }}"
                                   required>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Méthode de paiement</label>

                            <select name="payment_method" class="form-control">
                                <option value="">Sélectionner</option>
                                <option value="cash">Espèces</option>
                                <option value="bank_transfer">Virement bancaire</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>

                        <div class="col-md-12 form-group">
                            <label>Notes</label>

                            <textarea name="notes"
                                      class="form-control"
                                      rows="2">{{ old('notes') }}</textarea>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success">
                        Enregistrer le paiement
                    </button>

                </form>

            </div>
        </div>
    @endif

</div>
@endsection