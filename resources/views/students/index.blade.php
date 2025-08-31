@extends('layouts.app')

@section('content')
<div class="container ">
    <h1 class="mb-4 " >📋 Liste des étudiants</h1>

    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">➕ Ajouter un étudiant</a>
    <a href="{{ route('payments.index') }}" class="btn btn-warning mb-3">📉 Voir les payments</a>

<form action="{{route('students.index')}}" method="GET"  class="input-group w-25">
    <input type="text" name="search" class="form-control " value="{{request('search')}}" >
    <button type="submit" class="btn btn-primary">Filter</button>
</form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif


    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de naissance</th>
                <th>Guardian</th>
                <th>Téléphone</th>
                  <th>Image</th>
                <th>Ceinture</th>
              
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
          @if($students->count() > 0)
    @foreach($students as $student)
        <tr>
            <td>{{$student->id }} </td> 
            <td>{{ $student->last_name }}</td>
            <td>{{ $student->first_name }}</td>
            <td>{{ $student->birth_date ? $student->birth_date->format('d/m/Y') : '-' }}</td>
            <td>{{ $student->guardian_name ?? '-' }}</td>
            <td>{{ $student->phone ?? '-' }}</td>
            <td>     @if($student->image)
                    <img src="{{ asset('images/' . $student->image) }}" alt="Photo" width="80">
                @else
                    <span>Aucune photo</span>
                @endif</td>
            <td>{{ $student->belt }}</td>
            <td>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">✏️ Modifier</a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer ?')">🗑️ Supprimer</button>
                </form>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="8" class="text-center">Aucun étudiant trouvé</td>
    </tr>
@endif

        </tbody>
    </table>
    <div class="d-flex justify-content-center">
       {{ $students->links('pagination::bootstrap-5') }}
</div>

@endsection
