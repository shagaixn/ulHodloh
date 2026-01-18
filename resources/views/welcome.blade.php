{{-- 
	Нүүр хуудас - Сүүлд нэмэгдсэн үл хөдлөх хөрөнгийг харуулна
	Welcome page - Displays recently added properties
--}}
@extends('master.master')

{{-- Hero section --}}
@section('hero')
	@include('master.hero')
@endsection

{{-- Үндсэн контент - Main content --}}
@section('content')
	{{-- Үл хөдлөх хөрөнгийн жагсаалтыг шалгах - Check if properties exist --}}
	@if(isset($properties) && $properties->count())
		<div class="section">
			<div class="container">
				{{-- Гарчиг хэсэг - Header section --}}
				<div class="row mb-5 align-items-center">
					<div class="col-lg-6">
						<h2 class="font-weight-bold text-primary heading">Сүүлд нэмэгдсэн</h2>
					</div>
				</div>

				{{-- Үл хөдлөх хөрөнгийн slider - Properties slider --}}
				<div class="row">
					<div class="col-12">
						<div class="property-slider-wrap">
							<div class="property-slider">
								{{-- Үл хөдлөх хөрөнгө бүрийг давталт хийх - Loop through each property --}}
								@foreach($properties as $property)
									<div class="property-item">
										{{-- Үл хөдлөх хөрөнгийн зураг - Property image --}}
										<a href="{{ route('properties.show', $property->id) }}" class="img">
											<img src="{{ asset($property->thumbnail ? 'storage/' . $property->thumbnail : 'images/default.jpg') }}" 
												 alt="{{ $property->title }}" 
												 class="img-fluid" />
										</a>

										{{-- Үл хөдлөх хөрөнгийн мэдээлэл - Property details --}}
										<div class="property-content">
											{{-- Үнэ - Price --}}
											<div class="price mb-2">
												<span>₮{{ number_format($property->price) }}</span>
											</div>
											
											<div>
												{{-- Хаяг - Address --}}
												<span class="d-block mb-2 text-black-50">{{ $property->address }}</span>
												
												{{-- Хот, улс - City, Country --}}
												<span class="city d-block mb-3">{{ $property->city }}, {{ $property->country }}</span>

												{{-- Өрөөний мэдээлэл - Room specifications --}}
												<div class="specs d-flex mb-4">
													{{-- Унтлагын өрөө - Bedrooms --}}
													<span class="d-block d-flex align-items-center me-3">
														<span class="icon-bed me-2"></span>
														<span class="caption">{{ $property->beds }} унтлагын өрөө</span>
													</span>
													
													{{-- Ариун цэврийн өрөө - Bathrooms --}}
													<span class="d-block d-flex align-items-center">
														<span class="icon-bath me-2"></span>
														<span class="caption">{{ $property->baths }} ариун цэврийн өрөө</span>
													</span>
												</div>

												{{-- Дэлгэрэнгүй үзэх товч - View details button --}}
												<a href="{{ route('properties.show', $property->id) }}" 
												   class="btn btn-primary py-2 px-3">Дэлгэрэнгүйг үзэх</a>
											</div>
										</div>
									</div>
								@endforeach
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	@endif
@endsection
