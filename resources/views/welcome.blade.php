@extends('master.master')

@section('hero')
	@include('master.hero')
@endsection

@section('content')
	@if(isset($properties) && $properties->count())
		<div class="section">
			<div class="container">
				<div class="row mb-5 align-items-center">
					<div class="col-lg-6">
						<h2 class="font-weight-bold text-primary heading">Сүүлд нэмэгдсэн</h2>
					</div>
				</div>

				<div class="row">
					<div class="col-12">
						<div class="property-slider-wrap">
							<div class="property-slider">
								@foreach($properties as $property)
									<div class="property-item">
											<a href="{{ route('properties.show', $property->id) }}" class="img">
											<img src="{{ asset($property->thumbnail ? 'storage/' . $property->thumbnail : 'images/default.jpg') }}" alt="{{ $property->title }}" class="img-fluid" />
										</a>

										<div class="property-content">
											<div class="price mb-2"><span>₮{{ number_format($property->price) }}</span></div>
											<div>
												<span class="d-block mb-2 text-black-50">{{ $property->address }}</span>
												<span class="city d-block mb-3">{{ $property->city }}, {{ $property->country }}</span>

												<div class="specs d-flex mb-4">
													<span class="d-block d-flex align-items-center me-3">
														<span class="icon-bed me-2"></span>
														<span class="caption">{{ $property->beds }} унтлагын өрөө</span>
													</span>
													<span class="d-block d-flex align-items-center">
														<span class="icon-bath me-2"></span>
														<span class="caption">{{ $property->baths }} ариун цэврийн өрөө</span>
													</span>
												</div>

												<a href="{{ route('properties.show', $property->id) }}" class="btn btn-primary py-2 px-3">Дэлгэрэнгүйг үзэх</a>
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
