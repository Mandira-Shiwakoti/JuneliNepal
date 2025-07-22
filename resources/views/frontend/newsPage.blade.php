<!-- /*
* Template Name: Volunteer
* Template Author: Untree.co
* Tempalte URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
@php 
   $posts=\App\Models\Post::with('category')->get();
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

	@foreach($posts as $post)
	 @if($post->category && $post->category->title === 'Background Image')
	<div class="hero overlay" style="background-image: url('{{asset('storage/'.$post->file_path)}}')">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6 text-center mx-auto">
					<span class="subheading-white text-white mb-3" data-aos="fade-up">News</span>

					<h1 class="heading text-white mb-2" data-aos="fade-up">{{$post->title}}</h1>
					<p data-aos="fade-up" class=" mb-5 text-white lead text-white-50">{{$post->description}}</p>
					
				</div>

				
			</div>
		</div>
	</div>
	@endif
    @endforeach

	

	<div class="section bg-light">
		<div class="container">
			<div class="row">

			@foreach($posts as $post)
			  @if($post->category && $post->category->title === 'News')
				<div class="col-lg-4 col-md-6">
					<div class="causes-item bg-white">
						<a href="#"><img src="{{asset('storage/'.$post->file_path)}}" alt="Image" class="img-fluid mb-4 rounded"></a>
						<div class="px-4 pb-3 pt-3">
							<span class="date">{{$post->date->format('F j, Y')}}</span>
							<h3><a href="#">{{$post->title}}</a></h3>
							<p>{{$post->description}}</p>
							<p><a href="#" class="d-flex align-items-center more2"><span>Read More</span> <span class="icon-chevron-right"></span></a></p>

							
						</div>
					</div>
				</div>	
				@endif
				@endforeach	
				

			</div>	

			<div class="row align-items-center py-5">
				<div class="col-lg-3">
					<!-- Pagination (1 of 10) -->
				</div>
				<div class="col-lg-6 text-center">
					<div class="custom-pagination">
						<a href="#">1</a>
						<a href="#" class="active">2</a>
						<a href="#">3</a>
						<a href="#">4</a>
						<a href="#">5</a>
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
