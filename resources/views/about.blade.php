@extends('layout.app')

@section('title')
  About
@endsection

@section('content')
  <section style="text-align: center; padding: 3rem 1rem; background: #ffffff; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
        <h1 style="font-size: 2.25rem; margin-bottom: 1rem;">Welcome to the About Page</h1>
        <p style="font-size: 1.1rem; color: #4b5563; margin-bottom: 1.5rem;">
            This is about page uses Blade's directive to load reusable header and footer templates.
        </p>
        @verbatim
        {{ message }}
        @endverbatim
        <button id="welcomeBtn" style="padding: 0.75rem 1.5rem; background-color: #2563eb; color: #fff; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">
            Click Me
        </button>
    </section>
@endsection

@push('script')
  <script>
    var message = "This is javascript message";
  </script>
@endpush

@prepend('style')
  <style>
    /* body {
      background: tan;
      color: white;
    } */
  </style>
@endprepend

@section('navbar')
  @parent
  <li><a href="#">Products</a></li>
@endsection