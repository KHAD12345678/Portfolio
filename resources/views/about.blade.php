@extends('layouts.app')

@section('content')



<div class="row align-items-center">

    <div class="col-md-4 text-center mb-3">
        <img src="{{ asset('images/Profile.png') }}" class="img-fluid rounded-circle" alt="Profil de Khadija" style="max-width:200px;">
    </div>

   
    <section id="about" class="py-5">
    <div class="container">

        <h2 class="text-uppercase mb-4" style="color: #f4c20d; font-size: 32px; font-weight: 700;">
            À propos de moi
        </h2>

        <p class="mb-3" style="color: #d3d3d3; font-size: 18px; line-height: 1.8;">
            Je suis une développeuse Full-Stack,
            Je conçois et développe des applications web modernes, sécurisées et performantes
            avec une architecture solide et un code propre.
        </p>

        <p class="mb-3" style="color: #d3d3d3; font-size: 18px; line-height: 1.8;">
            Ce portfolio a été entièrement développé avec Laravel (Blade, MVC, Routing),
            démontrant ma maîtrise du framework et ma capacité à créer des solutions web
            professionnelles de A à Z.
        </p>

        <p style="color: #d3d3d3; font-size: 18px; line-height: 1.8;">
            Passionnée, organisée et motivée, je suis constamment à la recherche de nouvelles
            compétences pour améliorer la qualité et l’efficacité de mes projets.
        </p>

    </div>
</section>
    <a href="/CV KHADIJA GOUGOU.docx" class="btn btn-warning mt-3" target="_blank">
Télécharger mon CV
</a>
</div>

<style>

@endsection