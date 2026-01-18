{{-- 
	Үл хөдлөх хөрөнгийн дэлгэрэнгүй хуудас
	Property details page - This is a template file that should receive $property data from controller
--}}
@extends('master.master')

{{-- Hero section with property title and breadcrumb --}}
@section('hero')
	<div class="hero page-inner overlay" style="background-image: url('{{ asset('images/hero_bg_3.jpg') }}')">
		<div class="container">
			<div class="row justify-content-center align-items-center">
				<div class="col-lg-9 text-center mt-5">
					{{-- Үл хөдлөх хөрөнгийн гарчиг - Property title --}}
					<h1 class="heading" data-aos="fade-up">
						{{ $property->title ?? '5232 California AVE. 21BC' }}
					</h1>

					{{-- Breadcrumb navigation --}}
					<nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
						<ol class="breadcrumb text-center justify-content-center">
							<li class="breadcrumb-item">
								<a href="{{ route('properties.index') }}">Нүүр</a>
							</li>
							<li class="breadcrumb-item">
								<a href="{{ route('properties.index') }}">Үл хөдлөх</a>
							</li>
							<li class="breadcrumb-item active text-white-50" aria-current="page">
								{{ $property->title ?? '5232 California AVE. 21BC' }}
							</li>
						</ol>
					</nav>
				</div>
			</div>
		</div>
	</div>
@endsection

{{-- Үндсэн контент - Main content --}}
@section('content')
	<div class="section">
		<div class="container">
			<div class="row justify-content-between">
				{{-- Зураг харуулах хэсэг - Image gallery section --}}
				<div class="col-lg-7">
					<div class="img-property-slide-wrap">
						<div class="img-property-slide">
							{{-- Үндсэн зураг - Main image --}}
							<img src="{{ asset($property->thumbnail ?? 'images/img_1.jpg') }}" 
								 alt="{{ $property->title ?? 'Property Image' }}" 
								 class="img-fluid" />
							
							{{-- Нэмэлт зургууд байвал харуулах - Show additional images if available --}}
							@if(isset($property->images) && $property->images->count() > 0)
								@foreach($property->images as $image)
									<img src="{{ asset('storage/' . $image->path) }}" 
										 alt="{{ $property->title }}" 
										 class="img-fluid" />
								@endforeach
							@else
								{{-- Default зургууд - Default images --}}
								<img src="{{ asset('images/img_2.jpg') }}" alt="Image" class="img-fluid" />
								<img src="{{ asset('images/img_3.jpg') }}" alt="Image" class="img-fluid" />
							@endif
						</div>
					</div>
				</div>
				
				{{-- Мэдээлэл ба агент хэсэг - Information and agent section --}}
				<div class="col-lg-4">
					{{-- Үл хөдлөх хөрөнгийн гарчиг - Property title --}}
					<h2 class="heading text-primary">
						{{ $property->title ?? '5232 California Ave. 21BC' }}
					</h2>
					
					{{-- Байршил - Location --}}
					<p class="meta">
						{{ $property->city ?? 'California' }}, {{ $property->country ?? 'United States' }}
					</p>
					
					{{-- Тайлбар - Description --}}
					<p class="text-black-50">
						{{ $property->description ?? 'Энэ байршил нь төвлөрсөн дэд бүтэц, тансаг орчинтой бөгөөд гэр бүл эсвэл хөрөнгө оруулалтын зорилтод тохиромжтой.' }}
					</p>
					
					{{-- Нэмэлт мэдээлэл - Additional information --}}
					@if(isset($property->additional_info))
						<p class="text-black-50">
							{{ $property->additional_info }}
						</p>
					@else
						<p class="text-black-50">
							Барилгын чанар, орчны тав тух, ойр орчмын үйлчилгээ бүгд санал болгож буй үнэ цэнэ бүрдэж байна.
						</p>
					@endif

					{{-- Агентийн мэдээлэл - Agent information box --}}
					<div class="d-block agent-box p-5">
						<div class="img mb-4">
							<img src="{{ asset($property->agent_photo ?? 'images/person_2-min.jpg') }}" 
								 alt="Agent" 
								 class="img-fluid" />
						</div>
						<div class="text">
							{{-- Агентийн нэр - Agent name --}}
							<h3 class="mb-0">{{ $property->agent_name ?? 'Alicia Huston' }}</h3>
							<div class="meta mb-3">Үл хөдлөх хөрөнгийн агент</div>
							
							{{-- Агентийн тайлбар - Agent description --}}
							<p>
								Манай агентууд таны хэрэгцээнд нийцсэн зөвлөгөө өгч, шилдэг шийдлийг санал болгоно.
							</p>
							
							{{-- Агентийн сошиал холбоосууд - Agent social links --}}
							<ul class="list-unstyled social dark-hover d-flex">
								<li class="me-1">
									<a href="{{ $property->agent_instagram ?? '#' }}" target="_blank">
										<span class="icon-instagram"></span>
									</a>
								</li>
								<li class="me-1">
									<a href="{{ $property->agent_twitter ?? '#' }}" target="_blank">
										<span class="icon-twitter"></span>
									</a>
								</li>
								<li class="me-1">
									<a href="{{ $property->agent_facebook ?? '#' }}" target="_blank">
										<span class="icon-facebook"></span>
									</a>
								</li>
								<li class="me-1">
									<a href="{{ $property->agent_linkedin ?? '#' }}" target="_blank">
										<span class="icon-linkedin"></span>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection