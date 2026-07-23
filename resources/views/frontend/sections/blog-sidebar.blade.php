<div class="wk-sidebar">
   <div class="wk-sidebar-widget wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
      <h3 class="wk-sidebar-widget__title">{{ __('Search Here') }}</h3>
      <form action="{{ $searchAction ?? url('/blogs') }}" class="wk-sidebar-search">
         <input type="text" name="search" value="{{ $request->search ?? '' }}" placeholder="{{ __('Search your keyword...') }}">
         <button type="submit"><i class="far fa-search"></i></button>
      </form>
   </div>

   @if(count($recent_blogs ?? []) > 0)
   <div class="wk-sidebar-widget wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
      <h3 class="wk-sidebar-widget__title">{{ __('Recent Posts') }}</h3>
      @foreach($recent_blogs as $recent_blog)
      <div class="wk-sidebar-recent">
         <a href="{{ url('/blog',$recent_blog->slug) }}" class="wk-sidebar-recent__thumb">
            <img src="{{ asset($recent_blog->preview->value ?? '') }}" alt="">
         </a>
         <div>
            <span class="wk-sidebar-recent__date">{{ $recent_blog->created_at->format('d F, Y') }}</span>
            <h4 class="wk-sidebar-recent__title"><a href="{{ url('/blog',$recent_blog->slug) }}">{{ Str::limit($recent_blog->title,35) }}</a></h4>
         </div>
      </div>
      @endforeach
   </div>
   @endif

   @if(count($categories ?? []) > 0)
   <div class="wk-sidebar-widget wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".3s">
      <h3 class="wk-sidebar-widget__title">{{ __('Categories') }}</h3>
      <ul class="wk-sidebar-list">
         @foreach($categories as $category)
         <li><a href="{{ url('category/'.$category->slug.'/'.$category->id) }}">{{ $category->title }}<i class="fal fa-angle-right"></i></a></li>
         @endforeach
      </ul>
   </div>
   @endif

   @if(count($tags ?? []) > 0)
   <div class="wk-sidebar-widget wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".4s">
      <h3 class="wk-sidebar-widget__title">{{ __('Tags') }}</h3>
      <div class="wk-tagcloud">
         @foreach($tags as $tag)
         <a href="{{ url('tag/'.$tag->slug.'/'.$tag->id) }}">{{ $tag->title }}</a>
         @endforeach
      </div>
   </div>
   @endif
</div>
