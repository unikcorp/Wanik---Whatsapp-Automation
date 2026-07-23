<div class="header pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-12 col-lg-6 d-flex align-items-center flex-wrap">
          @isset($prev)
          <a href="{{ url($prev) }}" class="btn btn-outline-primary btn-sm btn-icon mb-2 mb-md-0"><i class="fas fa-arrow-left"></i></a>
          @endisset
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links">
              <li class="breadcrumb-item"><a href="{{ url('/login') }}"><i class="fas fa-home"></i></a></li>
              @if(isset($title))
              <li class="breadcrumb-item"><a href="#">{!! $title ?? '' !!}</a></li>
              @endif
              @foreach(request()->segments() as $segment)
              <li class="breadcrumb-item"><a href="#">{{ Str::limit($segment,28) }}</a></li>
              @endforeach
            </ol>
          </nav>
        </div>
        <div class="col-12 col-lg-6 mt-3 mt-lg-0">
          @isset($buttons)
          <div class="d-flex flex-wrap justify-content-start justify-content-lg-end" style="gap:.5rem;">
            @foreach($buttons as $button)
            @if(isset($button['is_button']))
            @if($button['is_button'] == true)
            <button type="button" {!! $button['components'] ?? '' !!} class="btn btn-sm btn-neutral m-0">{!! $button['name'] ?? '' !!}</button>
            @else
            <a href="{{ $button['url'] ?? '' }}" {!! $button['components'] ?? '' !!} class="btn btn-sm btn-neutral m-0">{!! $button['name'] ?? '' !!}</a>
            @endif
            @else
            <a href="{{ $button['url'] ?? '' }}" {!! $button['components'] ?? '' !!} class="btn btn-sm btn-neutral m-0">{!! $button['name'] ?? '' !!}</a>
            @endif
            @endforeach
          </div>
          @endisset
        </div>
      </div>
    </div>
  </div>
</div>