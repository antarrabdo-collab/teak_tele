@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4  ">✏️ Modifier l'étudiant</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST"  enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="first_name" class="form-label">Prénom</label>
            <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name', $student->first_name) }}" required>
        </div>
        <div class="mb-3">
            <label for="last_name" class="form-label">Nom</label>
            <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name', $student->last_name) }}" required>
        </div>
        <div class="mb-3">
            <label for="birth_date" class="form-label">Date de naissance</label>
            <input type="date" name="birth_date" id="birth_date" class="form-control" value="{{ old('birth_date', $student->birth_date? $student->birth_date->format('Y-m-d'):'-') }}">
        </div>
        <div class="mb-3">
            <label for="guardian_name" class="form-label">Nom du parent / tuteur</label>
            <input type="text" name="guardian_name" id="guardian_name" class="form-control" value="{{ old('guardian_name', $student->guardian_name) }}">
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Téléphone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $student->phone) }}">
        </div>

        <div class="mb-3">
            <label for="belt" class="form-label">Ceinture</label>
            <select name="belt" id="belt" class="form-control" required>
                @foreach($belts as $beltOption)
                <option value="{{$beltOption}}" {{$student->belt==$beltOption?'selected' :''}}>{{$beltOption}}</option>
                @endforeach
            </select>
        </div>
            <div class="mb-3">
        <label>Changer la photo :</label>
        <input type="file" name="image" accept="image/*" onchange="previewImage(event)" class="form-control">
        <br>
        <!-- Preview de la nouvelle image -->
        <img id="preview" src="#" style="max-width: 150px; display:none; margin-top:10px;">
    </div>

        <button type="submit" class="btn btn-warning">💾 Modifier</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
    <script>
function previewImage(event) {
    let reader = new FileReader();
    reader.onload = function(){
        let output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = "block";
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
</div>
@endsection
