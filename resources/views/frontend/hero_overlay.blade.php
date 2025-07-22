@php
 $welcome= \App\Models\Welcome::latest()->first();

@endphp

<div class="hero overlay" style="background-image: url('{{ asset('storage/' . $welcome->image) }}')">
		<div class="container">
			<div class="row align-items-center justify-content-between">
				<div class="col-lg-6 text-left">
					<span class="subheading-white text-white mb-3" data-aos="fade-up">Volunteer</span>
					<h1 class="heading text-white mb-2" data-aos="fade-up">{{$welcome->title}}</h1>
					<p data-aos="fade-up" class=" mb-5 text-white lead text-white-50">{{$welcome->description}}
                      </p>
					<p data-aos="fade-up"  data-aos-delay="100">
						<a href="#" class="btn btn-primary me-4 d-inline-flex align-items-center"> <span class="icon-attach_money me-2"></span><span>Donate Now</span></a> 
						<a href="https://www.youtube.com/watch?v=mwtbEGNABWU" class="text-white glightbox d-inline-flex align-items-center"><span class="icon-play me-2"></span><span>Watch the video</span></a>
					</p>		
					
				</div>

				
			</div>
		</div>
	</div>