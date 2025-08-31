@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4  ">➕ Ajouter un paiement</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('payments.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="student_id" class="form-label">Étudiant</label>
            <select class="form-control" id="student_id" name="student_id" required>
                <option value="">Sélectionner un étudiant</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="month" class="form-label">Mois</label>
            <input type="month" class="form-control" id="month" name="month" required value="{{ date('Y-m') }}">
        </div>
        <div class="mb-3">
            <label for="assurance" class="form-label">Assurance</label>
                 <select name="assurance" id="belt" class="form-control" required>
                @foreach($assurance as $row)
                <option value="{{$row}}">{{$row}}</option>
                @endforeach
            </select>

    

        <button type="submit" class="btn btn-success">💾 Enregistrer</button>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
</div>
@endsection