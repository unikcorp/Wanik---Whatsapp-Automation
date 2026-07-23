<!-- wk-pagehead-start -->
<div class="wk-pagehead">
   <div class="container">
      <div class="wk-pagehead__inner wow tpfadeUp" data-wow-duration=".6s" data-wow-delay=".1s">
         <h1 class="wk-pagehead__title">{{ $title ?? '' }}</h1>
         <div class="wk-pagehead__crumb">
            <a href="{{ url('/') }}">{{ __('Home') }}</a>
            <span>/</span>
            <span>{{ $crumb ?? ($title ?? '') }}</span>
         </div>
      </div>
   </div>
</div>
<!-- wk-pagehead-end -->
