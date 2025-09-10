@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4  " >💳 Liste des paiements</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('payments.create') }}" class="btn btn-primary mb-3">➕ Ajouter un paiement</a>
    <a href="{{ route('payments.unpaid') }}" class="btn btn-warning mb-3">📉 Voir les impayés</a>
    <a href="{{ route('students.index') }}" class="btn btn-warning mb-3">📉 Voir les étudiants</a>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Étudiant</th>
                <th>Montant</th>
                <th>Mois</th>
                <th>Status</th>
                <th>Assurance</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $index=> $payment)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $payment->student->first_name }} {{ $payment->student->last_name }}</td>
                <td>{{ $payment->amount }}</td>
                <td>{{ $payment->month }}</td>
                <td>{{ $payment->status}}</td>
                <td>{{ $payment->assurance }}</td>
                <td>
 <a href="{{ route('payments.edit', $payment->id) }}" class="btn btn-sm btn-warning">✏️ Modifier</a>

                    <form action="{{ route('payments.destroy', $payment->id) }}" method="POST"  style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer ce paiement ?')">🗑️ Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Aucun paiement trouvé</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection