<div>

<!-- Footer -->
<footer class="footer bg-dark text-center text-white h-25">
  <!-- Grid container -->
  <div class="container p-3">

    <!-- Section: Links -->
    <section class="container">
      <!--Grid row-->
      <div class="row">
        <!--Grid column-->
        <div class="col-md-4 my-3">
          <!-- Links -->
          <h5 class="text-uppercase fw-bold mb-4 border border-2 rounded-pill"> Contacter Nous</h5>
          <p><i class="bi bi-geo-alt"></i> TAZA, NY 10012, MAROC</p>
          <p>
          
            <i class="bi bi-envelope-at"></i> 
            monvoiture@example.com
          </p>
          <p><i class="bi bi-telephone"></i> + 06 23 45 67 88</p>
          <p><i class="bi bi-telephone"></i> + 06 55 76 31 45</p>
      
        </div>
        <!--Grid column-->

        <!--Grid column-->
        <div class="col-md-4 my-3">
         <h5 class="text-uppercase fw-bold mb-1 border border-2 rounded-pill">Heurs de travaille</h5>

         <i class="bi bi-brightness-low-fill"></i><h6 class=""> Lundi - Vendredi</h6>
            <p class="">08:00 AM - 06:00 PM</p>

          <i class="bi bi-brightness-low-fill"></i><h6 class=""> Samedi - Dimanche</h6>
            <p class="">08:00 AM - 12:00 PM</p>
        </div>
        <!--Grid column-->

        <!--Grid column-->
        <div class="col-md-4 my-3">
          <h5 class="text-uppercase fw-bold mb-3 border border-2 rounded-pill">réseaux social</h5>

          <ul class="list-unstyled">
            
           <li class="mb-3">
                <i class="bi bi-twitter"></i>
                 <!-- <p>Twitter</p> -->
           </li>
           <li class="mb-3">
                <i class="bi bi-facebook"></i> 
                <!-- <p>Facebook</p> -->
           </li>
           <li class="mb-3">
              <i class="bi bi-youtube"></i> 
              <!-- <p>Youtube</p> -->
           </li>
           <li class="mb-3">
                <i class="bi bi-linkedin"></i> 
                <!-- <p>Linkedin</p> -->
           </li>
          </ul>
        </div>
        <!--Grid column-->
      </div>
      <!--Grid row-->
    </section>
    <!-- Section: Links -->
  </div>
  <!-- Grid container -->

      <!-- Section: Form -->
      <section class="">
      <form wire:submit.prevent="submitForm">
        <!--Grid row-->
        <div class="row d-flex justify-content-center">
          <!--Grid column-->
          <div class="col-auto">
            <p class="pt-2">
              <strong>pour les nouvelles :</strong>
            </p>
          </div>
          <!--Grid column-->

          <!--Grid column-->
          <div class="col-md-3 col-12">
            <!-- Email input -->
            <div class="form-outline form-white mb-2">
              <input type="email" id="form5Example21"  wire:model="email" class="form-control" />
              @error('email') <span>{{ $message }}</span> @enderror
            </div>
          </div>
          <!--Grid column-->

          <!--Grid column-->
          <div class="col-auto">
            <!-- Submit button -->
            <button type="submit" class="btn btn-outline-light mb-7">
              Subscribe
            </button>
          </div>
          <!--Grid column-->
        </div>
        <!--Grid row-->
      </form>
    </section>
    <!-- Section: Form -->

  <!-- Copyright -->
  <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
    © 2023 Copyright:
    <a class="text-white" href="#">MASTASS/FADIL</a>
  </div>
  <!-- Copyright -->
</footer>
<!-- Footer -->
</div>
