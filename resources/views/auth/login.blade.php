@extends('frontend.layouts.main')
@section('content')
@include('frontend.layouts.header')
<main class="wk-auth-page">
   <div class="wk-auth-card wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">

      <div class="wk-auth-side">
         <div class="wk-auth-side__inner">
            <div class="wk-auth-logo">
               <img src="{{ asset(get_option('primary_data',true)->logo ?? '') }}" alt="">
            </div>
            <h2 class="wk-auth-side__title">{{ __('Welcome') }} <span>{{ __('Back!') }}</span></h2>
            <p class="wk-auth-side__desc">{{ __('Log in to manage your WhatsApp automation, contacts, campaigns and more.') }}</p>

            <div class="wk-auth-side__visual">
               <img src="{{ asset('assets/frontend/img/home/login.png') }}" alt="">
            </div>

            <div class="wk-auth-features">
               <div class="wk-auth-feature">
                  <span class="wk-auth-feature__icon"><i class="fas fa-users"></i></span>
                  <strong>{{ __('Smart Automation') }}</strong>
                  <small>{{ __('Save time & effort') }}</small>
               </div>
               <div class="wk-auth-feature">
                  <span class="wk-auth-feature__icon"><i class="fas fa-chart-line"></i></span>
                  <strong>{{ __('Powerful Analytics') }}</strong>
                  <small>{{ __('Track & improve') }}</small>
               </div>
               <div class="wk-auth-feature">
                  <span class="wk-auth-feature__icon"><i class="fas fa-shield-alt"></i></span>
                  <strong>{{ __('Secure & Reliable') }}</strong>
                  <small>{{ __('Your data is safe') }}</small>
               </div>
            </div>
         </div>
      </div>

      <div class="wk-auth-form-side">
         <div class="wk-auth-form-side__inner">
            <h2 class="wk-auth-form-title">{{ __('Login to your') }} <span>{{ __('account') }}</span></h2>

            <form method="POST" action="{{ route('login') }}" class="wk-auth-form">
               @csrf
               <div class="wk-auth-field">
                  <label for="email">{{ __('Email Address') }}</label>
                  <div class="wk-auth-input">
                     <span class="wk-auth-input__icon"><i class="far fa-envelope"></i></span>
                     <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="{{ __('Enter your email address') }}">
                  </div>
                  @error('email')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
               </div>

               <div class="wk-auth-field">
                  <label for="password">{{ __('Password') }}</label>
                  <div class="wk-auth-input">
                     <span class="wk-auth-input__icon"><i class="far fa-lock"></i></span>
                     <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="{{ __('Enter your password') }}">
                     <button type="button" class="wk-auth-input__toggle" data-toggle-password="password" aria-label="{{ __('Show password') }}"><i class="far fa-eye"></i></button>
                  </div>
                  @error('password')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
               </div>

               <div class="wk-auth-row">
                  <label class="wk-auth-checkbox">
                     <input type="checkbox" name="remember" value="Remember">
                     <span>{{ __('Remember me') }}</span>
                  </label>
                  <a href="{{ route('password.request') }}" class="wk-auth-link">{{ __('Forgot password?') }}</a>
               </div>

               <button class="wk-btn wk-btn-primary w-100 wk-auth-submit" type="submit">{{ __('Log In') }}</button>

               <div class="wk-auth-signup">
                  {{ __("Don't have an account?") }} <a href="{{ url('/pricing') }}">{{ __('Sign up') }}</a>
               </div>
            </form>
         </div>
      </div>

   </div>
</main>

<script>
   document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
      btn.addEventListener('click', function () {
         var input = document.getElementById(btn.getAttribute('data-toggle-password'));
         var icon = btn.querySelector('i');
         var showing = input.type === 'text';
         input.type = showing ? 'password' : 'text';
         icon.classList.toggle('fa-eye', showing);
         icon.classList.toggle('fa-eye-slash', !showing);
      });
   });
</script>
@endsection
