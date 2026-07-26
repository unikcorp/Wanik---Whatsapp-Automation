@extends('layouts.main.app')
@section('head')
@include('layouts.main.headersection',['title'=> __('Edit About Page')])
@endsection
@section('content')
<div class="row">
	<div class="col-12 col-sm-12 col-lg-12">
		<div class="card">
			<div class="card-header">
				<h4>{{ __('About Us') }}</h4>
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-12 col-sm-12 col-md-3">
						<ul class="nav nav-pills flex-column" id="myTab4" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" id="profile-tab4" data-toggle="tab" href="#profile4" role="tab" aria-controls="profile" aria-selected="true">{{ __('Counter Area Section') }}</a>
							</li>
						</ul>
					</div>
					<div class="col-12 col-sm-12 col-md-9">
						<div class="tab-content no-padding" id="myTab2Content">
							<div class="tab-pane fade show active" id="profile4" role="tabpanel" aria-labelledby="profile-tab4">
								<form method="post" action="{{ route('admin.about.store') }}" class="ajaxform">
									@csrf
									<input type="hidden" name="type" value="counter">
									<input type="hidden" name="lang" value="en">

									<div class="form-group">
										<label>{{ __('Years of Experience') }}</label>
										<input type="text" name="counter[experience]"  class="form-control" value="{{ $counter_section->experience ?? '' }}" placeholder="12+" required="">
									</div>
									<div class="form-group">
										<label>{{ __('Active Customers') }}</label>
										<input type="text" name="counter[active_customers]"  class="form-control" value="{{ $counter_section->active_customers ?? '' }}" placeholder="900+" required="">
									</div>
									<div class="form-group">
										<label>{{ __('Positive Reviews') }}</label>
										<input type="text" name="counter[positive_reviews]"  class="form-control" value="{{ $counter_section->positive_reviews ?? '' }}" placeholder="200+" required="">
									</div>
									<div class="form-group">
										<label>{{ __('Satisfied clients') }}</label>
										<input type="text" name="counter[satisfied_customers]"  class="form-control" value="{{ $counter_section->satisfied_customers ?? '' }}" placeholder="600+" required="">
									</div>
									<div class="form-group">
										<button class="btn btn-neutral submit-button" type="submit">{{ __('Update') }}</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection