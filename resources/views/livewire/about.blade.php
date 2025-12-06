

<br><br>
<div class="circle"></div>

<div class="container">
  <div class="row">
    <div class="col-md-6">
      <!-- Content for the left aside -->
      <aside>
        <h1 class="fw-bolder">Une Bref À Propos <br> Nos Garage</h1> <br>
        <p class="text-break">Notre garage de réparation automobile est un établissement dédié à fournir 
            des services de qualité exceptionnelle à nos clients.
            Forts de notre expérience de plus de 20 ans dans l'industrie automobile,
            nous nous engageons à offrir des solutions fiables et efficaces pour répondre
            à tous les besoins de réparation et d'entretien de nos clients. Depuis notre 
            fondation, nous avons bâti une solide réputation basée sur notre expertise technique,
            notre intégrité et notre engagement envers la satisfaction totale de nos clients.
        </p>
           <a href="{{ route('why_us') }}" class="btn_accueil"><button type="button" class="btn btn-hover-fade w-25" style="background-color:#FF4500; color:white; height: 50px;">En savoir plus</button></a>
      </aside>
    </div>
    <div class="col-md-6">
      <!-- Content for the right image -->
      <img src="images\slider-img.png" alt="Image" style="margin:50px" class="img-fluid">
    </div>
  </div>
</div>

<br><br><br><br><br>

<!--   ------------------ Nos services -------------------------- -->

<h1 class="fw-bolder d-flex justify-content-center">Les Services</h1>
<br><br>
<div class="row w-100 d-flex justify-content-evenly" style="margin:50px">
  <div class="col-4">
    <div class="list-group" id="list-tab" role="tablist">

      <a class="list-group-item list-group-item-action active" id="RM-list" 
      data-bs-toggle="list" href="#RM" role="tab" aria-controls="RM">Réparation mécanique</a>

      <a class="list-group-item list-group-item-action" id="ER-list" 
      data-bs-toggle="list" href="#ER" role="tab" aria-controls="ER">Entretien régulier</a>

      <a class="list-group-item list-group-item-action" id="SP-list" 
      data-bs-toggle="list" href="#SP" role="tab" aria-controls="SP">Service de pneus</a>
      
      <a class="list-group-item list-group-item-action" id="RR-list" 
      data-bs-toggle="list" href="#RR" role="tab" aria-controls="RR">réparation et remplacement</a>

      <a class="list-group-item list-group-item-action" id="DP-list" 
      data-bs-toggle="list" href="#DP" role="tab" aria-controls="DP">Diagnostic des problèmes</a>

      <a class="list-group-item list-group-item-action" id="RC-list" 
      data-bs-toggle="list" href="#RC" role="tab" aria-controls="RC">Réparation de la carrosserie</a>
    </div>
  </div>
  <div class="col-6 bg-light" id="services_p">
    <div class="tab-content" id="nav-tabContent">
      <div class="tab-pane fade show active" id="RM" role="tabpanel" 
      aria-labelledby="RM-list">La réparation mécanique est l'un des piliers de notre garage de réparation automobile. Nous comprenons à quel point il est important de maintenir votre véhicule en parfait état de fonctionnement. Notre équipe de techniciens qualifiés est formée pour diagnostiquer et résoudre efficacement une large gamme de problèmes mécaniques.
      <br><br>Que ce soit pour des pannes moteur, des problèmes de transmission, des systèmes de freinage défaillants ou tout autre souci mécanique, nous mettons en œuvre notre expertise et notre expérience pour vous offrir des solutions rapides et durables. Nous utilisons des équipements de pointe et des techniques de réparation avancées pour garantir un travail de qualité supérieure.
      </div>

      <div class="tab-pane fade" id="ER" role="tabpanel" 
      aria-labelledby="ER-list">L'entretien régulier de votre véhicule est essentiel pour assurer sa longévité et sa performance optimale. Chez notre garage de réparation automobile, nous comprenons l'importance d'un entretien préventif et nous mettons l'accent sur l'offre de services d'entretien de haute qualité.
      <br><br>Notre équipe de techniciens qualifiés est formée pour effectuer tous les types d'entretien régulier, des vidanges d'huile aux remplacements de filtres en passant par les inspections générales. Nous suivons les recommandations du fabricant pour les intervalles d'entretien et utilisons des pièces de rechange de qualité supérieure pour garantir la fiabilité de votre véhicule.
      </div>

      <div class="tab-pane fade" id="SP" role="tabpanel" 
      aria-labelledby="SP-list">Notre garage de réparation automobile propose un service complet de pneus pour répondre à tous vos besoins en matière de pneumatiques. Nous comprenons l'importance des pneus pour la sécurité et les performances de votre véhicule, c'est pourquoi nous mettons l'accent sur la fourniture de services de pneus de qualité supérieure.
      <br><br>Que vous ayez besoin d'un changement de pneus, d'un équilibrage des pneus, d'une réparation de crevaison ou d'une rotation des pneus, notre équipe de techniciens expérimentés est là pour vous aider. Nous vous proposons une large sélection de pneus de marques réputées, adaptés à toutes les saisons et à tous les types de véhicules.
      </div>

      <div class="tab-pane fade" id="RR" role="tabpanel" 
      aria-labelledby="RR-list">Notre garage de réparation automobile propose des services complets de réparation et de remplacement pour tous les besoins de votre véhicule. Que vous rencontriez des problèmes mécaniques, électriques ou liés à la carrosserie, notre équipe de techniciens qualifiés est prête à vous aider.
      <br>Nous sommes spécialisés dans la réparation de tous les systèmes et composants de votre véhicule, des moteurs aux transmissions en passant par les systèmes de freinage et de suspension. Nos techniciens expérimentés utilisent des équipements de pointe et des techniques de réparation avancées pour diagnostiquer avec précision les problèmes et fournir des solutions durables.
      </div>

      <div class="tab-pane fade" id="DP" role="tabpanel" 
      aria-labelledby="DP-list">Notre garage de réparation automobile est équipé des derniers outils et technologies de diagnostic pour identifier et résoudre rapidement les problèmes de votre véhicule. Nous comprenons que les pannes et les problèmes mécaniques peuvent être frustrants, c'est pourquoi nous mettons tout en œuvre pour effectuer un diagnostic précis et efficace.
      <br><br>Nos techniciens qualifiés possèdent une vaste expérience dans la détection des problèmes mécaniques, électriques et électroniques. Ils utilisent des scanners et des logiciels de diagnostic avancés pour lire les codes d'erreur du système de votre véhicule et effectuer des tests approfondis sur les différents composants.
      </div>

      <div class="tab-pane fade" id="RC" role="tabpanel" 
      aria-labelledby="RC-list">Notre garage de réparation automobile propose des services complets de réparation de carrosserie pour redonner à votre véhicule son aspect d'origine. Que votre voiture ait subi des dommages mineurs ou majeurs, notre équipe de techniciens spécialisés en carrosserie est là pour vous aider.
      <br><br>Nous comprenons à quel point l'apparence de votre véhicule est importante, c'est pourquoi nous nous engageons à fournir des services de réparation de carrosserie de haute qualité. Nous utilisons des techniques avancées et des équipements spécialisés pour réparer les bosses, les rayures, les éraflures, les éclats de peinture et d'autres dommages de la carrosserie.
      </div>
    </div>
  </div>
