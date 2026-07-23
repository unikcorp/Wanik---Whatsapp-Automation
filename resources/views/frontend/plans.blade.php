@extends('frontend.layouts.main')
@section('content')
@include('frontend.layouts.header')
  <main>
      @include('frontend.sections.page-banner', ['title' => __('Pricing Plan'), 'crumb' => __('Pricing')])

      <!-- wk-pricing-start -->
      @include('frontend.sections.pricing-cards')
      <!-- wk-pricing-end -->
      @include('frontend.whychoose')

      @include('frontend.sections.faq-accordion', ['faqs' => $faqs])

   </main>
@endsection
