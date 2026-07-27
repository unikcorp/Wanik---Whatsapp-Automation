@extends('frontend.layouts.main')
@section('content')
@include('frontend.layouts.header')
 <main>
      @include('frontend.sections.page-banner', ['title' => new \Illuminate\Support\HtmlString('About <span style="color:var(--tp-theme-2)">Wanik</span>'), 'crumb' => __('About us')])

      <!-- wk-about-intro-start -->
      <div class="wk-section">
         <div class="container">
            <div class="wk-section__head wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
               <div class="wk-eyebrow"><span></span>{{ __('About Company') }}</div>
               <h2 class="wk-section__title">Over 5 + years of experience in the IT Industry & Tech service</h2>
            </div>
            <div class="row g-4 align-items-center">
               <div class="col-xl-6 col-lg-6 wow tpfadeLeft" data-wow-duration=".7s" data-wow-delay=".2s">
                  <div class="wk-about__gallery">
                     <div class="wk-about__gallery-main">
                        <img src="{{ asset('assets/frontend/img/about/about1.png') }}" alt="">
                     </div>
                     <div class="wk-about__gallery-side">
                        <div class="wk-about__stat">
                           <strong>5+</strong>
                           <span>Years of Experience</span>
                        </div>
                        <img src="{{ asset('assets/frontend/img/about/about2.png') }}" alt="">
                     </div>
                  </div>
               </div>
               <div class="col-xl-6 col-lg-6 wow tpfadeRight" data-wow-duration=".7s" data-wow-delay=".3s">
                  <div class="wk-about__content">
                     <p class="wk-section__subtitle" style="text-align:left;">Wanik is a technology solutions company that partners with businesses to design and implement innovative digital solutions across software, products, and IT services. We combine strategic thinking with cutting-edge technology to streamline operations, enhance productivity, and unlock growth opportunities across diverse industries.</p>
                     <p class="wk-section__subtitle" style="text-align:left;">Our mission centers on empowering clients to succeed by delivering scalable, integrated IT solutions that solve complex business challenges.</p>
                  </div>
                  <ul class="wk-about__list">
                     <li><i class="far fa-check"></i> Fast support</li>
                     <li><i class="far fa-check"></i> Stable api response</li>
                     <li><i class="far fa-check"></i> Reasonable price</li>
                     <li><i class="far fa-check"></i> User-friendly UX</li>
                     <li><i class="far fa-check"></i> Regular features update</li>
                  </ul>
                  <div class="wk-hero__actions">
                     <a class="wk-btn wk-btn-primary" href="{{ url('/features') }}">Check our work</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- wk-about-intro-end -->

      <!-- wk-about-features-start -->
      <div id="tp-service__area" class="wk-section wk-section--grey">
         <div class="container">
            <div class="wk-section__head wk-section__head--split wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
               <h2 class="wk-section__title">{{ __('Our Features') }}</h2>
               <a class="wk-btn wk-btn-outline" href="{{ url('/features') }}">{{ __('See All Features') }}</a>
            </div>
            <div class="row g-4">
               @foreach($features as $feature)
               <div class="col-xl-4 col-lg-4 col-md-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
                  <div class="wk-feature-card">
                     <div class="wk-feature-card__icon">
                        <i class="{{ $feature->icon ?? 'fas fa-star' }}"></i>
                     </div>
                     <h4 class="wk-feature-card__title"><a href="{{ url('feature/'.$feature->slug) }}">{{ Str::limit($feature->title,20) }}</a></h4>
                     <p>{{ Str::limit($feature->excerpt->value ?? '',100) }}</p>
                     <a class="wk-feature-card__link" href="{{ url('feature/'.$feature->slug) }}">
                        <svg width="20" height="16" viewBox="0 0 39 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M38.7071 8.70711C39.0976 8.31658 39.0976 7.68342 38.7071 7.29289L32.3431 0.928932C31.9526 0.538408 31.3195 0.538408 30.9289 0.928932C30.5384 1.31946 30.5384 1.95262 30.9289 2.34315L36.5858 8L30.9289 13.6569C30.5384 14.0474 30.5384 14.6805 30.9289 15.0711C31.3195 15.4616 31.9526 15.4616 32.3431 15.0711L38.7071 8.70711ZM0 9H38V7H0V9Z" fill="currentColor"/>
                        </svg>
                     </a>
                  </div>
               </div>
               @endforeach
            </div>
         </div>
      </div>
      <!-- wk-about-features-end -->

      <!-- wk-about-stats-start -->
      <div class="wk-section">
         <div class="container">
            <div class="row g-4">
               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
                  <div class="wk-stat-item">
                     <span class="wk-stat-item__icon"><i class="fas fa-award"></i></span>
                     <div>
                        <h4><span class="counter">{{ $counter->experience ?? '' }}</span>+</h4>
                        <span>{{ __('Years of Experience') }}</span>
                     </div>
                  </div>
               </div>
               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
                  <div class="wk-stat-item">
                     <span class="wk-stat-item__icon"><i class="fas fa-users"></i></span>
                     <div>
                        <h4><span class="counter">{{ $counter->active_customers ?? '' }}</span>+</h4>
                        <span>{{ __('Active Customers') }}</span>
                     </div>
                  </div>
               </div>
               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".3s">
                  <div class="wk-stat-item">
                     <span class="wk-stat-item__icon"><i class="fas fa-star"></i></span>
                     <div>
                        <h4><span class="counter">{{ $counter->positive_reviews ?? '' }}</span>+</h4>
                        <span>{{ __('Positive Reviews') }}</span>
                     </div>
                  </div>
               </div>
               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".4s">
                  <div class="wk-stat-item">
                     <span class="wk-stat-item__icon"><i class="fas fa-thumbs-up"></i></span>
                     <div>
                        <h4><span class="counter">{{ $counter->satisfied_customers ?? '' }}</span>+</h4>
                        <span>{{ __('Satisfied customers') }}</span>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- wk-about-stats-end -->

      <!-- wk-about-team-start -->
      <div class="wk-section wk-section--grey">
         <div class="container">
            <div class="wk-section__head wk-section__head--split wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
               <h2 class="wk-section__title">{{ __('Meet with our team') }}</h2>
               <div class="wk-hero__actions" style="margin-bottom:0;">
                  <a class="wk-btn wk-btn-outline" href="{{ url('/team') }}">{{ __('All Team Member') }}</a>
                  <a class="wk-btn wk-btn-primary" href="{{ url('/contact') }}">{{ __('Join our Team') }}</a>
               </div>
            </div>
            <div class="row g-4">
               @foreach($teams as $team)
               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
                  <div class="wk-team-card">
                     <div class="wk-team-card__thumb">
                        <img src="{{ asset($team['avatar'] ?? '') }}" alt="">
                     </div>
                     <h4 class="wk-team-card__name">{{ $team['name'] ?? '' }}</h4>
                     <span class="wk-team-card__role">{{ $team['position'] ?? '' }}</span>
                     <div class="wk-team-card__social">
                       @if(!empty($team['socials']->facebook))
                       <a href="{{ $team['socials']->facebook }}"><i class="fab fa-facebook-f"></i></a>
                       @endif
                       @if(!empty($team['socials']->twitter))
                       <a href="{{ $team['socials']->twitter }}"><i class="fab fa-twitter"></i></a>
                       @endif
                       @if(!empty($team['socials']->linkedin))
                       <a href="{{ $team['socials']->linkedin }}"><i class="fab fa-linkedin"></i></a>
                       @endif
                       @if(!empty($team['socials']->instagram))
                       <a href="{{ $team['socials']->instagram }}"><i class="fab fa-instagram"></i></a>
                       @endif
                     </div>
                  </div>
               </div>
               @endforeach
            </div>
         </div>
      </div>
      <!-- wk-about-team-end -->

      @include('frontend.sections.faq-accordion', ['faqs' => $faqs])
   </main>
@endsection
