@extends('layouts.app')

@section('content')

<h1 class="text-center mb-5">Mes Projets</h1>

<div  class="projects-container">

    <!-- Projet 1 -->
    <div  class="project-card">
        <div class="card bg-dark text-white h-100 shadow">
            <img src="{{ asset('images/ecommerce2.png') }}" class="card-img-top" style="height:200px; object-fit:cover;">
            <div class="card-body">
                <h4>Application E-commerce</h4>
                <p>Site e-commerce développé avec Laravel : produits, panier, commandes et interface moderne.</p>
                <a href="https://github.com/KHAD12345678/e-commerce-app" target="_blank" class="btn btn-warning">Voir GitHub</a>
            </div>
        </div>
    </div>

    <!-- Projet 2 -->
    <div  class="project-card">
        <div class="card bg-dark text-white h-100 shadow">
            <img src="{{ asset('images/ecommerce1.png') }}" class="card-img-top" style="height:200px; object-fit:cover;">
            <div class="card-body">
                <h4>Site E-commerce</h4>
                <p>Site e-commerce avec Laravel et base de données produits et commandes.</p>
                <a href="https://github.com/KHAD12345678/E-Commerce" target="_blank" class="btn btn-warning">Voir GitHub</a>
            </div>
        </div>
    </div>

</div>
<style>
    .project-card{
 background:#1c1c1c;
 padding:25px;
 border-radius:20px;
 width:320px;
 box-shadow:0 0 20px rgba(0,0,0,0.6);
 transition:0.3s;
}

.project-card:hover{
 transform:translateY(-10px);
 box-shadow:0 0 30px rgba(255,200,0,0.4);
}
.projects-container{
 display:flex;
 justify-content:center;
 gap:40px;
 flex-wrap:wrap;
 margin-top:40px;
}
</style>

@endsection