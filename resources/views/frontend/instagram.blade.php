@php
   $photos=\App\Models\Photo::all()
@endphp
<div class="section sec-instagram pb-0">
		<div class="container mb-5">
			<div class="row align-items-center">
				<div class="col-lg-3" data-aos="fade-up">
					<span class="subheading mb-3">Instagram</span>
					<h2 class="heading">We Are In Instagram</h2>
				</div>
				<div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
					<p>
					Lorem ipsum, dolor sit amet consectetur adipisicing elit. Temporibus, aperiam sint voluptatum? Molestiae debitis, ipsum, rem ipsa voluptatum cupiditate quaerat!</p>
				</div>
			</div>
		</div>
       
		
		<div class="instagram-slider-wrap" data-aos="fade-up" data-aos-delay="200">
			<div class="instagram-slider" id="instagram-slider">
            @foreach($photos as $photo)
		        @if($photo->category==='Instagram')
				<div class="item">
					<a class="instagram-item">
						<span class="icon-instagram"></span>
						<img src="{{asset('storage/' . $photo->image)}}" alt="Image" class="img-fluid">		
					</a>
				</div>
				@endif
			@endforeach

				


			</div>
		</div>

	</div>