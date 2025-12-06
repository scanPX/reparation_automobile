<div>

<nav class="navbar navbar-expand-lg navbar-light bg-light  opacity-75">
  <a class="navbar-brand fw-bold mx-4" href="{{ route('accueil') }}">MOTORA</a>
  <div class="navbar-collapse justify-content-end">
    <ul class="navbar-nav mx-4">
      <li class="nav-item mx-3">
        <a class="nav-link active" href="{{ route('accueil') }}">ACCUEIL</a>
      </li>
      <li class="nav-item mx-3">
        <a class="nav-link" href="{{ route('about') }}">À PROPOS</a>
      </li>
      <li class="nav-item mx-3">
        <a class="nav-link" href="{{ route('services') }}">SERVICES</a>
      </li>
      <li class="nav-item mx-3">
        <a class="nav-link" href="{{ route('why_us') }}">POURQUOI-NOUS</a>
      </li>

      <div class="nav-item dropdown mx-3">
        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          NOUS CONTACTER
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="{{ route('rendez_vous') }}">RENDEZ-VOUS</a></li>
          <li><a class="dropdown-item" href="{{ route('avis') }}">AVIS</a></li>
        </ul>
      </div>
    </ul> 
  </div>
</nav>

</div>
