@extends('frontend.master')

@section('content')

  @include('frontend.layout.banner')

  <!-- end hero -->
  <div class="lonyo-content-shape1">
    <img src="{{ asset('frontend/assets/images/shape/shape1.svg') }}" alt="">
  </div>

  @include('frontend.layout.features')
  <!-- end content -->

  @include('frontend.layout.section')
  <!-- end content -->

  @include('frontend.layout.content')

  <div class="lonyo-content-shape3">
    <img src="{{ asset('frontend/assets/images/shape/shape2.svg') }}" alt="">
  </div>
  <!-- end content -->

  @include('frontend.layout.video')

  <div class="lonyo-content-shape1">
    <img src="{{ asset('frontend/assets/images/shape/shape3.svg') }}" alt="">
  </div>
  <!-- end video -->

  @include('frontend.layout.review')
  <!-- end testimonial -->

  @include('frontend.layout.faq')

  <div class="lonyo-content-shape3">
    <img src="{{ asset('frontend/assets/images/shape/shape2.svg') }}" alt="">
  </div>
  <!-- end faq -->


  <!-- end cta -->
  @include('frontend.layout.app')

@endsection
