@php
   $wkFaqs = ($faqs ?? collect())->filter(fn($faq) => ($faq->slug ?? '') !== 'top')->values();
@endphp
@if(count($wkFaqs))
<!-- wk-faq-start -->
<div class="wk-section">
   <div class="container">
      <div class="wk-section__head">
         <h2 class="wk-section__title">{{ $faqTitle ?? __('Frequently asked questions') }}</h2>
      </div>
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
