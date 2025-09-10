@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4  ">✏️ Modifier le paiement </h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('payments.update', $payment->id) }}" method="POST"  >
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="month" class="form-label">Mois</label>
            <input type="text" name="month" id="month" class="form-control" value="{{ old('month', $payment->month) }}" required>
        </div>
        <div class="mb-3">
         
        <div class="mb-3">
            <label for="assurance" class="form-label">Assurance</label>
            <select name="assurance" id="assurance" class="form-control" required>
                @foreach($assurance as $assuranceOption)
                <option value="{{$assuranceOption}}" {{$payment->assurance==$assuranceOption?'selected' :''}}>{{$assuranceOption}}</option>
                @endforeach
            </select>
        </div>
            

        <button type="submit" class="btn btn-warning">💾 Modifier</button>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
 
</div>
@endsection
