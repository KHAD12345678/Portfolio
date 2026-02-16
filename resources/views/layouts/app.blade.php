<!DOCTYPE html>
<html>
<head>
    <title>Portfolio Khadija</title>

    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body{
            background:#0f0f0f;
            color:white;
            font-family:Arial;
        }
        .navbar{
            background:black;
        }
        .hero{
            padding:100px 0;
            text-align:center;
        }
        .card{
            background:#1c1c1c;
            border:none;
            color:white;
            transition:0.3s;
        }
        .card:hover{
            transform:scale(1.05);
        }
        .card{
    background:#1c1c1c;
    border:none;
    color:white;
    transition:0.3s;
    height: 380px; 
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.card-img-top{
    height: 180px; 
    object-fit: cover;  
}
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/">KHADIJA GOUGOU</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('about') ? 'active' : '' }}" href="/about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('skills') ? 'active' : '' }}" href="/skills">Skills</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('projects') ? 'active' : '' }}" href="/projects">Projects</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="/contact">Contact</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<style>
.navbar-nav .nav-link{
  transition: transform 0.2s, color 0.2s;
}
.navbar-nav .nav-link:hover{
  transform: scale(1.1);
  color: #f1c40f;
}
.navbar-nav .nav-link.active{
  font-weight: bold;
  color: #e67e22 !important;
}
</style>

<div class="container">
@yield('content')
</div>

</body>
</html>