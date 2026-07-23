@extends('frontend.layouts.main')
@section('content')
@include('frontend.layouts.header')
<main>
      @include('frontend.sections.page-banner', ['title' => $feature->title, 'crumb' => $feature->title])

      <!-- wk-feature-detail-start -->
      <div class="wk-section">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-10 col-lg-11">
                  @if(!empty($feature->banner->value ?? ''))
                  <div class="wk-article__cover wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
                     <img src="{{ asset($feature->banner->value) }}" alt="">
                  </div>
                  @endif
                  <div id="service-inner__process-box" class="wk-article wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
                     <h2 class="wk-section__title" style="text-align:left;">{{ $feature->title }}</h2>
                     <p class="wk-section__subtitle" style="text-align:left;">{{ $feature->excerpt->value ?? '' }}</p>
                     <div class="wk-article__body">
                        <p>{{ $feature->longDescription->value ?? '' }}</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- wk-feature-detail-end -->

      <!-- wk-price-area-start -->
     @include('frontend.pricings')
      <!-- wk-price-area-end -->
   </main>
@endsection
