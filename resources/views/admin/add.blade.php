@extends('layouts.app')

@section('content')

<h2>Ajouter Projet</h2>

<form method="POST" action="/admin/add">
@csrf

<input type="text" name="title" placeholder="Titre" class="form-control mb-3" required>

<textarea name="description" placeholder="Description" class="form-control mb-3" required></textarea>

<input type="text" name="github" placeholder="GitHub link" class="form-control mb-3">

<button class="btn btn-light">Ajouter</button>

</form>


@endsection