</div>

<br><br><br><br><br>
<!-- -------------- les diplomes et certifications ----------- -->


<h1 class="fw-bolder d-flex justify-content-center">Les diplômes et les certifications</h1>
<br><br>
<div class="container">
  <div class="row">  
      <div class="col-md-2 d-flex align-items-center">  
      <img src="images\diplomes\ASE-Logo.png" style=""
        class="figure-img img-fluid rounded" alt=""  style="">
      </div>
      <div  style="background-color: #FF4500; border: 4px solid white;border-radius:15px" class="col-md-8">
        <h4 class="fw-bolder" style="color: white;margin:20px">Certifications ASE (Automotive Service Excellence) :</h4> <p style="color: white;"> Nos techniciens sont certifiés par ASE, l'organisme de certification le plus reconnu dans l'industrie de l'automobile. Ces certifications couvrent différents domaines, tels que la mécanique générale, la transmission, les systèmes électriques, les freins, la climatisation, etc.</p>
      </div>
  </div>  

</div>
<br><br>
<h3 class="fw-bolder d-flex justify-content-center">Les diplômes des techniciens</h3>
<br><br>
<div class="container">
  <div class="row d-flex justify-content-around">
    <div class="col-md-3 d-flex align-items-center">    <figure class="figure">
      <img src="images\diplomes\diplomes1.jpg" style="border: 1px solid black;" class="figure-img img-fluid rounded" alt="">
      <figcaption class="figure-caption">Certificat d'aptitude professionnelle</figcaption>
    </figure></div>

    <div class="col-md-3 d-flex align-items-center">    <figure class="figure">
      <img src="images\diplomes\diplomes-ofppt.jpg" class="figure-img img-fluid rounded" alt="">
      <figcaption class="figure-caption">Diplôme de technicien spécialisé</figcaption>
    </figure></div>

    <div class="col-md-3 d-flex align-items-center">    <figure class="figure">
      <img src="images\diplomes\diplomes2.jpg" class="figure-img img-fluid rounded" alt="">
      <figcaption class="figure-caption">Diplôme des techniciens mécaniques</figcaption>
    </figure></div>
  </div>
</div>
<br><br><br><br>

