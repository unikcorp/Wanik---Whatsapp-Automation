@extends('frontend.layouts.main')
@section('content')
@include('frontend.layouts.header')
<main>
      @include('frontend.sections.page-banner', ['title' => __('Recent Blogs'), 'crumb' => __('Blog')])

      <!-- wk-blog-list-start -->
      <div class="wk-section">
         <div class="container">
            <div class="row g-4">
               <div class="col-xxl-8 col-xl-8 col-lg-8">
                  <div id="blog">
                     <div class="row g-4">
                        @foreach($blogs ?? [] as $blog)
                        <div class="col-md-6 wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".2s">
                           <article class="wk-post-card">
                              <a href="{{ url('/blog',$blog->slug) }}" class="wk-post-card__thumb">
                                 <img src="{{ asset($blog->preview->value ?? '') }}" alt="">
                              </a>
                              <div class="wk-post-card__body">
                                 <div class="wk-post-meta">
                                    <span><i class="fal fa-user-circle"></i> {{ __('Admin') }}</span>
                                    <span><i class="fal fa-clock"></i> {{ $blog->created_at->format('F d,Y') }}</span>
                                 </div>
                                 <h3 class="wk-post-card__title">
                                    <a href="{{ url('blog',$blog->slug) }}">{{ $blog->title }}</a>
                                 </h3>
                                 <p>{{ Str::limit($blog->shortDescription->value ?? '',140) }}</p>
                                 <a class="wk-btn wk-btn-outline" href="{{ url('blog',$blog->slug) }}">{{ __('Read More') }}</a>
                              </div>
                           </article>
                        </div>
                        @endforeach
                        @if(count($blogs) == 0)
                        <div class="col-12">
                           <div class="alert alert-warning" role="alert">
                            {{ __('Opps there is no blog post available') }}
                           </div>
                        </div>
                        @endif
                     </div>
                     <div class="wk-pagination">
                       {{ $blogs->appends($request->all())->links('vendor.pagination.bootstrap-5') }}
                     </div>
                  </div>
               </div>
               <div class="col-xxl-4 col-xl-4 col-lg-4">
                  @include('frontend.sections.blog-sidebar')
               </div>
            </div>
         </div>
      </div>
      <!-- wk-blog-list-end -->
   </main>
@endsection
