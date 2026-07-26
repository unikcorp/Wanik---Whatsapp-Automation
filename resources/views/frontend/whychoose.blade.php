<!-- wk-choose-start -->
<div class="wk-choose">
   <div class="container">
      <div class="wk-section__head wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
         <h2 class="wk-section__title">{{ get_option('why-choose',true, true)->title ?? '' }}</h2>
         <p class="wk-section__subtitle">{{ get_option('why-choose',true, true)->subtitle ?? '' }}</p>
      </div>
      @if(!empty(get_option('why-choose',true, true)->left_button_image ?? '') || !empty(get_option('why-choose',true, true)->right_button_image ?? ''))
      <div class="wk-choose__badges wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
         @if(!empty(get_option('why-choose',true, true)->left_button_image ?? ''))
         <a href="{{ url(get_option('why-choose',true, true)->left_button_link ?? '') }}"><img src="{{ asset(get_option('why-choose',true, true)->left_button_image) }}" alt=""></a>
         @endif
         @if(!empty(get_option('why-choose',true, true)->right_button_image ?? ''))
         <a href="{{ url(get_option('why-choose',true, true)->right_button_link ?? '') }}"><img src="{{ asset(get_option('why-choose',true, true)->right_button_image) }}" alt=""></a>
         @endif
      </div>
      @endif
   </div>
</div>
<!-- wk-choose-end -->

<!-- wk-choose-stats-start -->
<div class="wk-section wk-section--grey">
   <div class="container">
      <div class="row g-4">
         <div class="col-xl-4 col-lg-4 d-flex justify-content-center wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
            <div class="wk-stat-item">
               <span class="wk-stat-item__icon"><i class="fas fa-user-check"></i></span>
               <div>
                  <h4><span class="counter">{{ get_option('why-choose',true, true)->left_block_value ?? '' }}</span></h4>
                  <span>{{ get_option('why-choose',true, true)->left_block_title ?? '' }}</span>
               </div>
            </div>
         </div>
         <div class="col-xl-4 col-lg-4 d-flex justify-content-center wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
            <div class="wk-stat-item">
               <span class="wk-stat-item__icon"><i class="fas fa-users"></i></span>
               <div>
                  <h4><span class="counter">{{ get_option('why-choose',true, true)->center_block_value ?? '' }}</span></h4>
                  <span>{{ get_option('why-choose',true, true)->center_block_title ?? '' }}</span>
               </div>
            </div>
         </div>
         <div class="col-xl-4 col-lg-4 d-flex justify-content-center wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".3s">
            <div class="wk-stat-item">
               <span class="wk-stat-item__icon"><i class="fas fa-star"></i></span>
               <div>
                  <h4><span class="counter">{{ get_option('why-choose',true, true)->right_block_value ?? '' }}</span></h4>
                  <span>{{ get_option('why-choose',true, true)->right_block_title ?? '' }}</span>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- wk-choose-stats-end -->
