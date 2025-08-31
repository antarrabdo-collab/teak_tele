@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero d-flex justify-content-center align-items-center" >
        <div class="overlay d-flex justify-content-center align-items-center w-100 h-100" style="background: rgba(0, 0, 0, 0.6);">
            <div class="container text-center text-white">
                <h1 class="display-4 font-weight-bold mb-4">Bienvenue à la gestion des étudiants de Taekwondo!</h1>
                <p class="lead mb-4" style="font-size: 1.25rem; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
                    Gérez les informations des étudiants, leurs paiements et leurs inscriptions.
                </p>
                <a href="{{ route('students.index') }}" class="btn btn-danger btn-lg px-4 py-2">
                    <i class="fas fa-users"></i> Voir les étudiants
                </a>
                <a href="{{ route('payments.index') }}" class="btn btn-primary btn-lg px-4 py-2 mt-2">
                    <i class="fas fa-credit-card"></i> Gérer les paiements
                </a>
            </div>
        </div>
    </section>

    <!-- Student Stats Section -->
  

    <!-- List of Students Section -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="display-4">Gestion des Étudiants</h2>
            <p class="lead mb-4">Accédez à la liste complète des étudiants inscrits et gérez leurs informations.</p>
            <a href="{{ route('students.index') }}" class="btn btn-success btn-lg">
                <i class="fas fa-users"></i> Voir tous les étudiants
            </a>
        </div>
    </section>

@endsection
