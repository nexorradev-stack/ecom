<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', config('app.name'))</title>
<meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Global Fonts --}}
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Great+Vibes&display=swap" rel="stylesheet">

  {{-- Global CSS --}}
  

  {{-- Page-specific CSS --}}
  @stack('head')
</head>
<body>


  {{-- Navbar --}}
  @include('layouts.navbar')

  {{-- Header --}}
  @include('layouts.header')

  {{-- Hero Section (optional, only if needed on a page) --}}
   
  @hasSection('hero')
    <section class="hero">
      @yield('hero')
    </section>
  @endif

  {{-- Page Content --}}
  <main>
    @yield('content')
  </main>

  {{-- Footer --}}
  @include('layouts.footer')

  {{-- Global JS --}}
   

  {{-- Page-specific JS --}}
  @stack('scripts')
</body>
</html>
