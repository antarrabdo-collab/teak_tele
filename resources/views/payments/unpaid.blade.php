@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4  ">📉 Élèves n'ayant pas payé ce mois</h1>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prénom</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
            <tr>
                <td>{{$student->id }} </td> 
                <td>{{ $student->last_name }}</td>
                <td>{{ $student->first_name }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Tous les élèves ont payé ce mois-ci.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <a href="{{ route('payments.index') }}" class="btn btn-secondary">↩️ Retour</a>
</div>
@endsection