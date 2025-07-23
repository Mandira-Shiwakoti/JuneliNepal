<!-- /*
* Template Name: Volunteer
* Template Author: Untree.co
* Tempalte URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
@php 
   $album=\App\Models\Album::with('photos')->where('title','The Causes')->first();

@endphp
 
<!doctype html>
<html lang="en">
<head>
	<!-- Required meta tags -->
	@include('frontend.html_header')

	<title>Volunteer &mdash; Free Bootstrap 5 Website Template by Untree.co</title>
</head>
<body>

	@include('frontend.navbar')

	<div class="hero overlay" style="background-image: url('/assets/images/hero_1.jpg')">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6 text-center mx-auto">
					<span class="subheading-white text-white mb-3" data-aos="fade-up">Causes</span>

					<h1 class="heading text-white mb-2" data-aos="fade-up">{{$album->title}}</h1>
					<p data-aos="fade-up" class=" mb-5 text-white lead text-white-50">{{$album->description}}</p>
					<p data-aos="fade-up"  data-aos-delay="100">
						<a href="#" class="btn btn-primary me-4">Donate Now</a> 
					</p>		
					
				</div>

				
			</div>
		</div>
	</div>

	

	<div class="section bg-light">
		<div class="container">
			<div class="row">
				@foreach($album->photos as $photo)
				<div class="col-lg-4 col-md-6">
					<div class="causes-item bg-white">
						<a href="#"><img src="{{asset('storage/'. $photo->image)}}" alt="Image" class="img-fluid mb-4 rounded"></a>
						<div class="px-4 pb-5 pt-3">

							<h3><a href="#">{{$photo->title}}</a></h3>
							<p>{{$photo->description}}</p>

							<div class="progress mb-2">
								<div class="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
							</div>

							<div class="d-flex mb-4 justify-content-between amount">
								<div>$509.00</div>
								<div>$10,000.00</div>
							</div>
							<div>
								<a href="#" class="btn btn-primary">Donate Now</a>
							</div>
						</div>
					</div>
				</div>
				@endforeach		
				

			</div>		
		</div>		
	</div>



	@include('frontend.instagram')

    @include('frontend.footer')







	@include('frontend.script')
</body>
</html>
