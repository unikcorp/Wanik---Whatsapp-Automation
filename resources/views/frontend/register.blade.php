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
            <h2 class="wk-auth-side__title">{{ __('Create your') }} <span>{{ $plan->title ?? '' }}</span> {{ __('account') }}</h2>
            <p class="wk-auth-side__desc">{{ __('Sign up in minutes and start automating your WhatsApp conversations, campaigns and contacts.') }}</p>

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
            <h2 class="wk-auth-form-title">{{ __('Register your') }} <span>{{ __('account') }}</span></h2>

            <form method="POST" action="{{ url('register-plan',$plan->id) }}" class="wk-auth-form" id="registerForm" novalidate>
               @csrf
               <div class="wk-auth-field">
                  <label for="name">{{ __('Your Name') }}</label>
                  <div class="wk-auth-input">
                     <span class="wk-auth-input__icon"><i class="far fa-user"></i></span>
                     <input id="name" type="text" class="@error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="{{ __('Enter your name') }}">
                  </div>
                  @error('name')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
               </div>

               <div class="wk-auth-field">
                  <label for="email">{{ __('Email Address') }}</label>
                  <div class="wk-auth-input">
                     <span class="wk-auth-input__icon"><i class="far fa-envelope"></i></span>
                     <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email" value="{{ $request->email ?? old('email') }}" required autocomplete="email" placeholder="{{ __('Enter your email address') }}">
                  </div>
                  @error('email')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
               </div>

               <div class="wk-auth-field">
                  <label for="password">{{ __('Password') }}</label>
                  <div class="wk-auth-input">
                     <span class="wk-auth-input__icon"><i class="far fa-lock"></i></span>
                     <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="new-password" maxlength="64" placeholder="{{ __('Create a password') }}">
                     <button type="button" class="wk-auth-input__toggle" data-toggle-password="password" aria-label="{{ __('Show password') }}"><i class="far fa-eye"></i></button>
                  </div>
                  <span class="invalid-feedback" id="passwordError" role="alert"></span>
                  @error('password')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror

                  <ul class="wk-pass-requirements" id="passRequirements">
                     <li data-rule="length"><i class="far fa-circle"></i> {{ __('8-64 characters') }}</li>
                     <li data-rule="upper"><i class="far fa-circle"></i> {{ __('One uppercase letter') }}</li>
                     <li data-rule="lower"><i class="far fa-circle"></i> {{ __('One lowercase letter') }}</li>
                     <li data-rule="number"><i class="far fa-circle"></i> {{ __('One number') }}</li>
                     <li data-rule="special"><i class="far fa-circle"></i> {{ __('One special character') }}</li>
                     <li data-rule="space"><i class="far fa-circle"></i> {{ __('No spaces') }}</li>
                  </ul>

                  <div class="wk-pass-strength" id="passStrength">
                     <div class="wk-pass-strength__bar"><span></span></div>
                     <small class="wk-pass-strength__label">{{ __('Password strength') }}: <b>-</b></small>
                  </div>
               </div>

               <div class="wk-auth-field">
                  <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                  <div class="wk-auth-input">
                     <span class="wk-auth-input__icon"><i class="far fa-lock"></i></span>
                     <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" maxlength="64" placeholder="{{ __('Re-enter your password') }}">
                     <button type="button" class="wk-auth-input__toggle" data-toggle-password="password_confirmation" aria-label="{{ __('Show password') }}"><i class="far fa-eye"></i></button>
                  </div>
                  <span class="invalid-feedback" id="confirmError" role="alert"></span>
               </div>

               <button class="wk-btn wk-btn-primary w-100 wk-auth-submit" type="submit">{{ __('Sign Up') }}</button>

               <div class="wk-auth-signup">
                  {{ __('Already have an account?') }} <a href="{{ url('/login') }}">{{ __('Sign in now') }}</a>
               </div>
            </form>
         </div>
      </div>

   </div>
</main>

