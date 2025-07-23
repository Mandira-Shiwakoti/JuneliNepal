@php 
  $abouts=\App\Models\About::all();
@endphp


<div class="section">
		<div class="container">
			<div class="row mb-5 align-items-center justify-content-between">
			@foreach($abouts as $about)
				@if($about ==="About Us")
				<div class="col-lg-5" data-aos="fade-up" data-aos-delay="0">
					<span class="subheading mb-3">Who we are</span>
					<h2 class="heading">{{$about->title}}</h2>
					<p>{{$about->description}}</p>
				</div>

				<div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
					<blockquote>
						{{$about->description}}
					</blockquote>
				</div>
			</div>
			@endif
			@endforeach
			<div class="row justify-content-between">
				<div class="col-lg-5 pe-lg-5" data-aos="fade-up" data-aos-delay="200">

					<ul class="nav nav-pills mb-5 custom-nav-pills" id="pills-tab" role="tablist">
					@foreach($abouts as $about)
						@if($about->title==="Our Mission")
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="pills-mission-tab" data-bs-toggle="pill" data-bs-target="#pills-mission" type="button" role="tab" aria-controls="pills-mission" aria-selected="true">{{$about->title}}</button>
						</li>
					
						
						@elseif($about->title==="Our Vision")
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="pills-values-tab" data-bs-toggle="pill" data-bs-target="#pills-values" type="button" role="tab" aria-controls="pills-values" aria-selected="false">{{$about->title}}</button>
						</li>
						

						@elseif($about->title==="Our History")
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="pills-history-tab" data-bs-toggle="pill" data-bs-target="#pills-history" type="button" role="tab" aria-controls="pills-history" aria-selected="false">{{$about->title}}</button>
						</li>
						@endif
					@endforeach
					</ul>
					<div class="tab-content" id="pills-tabContent">
					@foreach($abouts as $about)
						@if($about->title==="Our Mission")
						<div class="tab-pane fade show active" id="pills-mission" role="tabpanel" aria-labelledby="pills-mission-tab">
							<h2 class="mb-3 text-primary fw-bold">{{$about->title}}</h2>
							<p>{{$about->description}}</p>
							<p>{{$about->description}}</p>
							<p class="mt-5">
								<a href="#" class="btn btn-primary me-4">Donate Now</a>
								<a href="#" class="link-more">Learn More <span class="icon-chevron-right"></span></a>
							</p>
						</div>
						

						@elseif($about->title==="Our Vision")
						<div class="tab-pane fade" id="pills-values" role="tabpanel" aria-labelledby="pills-values-tab">
							<h2 class="mb-3 text-primary fw-bold">{{$about->title}}</h2>
							<p>{{$about->description}}</p>
							<p>{{$about->description}}</p>
							<p class="mt-5">
								<a href="#" class="btn btn-primary me-4">Be A Volunteer</a>
								<a href="#" class="link-more">Learn More <span class="icon-chevron-right"></span></a>
							</p>
						</div>
					
						<div class="tab-pane fade" id="pills-history" role="tabpanel" aria-labelledby="pills-history-tab">
                        @elseif($about->title==="Our History")
							<h2 class="mb-3 text-primary fw-bold">{{$about->title}}</h2>
							<p>{{$about->description}}</p>
							<p>{{$about->description}}</p>
							<p class="mt-5">
								<a href="#" class="btn btn-primary me-4">Be a Sponsor</a>
								<a href="#" class="link-more">Learn More <span class="icon-chevron-right"></span></a>
							</p>
						</div>
						@endif
					@endforeach
					</div>

				</div>
				<div class="col-lg-6">
					<div class="overlap-imgs">
						<img src="{{asset('assets/images/img_v_2-min.jpg')}}" alt="Image" class="img-fluid rounded" data-aos="fade-up" data-aos="100">
						
					</div>
				</div>		
			</div>		
		</div>		
	</div>