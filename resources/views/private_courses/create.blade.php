@extends('layouts.master')

@section('title', 'Nouveau cours particulier')

@section('content')
<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-8">
            <h4>Nouveau cours particulier</h4>
            <p class="text-muted">Créer un cours individuel pour un élève.</p>
        </div>

        <div class="col-md-4 text-right">
            <a href="{{ route('private-courses.index') }}" class="btn btn-secondary">
                Retour
            </a>
        </div>
    </div>

   

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('private-courses.store') }}">
                @csrf

                <div class="row">

                    <div class="col-md-6 form-group">
                        <label>Élève <span class="text-danger">*</span></label>

                        <select name="student_id" class="form-control" required>
                            <option value="">Sélectionner un élève</option>

                            @foreach($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('student_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Enseignant <span class="text-danger">*</span></label>

                        <select name="teacher_id" class="form-control" required>
                            <option value="">Sélectionner un enseignant</option>

                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('teacher_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Matière <span class="text-danger">*</span></label>

                        <input type="text"
                               name="subject"
                               class="form-control"
                               value="{{ old('subject') }}"
                               placeholder="Ex : Mathématiques"
                               required>

                        @error('subject')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Type de tarification <span class="text-danger">*</span></label>

                        <select name="pricing_type" id="pricing_type" class="form-control" required>
                            <option value="fixed"
                                {{ old('pricing_type', 'fixed') === 'fixed' ? 'selected' : '' }}>
                                Prix fixe
                            </option>

                            <option value="hourly"
                                {{ old('pricing_type') === 'hourly' ? 'selected' : '' }}>
                                Tarif horaire
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6 form-group" id="fixed_price_field">
                        <label>Prix total du cours</label>

                        <input type="number"
                               step="0.01"
                               min="0"
                               name="total_price"
                               class="form-control"
                               value="{{ old('total_price') }}"
                               placeholder="Ex : 3000">

                        @error('total_price')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 form-group" id="hourly_rate_field">
                        <label>Tarif par heure</label>

                        <input type="number"
                               step="0.01"
                               min="0"
                               name="hourly_rate"
                               class="form-control"
                               value="{{ old('hourly_rate') }}"
                               placeholder="Ex : 500">

                        @error('hourly_rate')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Date de début</label>

                        <input type="date"
                               name="start_date"
                               class="form-control"
                               value="{{ old('start_date') }}">

                        @error('start_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Date de fin</label>

                        <input type="date"
                               name="end_date"
                               class="form-control"
                               value="{{ old('end_date') }}">

                        @error('end_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-12 form-group">
                        <label>Description</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-md-12 form-group">
                        <label>Remarques</label>

                        <textarea name="remarks"
                                  class="form-control"
                                  rows="3">{{ old('remarks') }}</textarea>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    Créer le cours
                </button>

                <a href="{{ route('private-courses.index') }}" class="btn btn-secondary">
                    Annuler
                </a>

            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var pricingType = document.getElementById('pricing_type');
    var fixedField = document.getElementById('fixed_price_field');
    var hourlyField = document.getElementById('hourly_rate_field');

    function togglePricingFields() {
        if (pricingType.value === 'fixed') {
            fixedField.style.display = 'block';
            hourlyField.style.display = 'none';
        } else {
            fixedField.style.display = 'none';
            hourlyField.style.display = 'block';
        }
    }

    pricingType.addEventListener('change', togglePricingFields);
    togglePricingFields();
});
</script>
@endsection