<!-- /*
* Template Name: Volunteer
* Template Author: Untree.co
* Tempalte URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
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

					<h1 class="heading text-white mb-2" data-aos="fade-up">The Causes</h1>
					<p data-aos="fade-up" class=" mb-5 text-white lead text-white-50">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Illum minima dignissimos hic mollitia eius et quam ducimus maiores eos magni.</p>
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
				<div class="col-lg-4 col-md-6">
					<div class="causes-item bg-white">
						<a href="#"><img src="{{asset('assets/images/img_v_1-min.jpg')}}" alt="Image" class="img-fluid mb-4 rounded"></a>
						<div class="px-4 pb-5 pt-3">

							<h3><a href="#">Food for the Hungry</a></h3>
							<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta labore eligendi tempora laudantium voluptate, amet ad libero facilis nihil officiis.</p>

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
				<div class="col-lg-4 col-md-6">
					<div class="causes-item bg-white">
						<a href="#"><img src="{{asset('assets/images/img_v_2-min.jpg')}}" alt="Image" class="img-fluid mb-4 rounded"></a>
						<div class="px-4 pb-5 pt-3">
							<h3><a href="#">Education for Children</a></h3>
							<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta labore eligendi tempora laudantium voluptate, amet ad libero facilis nihil officiis.</p>

							<div class="progress mb-2">
								<div class="progress-bar" role="progressbar" style="width: 68%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">68%</div>
							</div>

							<div class="d-flex mb-4 justify-content-between amount">
								<div>$7,597.00</div>
								<div>$10,000.00</div>
							</div>
							<div>
								<a href="#" class="btn btn-primary">Donate Now</a>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-4 col-md-6">
					<div class="causes-item bg-white">
						<a href="#"><img src="{{asset('assets/images/img_v_3-min.jpg')}}" alt="Image" class="img-fluid mb-4 rounded"></a>
						<div class="px-4 pb-5 pt-3">
							<h3><a href="#">Support Livelihood</a></h3>
							<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta labore eligendi tempora laudantium voluptate, amet ad libero facilis nihil officiis.</p>

							<div class="progress mb-2">
								<div class="progress-bar" role="progressbar" style="width: 87%;" aria-valuenow="87" aria-valuemin="0" aria-valuemax="100">87%</div>
							</div>

							<div class="d-flex mb-4 justify-content-between amount">
								<div>$19,509.00</div>
								<div>$25,000.00</div>
							</div>
							<div>
								<a href="#" class="btn btn-primary">Donate Now</a>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-4 col-md-6">
					<div class="causes-item bg-white">
						<a href="#"><img src="{{asset('assets/images/img_v_4-min.jpg')}}" alt="Image" class="img-fluid mb-4 rounded"></a>
						<div class="px-4 pb-5 pt-3">

							<h3><a href="#">Food for the Hungry</a></h3>
							<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta labore eligendi tempora laudantium voluptate, amet ad libero facilis nihil officiis.</p>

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

				<div class="col-lg-4 col-md-6">
					<div class="causes-item bg-white">
						<a href="#"><img src="{{asset('assets/images/img_v_5-min.jpg')}}" alt="Image" class="img-fluid mb-4 rounded"></a>
						<div class="px-4 pb-5 pt-3">
							<h3><a href="#">Education for Children</a></h3>
							<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta labore eligendi tempora laudantium voluptate, amet ad libero facilis nihil officiis.</p>

							<div class="progress mb-2">
								<div class="progress-bar" role="progressbar" style="width: 54%;" aria-valuenow="54" aria-valuemin="0" aria-valuemax="100">54%</div>
							</div>

							<div class="d-flex mb-4 justify-content-between amount">
								<div>$6,031.00</div>
								<div>$10,000.00</div>
							</div>
							<div>
								<a href="#" class="btn btn-primary">Donate Now</a>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-4 col-md-6">
					<div class="causes-item bg-white">
						<a href="#"><img src="{{asset('assets/images/img_v_6-min.jpg')}}" alt="Image" class="img-fluid mb-4 rounded"></a>
						<div class="px-4 pb-5 pt-3">
							<h3><a href="#">Support Livelihood</a></h3>
							<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta labore eligendi tempora laudantium voluptate, amet ad libero facilis nihil officiis.</p>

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

			</div>		
		</div>		
	</div>



	@include('frontend.instagram')

    @include('frontend.footer')







	@include('frontend.script')
</body>
</html>