<script>
   (function () {
      var passwordInput   = document.getElementById('password');
      var confirmInput    = document.getElementById('password_confirmation');
      var requirementItems = document.querySelectorAll('#passRequirements li');
      var strengthBar     = document.querySelector('#passStrength .wk-pass-strength__bar span');
      var strengthLabel   = document.querySelector('#passStrength .wk-pass-strength__label b');
      var passwordError   = document.getElementById('passwordError');
      var confirmError    = document.getElementById('confirmError');
      var form            = document.getElementById('registerForm');
      var confirmTouched  = false;

      function checkRules(value) {
         return {
            length : value.length >= 8 && value.length <= 64,
            upper  : /[A-Z]/.test(value),
            lower  : /[a-z]/.test(value),
            number : /[0-9]/.test(value),
            special: /[^A-Za-z0-9\s]/.test(value),
            space  : !/\s/.test(value)
         };
      }

      function allRulesPass(rules) {
         return rules.length && rules.upper && rules.lower && rules.number && rules.special && rules.space;
      }

      function updateRequirements(rules) {
         requirementItems.forEach(function (li) {
            var rule   = li.getAttribute('data-rule');
            var passed = !!rules[rule];
            li.classList.toggle('met', passed);
            var icon = li.querySelector('i');
            icon.className = passed ? 'fas fa-check-circle' : 'far fa-circle';
         });
      }

      function updateStrength(value, rules) {
         if (!value.length) {
            strengthBar.style.width = '0%';
            strengthBar.className = '';
            strengthLabel.textContent = '-';
            return;
         }

         var score = 0;
         if (rules.length) score++;
         if (value.length >= 12) score++;
         if (rules.upper) score++;
         if (rules.lower) score++;
         if (rules.number) score++;
         if (rules.special) score++;
         if (!rules.space) score = Math.min(score, 2);

         var label = '{{ __('Weak') }}', pct = 20, cls = 'weak';
         if (score >= 6) {
            label = '{{ __('Strong') }}'; pct = 100; cls = 'strong';
         } else if (score >= 5) {
            label = '{{ __('Good') }}'; pct = 75; cls = 'good';
         } else if (score >= 3) {
            label = '{{ __('Fair') }}'; pct = 50; cls = 'fair';
         }

         strengthBar.style.width = pct + '%';
         strengthBar.className = cls;
         strengthLabel.textContent = label;
      }

      function validatePasswordField(showErrors) {
         var value = passwordInput.value;
         var rules = checkRules(value);

         updateRequirements(rules);
         updateStrength(value, rules);

         var valid = allRulesPass(rules);
         passwordInput.classList.toggle('is-invalid', showErrors && !valid);
         passwordError.textContent = (showErrors && !valid) ? '{{ __('Password does not meet all the requirements below.') }}' : '';

         return valid;
      }

      function validateConfirmField(showErrors) {
         var match = confirmInput.value.length > 0 && confirmInput.value === passwordInput.value;

         confirmInput.classList.toggle('is-invalid', showErrors && !match);
         confirmError.textContent = (showErrors && !match) ? '{{ __('Passwords do not match.') }}' : '';

         return match;
      }

      passwordInput.addEventListener('input', function () {
         validatePasswordField(true);
         if (confirmTouched) validateConfirmField(true);
      });
      passwordInput.addEventListener('blur', function () {
         validatePasswordField(true);
      });

      confirmInput.addEventListener('input', function () {
         confirmTouched = true;
         validateConfirmField(true);
      });
      confirmInput.addEventListener('blur', function () {
         confirmTouched = true;
         validateConfirmField(true);
      });

      form.addEventListener('submit', function (e) {
         var passOk    = validatePasswordField(true);
         var confirmOk = validateConfirmField(true);

         if (!passOk || !confirmOk) {
            e.preventDefault();
            (!passOk ? passwordInput : confirmInput).focus();
         }
      });

      document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
         btn.addEventListener('click', function () {
            var input   = document.getElementById(btn.getAttribute('data-toggle-password'));
            var icon    = btn.querySelector('i');
            var showing = input.type === 'text';
            input.type  = showing ? 'password' : 'text';
            icon.classList.toggle('fa-eye', showing);
            icon.classList.toggle('fa-eye-slash', !showing);
         });
      });
   })();
</script>
@endsection