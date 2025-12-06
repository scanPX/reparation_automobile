

<div id='rendez_vous' class="h-100 d-flex align-items-center border-bottom"  style="background-image: url('{{ asset('images/randez_vous.jpg') }}');
background-size: cover;">

<h1 class="col-md-2 text-light fw-bolder d-flex align-items-start" style="color: #F5F5F5;font-size: 500%;">Contactez<br>Nous</h1>

<form class="row col-md-10 d-flex justify-content-end" wire:submit.prevent="submitForm">
  <!-- 2 column grid layout with text inputs for the first and last names -->
<div class="col-md-4">

  <div >
    <div class="col">
      <div class="form-outline">
        <input type="text" id="form6Example1" class="form-control" wire:model="nom" placeholder="nom"/>
        <label class="form-label text-white" for="form6Example1"></label>
        @error('nom') <span class="error text-danger fw-bolder">{{ $message }}</span> @enderror
      </div>
    </div>
    <div class="col">
      <div class="form-outline">
        <input type="text" id="form6Example2" class="form-control" wire:model="prenom" placeholder="prenom"/>
        <label class="form-label text-white" for="form6Example2"></label>
        @error('prenom') <span class="error text-danger fw-bolder">{{ $message }}</span> @enderror
      </div>
    </div>
  </div>

  <!-- Number input -->
  <div >
    <input type="tel" id="form6Example6" class="form-control" wire:model="num_tel" placeholder="Numero de telephone"/>
    <label class="form-label text-white" for="form6Example6"></label>
    @error('num_tel') <span class="error text-danger fw-bolder">{{ $message }}</span> @enderror
  </div>



  <!-- Text input -->
  <div>
    <input type="datetime-local" id="form6Example4" class="form-control" wire:model="date" placeholder="La Date"/>
    <label class="form-label text-white" for="form6Example4"></label>
    @error('date') <span class="error text-danger fw-bolder">{{ $message }}</span> @enderror
  </div>

</div>

<div class="col-md-4">
  <!-- la marque select -->
  <div>
  <select class="form-select" wire:model="marque" aria-label="Default select example">
    <option value="" selected>Marque</option>
    <option value="Mercedes">Mercedes</option>
    <option value="BMW">BMW</option>
    <option value="Nissan">Nissan</option>
    <option value="Toyota">Toyota</option>
    <option value="Hyundai">Hyundai</option>
    <option value="Dacia">Dacia</option>
    <option value="Ford">Ford</option>
    <option value="Volkswagen">Volkswagen</option>
    <option value="Peugeot">Peugeot</option>
    <option value="Renault">Renault</option>
  </select>
    <label class="form-label text-white" for="form6Example5"></label>
    @error('marque') <span class="error text-danger fw-bolder">{{ $message }}</span> @enderror
  </div>


  <!-- Text input -->
  <div>
    <input type="text" id="form6Example3" wire:model="model" class="form-control" placeholder="Model"/>
    <label class="form-label text-white" for="form6Example3"></label>
    @error('model') <span class="error text-danger fw-bolder">{{ $message }}</span> @enderror
  </div>

    <!-- la marque select -->
    <div>
  <select class="form-select" wire:model="service" aria-label="Default select example">
    <option value="" selected>Service </option>
    <option value="Reparation_mecanique">Reparation mécanique</option>
    <option value="Entretien_regulier">Entretien régulier</option>
    <option value="Service_pneus">Service de pneus</option>
    <option value="reparation_remplacement">réparation et remplacement</option>
    <option value="Diagnostic_problemes">Diagnostic des problèmes</option>
    <option value="Reparation_carrosserie">Réparation de la carrosserie</option>
  </select>
    <label class="form-label text-white" for="form6Example5"></label>
    @error('service') <span class="error text-danger fw-bolder">{{ $message }}</span> @enderror
  </div>
  <!-- Submit button -->
  <div class="" style="height: 15%;">
    <button type="submit" class="btn btn-primary btn-block h-100 w-100"><div class="fw-bolder" style="font-size: 19px;">Envoyer</div></button>
  </div>
</div>



</form>
</div>

