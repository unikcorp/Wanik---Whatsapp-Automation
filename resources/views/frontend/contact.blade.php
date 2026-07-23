@extends('frontend.layouts.main')
@section('content')
@include('frontend.layouts.header')
   <main>
      @include('frontend.sections.page-banner', ['title' => __('Contact us')])

      <!-- wk-contact-cards-start -->
      <div class="wk-section wk-section--tight">
         <div class="container">
            <div class="row g-4">
               <div class="col-xl-4 col-lg-4 col-md-4 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
                  <div class="wk-contact-card">
                     <div class="wk-contact-card__icon"><i class="fas fa-map-marker-alt"></i></div>
                     <h4>{{ __('Visit Us Daily') }}</h4>
                     <a href="{{ $contact_page->map_link ?? '' }}" target="_blank">{{ $contact_page->address ?? '' }}<br>{{ $contact_page->country ?? '' }}</a>
                  </div>
               </div>
               <div class="col-xl-4 col-lg-4 col-md-4 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
                  <div class="wk-contact-card">
                     <div class="wk-contact-card__icon"><i class="fas fa-phone-volume"></i></div>
                     <h4>{{ __('Contact Us') }}</h4>
                     <a href="tel:{{ $contact_page->contact1 ?? '' }}">{{ $contact_page->contact1 ?? '' }}<br>
                        {{ $contact_page->contact2 ?? '' }}</a>
                  </div>
               </div>
               <div class="col-xl-4 col-lg-4 col-md-4 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".3s">
                  <div class="wk-contact-card">
                     <div class="wk-contact-card__icon"><i class="fas fa-envelope"></i></div>
                     <h4>{{ __('Email Us') }}</h4>
                     <a href="mailto:{{ $contact_page->email1 ?? '' }}">{{ $contact_page->email1 ?? '' }}</a><br>
                     <a href="mailto:{{ $contact_page->email2 ?? '' }}">{{ $contact_page->email2 ?? '' }}</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- wk-contact-cards-end -->

      <!-- wk-contact-form-start -->
      <div class="wk-section wk-section--tight">
         <div class="container">
            <div id="contact" class="wk-contact-form-box wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
               <div class="wk-section__head" style="margin-bottom:30px;">
                  <h2 class="wk-section__title">{{ __('Send us a Message :') }}</h2>
               </div>
               @if ($errors->any())
               <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                  @endforeach
               </ul>
              </div>
              @endif
              @if(Session::has('success'))
              <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
              </div>
              @endif
              @if(Session::has('error'))
              <div class="alert alert-danger" role="alert">
                {{ Session::get('error') }}
              </div>
              @endif
               <form action="{{ route('send.mail') }}" method="post" class="wk-contact-form">
                  @csrf
                  <div class="row g-3">
                     <div class="col-lg-6 col-md-6 col-12">
                        <input class="wk-input @error('name') is-invalid @enderror" type="text" required name="name" maxlength="20" placeholder="{{ __('Enter your Name') }}">
                     </div>
                     <div class="col-lg-6 col-md-6 col-12">
                        <input class="wk-input @error('email') is-invalid @enderror" type="email" required name="email" maxlength="40" placeholder="{{ __('Enter your Mail') }}">
                     </div>
                     <div class="col-lg-6 col-md-6 col-12">
                        <input class="wk-input @error('phone') is-invalid @enderror" type="number" required name="phone" maxlength="15" placeholder="{{ __('Enter your Number') }}">
                     </div>
                     <div class="col-lg-6 col-md-6 col-12">
                        <input class="wk-input @error('subject') is-invalid @enderror" type="text" placeholder="{{ __('Subject') }}" maxlength="100" required name="subject">
                     </div>
                     <div class="col-12">
                        <textarea class="wk-input wk-textarea @error('message') is-invalid @enderror" placeholder="{{ __('Type your Message') }}" maxlength="500" required name="message"></textarea>
                     </div>
                  </div>
                  <button type="submit" class="wk-btn wk-btn-primary">{{ __('Send Message') }}</button>
               </form>
            </div>
         </div>
      </div>
      <!-- wk-contact-form-end -->
   </main>
@endsection
