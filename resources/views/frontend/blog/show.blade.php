@extends('frontend.layouts.main')
@section('content')
@include('frontend.layouts.header')
<main>
	@include('frontend.sections.page-banner', ['title' => Str::limit($blog->title,50), 'crumb' => __('Blog Details')])

	<!-- wk-blog-detail-start -->
	<div class="wk-section">
		<div class="container">
			<div class="row g-4">
				<div class="col-xxl-8 col-xl-8 col-lg-8 col-12">
					<article id="Blog-Details" class="wk-article wow tpfadeUp" data-wow-duration=".7s" data-wow-delay=".1s">
						<div class="wk-article__cover">
							<img src="{{ asset($blog->preview->value ?? '') }}" alt="">
						</div>
						<div class="wk-post-meta">
							<span><i class="fal fa-user-circle"></i> {{ __('Admin') }}</span>
							<span><i class="fal fa-clock"></i> {{ $blog->created_at->format('F d,Y') }}</span>
						</div>
						<h1 class="wk-section__title" style="text-align:left;">
							{{ $blog->title }}
						</h1>
						<p class="wk-section__subtitle" style="text-align:left;">
							{{ $blog->shortDescription->value ?? '' }}
						</p>
						<div class="wk-article__body">
							{!! filterXss($blog->longDescription->value ?? '') !!}
						</div>
						@if(count($blog->tags ?? []) > 0)
						<div class="wk-tagcloud wk-tagcloud--article">
							<span>{{ __('Tag') }}</span>
							@foreach($blog->tags ?? [] as $tag)
							<a href="{{ url('tag/'.$tag->slug.'/'.$tag->id) }}">{{ $tag->title }}</a>
							@endforeach
						</div>
						@endif
					</article>
				</div>
				<div class="col-xxl-4 col-xl-4 col-lg-4">
					@include('frontend.sections.blog-sidebar')
				</div>
			</div>
		</div>
	</div>
	<!-- wk-blog-detail-end -->

</main>
@endsection
