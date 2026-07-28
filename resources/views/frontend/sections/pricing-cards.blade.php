@if(count($plans ?? []))
<!-- wk-pricing-start -->
<div id="price" class="wk-section">
   <div class="container">
      <div class="wk-section__head">
         <h2 class="wk-section__title">{{ __('Pricing to suite all size of business') }}</h2>
         <p class="wk-section__subtitle">{{ __('*We help companies of all sizes') }}</p>
      </div>
      <div class="wk-price-grid-outer wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
         <span class="wk-price-grid__fade wk-price-grid__fade--left" aria-hidden="true"></span>
         <span class="wk-price-grid__fade wk-price-grid__fade--right" aria-hidden="true"></span>
         <div class="wk-price-grid-wrap" id="wkPriceGridWrap">
         <div class="wk-price-grid" id="wkPriceGrid">
            @foreach($plans as $plan)
            <div class="wk-price-grid__item {{ $plan->is_recommended == 1 ? 'wk-price-grid__item--highlight' : '' }} wow tpfadeUp" data-wow-duration=".7s" data-wow-delay="{{ .1 + $loop->index * .12 }}s">
               <div class="wk-price-card {{ $plan->is_recommended == 1 ? 'wk-price-card--active' : '' }}">
                  @if($plan->is_recommended == 1)
                  <span class="wk-price-card__ribbon">{{ __('Best Value') }}</span>
                  @endif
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
   </div>
</div>
<!-- wk-pricing-end -->
<script>
(function () {
   var track = document.getElementById('wkPriceGrid');
   var wrap = document.getElementById('wkPriceGridWrap');
   if (!track || !wrap) return;
   var outer = wrap.parentElement;
   var fadeLeft = outer.querySelector('.wk-price-grid__fade--left');
   var fadeRight = outer.querySelector('.wk-price-grid__fade--right');

   function updateFades() {
      if (!fadeLeft || !fadeRight) return;
      var scrollable = track.scrollWidth > wrap.clientWidth + 1;
      fadeLeft.style.opacity = scrollable && wrap.scrollLeft > 4 ? '1' : '0';
      fadeRight.style.opacity = scrollable && wrap.scrollLeft < (wrap.scrollWidth - wrap.clientWidth - 4) ? '1' : '0';
   }
   wrap.addEventListener('scroll', updateFades);
   window.addEventListener('resize', updateFades);
   updateFades();

   // Let a vertical mouse-wheel scroll the row horizontally when hovered,
   // since the scrollbar itself is hidden for a cleaner look.
   wrap.addEventListener('wheel', function (e) {
      if (track.scrollWidth <= wrap.clientWidth) return;
      if (Math.abs(e.deltaY) <= Math.abs(e.deltaX)) return;
      e.preventDefault();
      wrap.scrollLeft += e.deltaY;
   }, { passive: false });

   // Click-and-drag scrolling for desktop mouse users.
   var isDown = false, startX, startScroll;
   wrap.addEventListener('mousedown', function (e) {
      isDown = true;
      wrap.classList.add('is-dragging');
      startX = e.pageX;
      startScroll = wrap.scrollLeft;
   });
   ['mouseleave', 'mouseup'].forEach(function (evt) {
      wrap.addEventListener(evt, function () {
         isDown = false;
         wrap.classList.remove('is-dragging');
      });
   });
   wrap.addEventListener('mousemove', function (e) {
      if (!isDown) return;
      e.preventDefault();
      wrap.scrollLeft = startScroll - (e.pageX - startX);
   });
})();
</script>
@endif
