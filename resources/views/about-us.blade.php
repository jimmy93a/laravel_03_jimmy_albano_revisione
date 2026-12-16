<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>About Us</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<link rel="stylesheet" href="/style.css">
</head>
<body>


<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{route('homepage')}}"><img src="/img/cap_bianco.png" alt="Logo del blog" class="custom-logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{route('homepage')}}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{route('about-us')}}">About Us</a>
                </li>
                 <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        I miei articoli
                        </a>
                        <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{route('services')}}">Tutti i miei articoli</a></li>
                        </ul>
                    </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('contacts')}}">Contacts</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
    

<div class="container-fluid min-vh-100 bgimage">
    <div class="row justify-content-center align-items-center h-100">
        <div class="col-12">
            <h1 class="text-center display-1 m-5 fw-bold">Chi sono</h1>
        </div>
        <div class="col-12 col-md-6 mb-5 px-5">
            <p class="mb-2">Ho 33 anni e negli ultimi 5 ho passato tantissimo tempo a formarmi e a seguire corsi su tutto ciò che mi appassiona: tecnologia, computer, modellazione 3D, stampa 3D (un amore infinito!), programmazione e tanto altro.</p>
        
            <p class="mb-2">Ho sempre avuto una gran voglia di imparare, ma spesso mi sono fermato ai corsi, senza riuscire a mettere davvero in pratica quello che avevo imparato.</p>

            <p class="mb-2">Adesso, però, è arrivato il momento di cambiare! Con questo blog voglio mettermi alla prova, realizzare progetti, condividere le mie esperienze e raccontare il mio percorso.</p>

            <p class="mb-2">Ma vorrei anche essere d'aiuto a chi, come me, non ha ancora trovato la propria strada e cerca di capire quale percorso intraprendere, evitando corsi inutili, truffe e sprechi di tempo e denaro.</p>

            <p class="mb-2">Perché imparare è bellissimo, ma adesso è arrivato il momento di passare all'azione!</p>
        </div>
        <div class="col-12 col-md-6">
            <img src="/img/foto_uff.webp" alt="Immagine profilo di Jimmy Albano" class="img-fluid imgProfilo">
        </div>
    </div>
</div>

<section>
    <div class="container userHeight">
        <div class="row h-100 justify-content-around align-items-center">
            <div class="col-12">
                <h2 class="text-center display-3 m-5 fw-bold white-text" >I professori che mi hanno formato</h2>
            </div>
            @foreach ($teachers as $teacher)
                <div class="col-12 col-md-4 mb-3">
                    <div class="card" style="width: 18rem;">
                        <div class="card-body text-center">
                            <h5 class="card-title m-2">{{$teacher['name']}} {{$teacher['surname']}}</h5>
                            <h6 class="card-subtitle m-2 white-text">{{$teacher['role']}}</h6>
                            <a href="{{route('aboutUsTeacherDetails', ['id' => $teacher['id']])}}" class="card-link m-2">Leggi di più</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script src="https://kit.fontawesome.com/e4cb2a72fc.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>