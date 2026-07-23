@extends('frontend.layouts.main')
@section('content')
@include('frontend.layouts.header')
<div class="body-overlay"></div>
<main>
   @include('frontend.sections.hero-2')

   @if(!empty($home->cta->title ?? '') || !empty($home->cta_thumbnail ?? ''))
   <!-- wk-promo-start -->
   <div class="wk-section wk-section--tight">
      <div class="container">
         <div class="wk-promo wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
            <div>
               @if(!empty($home->brand->title ?? ''))
               <span class="wk-promo__eyebrow">{{ $home->brand->title }}</span>
               @endif
               @if(!empty($home->cta_logo ?? ''))
               <img class="wk-promo__logo" src="{{ asset($home->cta_logo) }}" alt="">
               @endif
               <h3 class="wk-promo__title">{{ $home->cta->title ?? '' }}</h3>
               @if(!empty($home->cta->description ?? ''))
               <p class="wk-promo__desc">{{ $home->cta->description }}</p>
               @endif
               @if(!empty($home->cta->stats ?? []))
               <div class="wk-promo__stats">
                  @foreach($home->cta->stats as $stat)
                  <div class="wk-promo__stat">
                     <strong>{{ $stat->value ?? '' }}</strong>
                     <span>{{ $stat->label ?? '' }}</span>
                  </div>
                  @endforeach
               </div>
               @endif
            </div>
            @if(!empty($home->cta_thumbnail ?? ''))
            <div class="wk-promo__thumb">
               <img src="{{ asset($home->cta_thumbnail) }}" alt="">
            </div>
            @endif
         </div>
      </div>
   </div>
   <!-- wk-promo-end -->
   @endif

   @if($brand_area == 'active' && count($brands))
   <!-- wk-brands-start -->
   <div class="wk-section wk-section--tight wk-brands">
      <div class="container">
         <div class="wk-brands__row">
            @foreach($brands as $brand)
            @if($brand->lang == 'partner')
            <a href="{{ $brand->title }}"><img src="{{ asset($brand->slug) }}" alt=""></a>
            @endif
            @endforeach
         </div>
      </div>
   </div>
   <!-- wk-brands-end -->
   @endif

   @if($features_area == 'active')
   <!-- wk-features-start -->
   <div class="wk-section">
      <div class="container">
         <div class="wk-section__head">
            <h2 class="wk-section__title">{{ $home->features->title ?? '' }}</h2>
         </div>
         <div class="row g-4">
            @php
               $wkFeatures = get_features(true, 6);
            @endphp
            @foreach($wkFeatures as $feature)
            <div class="col-xl-4 col-lg-4 col-md-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
               <div class="wk-feature-card">
                  <div class="wk-feature-card__icon">
                     <img src="{{ asset($feature->preview->value ?? '') }}" alt="">
                  </div>
                  <h4 class="wk-feature-card__title"><a href="{{ url('feature/'.$feature->slug) }}">{{ Str::limit($feature->title,24) }}</a></h4>
                  <p class="wk-feature-card__desc">{{ Str::limit($feature->excerpt->value ?? '',100) }}</p>
                  <a class="wk-feature-card__link" href="{{ url('feature/'.$feature->slug) }}">{{ __('Learn more') }} <i class="fas fa-arrow-right"></i></a>
               </div>
            </div>
            @endforeach
         </div>
      </div>
   </div>
   <!-- wk-features-end -->
   @endif

   @if(!empty($home->platform->title ?? ''))
   <!-- wk-platform-start -->
   <div class="wk-section wk-section--grey">
      <div class="container">
         <div class="wk-showcase">
            <div class="wk-showcase__media wow tpfadeLeft" data-wow-duration=".7s" data-wow-delay=".2s">
               <img src="{{ asset($home->platform_thumbnail ?? '') }}" alt="">
            </div>
            <div class="wk-showcase__content wow tpfadeRight" data-wow-duration=".7s" data-wow-delay=".4s">
               <h3>{{ $home->platform->title ?? '' }}</h3>
               <p>{{ $home->platform->description ?? '' }}</p>
               @if(!empty($home->platform->button_title ?? ''))
               <a class="wk-btn wk-btn-dark" href="{{ url($home->platform->button_link ?? '') }}">{{ $home->platform->button_title }}</a>
               @endif
            </div>
         </div>
      </div>
   </div>
   <!-- wk-platform-end -->
   @endif

   @include('frontend.sections.pricing-cards')

   @if($account_area == 'active')
   <!-- wk-signup-start -->
   <div class="wk-section">
      <div class="container">
         <div class="wk-signup">
            <div class="row align-items-center g-5">
               <div class="col-xl-6 col-lg-6 wow tpfadeLeft" data-wow-duration=".7s" data-wow-delay=".2s">
                  <h3 class="wk-showcase__content-title" style="font-family:var(--tp-ff-heading);font-size:28px;font-weight:700;color:var(--tp-theme-1);margin-bottom:12px;">{{ $home->account_area->heading ?? '' }}</h3>
                  <p class="wk-section__subtitle" style="text-align:left;margin-bottom:6px;">{{ $home->account_area->subheading ?? '' }}</p>
                  <p class="wk-section__subtitle" style="text-align:left;">{{ $home->account_area->description ?? '' }}</p>
                  <form class="wk-signup__form" action="{{ url($home->account_area->form_link ?? '') }}">
                     <input type="email" placeholder="example@email.com" name="email" required>
                     <button type="submit">{{ __('Sign Up') }} <i class="fas fa-paper-plane"></i></button>
                  </form>
               </div>
               <div class="col-xl-6 col-lg-6 wow tpfadeRight" data-wow-duration=".7s" data-wow-delay=".4s">
                  <div class="wk-signup__visual">
                     <img class="wk-signup__main" src="{{ asset($home->account_area_thumbnail ?? '') }}" alt="">
                     @if(!empty($home->account_area_top_thumbnail ?? ''))
                     <img class="wk-signup__float wk-signup__float--top" src="{{ asset($home->account_area_top_thumbnail) }}" alt="">
                     @endif
                     @if(!empty($home->account_area_bottom_thumbnail ?? ''))
                     <img class="wk-signup__float wk-signup__float--bottom" src="{{ asset($home->account_area_bottom_thumbnail) }}" alt="">
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- wk-signup-end -->
   @endif

   @if(count($testimonials ?? []))
   <!-- wk-testimonials-start -->
   <div class="wk-section wk-section--grey">
      <div class="container">
         <div class="wk-section__head">
            <h2 class="wk-section__title">{{ __('Testimonials') }}</h2>
         </div>
         <div class="row g-4">
            @foreach($testimonials->take(3) as $testimonial)
            <div class="col-lg-4 col-md-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
               <div class="wk-testimonial-card">
                  <div class="wk-testimonial-card__quote"><i class="fas fa-quote-left"></i></div>
                  <p class="wk-testimonial-card__text">{{ Str::limit($testimonial->excerpt->value ?? '',180) }}</p>
                  <div class="wk-testimonial-card__author">
                     @if(!empty($testimonial->preview->value ?? ''))
                     <img src="{{ asset($testimonial->preview->value) }}" alt="">
                     @endif
                     <div>
                        <strong>{{ $testimonial->title ?? '' }}</strong>
                        <span>{{ $testimonial->slug ?? '' }}</span>
                     </div>
                  </div>
               </div>
            </div>
            @endforeach
         </div>
      </div>
   </div>
   <!-- wk-testimonials-end -->
   @endif

   @if(!empty($home->calltoaction->title ?? ''))
   <!-- wk-cta-banner-start -->
   <div class="wk-section wk-section--tight">
      <div class="container">
         <div class="wk-cta-banner wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
            <h3 class="wk-cta-banner__title">{!! filterXss($home->calltoaction->title) !!}</h3>
            @if(!empty($home->calltoaction->button_title ?? ''))
            <a class="wk-btn wk-btn-primary" href="{{ url($home->calltoaction->button_link ?? '') }}">{{ $home->calltoaction->button_title }}</a>
            @endif
         </div>
      </div>
   </div>
   <!-- wk-cta-banner-end -->
   @endif

   @php
      $wkFaqs = $faqs->where('slug','bottom');
   @endphp
   @if(count($wkFaqs))
   <!-- wk-faq-start -->
   <div class="wk-section">
      <div class="container">
         <div class="row g-4">
            <div class="col-xl-7 col-lg-6">
               <div class="accordion" id="wkFaqAccordion">
                  @foreach($wkFaqs as $key => $faq)
                  <div class="wk-faq-item wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
                     <h2 class="accordion-header">
                        <button class="accordion-button {{ $key > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                           data-bs-target="#wkFaqCollapse{{ $key }}" aria-expanded="{{ $key == 0 ? 'true' : 'false' }}">
                           {{ $faq->title }}
                        </button>
                     </h2>
                     <div id="wkFaqCollapse{{ $key }}" class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}" data-bs-parent="#wkFaqAccordion">
                        <div class="accordion-body">{{ $faq->excerpt->value ?? '' }}</div>
                     </div>
                  </div>
                  @endforeach
               </div>
            </div>
            <div class="col-xl-5 col-lg-6 wow tpfadeRight" data-wow-duration=".7s" data-wow-delay=".3s">
               <div class="wk-faq-side">
                  <div class="wk-faq-side__icon"><i class="fas fa-comment-dots"></i></div>
                  <h4>{{ __('Do you have more questions?') }}</h4>
                  <p>{{ __('faq_description') }}</p>
                  <a class="wk-btn wk-btn-dark" href="{{ url('/contact') }}">{{ __('Shoot a Direct Mail') }}</a>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- wk-faq-end -->
   @endif
</main>
@endsection
