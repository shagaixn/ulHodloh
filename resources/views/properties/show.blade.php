{{-- 
	Үл хөдлөх хөрөнгийн дэлгэрэнгүй хуудас
	Property detail page - Shows complete information about a property
--}}
@extends('master.master')

{{-- Hero хэсэг - Hero section --}}
@section('hero')
	<div class="hero page-inner overlay" style="background-image: url('{{ asset('images/hero_bg_1.jpg') }}')">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7">
					{{-- Үл хөдлөх хөрөнгийн гарчиг - Property title --}}
					<h1 class="heading text-white">{{ $property->title }}</h1>
					{{-- Байршил - Location --}}
					<p class="meta text-white-50">
						<i class="fas fa-map-marker-alt me-2"></i>{{ $property->city }}, {{ $property->country }}
					</p>
				</div>
			</div>
		</div>
	</div>
@endsection

@push('styles')
<style>
  :root {
    --primary-color: #0d5d5d;
    --primary-dark: #094545;
    --text-dark: #2c3e50;
    --text-light: #7f8c8d;
    --border-color: #e2e8f0;
    --bg-light: #f8f9fa;
  }

  .property-detail-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 60px 15px;
  }

  .property-image-section {
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    margin-bottom: 30px;
  }

  .property-image-section img {
    width: 100%;
    height: auto;
    max-height: 600px;
    object-fit: cover;
    display: block;
  }

  .property-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 30px;
    align-items: start;
  }

  .property-info-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 35px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border-left: 5px solid var(--primary-color);
  }

  .property-sidebar-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    position: sticky;
    top: 20px;
  }

  .price-tag {
    color: var(--primary-color);
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 8px;
    line-height: 1;
  }

  .property-meta {
    color: var(--text-light);
    font-size: 14px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .property-meta i {
    color: var(--primary-color);
  }

  .info-section {
    margin-bottom: 30px;
  }

  .info-section-title {
    color: var(--text-dark);
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .info-section-title i {
    color: var(--primary-color);
    font-size: 22px;
  }

  .info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
  }

  .info-item {
    background: var(--bg-light);
    padding: 15px;
    border-radius: 10px;
    border-left: 3px solid var(--primary-color);
  }

  .info-label {
    color: var(--text-light);
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
  }

  .info-value {
    color: var(--text-dark);
    font-size: 16px;
    font-weight: 600;
  }

  .description-text {
    color: #4a5568;
    font-size: 15px;
    line-height: 1.8;
    white-space: pre-wrap;
  }

  .status-badge {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .status-for-sale {
    background: #d1fae5;
    color: #065f46;
  }

  .status-for-rent {
    background: #dbeafe;
    color: #1e40af;
  }

  .status-sold {
    background: #fee2e2;
    color: #991b1b;
  }

  .btn-back {
    background: var(--primary-color);
    color: white;
    padding: 14px 30px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 4px 12px rgba(13, 93, 93, 0.3);
  }

  .btn-back:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(13, 93, 93, 0.4);
    color: white;
  }

  .divider {
    height: 1px;
    background: var(--border-color);
    margin: 20px 0;
  }

  @media (max-width: 991px) {
    .property-content {
      grid-template-columns: 1fr;
    }

    .property-sidebar-card {
      position: static;
    }

    .info-grid {
      grid-template-columns: 1fr;
    }

    .price-tag {
      font-size: 28px;
    }
  }
</style>
@endpush

{{-- Үндсэн контент - Main content --}}
@section('content')
	<div class="section" style="padding: 60px 0;">
		<div class="container">
			<div class="property-detail-container">
				
				{{-- Үл хөдлөх хөрөнгийн зураг - Property image --}}
				<div class="property-image-section">
					<img src="{{ asset($property->thumbnail ? 'storage/' . $property->thumbnail : 'images/default.jpg') }}" 
						 alt="{{ $property->title }}">
				</div>

				<div class="property-content">
					{{-- Үндсэн мэдээлэл - Main content --}}
					<div class="property-info-card">
						{{-- Үндсэн мэдээлэл хэсэг - Basic information section --}}
						<div class="info-section">
							<h2 class="info-section-title">
								<i class="fas fa-info-circle"></i>
								Үндсэн мэдээлэл
							</h2>
							
							{{-- Мэдээллийн grid - Information grid --}}
							<div class="info-grid">
								{{-- Хаяг - Address --}}
								<div class="info-item">
									<div class="info-label">Хаяг</div>
									<div class="info-value">{{ $property->address ?? 'Тодорхойгүй' }}</div>
								</div>
								
								{{-- Хот - City --}}
								<div class="info-item">
									<div class="info-label">Хот</div>
									<div class="info-value">{{ $property->city }}</div>
								</div>
								
								{{-- Улс - Country --}}
								<div class="info-item">
									<div class="info-label">Улс</div>
									<div class="info-value">{{ $property->country }}</div>
								</div>
								
								{{-- Төрөл - Property type --}}
								<div class="info-item">
									<div class="info-label">Төрөл</div>
									<div class="info-value">{{ ucfirst($property->property_type ?? 'Төрөл байхгүй') }}</div>
								</div>
								
								{{-- Талбай - Area --}}
								<div class="info-item">
									<div class="info-label">Талбай</div>
									<div class="info-value">{{ $property->area ?? '-' }} м²</div>
								</div>
								
								{{-- Унтлагын өрөө - Bedrooms --}}
								<div class="info-item">
									<div class="info-label">Унтлагын өрөө</div>
									<div class="info-value">{{ $property->beds ?? 0 }}</div>
								</div>
								
								{{-- Угаалгын өрөө - Bathrooms --}}
								<div class="info-item">
									<div class="info-label">Угаалгын өрөө</div>
									<div class="info-value">{{ $property->baths ?? 0 }}</div>
								</div>
								
								{{-- Төлөв - Status --}}
								<div class="info-item">
									<div class="info-label">Төлөв</div>
									<div class="info-value">
										@if($property->status == 'for_sale')
											<span class="status-badge status-for-sale">Зарагдах</span>
										@elseif($property->status == 'for_rent')
											<span class="status-badge status-for-rent">Түрээслэх</span>
										@elseif($property->status == 'sold')
											<span class="status-badge status-sold">Зарагдсан</span>
										@else
											<span class="status-badge">{{ $property->status }}</span>
										@endif
									</div>
								</div>
							</div>
						</div>

						{{-- Тайлбар хэсэг - Description section --}}
						@if($property->description && trim($property->description))
						<div class="divider"></div>
						
						<div class="info-section">
							<h2 class="info-section-title">
								<i class="fas fa-align-left"></i>
								Тайлбар
							</h2>
							<div class="description-text">{{ $property->description }}</div>
						</div>
						@endif

						<div class="divider"></div>

						{{-- Буцах товч - Back button --}}
						<a href="{{ route('properties.index') }}" class="btn-back">
							<i class="fas fa-arrow-left"></i>
							Буцах
						</a>
					</div>

					{{-- Хажуугийн баганын мэдээлэл - Sidebar information --}}
					<aside class="property-sidebar-card">
						{{-- Үнэ - Price --}}
						<div class="price-tag">₮{{ number_format($property->price) }}</div>
						{{-- Эзэмшигчийн нэр - Owner name --}}
						<div class="property-meta">
							<i class="fas fa-user"></i>
							{{ optional($property->user)->name ?? 'Хэрэглэгч' }}
						</div>

						<div class="divider"></div>

						{{-- Батлагдсан эсэх - Approval status --}}
						<div style="margin-bottom: 20px;">
							<div class="info-label" style="margin-bottom: 8px;">БАТЛАГДСАН</div>
							@if($property->approved)
								<span class="status-badge status-for-sale">
									<i class="fas fa-check-circle"></i> Тийм
								</span>
							@else
								<span class="status-badge status-sold">
									<i class="fas fa-times-circle"></i> Үгүй
								</span>
							@endif
						</div>

						{{-- Давхарын мэдээлэл - Floor information --}}
						@if($property->building_floor || $property->total_floors)
						<div style="margin-bottom: 15px;">
							<div class="info-label" style="margin-bottom: 8px;">ДАВХАР</div>
							<div class="info-value">{{ $property->building_floor ?? '-' }} / {{ $property->total_floors ?? '-' }}</div>
						</div>
						@endif

						{{-- Ашиглалтанд орсон он - Year built --}}
						@if($property->usage_type)
						<div style="margin-bottom: 15px;">
							<div class="info-label" style="margin-bottom: 8px;">АШИГЛАЛТАНД ОРСОН ОН</div>
							<div class="info-value">{{ $property->usage_type }}</div>
						</div>
						@endif

						{{-- Барилгын явц - Building status --}}
						@if($property->building_status)
						<div style="margin-bottom: 15px;">
							<div class="info-label" style="margin-bottom: 8px;">БАРИЛГЫН ЯВЦ</div>
							<div class="info-value">
								@if($property->building_status == 'operational')
									Ашиглалтад орсон
								@elseif($property->building_status == 'under_construction')
									Ашиглалтад ороогүй
								@else
									{{ $property->building_status }}
								@endif
							</div>
						</div>
						@endif
					</aside>
				</div>

			</div>
		</div>
	</div>
@endsection
