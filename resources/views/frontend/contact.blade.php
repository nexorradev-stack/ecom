@extends('layouts.app')

@section('title', 'Contact Us')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/css/contact.css') }}">
@endpush

@section('content')
<section class="contact-sec">
  <div class="wrap">
    <h2 class="contact-head reveal">Contact Us</h2>
    <p class="contact-sub reveal">
      We’d love to hear from you. Please fill out the form below and our team will get back to you shortly.
    </p>

    {{-- Success Message --}}
    @if (session('status'))
      <div class="alert alert-success reveal">{{ session('status') }}</div>
    @endif

    {{-- Error Messages --}}
    @if ($errors->any())
      <div class="alert alert-danger reveal">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Contact Form --}}
    <form action="{{ route('contact.store') }}" method="POST" class="contact-form reveal">
      @csrf
      <div class="form-row">
        <div class="form-group">
          <label for="name">Your Name</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
          <label for="email">Your Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
      </div>

      <div class="form-group">
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required>
      </div>

      <div class="form-group">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
      </div>

      <div class="form-action">
        <button type="submit" class="btn-dark">Send Message</button>
      </div>
    </form>
  </div>
</section>
@endsection
