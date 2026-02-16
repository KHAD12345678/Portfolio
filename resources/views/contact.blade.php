@extends('layouts.app')

@section('content')

<div class="contact-container">

<h1 class="mb-4">Contactez-moi</h1>

<form method="POST" action="{{ route('contact.send') }}" class="contact-form">
    @csrf
    <input type="text" name="name" placeholder="Nom" required>
    <input type="email" name="email" placeholder="Email" required>
    <textarea name="message" placeholder="Message" required></textarea>
    <button type="submit">Envoyer</button>
</form>

</div>
<style>
.contact-container{
 display:flex;
 flex-direction:column;
 align-items:center;
 justify-content:center;
 min-height:80vh;
 padding:20px;
 background:#111; 
 color:white;
}

.contact-form{
 display:flex;
 flex-direction:column;
 gap:15px;
 width:100%;
 max-width:400px;
}

.contact-form input,
.contact-form textarea{
 padding:12px;
 border-radius:10px;
 border:none;
 outline:none;
 background:#1c1c1c;
 color:white;
 font-size:14px;
}

.contact-form textarea{
 height:120px;
 resize:none;
}

.contact-form button{
 background:#ffc107;
 color:#111;
 padding:12px;
 border:none;
 border-radius:10px;
 font-weight:bold;
 font-size:16px;
 transition:0.3s;
 cursor:pointer;
}

.contact-form button:hover{
 background:#e67e22;
 transform:scale(1.05);
}
</style>

@endsection