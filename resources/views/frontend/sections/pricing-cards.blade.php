@if(count($plans ?? []))
<!-- wk-pricing-start -->
<div id="price" class="wk-section">
   <div class="container">
      <div class="wk-section__head">
         <h2 class="wk-section__title">{{ __('Pricing to suite all size of business') }}</h2>
         <p class="wk-section__subtitle">{{ __('*We help companies of all sizes') }}</p>
      </div>
      <div class="row g-4 align-items-center">
         @foreach($plans as $plan)
         <div class="col-xl-4 col-lg-4 col-md-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
            <div class="wk-price-card {{ $plan->is_recommended == 1 ? 'wk-price-card--active' : '' }}">
               <div class="wk-price-card__top">
                  <span class="wk-price-card__icon"><i class="{{ $plan->iconname }}"></i></span>
                  <span class="wk-price-card__name">{{ $plan->title }}</span>
               </div>
               <h3 class="wk-price-card__amount">{{ amount_format($plan->price,'icon') }} <small>{{ $plan->days == 30 ? '/month' : '/year' }}</small></h3>
               <ul class="wk-price-card__list">
                  @foreach($plan->data ?? [] as $key => $data)
                  @if(!(planData($key,$data)['value'] == false && planData($key,$data)['is_bool'] == true))
                  <li><i class="fas fa-check-circle"></i> {{ ucfirst(str_replace('_',' ',planData($key,$data)['title'])) }}</li>
                  @endif
                  @endforeach
               </ul>
               <a class="wk-btn {{ $plan->is_recommended == 1 ? 'wk-btn-primary' : 'wk-btn-outline' }}" href="{{ url('/register',$plan->id) }}">{{ $plan->is_trial == 1 ? __('Free '.$plan->trial_days.' days trial') : __('Sign Up Now') }}</a>
            </div>
         </div>
         @endforeach
      </div>
   </div>
</div>
<!-- wk-pricing-end -->
@endif
