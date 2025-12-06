
<br>
<br>
<div class="container d-flex justify-content-evenly" style="box-shadow: 1.5px 1.5px 30px 8px #9D9D9D;">

<form wire:submit.prevent="submitForm" style="display: flex;justify-content: center;align-items: center;">
  <!-- 2 column grid layout with text inputs for the first and last names -->

  <div><br>
    <h3 class="d-flex justify-content-center fw-bolder text-success" style="">Les Avis</h3><br>   
  <div class="row mb-4">
    <div class="col">
      <div class="form-outline">
        <input type="text" id="form3Example1" wire:model="name" class="form-control"/>
        <label class="form-label" for="form3Example1">Votre nom</label>
        @error('nom') <span class="error  text-danger fw-bolder">{{ $message }}</span> @enderror
      </div>
    </div>
    <div class="col">
      <div class="form-outline">
        <input type="tel" id="form3Example2" wire:model="numero_tel" class="form-control"/>
        <label class="form-label" for="form3Example2">Numero de telephone</label>
        @error('numero_tel') <span class="error  text-danger fw-bolder">{{ $message }}</span> @enderror
      </div>
    </div>
  </div>

  <!-- Email input -->
  <div class="form-outline mb-4">
    <input type="email" id="form3Example3" wire:model="email" class="form-control"/>
    <label class="form-label" for="form3Example3">Address Email</label>
    @error('email') <span class="error  text-danger fw-bolder">{{ $message }}</span> @enderror
  </div>


  <!-- Message input -->
  <div class="form-outline mb-4">
    <textarea class="form-control" wire:model="message" id="form4Example3" rows="4"></textarea>
    <label class="form-label" for="form4Example3">Message</label>
    @error('message') <span class="error  text-danger fw-bolder">{{ $message }}</span> @enderror
  </div>

  <!-- Submit button -->
  
  <button type="submit" class="btn btn-primary btn-success mb-4">Envoyer</button>
  </div>

</form>

<div class="col-md-4 h-100">
      <!-- Content for the right image -->
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d52780.50580691571!2d-4.08317247832031!3d34.22859419999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd9e17ada03e10c5%3A0xa6799c149f4621c6!2sGarage%20EL%20KHIYARI!5e0!3m2!1sfr!2sma!4v1685564442335!5m2!1sfr!2sma" width="488" height="488" style=""
         allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
</div>

<br><br>

