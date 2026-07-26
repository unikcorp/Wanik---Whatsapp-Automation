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
                  @if($feature->slug === 'auto-responder-bot')
                  <div class="wk-phone-showcase wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s" id="wkPhoneShowcase">
                     <div class="wk-phone-showcase__frame wk-phone-showcase__frame--left">
                        <div class="wk-phone-showcase__screen">
                           <img src="{{ asset('assets/frontend/img/features/f61.png') }}" class="wk-phone-showcase__img is-active" alt="">
                           <img src="{{ asset('assets/frontend/img/features/f62.png') }}" class="wk-phone-showcase__img" alt="">
                           <img src="{{ asset('assets/frontend/img/features/f63.png') }}" class="wk-phone-showcase__img" alt="">
                        </div>
                     </div>
                     <div class="wk-phone-showcase__frame wk-phone-showcase__frame--center">
                        <div class="wk-phone-showcase__screen">
                           <img src="{{ asset('assets/frontend/img/features/f62.png') }}" class="wk-phone-showcase__img is-active" alt="">
                           <img src="{{ asset('assets/frontend/img/features/f63.png') }}" class="wk-phone-showcase__img" alt="">
                           <img src="{{ asset('assets/frontend/img/features/f61.png') }}" class="wk-phone-showcase__img" alt="">
                        </div>
                     </div>
                     <div class="wk-phone-showcase__frame wk-phone-showcase__frame--right">
                        <div class="wk-phone-showcase__screen">
                           <img src="{{ asset('assets/frontend/img/features/f63.png') }}" class="wk-phone-showcase__img is-active" alt="">
                           <img src="{{ asset('assets/frontend/img/features/f61.png') }}" class="wk-phone-showcase__img" alt="">
                           <img src="{{ asset('assets/frontend/img/features/f62.png') }}" class="wk-phone-showcase__img" alt="">
                        </div>
                     </div>
                  </div>
                  <script>
                     document.addEventListener('DOMContentLoaded', function () {
                        var showcase = document.getElementById('wkPhoneShowcase');
                        if (!showcase) return;

                        var screens = showcase.querySelectorAll('.wk-phone-showcase__screen');
                        var timer = null;

                        function tick() {
                           screens.forEach(function (screen) {
                              var imgs = screen.querySelectorAll('.wk-phone-showcase__img');
                              var activeIndex = 0;
                              imgs.forEach(function (img, i) {
                                 if (img.classList.contains('is-active')) activeIndex = i;
                              });
                              imgs[activeIndex].classList.remove('is-active');
                              imgs[(activeIndex + 1) % imgs.length].classList.add('is-active');
                           });
                        }

                        function start() {
                           if (!timer) timer = setInterval(tick, 3000);
                        }
                        function stop() {
                           clearInterval(timer);
                           timer = null;
                        }

                        start();
                        showcase.addEventListener('mouseenter', stop);
                        showcase.addEventListener('mouseleave', start);
                     });
                  </script>
                  @elseif(!empty($feature->banner->value ?? ''))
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
   </main>
@endsection
