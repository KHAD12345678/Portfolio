@extends('layouts.app')

@section('content')

<h1 class="mb-4 text-center">Mes Compétences Techniques</h1>
<p class="subtitle">
Développeuse Full Stack passionnée par la création de sites web modernes.
</p>

<p class="text-center">
<div class="skills-section">
  
  <div class="skill-category frontend">
    <h3>Frontend</h3>
    <div class="skills">
      <span>HTML</span>
      <span>CSS / Bootstrap</span>
      <span>JavaScript</span>
      <span>React</span>
    </div>
  </div>

  <div class="skill-category backend">
    <h3>Backend</h3>
    <div class="skills">
      <span>PHP</span>
      <span>Laravel</span>
    </div>
  </div>

  <div class="skill-category database">
    <h3>Databases</h3>
    <div class="skills">
      <span>MySQL</span>
      <span>MongoDB</span>
    </div>
  </div>

</div>

</p>

<style>
.skills-section {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  padding: 40px;
}

.skill-category {
  background: #1e1e2f;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  transition: 0.3s;
}

.skill-category:hover {
  transform: translateY(-5px);
}

.skill-category h3 {
  margin-bottom: 15px;
  color: white;
}

.skills span {
  display: inline-block;
  margin: 5px;
  padding: 8px 14px;
  border-radius: 20px;
  font-size: 14px;
  background: #2d2d44;
  color: white;
  transition: 0.3s;
}

.skills span:hover {
  background: #4e73df;
}

/* Colors for each category */
.frontend h3 {
  color: #00c9a7;
}

.backend h3 {
  color: #ff6f61;
}

.database h3 {
  color: #f9a826;
}

.subtitle{
 text-align:center;    
 font-size:14px;         
 margin-top:-12px;      
 color:#999;  
 letter-spacing: 1px;          
}

</style>

@endsection