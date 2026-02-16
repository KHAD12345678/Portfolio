@extends('layouts.app')

@section('content')

<div class="hero text-center my-5">

    <img src="{{ asset('images/Profile.png') }}" class="rounded-circle mb-3" alt="Profil de Khadija" style="width:120px; height:120px; object-fit:cover;">
    
    <h1 class="display-4 fw-bold">KHADIJA GOUGOU</h1>
    <h3>Développeuse Full-Stack</h3>
    <p>Création de sites web modernes et performants</p>
    <div class="mt-3">
<span class="badge bg-warning text-dark m-1">Laravel</span>
<span class="badge bg-warning text-dark m-1">PHP</span>
<span class="badge bg-warning text-dark m-1">React</span>
<span class="badge bg-warning text-dark m-1">JavaScript</span>
<span class="badge bg-warning text-dark m-1">MongoDB</span>
</div>

   <a href="/projects" class="btn btn-warning btn-lg mt-3 shadow">
Voir mes projets
</a>
</div>
<div class="text-center mt-5">
<h2>Pourquoi moi ?</h2>
<p>Développeuse Full-Stack motivée, rapide à apprendre et prête à travailler immédiatement.</p>
</div>
<style>
.hero img{
    transition: transform 0.4s, box-shadow 0.4s;
}
.hero img:hover{
    transform: scale(1.1);
    box-shadow: 0 0 25px rgba(255,255,255,0.6);
}
</style>
<style>
h1{
    text-shadow: 0 0 10px rgba(255,255,255,0.7),
                 0 0 20px rgba(255,255,255,0.5);
    animation: glow 2s ease-in-out infinite alternate;
}
@keyframes glow{
    from{ text-shadow:0 0 5px #fff;}
    to{ text-shadow:0 0 20px #f1c40f;}
}
</style>

@endsection