{{-- 
	Үл хөдлөх хөрөнгийн жагсаалтын хуудас
	Properties listing page - Shows all properties with search and filter functionality
--}}
@extends('master.master')

{{-- Hero хэсэг - Slider ба хайлтын форм - Hero section with slider and search form --}}
@section('hero')
<div class="hero">
    {{-- Арын зургийн slider - Background image slider --}}
    <div class="hero-slide">
        <div class="img overlay" style="background-image: url('{{ asset('images/hero_bg_3.jpg') }}')"></div>
        <div class="img overlay" style="background-image: url('{{ asset('images/hero_bg_2.jpg') }}')"></div>
        <div class="img overlay" style="background-image: url('{{ asset('images/hero_bg_1.jpg') }}')"></div>
    </div>

    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-10">
                {{-- Гарчиг - Page title --}}
                <h1 class="heading text-white text-center mb-4" data-aos="fade-up">
                    Та мөрөөдлийн үл хөдлөх хөрөнгийг олоорой
                </h1>
                
                {{-- Хайлтын контейнер - Search container --}}
                <div class="search-container" data-aos="fade-up" data-aos-delay="200">
                    {{-- Хайлтын форм - Search form --}}
                    <form action="{{ route('properties.index') }}" method="GET" class="search-form">
                        {{-- Хайлтын талбар - Search field --}}
                        <div class="form-group-search">
                            <label for="search">Хайх</label>
                            <input 
                                type="text" 
                                name="q" 
                                id="search" 
                                class="form-control-search" 
                                placeholder="Гарчиг, хаяг..." 
                                value="{{ request('q') }}"
                            >
                        </div>

                        {{-- Хот сонгох - City selector --}}
                        <div class="form-group-search">
                            <label for="city">Хот</label>
                            <select name="city" id="city" class="form-control-search">
                                <option value="">Бүгд</option>
                                <option value="Улаанбаатар" {{ request('city') == 'Улаанбаатар' ? 'selected' : '' }}>Улаанбаатар</option>
                                <option value="Дархан" {{ request('city') == 'Дархан' ? 'selected' : '' }}>Дархан</option>
                                <option value="Эрдэнэт" {{ request('city') == 'Эрдэнэт' ? 'selected' : '' }}>Эрдэнэт</option>
                            </select>
                        </div>

                        {{-- Төрөл сонгох - Property type selector --}}
                        <div class="form-group-search">
                            <label for="property_type">Төрөл</label>
                            <select name="property_type" id="property_type" class="form-control-search">
                                <option value="">Бүгд</option>
                                <option value="Байшин" {{ request('property_type') == 'Байшин' ? 'selected' : '' }}>Байшин</option>
                                <option value="Орон сууц" {{ request('property_type') == 'Орон сууц' ? 'selected' : '' }}>Орон сууц</option>
                                <option value="Газар" {{ request('property_type') == 'Газар' ? 'selected' : '' }}>Газар</option>
                                <option value="Оффис" {{ request('property_type') == 'Оффис' ? 'selected' : '' }}>Оффис</option>
                            </select>
                        </div>

                        {{-- Төлөв сонгох - Status selector --}}
                        <div class="form-group-search">
                            <label for="status">Төлөв</label>
                            <select name="status" id="status" class="form-control-search">
                                <option value="">Бүгд</option>
                                <option value="for_sale" {{ request('status') == 'for_sale' ? 'selected' : '' }}>Зарах</option>
                                <option value="for_rent" {{ request('status') == 'for_rent' ? 'selected' : '' }}>Түрээслэх</option>
                            </select>
                        </div>

                        {{-- Хайх товч - Search button --}}
                        <button type="submit" class="btn-search">
                            <i class="fas fa-search"></i> Шүүх
                        </button>
                    </form>
                </div>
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
        --secondary-color: #16a085;
        --text-dark: #2c3e50;
        --text-light: #7f8c8d;
        --border-color: #e2e8f0;
        --bg-light: #f8f9fa;
    }

    .search-hero {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        padding: 120px 0 100px;
        position: relative;
        overflow: hidden;
        margin-top: 0;
    }

    .search-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .search-hero h1 {
        color: white;
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .search-hero p {
        color: rgba(255,255,255,0.9);
        font-size: 18px;
        margin-bottom: 40px;
    }

    .search-container {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 50px rgba(0,0,0,0.15);
        position: relative;
        z-index: 10;
    }

    .search-form {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
        gap: 15px;
        align-items: end;
    }

    .form-group-search {
        display: flex;
        flex-direction: column;
    }

    .form-group-search label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-light);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control-search {
        padding: 12px 16px;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s ease;
        width: 100%;
    }

    .form-control-search:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(13, 93, 93, 0.1);
    }

    .btn-search {
        background: var(--primary-color);
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .btn-search:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(13, 93, 93, 0.3);
    }

    .btn-view-all {
        background: white;
        color: var(--primary-color);
        padding: 12px 25px;
        border: 2px solid white;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .btn-view-all:hover {
        background: transparent;
        color: white;
        transform: translateY(-2px);
    }

    .results-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 40px 0 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid var(--primary-color);
    }

    .results-count {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .properties-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }

    .property-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .property-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        border-color: var(--primary-color);
    }

    .property-image-wrapper {
        position: relative;
        height: 250px;
        overflow: hidden;
        display: block;
        text-decoration: none;
    }

    .property-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .property-card:hover .property-image {
        transform: scale(1.1);
    }

    .property-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--primary-color);
        color: white;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .property-content {
        padding: 25px;
    }

    .property-price {
        color: var(--primary-color);
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .property-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 10px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 50px;
    }

    .property-title a {
        color: inherit;
        text-decoration: none;
    }

    .property-location {
        color: var(--text-light);
        font-size: 14px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .property-specs {
        display: flex;
        gap: 20px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    .property-spec {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-dark);
        font-size: 14px;
        font-weight: 600;
    }

    .property-spec i {
        color: var(--primary-color);
        font-size: 18px;
    }

    .empty-state {
        text-align: center;
        padding: 100px 20px;
    }

    .empty-state i {
        font-size: 100px;
        color: var(--border-color);
        margin-bottom: 30px;
    }

    .empty-state h3 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 15px;
    }

    .empty-state p {
        color: var(--text-light);
        font-size: 16px;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 50px;
        margin-bottom: 50px;
    }

    /* ==========================================
       RESPONSIVE - Гар утас, таблет дэлгэцүүд
       Mobile and tablet responsive styles
    ========================================== */
    
    /* Таблет - Tablet (max 1024px) */
    @media (max-width: 1024px) {
        .search-form {
            grid-template-columns: 1fr 1fr; /* 2 багана */
        }

        .btn-search {
            grid-column: 1 / -1; /* Бүтэн өргөн */
        }

        .properties-grid {
            grid-template-columns: repeat(2, 1fr); /* 2 багана */
            gap: 20px;
        }
    }

    /* Гар утас - Mobile (max 768px) */
    @media (max-width: 768px) {
        .search-hero {
            padding: 80px 0 60px; /* Зай багасгах */
        }

        .search-hero h1 {
            font-size: 28px; /* Текст жижигрүүлэх */
        }

        .search-hero p {
            font-size: 16px;
        }

        .search-container {
            padding: 20px; /* Зай багасгах */
        }

        .search-form {
            grid-template-columns: 1fr; /* 1 багана */
            gap: 12px;
        }

        .properties-grid {
            grid-template-columns: 1fr; /* 1 багана */
            gap: 20px;
        }

        .property-image-wrapper {
            height: 220px; /* Зураг багасгах */
        }

        .property-content {
            padding: 20px; /* Padding багасгах */
        }

        .property-price {
            font-size: 24px; /* Үнэ багасгах */
        }

        .property-title {
            font-size: 18px; /* Гарчиг багасгах */
        }

        .results-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }

        .results-count {
            font-size: 20px; /* Текст багасгах */
        }
    }

    /* Жижиг гар утас - Small mobile (max 480px) */
    @media (max-width: 480px) {
        .search-hero h1 {
            font-size: 24px; /* Илүү жижиг */
        }

        .property-specs {
            flex-wrap: wrap; /* Хэвтээ байрлуулах */
        }

        .btn-search {
            padding: 14px 20px; /* Том товч - Touch friendly */
        }
    }
