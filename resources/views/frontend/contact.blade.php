<!-- /*
* Template Name: Volunteer
* Template Author: Untree.co
* Tempalte URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->

@php
  $photos=\App\Models\Album::all();
  $links=\App\Models\Link::all();
@endphp
<!doctype html>
<html lang="en">
<head>

   
	<!-- Required meta tags -->
	@include('frontend.html_header')


	</style>

	<title>Volunteer &mdash; Free Bootstrap 5 Website Template by Untree.co</title>
</head>
<body>
@include('frontend.navbar')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" onclick="dismissAlert()">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <script>
        function dismissAlert() {
            const alert = document.getElementById('success-alert');
            alert.remove();
            
            // Optional: Remove the success message from session storage
            @php
                session()->forget('success');
            @endphp
        }
    </script>
@endif
    @foreach($photos as $photo)
	  @if($photo->title==='Contact Us')
	<div class="hero overlay" style="background-image: url({{asset('storage/'. $photo->image)}})">
		<div class="container">
			<div class="row align-items-center justify-content-center">
				
				<div class="col-lg-6 text-center">
					<h1 class="heading text-white mb-2" data-aos="fade-up">{{$photo->title}}</h1>
					<p data-aos="fade-up" class=" mb-5 text-white lead text-white-50">{{$photo->description}}</p>
					<p data-aos="fade-up"  data-aos-delay="100">
						<a href="#" class="btn btn-primary me-4">Donate Now</a> 
					</p>		
					
				</div>
				@endif
				@endforeach

				
			</div>
		</div>
	</div>

	<div class="section">
		<div class="container">
			<div class="row mb-5">
				<div class="col-lg-6" data-aos="fade-up">
					<h2 class="heading">Get In Touch</h2>
					<p class="text-black-50">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
				</div>
			</div>

			<form action="{{route('contact.send')}}" class="row justify-content-between">
                @csrf
				<div class="col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="100">
					<div class="row">

						<div class="mb-3 col-lg-6">
							<label for="name" class="ps-3 fw-bold mb-2">Name</label>
							<input type="text" class="form-control" id="name" id="name" name="name" placeholder="Your Name">
						</div>
						<div class="mb-3 col-lg-6">
							<label for="email" class="ps-3 fw-bold mb-2">Email</label>
							<input type="email" class="form-control" id="email" name="email">
						</div>

						<div class="mb-3 col-lg-12">
							<label for="message" class="ps-3 fw-bold mb-2">Message</label>
							<textarea name="message" id="message" class="form-control" cols="30" rows="10" name="messsage"></textarea>
						</div>	

						<div class="col-lg-6">
							<input type="submit" class="btn btn-primary text-white py-3" value="Send Message">
						</div>

					</div>
				</div>
				<div class="col-md-6 col-lg-5" data-aos="fade-up" data-aos-delay="200">
					<div class="row">
						<div class="col-6 col-lg-6 mb-4">
							<h3 class="h6 fw-bold text-secondary">Address</h3>
							<p>43 Raymouth Rd. Baltemoer, London 3910</p>
						</div>
						<div class="col-6 col-lg-6 mb-4">
							<h3 class="h6 fw-bold text-secondary">Phone</h3>
							<p>
								+1 939 3839 399 <br>
								+1 492 5991 203
							</p>
						</div>
                       
						<div class="col-6 col-lg-6 mb-4">
							<h3 class="h6 fw-bold text-secondary">Follow</h3>
							
							<ul class="list-unstyled social-custom">
						@foreach($links as $link)	
							    @if($link->title==='Instagram')
								<li><a href="{{$link->link}}"><span class="fab fa-instagram me-2"></span></a></li>
								@elseif($link->title==='dribble')
								<li><a href="{{$link->link}}"><span class="fab fa-dribbble"></span></a></li>
								@elseif($link->title==='Facebook')
								<li><a href="{{$link->link}}"><span class="fab fa-facebook-f"></span></a></li>
								@elseif($link->title==='linked In')
								<li><a href="{{$link->link}}"><span class="fab fa-linkedin-in"></span></a></li>
								@elseif($link->title==='Pinterest')
								<li><a href="{{$link->link}}"><span class="fab fa-pinterest-p"></span></a></li>
								@elseif($link->title==='twitter')
								<li><a href="{{$link->link}}"><span class="fab fa-twitter"></span></a></li>
								@endif
						@endforeach
							</ul>
						</div>
						<div class="col-6 col-lg-6 mb-4">
							@foreach($links as $link)
							@if($link->title==='email')
							<h3 class="h6 fw-bold text-secondary">{{$link->title}}</h3>
							
							<p>
								<a href="{{$link->link}}">{{$link->link}}</a>
							</p>
						</div>
						@endif
						@endforeach

					</div>
				</div>
				

			</form>
		</div>
	</div>

	@include('frontend.instagram')

	@include('frontend.footer')


   @include('frontend.script')
</body>
</html>
