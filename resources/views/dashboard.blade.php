{{-- 
    Хянах самбарын хуудас - Dashboard page
    Хэрэглэгчийн үл хөдлөх хөрөнгийн зарын статистик ба удирдлага
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="fas fa-chart-line me-2"></i>Хянах самбар
        </h2>
    </x-slot>

    <style>
        /* ==========================================
           CSS ХУВЬСАГЧУУД - CSS VARIABLES
           Өнгө, хэмжээ зэрэг үндсэн утгууд
        ========================================== */
        :root {
            --primary-color: #0d5d5d;      /* Үндсэн өнгө - Primary color */
            --primary-dark: #094545;        /* Үндсэн бараан өнгө - Primary dark */
            --secondary-color: #16a085;     /* Хоёрдогч өнгө - Secondary color */
            --success-color: #27ae60;       /* Амжилт - Success */
            --warning-color: #f39c12;       /* Анхааруулга - Warning */
            --danger-color: #e74c3c;        /* Аюул - Danger */
            --text-dark: #2c3e50;           /* Текстийн бараан - Dark text */
            --text-light: #7f8c8d;          /* Текстийн цайвар - Light text */
            --border-color: #e2e8f0;        /* Хүрээний өнгө - Border color */
            --bg-light: #f8f9fa;            /* Арын цайвар өнгө - Light background */
        }

        /* ==========================================
           DASHBOARD CONTAINER
           Үндсэн контейнер - градиент арын дэвсгэр
        ========================================== */
        .dashboard-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecef 100%);
            min-height: 100vh;
            padding: 40px 0;
        }

        /* ==========================================
           WELCOME CARD - Тавтай морил карт
           Градиент арын дэвсгэр, хөдөлгөөнт эффект
        ========================================== */
        .welcome-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 16px;
            padding: 40px;
            color: white;
            box-shadow: 0 10px 40px rgba(13, 93, 93, 0.3);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        /* Хөдөлгөөнт арын эффект - Animated background effect */
        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }

        /* Pulse анимаци - Pulse animation */
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.3; }
        }

        /* Контентийн wrapper - Content wrapper */
        .welcome-content {
            position: relative;
            z-index: 1;
        }

        /* Гарчиг - Title */
        .welcome-card h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        /* Дэд гарчиг - Subtitle */
        .welcome-card p {
            font-size: 16px;
            opacity: 0.95;
        }

        /* ==========================================
           STATISTICS GRID - Статистикийн картууд
           Responsive grid бүхий төрлийн дэлгэцтэй
        ========================================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        /* Статистикийн карт - Statistics card */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border-left: 5px solid var(--primary-color);
            position: relative;
            overflow: hidden;
        }

        /* Арын дэкораци - Background decoration */
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: var(--primary-color);
            opacity: 0.05;
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        /* Hover эффект - Hover effect */
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        /* Амжилтын карт - Success variant */
        .stat-card.success {
            border-left-color: var(--success-color);
        }

        .stat-card.success::after {
            background: var(--success-color);
        }

        /* Анхааруулгын карт - Warning variant */
        .stat-card.warning {
            border-left-color: var(--warning-color);
        }

        .stat-card.warning::after {
            background: var(--warning-color);
        }

        /* Мэдээллийн карт - Info variant */
        .stat-card.info {
            border-left-color: var(--secondary-color);
        }

        .stat-card.info::after {
            background: var(--secondary-color);
        }

        /* Статистикийн икон - Icon container */
        .stat-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            color: white;
            font-size: 28px;
        }

        /* Өнгөний вариантууд - Color variants */
        .stat-card.success .stat-icon {
            background: var(--success-color);
        }

        .stat-card.warning .stat-icon {
            background: var(--warning-color);
        }

        .stat-card.info .stat-icon {
            background: var(--secondary-color);
        }

        /* Статистикийн утга - Value display */
        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        /* Шошго - Label */
        .stat-label {
            color: var(--text-light);
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ==========================================
           SECTION HEADER - Хэсгийн гарчиг
           Гарчиг ба товчны бүхий
        ========================================== */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        /* Хэсгийн гарчиг - Section title */
        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary-color);
        }

        /* Шинэ нэмэх товч - Add new button */
        .btn-add-new {
            background: var(--primary-color);
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(13, 93, 93, 0.3);
        }

        .btn-add-new:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 93, 93, 0.4);
            color: white;
        }

        /* ==========================================
           PROPERTIES GRID - Үл хөдлөхийн грид
           Responsive grid layout - 3 багана→1 багана
        ========================================== */
        .properties-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); /* Автомат багана тохируулга */
            gap: 25px; /* Картууд хоорондын зай */
            margin-bottom: 30px;
        }

        /* Үл хөдлөхийн карт - Property card */
        .property-card {
            background: white;
            border-radius: 16px; /* Булангийн дугуйрал */
            overflow: hidden; /* Зураг цэгцтэй харагдах */
            box-shadow: 0 4px 20px rgba(0,0,0,0.08); /* Сүүдэр */
            transition: all 0.3s ease; /* Hover өөрчлөлт */
        }

        /* Hover эффект - Card hover */
        .property-card:hover {
            transform: translateY(-5px); /* Дээш өргөх */
            box-shadow: 0 8px 30px rgba(0,0,0,0.15); /* Сүүдэр нэмэгдүүлэх */
        }

        /* Зургийн контейнер - Image section */
        .property-image {
            width: 100%; /* Бүтэн өргөн */
            height: 220px; /* Тогтмол өндөр */
            object-fit: cover; /* Зураг харьцаа хадгалах */
            background: var(--bg-light); /* Зураг ачааллаагүй үед */
        }

        /* Контентын хэсэг - Content container */
        .property-content {
            padding: 20px; /* Доторх зай */
        }

        /* Гарчиг - Property title */
        .property-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
            display: -webkit-box; /* Текст хязгаарлах */
            -webkit-line-clamp: 2; /* 2 мөр хүртэл */
            -webkit-box-orient: vertical;
            overflow: hidden; /* Илүү текст нуух */
        }

        /* Мета мэдээлэл - Property metadata */
        .property-meta {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 12px;
            display: flex; /* Хэвтээ жагсаалт */
            align-items: center;
            gap: 15px; /* Элемент хоорондын зай */
        }

        /* Икон өнгө - Icon color */
        .property-meta i {
            color: var(--primary-color); /* Үндсэн өнгө */
        }

        /* Үнийн харуулалт - Price display */
        .property-price {
            color: var(--primary-color); /* Үндсэн өнгө */
            font-size: 24px; /* Том үсэг */
            font-weight: 800; /* Өргөн */
            margin-bottom: 15px;
        }

        /* Төлөвийн бэджийн үндсэн стайл - Status badge */
        .property-status {
            display: inline-block;
            padding: 5px 12px; /* Дотор зай */
            border-radius: 20px; /* Дугуй булан */
            font-size: 11px; /* Жижиг үсэг */
            font-weight: 600;
            text-transform: uppercase; /* Том үсэг болгох */
            margin-bottom: 15px;
        }

        /* Батлагдсан төлөв - Approved status */
        .status-approved {
            background: #d1fae5; /* Ногоон өнгө */
            color: #065f46; /* Хар ногоон */
        }

        /* Хүлээгдэж буй төлөв - Pending status */
        .status-pending {
            background: #fef3c7; /* Шар өнгө */
            color: #92400e; /* Хар шар */
        }

        /* ==========================================
           ACTION BUTTONS - Үйлдлийн товчнууд
           Үзэх, засах, устгах товчнууд
        ========================================== */
        .property-actions {
            display: flex; /* Хэвтээ байрлал */
            gap: 10px; /* Товч хоорондын зай */
            padding-top: 15px;
            border-top: 1px solid var(--border-color); /* Дээд хил */
        }

        /* Үзэх товч - View button */
        .btn-view {
            flex: 1; /* Тэгш өргөн эзлүүлэх */
            background: var(--primary-color); /* Үндсэн өнгө */
            color: white;
            padding: 10px 15px;
            border-radius: 8px; /* Дугуй булан */
            text-align: center;
            text-decoration: none; /* Доогуур зураас аваад */
            font-weight: 600;
            transition: all 0.3s ease; /* Өөрчлөлт */
            border: none;
        }

        /* Hover төлөв - Hover state */
        .btn-view:hover {
            background: var(--primary-dark); /* Бараан өнгө */
            color: white;
        }

        /* Засах товч - Edit button */
        .btn-edit {
            flex: 1;
            background: white; /* Цагаан ар тал */
            color: var(--text-dark);
            padding: 10px 15px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            border: 2px solid var(--border-color); /* Хүрээ */
            transition: all 0.3s ease;
        }

        /* Hover өнгө өөрчлөлт - Hover state */
        .btn-edit:hover {
            border-color: var(--primary-color); /* Хүрээний өнгө */
            color: var(--primary-color); /* Текст өнгө */
        }

        /* Устгах товч - Delete button */
        .btn-delete {
            background: white;
            color: var(--danger-color); /* Улаан өнгө */
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: 600;
            border: 2px solid var(--border-color);
            cursor: pointer; /* Гар курсор */
            transition: all 0.3s ease;
        }

        /* Hover төлөв - Аюултай үйлдэл */
        .btn-delete:hover {
            background: var(--danger-color); /* Улаан ар тал */
            color: white; /* Цагаан текст */
            border-color: var(--danger-color); /* Улаан хүрээ */
        }

        /* ==========================================
           EMPTY STATE - Хоосон төлөв
           Үл хөдлөх байхгүй үед харуулах
        ========================================== */
        .empty-state {
            background: white;
            border-radius: 16px;
            padding: 60px 40px; /* Өргөн зай */
            text-align: center; /* Төвд байрлуулах */
            box-shadow: 0 4px 20px rgba(0,0,0,0.08); /* Зөөлөн сүүдэр */
        }

        /* Том икон - Large icon */
        .empty-state i {
            font-size: 80px; /* Маш том хэмжээ */
            color: var(--border-color); /* Бүдэг өнгө */
            margin-bottom: 20px;
        }

        /* Гарчиг - Empty title */
        .empty-state h3 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        /* Тайлбар текст - Description text */
        .empty-state p {
            color: var(--text-light); /* Саарал өнгө */
            margin-bottom: 25px;
        }

        /* ==========================================
           RESPONSIVE STYLES - Өөр өөр дэлгэцэнд тохируулах
           Гар утас, таблет, компьютер
        ========================================== */
        
        /* Гар утас - Mobile (max 768px) */
        @media (max-width: 768px) {
            /* Welcome card багасгах */
            .welcome-card {
                padding: 25px; /* Зай багасгах */
            }

            /* Гарчиг жижигрүүлэх */
            .welcome-card h1 {
                font-size: 24px; /* Жижиг үсэг */
            }

            /* Статистик 1 багана - Stats single column */
            .stats-grid {
                grid-template-columns: 1fr; /* Нэг багана */
            }

            /* Үл хөдлөх 1 багана - Properties single column */
            .properties-grid {
                grid-template-columns: 1fr; /* Нэг багана */
            }

            /* Хэсгийн гарчиг босоо байрлал - Vertical section header */
            .section-header {
                flex-direction: column; /* Босоо чигт */
                gap: 15px; /* Зай нэмэх */
                align-items: flex-start; /* Зүүн талд */
            }
        }
        /* Mobile responsive styles эцэс - End mobile styles */
    </style>

    <div class="dashboard-container">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Тавтай морилно уу карт -->
            <div class="welcome-card">
                <div class="welcome-content">
                    <h1>Тавтай морил, {{ Auth::user()->name }}!</h1>
                    <p>Таны үл хөдлөх хөрөнгийн захиалгыг удирдах самбар</p>
                </div>
            </div>

            <!-- Статистикийн картууд -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="stat-value">{{ isset($properties) ? $properties->count() : 0 }}</div>
                    <div class="stat-label">Нийт зарууд</div>
                </div>

                <div class="stat-card success">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value">{{ isset($properties) ? $properties->where('approved', true)->count() : 0 }}</div>
                    <div class="stat-label">Батлагдсан</div>
                </div>

                <div class="stat-card warning">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value">{{ $pendingCount ?? 0 }}</div>
                    <div class="stat-label">Хүлээгдэж буй</div>
                </div>

                <div class="stat-card info">
                    <div class="stat-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-value">{{ isset($properties) ? $properties->sum('beds') : 0 }}</div>
                    <div class="stat-label">Нийт өрөө</div>
                </div>
            </div>

            <!-- Үл хөдлөх хөрөнгийн хэсэг -->
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-building"></i>
                    Миний зарууд
                </h2>
                <a href="{{ route('properties.create') }}" class="btn-add-new">
                    <i class="fas fa-plus-circle"></i>
                    Шинэ зар нэмэх
                </a>
            </div>

            @if(isset($properties) && $properties->count())
                <div class="properties-grid">
                    @foreach($properties as $property)
                        <div class="property-card">
                            @if($property->thumbnail)
                                <img src="{{ asset('storage/' . $property->thumbnail) }}" alt="{{ $property->title }}" class="property-image">
                            @else
                                <div class="property-image" style="display: flex; align-items: center; justify-content: center; background: var(--bg-light);">
                                    <i class="fas fa-image" style="font-size: 48px; color: var(--border-color);"></i>
                                </div>
                            @endif
                            
                            <div class="property-content">
                                <h3 class="property-title">{{ $property->title }}</h3>
                                
                                <div class="property-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> {{ $property->city ?? 'Хот байхгүй' }}</span>
                                    <span><i class="fas fa-bed"></i> {{ $property->beds ?? 0 }} өрөө</span>
                                </div>

                                <div class="property-price">₮{{ number_format($property->price, 0, '.', ',') }}</div>

                                @if($property->approved)
                                    <span class="property-status status-approved">
                                        <i class="fas fa-check"></i> Батлагдсан
                                    </span>
                                @else
                                    <span class="property-status status-pending">
                                        <i class="fas fa-hourglass-half"></i> Хүлээгдэж буй
                                    </span>
                                @endif

                                <div class="property-actions">
                                    <a href="{{ route('properties.show', $property->id) }}" class="btn-view">
                                        <i class="fas fa-eye"></i> Үзэх
                                    </a>
                                    <a href="{{ route('properties.edit', $property->id) }}" class="btn-edit">
                                        <i class="fas fa-edit"></i> Засах
                                    </a>
                                    <form action="{{ route('properties.destroy', $property->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Та энэ зарыг устгахдаа итгэлтэй байна уу?');">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-home"></i>
                    <h3>Одоогоор зар байхгүй байна</h3>
                    <p>Эхний үл хөдлөх хөрөнгийн зараа нэмээрэй!</p>
                    <a href="{{ route('properties.create') }}" class="btn-add-new">
                        <i class="fas fa-plus-circle"></i>
                        Шинэ зар нэмэх
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