</style>
@endpush

{{-- Үндсэн контент хэсэг - Main content section --}}
@section('content')
<div class="container" style="padding-top: 40px; padding-bottom: 40px;">
    {{-- Үр дүнг шалгах - Check if properties exist --}}
    @if(isset($properties) && $properties->count() > 0)
        {{-- Үр дүнгийн толгой - Results header --}}
        <div class="results-header">
            <div class="results-count">
                <i class="fas fa-home"></i> {{ $properties->total() }} зар олдлоо
            </div>
        </div>

        {{-- Үл хөдлөх хөрөнгийн grid - Properties grid --}}
        <div class="properties-grid">
            {{-- Үл хөдлөх хөрөнгүүдийг давталт хийх - Loop through properties --}}
            @foreach($properties as $property)
                <div class="property-card">
                    {{-- Зургийн wrapper холбоос - Image wrapper link --}}
                    <a href="{{ route('properties.show', $property->id) }}" class="property-image-wrapper">
                        {{-- Зураг эсвэл placeholder - Image or placeholder --}}
                        @if($property->thumbnail)
                            <img src="{{ asset('storage/' . $property->thumbnail) }}" alt="{{ $property->title }}" class="property-image">
                        @else
                            <div class="property-image" style="background: var(--bg-light); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="font-size: 60px; color: var(--border-color);"></i>
                            </div>
                        @endif
                        
                        {{-- Төлөвийн badge - Status badge --}}
                        <span class="property-badge">
                            @if($property->status == 'for_sale')
                                Зарах
                            @elseif($property->status == 'for_rent')
                                Түрээслэх
                            @else
                                {{ $property->status }}
                            @endif
                        </span>
                    </a>

                    {{-- Үл хөдлөх хөрөнгийн мэдээлэл - Property information --}}
                    <div class="property-content">
                        {{-- Үнэ - Price --}}
                        <div class="property-price">₮{{ number_format($property->price, 0, '.', ',') }}</div>
                        
                        {{-- Гарчиг - Title --}}
                        <h3 class="property-title">
                            <a href="{{ route('properties.show', $property->id) }}">
                                {{ $property->title }}
                            </a>
                        </h3>

                        {{-- Байршил - Location --}}
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt"></i>
                            {{ $property->city }}, {{ $property->address }}
                        </div>

                        {{-- Техникийн үзүүлэлтүүд - Specifications --}}
                        <div class="property-specs">
                            {{-- Унтлагын өрөө - Bedrooms --}}
                            <div class="property-spec">
                                <i class="fas fa-bed"></i>
                                {{ $property->beds ?? 0 }}
                            </div>
                            {{-- Ариун цэврийн өрөө - Bathrooms --}}
                            <div class="property-spec">
                                <i class="fas fa-bath"></i>
                                {{ $property->baths ?? 0 }}
                            </div>
                            {{-- Талбай - Area --}}
                            <div class="property-spec">
                                <i class="fas fa-ruler-combined"></i>
                                {{ $property->area ?? 0 }} м²
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination - Pagination --}}
        <div class="pagination-wrapper">
            {{ $properties->links() }}
        </div>
    @else
        {{-- Хоосон төлөв - Empty state --}}
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <h3>Зар олдсонгүй</h3>
            <p>Хайлтын нөхцөлөө өөрчилж дахин оролдоно уу</p>
        </div>
    @endif
</div>
@endsection
