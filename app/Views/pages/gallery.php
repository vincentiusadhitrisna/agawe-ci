<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div id="gallery-box">
  
  <div class="overlay">
  <img src="/assets/img/logo.png" alt="aGawe Studio Logo" class="logo-image">
  <a href="#">Contact</a>
</div>

  <div class="gallery" data-offset-y="0" data-offset-x="0">

    <div class="row">
      <div class="item nr1" data-description="Forturoma Chapter Jogja">
        <img src="/assets/img/design-1.jpeg"  alt="">
      </div>
      <div class="item nr2" data-description="Memanfaatkan sisa lahan sempit menjadi taman relaksasi | Vasana Residence, Kayen">
        <img src="/assets/img/design-2.jpeg"  alt="">
      </div>
      <div class="item nr3" data-description="Memanfaatkan sisa lahan sempit menjadi taman relaksasi | Vasana Residence, Kayen">
        <img src="/assets/img/design-3.jpeg"  alt="">
      </div>
      <div class="item nr4">
        <img src="https://images.unsplash.com/photo-1574484284002-952d92456975?auto=format&fit=crop&w=687&q=80" alt="">
      </div>
    </div>

    <div class="row">
      <div class="item nr5">
        <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?auto=format&fit=crop&w=1470&q=80" alt="">
      </div>
      <div class="item nr6">
        <img src="https://images.unsplash.com/photo-1580959375944-abd7e991f971?auto=format&fit=crop&w=688&q=80" alt="">
      </div>
      <div class="item nr7">
        <img src="https://images.unsplash.com/photo-1587015566802-5dc157c901cf?auto=format&fit=crop&w=686&q=80" alt="">
      </div>
      <div class="item nr8">
        <img src="https://images.unsplash.com/photo-1610440042657-612c34d95e9f?auto=format&fit=crop&w=687&q=80" alt="">
      </div>
    </div>

    <div class="row">
      <div class="item nr9">
        <img src="https://images.unsplash.com/photo-1606149059549-6042addafc5a?auto=format&fit=crop&w=687&q=80" alt="">
      </div>
      <div class="item nr10">
        <img src="https://images.unsplash.com/photo-1520201163981-8cc95007dd2a?auto=format&fit=crop&w=687&q=80" alt="">
      </div>
      <div class="item nr11">
        <img src="https://images.unsplash.com/photo-1596662951482-0c4ba74a6df6?auto=format&fit=crop&w=687&q=80" alt="">
      </div>
      <div class="item nr12">
        <img src="https://images.unsplash.com/photo-1539252554453-80ab65ce3586?auto=format&fit=crop&w=687&q=80" alt="">
      </div>
    </div>
<div id="image-modal">
  <div class="modal-content">
    <img src="" class="modal-image" alt="Fullscreen Image">
    <p class="modal-caption"></p>
  </div>
  <span class="modal-close">&times;</span>
</div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/assets/js/gallery.js"></script>
<?= $this->endSection() ?>
