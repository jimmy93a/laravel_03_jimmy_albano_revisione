<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Blog di Jimmy</title>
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
                    <a class="nav-link active" aria-current="page" href="{{route('homepage')}}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('about-us')}}">About Us</a>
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

<header>
    <div class="container-fluid min-vh-100 bgimage">
        <div class="row h-100 justify-content-center align-items-center">
            <div class="row col-12 col-md-6">
                <div class="col-12 mb-2">
                    <h1 class="display-1 fw-bold">Impara. Cresci. <br> Realizza <span class="orange-text">i tuoi progetti</span></h1>
                </div>
                <div class="col-12 mb-2">
                    <p>Il blog dedicato ai corsi, tutorial e risorse per imparare nel mondo del 3D, dello sviluppo web e molto altro.</p>
                </div>
                <div class="col-6 col-md-3 card_logo_custom_empty mb-2 text-center">
                    <i class="fa-solid fa-cube fa-3x my-3"></i>
                    <h3>3D & <br>Design</h3>
                </div>
                <div class="col-6 col-md-3  card_logo_custom mb-2 text-center">
                    <i class="fa-solid fa-code fa-3x my-3"></i>
                    <h3>Sviluppo <br> Web</h3>
                </div>
                <div class="col-6 col-md-3 card_logo_custom mb-2 text-center">
                    <i class="fa-solid fa-shield-halved fa-3x my-3"></i>
                    <h3>Cyber<br>  Security</h3>
                </div>
                <div class="col-6 col-md-3 card_logo_custom mb-2 text-center">
                    <i class="fa-brands fa-youtube fa-3x my-3"></i>
                    <h3>Video Editing <br> e Social</h3>
                </div>
                <div class="col-12">
                    <button class="btn-custom">
                        Scopri il mio Blog <i class="fa-solid fa-arrow-right-long"></i>
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-6 d-flex align-items-end justify-content-center h-100">
                <img src="/img/foto_uff.webp" alt="Immagine profilo di Jimmy Albano" class="img-fluid imgProfilo">
            </div>
        </div>
    </div>
</header>

<script src="https://kit.fontawesome.com/e4cb2a72fc.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>