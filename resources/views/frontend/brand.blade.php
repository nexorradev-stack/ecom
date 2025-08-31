@extends('layouts.app')

@section('title', 'Brand')

{{-- Page-specific CSS --}}
@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/brand.css') }}">
@endpush


@section('hero')
      
    <div class="wrap">
      <h2 class="hx reveal"><span class="b">THE</span> BRAND</h2>
      <p class="sub reveal">“FROM NEEDLE TO NEED—MADE FOR YOU.”</p>
    </div>
   
@endsection

@section('content')
     
  <!-- CONTENT: ROW 1 (staggered) -->
  <section class="section">
    <div class="container pad-inline grid-2 stagger" data-stagger>
      <div class="col">
        <span class="img-frame lift reveal">
          <img src="https://images.unsplash.com/photo-1605719124118-8fe2f4a06c70?auto=format&fit=crop&w=1200&q=80" alt="Hand embroidery threads">
        </span>
      </div>
      <div class="copy reveal">
        <h3>OUR STORY</h3>
        <p>At Guley Threads, every stitch tells a story. Founded in 2015, our brand was born out of a deep love for traditional hand embroidery and timeless craftsmanship. What started as a small home studio with a passion for preserving age-old techniques has grown into a clothing label that celebrates slow fashion, cultural heritage, and meaningful design.</p>
        <p style="margin-top:14px">We work closely with skilled artisans who pour generations of knowledge and artistry into every garment. Each piece is carefully hand embroidered, making it not just clothing, but wearable art crafted with patience, precision, and pride.</p>
      </div>
    </div>
  </section>

  <!-- CONTENT: ROW 2 (staggered) -->
  <section class="section" style="padding-top:6px">
    <div class="container pad-inline grid-2 stagger" data-stagger>
      <div class="copy reveal">
        <h3>ETHICAL TRADING</h3>
        <p>We are committed to ethical trading and fair business practices. We believe fashion should empower—not exploit. We work directly with skilled artisans and embroidery communities, ensuring that all workers are treated with dignity and respect.</p>
        <p style="margin-top:14px">Safe and healthy working conditions are provided. No child labor or forced labor is used. Traditional skills are valued, preserved, and passed down. We source our materials responsibly and strive to improve waste, moving toward a more sustainable and transparent supply chain.</p>
      </div>
      <div class="col right">
        <span class="img-frame lift reveal">
          <img src="https://images.unsplash.com/photo-1577909689185-59ee94f2c60a?auto=format&fit=crop&w=1200&q=80" alt="Color swatch wheel">
        </span>
      </div>
    </div>
  </section>

  <!-- CONTENT: ROW 3 (staggered) -->
  <section class="section" style="padding-top:6px">
    <div class="container pad-inline grid-2 stagger" data-stagger>
      <div class="col">
        <span class="img-frame lift reveal">
          <img src="https://images.unsplash.com/photo-1548095115-45697e51361e?auto=format&fit=crop&w=1200&q=80" alt="Floral hand embroidery">
        </span>
      </div>
      <div class="copy reveal">
        <h3>OUR VALUES, VISION AND STRATEGY</h3>
        <p>We believe in the beauty of craftsmanship, the importance of fair treatment for artisans, and the need for sustainable, mindful fashion. Each piece we create reflects our respect for cultural heritage and individuality, made with care and intention.</p>
        <p style="margin-top:14px">Our vision is to bring handcrafted, meaningful clothing to people who value quality and ethics, while supporting the communities behind the art. We do this by working directly with skilled artisans, designing timeless styles, producing responsibly, and building connections with conscious customers around the world.</p>
      </div>
    </div>
  </section>



@endsection

{{-- Page-specific JS --}}
@push('scripts')
    <script src="{{ asset('assets/js/brand.js') }}"></script>
@endpush
