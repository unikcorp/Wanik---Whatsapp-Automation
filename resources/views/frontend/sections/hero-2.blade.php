<!-- wk-hero-start -->
<div class="wk-hero">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-xl-6 col-lg-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
            <div class="wk-eyebrow"><span></span>{{ __('AI Powered WhatsApp Automation') }}</div>
            <h1 class="wk-hero__title">{!! filterXss($heading) !!}</h1>
            <div class="wk-hero__actions">
               <a class="wk-btn wk-btn-primary" href="{{ !Auth::check() ? url('/pricing') : (Auth::user()->role == 'admin' ? url('/admin/dashboard') : url('/user/dashboard')) }}">{{ __('Get Started') }}</a>
               <div class="wk-hero__contact">
                  {{ __('Have a query?') }} <a href="{{ url('/contact') }}">{{ __('Contact us') }}</a>
               </div>
            </div>
         </div>
         <div class="col-xl-6 col-lg-6">
            <div class="wk-hero__visual wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".3s">
               <img class="wk-hero__main-img" src="{{ asset($home->hero_image ?? '') }}" alt="">
            </div>
         </div>
      </div>
   </div>
</div>
<!-- wk-hero-end -->
