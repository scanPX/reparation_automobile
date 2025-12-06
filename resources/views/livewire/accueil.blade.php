<br><br><br>
<!-- ---------------------premier section---------------------- -->
<div class="circle"></div>

<div class="container">
  <div class="row">
    <div class="col-md-6">
      <!-- Content for the left aside -->
      <aside>
        <h1 class="fw-bolder">Réparation automobile <br> et Entretien</h1> <br>
        <p class="text-break">Chez notre garage de réparation automobile, nous sommes fiers de fournir des services
           de réparation de haute qualité pour tous types de véhicules. Notre équipe expérimentée
           de techniciens qualifiés est prête à diagnostiquer et à résoudre efficacement les
           problèmes mécaniques, électriques et de carrosserie de votre véhicule.</p>
           <a href="{{ route('about') }}" class="btn_accueil"><button type="button" class="btn btn-hover-fade w-25" style="background-color:#FF4500; color:white; height: 50px;">En savoir plus</button></a>
           &nbsp;
           <a href="{{ route('rendez_vous') }}" class="btn_accueil"><button type="button" class="btn btn-secondary btn-hover-fade w-25" style="height: 50px;">Contactez nous</button></a>
      </aside>
    </div>
    <div class="col-md-6">
      <!-- Content for the right image -->
      <img src="images/first-img.png" alt="Image" class="img-fluid">
    </div>
  </div>
</div>


<br><br><br><br><br><br><br>
<!-- --------------------les services--------------------- -->

<h1 class="d-flex justify-content-center fw-bolder">Nos Services</h1>
<br>
<div class="d-flex">
  <div class="w-100 ">
    <div class="d-flex justify-content-evenly row text-center w-100">
      <!-- First Floor -->
      <div class="col-md-3 pt-3 bg-light shadow">
        <div class="element">
          <img src="services_img\s1.png" style="width: 90px; height: 90px;" alt="Image 1">
          <br><br>
          <h4 class="fw-bolder">Reparation mécanique</h4>
          <p>Diagnostic et réparation des problèmes mécaniques tels que les moteurs, les transmissions,etc...</p>
          <a href="{{ route('about') }}" style="display: block; text-decoration: none; color:#FF4500">En savoir plus <i class="bi bi-caret-right"></i></a>
          <br><br>
        </div>
      </div>
      
      <div class="col-md-3 pt-3 bg-light shadow">
        <div class="element">
          <img src="services_img\s2.png" style="width: 90px; height: 90px;" alt="Image 2">
          <br><br>
          <h4 class="fw-bolder">Entretien régulier</h4>
          <p>effectuer des vérifications et des interventions préventives sur votre véhicule.</p>
          <a href="{{ route('about') }}" style="display: block; text-decoration: none; color:#FF4500">En savoir plus <i class="bi bi-caret-right"></i></a>
          <br><br>
        </div>
      </div>

      <div class="col-md-3 pt-3 shadow bg-light">
        <div class="element">
          <img src="services_img\s3.png" style="width: 90px; height: 90px;" alt="Image 3">
          <br><br>
          <h4 class="fw-bolder">Service de pneus</h4>
          <p> Montage, équilibrage et remplacement des pneus, ainsi que la vérification de la pression des pneus.</p>
          <a href="{{ route('about') }}" style="display: block; text-decoration: none; color:#FF4500">En savoir plus <i class="bi bi-caret-right"></i></a> 
          <br><br>
        </div>
      </div>
    </div>
    <br><br>
    <div class="d-flex justify-content-evenly row text-center w-100">
      <!-- Second Floor -->
      <div class="col-md-3 pt-3 bg-light shadow">
        <div class="element">
          <img src="services_img\s4.png" style="width: 90px; height: 90px;" alt="Image 4">
          <br><br>
          <h4 class="fw-bolder">réparation et remplacement</h4>
          <p>diagnostiquer et à résoudre les problèmes mécaniques, électriques ou de carrosserie de votre véhicule.</p>
          <a href="{{ route('about') }}" style="display: block; text-decoration: none; color:#FF4500">En savoir plus <i class="bi bi-caret-right"></i></a>
           <br><br>
        </div>
      </div>
      <div class="col-md-3 pt-3 shadow bg-light">
        <div class="element">
          <img src="services_img\s5.png" style="width: 90px; height: 90px;" alt="Image 5">
          <br><br>
          <h4 class="fw-bolder">Diagnostic des problèmes</h4> 
          <p> identifier et à analyser les problèmes mécaniques, électriques ou électroniques de votre véhicule.</p>
          <a href="{{ route('about') }}" style="display: block; text-decoration: none; color:#FF4500">En savoir plus <i class="bi bi-caret-right"></i></a> 
          <br><br>
        </div>
      </div>
      <div class="col-md-3 pt-3 shadow bg-light">
        <div class="element">
          <img src="services_img\s6.png" style="width: 90px; height: 90px;" alt="Image 6">
          <br><br>
          <h4 class="fw-bolder">Réparation de la carrosserie</h4>
          <p>la restauration et la réparation des dommages extérieurs tels que les rayures, les bosses et les éclats de peinture.</p>
          <a href="{{ route('about') }}" style="display: block; text-decoration: none; color:#FF4500">En savoir plus <i class="bi bi-caret-right"></i></a> 
          <br><br>
        </div>
      </div>
    </div>
  </div>
</div>

  <br><br><br><br><br><br><br>

  <!-- ----------- navBar des information ---------------- -->

  <h1 class="text-center fw-bolder">Les Statistiques</h1><br><br>
  <div class="w-100 h-25" style="background-image: url('{{ asset('images/outillage-general.jpg') }}');background-size: cover;background-repeat: no-repeat;">
    <section class="row d-flex justify-content-evenly text-center w-100 h-100" id="navInfo">
      <div class="col-md-3 h-100 pt-3">
        <i class="bi bi-calendar-check" style="font-size:35px;  color: #FFD700;background-color: rgba(0, 0, 0, 0.206);"></i>
        <h1 class="text-light fw-bolder" style="background-color: rgba(0, 0, 0, 0.206);">
          @if($exper)
            {{$exper}}
          @endif
        <!-- data server [Années d'Expérience] --></h1>
        <div class="nav_info"><h5 class="fw-bolder">Années d'Expérience</h5></div>
      </div>
      <!-- ------------- -->
      <div class="col-md-3 h-100 pt-3">
        <i class="bi bi-person-gear" style="font-size:35px;  color: #FFD700;"></i>
        <h1 class="text-light fw-bolder" style="background-color: rgba(0, 0, 0, 0.706);"><!-- data server [Nombre de Techniciens] -->11</h1>
        <div class="nav_info"><h5 class="fw-bolder">Nombre de Techniciens</h5></div>
      </div>
      <!-- -------------- -->
      <div class="col-md-3 h-100 pt-3">
        <i class="bi bi-person-fill-check" style="font-size:35px;  color: #FFD700;background-color: rgba(0, 0, 0, 0.406);"></i>
        <h1 class="text-light fw-bolder" style="background-color: rgba(0, 0, 0, 0.706);"><!-- data server [Les Clients satisfaits] -->44</h1>
        <div class="nav_info"><h5 class="fw-bolder">Les Clients Satisfaits</h5></div>
      </div>
      <!-- ------------------ -->
      <div class="col-md-3 h-100 pt-3">
        <i class="bi bi-card-checklist" style="font-size:35px;color: #FFD700;background-color: rgba(0, 0, 0, 0.206);"></i>
        <h1 class="text-light fw-bolder" style="color: #F5F5F5;"><!-- data server [Les Projets Complets] -->121</h1>
        <div class="nav_info"><h5 class="fw-bolder">Les Projets Complets</h5></div>
      </div>
    </section>
  </div>
  
  <br><br><br><br><br><br><br>
<!--   ------------------ localisation -------------------------- -->

<div class="container">
  <div class="row">
    <div class="col-md-6 pt-5">
      <!-- Content for the left aside -->
      <aside>
        <h1 id="adress_h1" style="" class="fw-bolder">Location :</h1> <br><br><br>
        <p class="text-break" id="adress_p" >- Bienvenue chez notre garage de réparation automobile de confiance.
           Situé au cœur de la ville, notre équipe de mécaniciens expérimentés est prête à prendre 
           soin de votre véhicule. Que ce soit pour des réparations majeures ou mineures, nous
           mettons tout en œuvre pour vous offrir un service de qualité et une expertise inégalée.
           Notre emplacement central facilite l'accès et nous sommes équipés des derniers outils 
           et technologies pour diagnostiquer et résoudre rapidement les problèmes de votre voiture.
           Faites-nous confiance pour prendre soin de votre véhicule et bénéficier d'une conduite 
           en toute tranquillité. <br><br><br><br>
        </p>
        <h5 id="adress" class="fw-bolder"><i class="bi bi-geo-alt"></i> MAROC, Rue de Fès, Taza 34°13'28.5"N 4°00'38.6"W</h6>
      </aside>
    </div>
    
    <div class="col-md-6">
      <!-- Content for the right image -->
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d52780.50580691571!2d-4.08317247832031!3d34.22859419999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd9e17ada03e10c5%3A0xa6799c149f4621c6!2sGarage%20EL%20KHIYARI!5e0!3m2!1sfr!2sma!4v1685564442335!5m2!1sfr!2sma" width="600" height="450" style="border:0; border:3px #FF4500 solid ; border-radius: 10px;"
         allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</div>

<br><br><br><br><br>

<!-- ----------- Avis des utilisateurs --------------- -->

<h1 class="text-center fw-bolder">Les Avis</h1><br>
<div class="container h-50 bg-info" style="box-shadow: 1.5px 1.5px 30px 8px #9D9D9D;">
  <section class="row  h-100">
    <div class="text-center w-25" style="display: flex;justify-content: center;align-items: center;background-color:#13a8a8">
      <img src="images\icon_client_avis.png"  style="width: 150px; height: 150px;border:3px solid white; border-radius:100%;" alt="">
    </div>
    <div class="w-75 bg-light" 
    style="display: flex;flex-direction: column;padding-left: 30px;
    justify-content: center;align-items: flex-start;">


    @if($randomDocument)
      <h3 class="fw-bolder" style="color: #FF4500;">{{ $randomDocument->name}} </h3><br>
      <p>{{ $randomDocument->message}}<!-- message data base --></p>
      @else
        <p>No random document found.</p>
    @endif
    </div>
  </section>
</div>
<br><br><br><br><br>

