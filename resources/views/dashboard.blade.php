<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="fas fa-chart-line me-2"></i>Хянах самбар
        </h2>
    </x-slot>

    <style>
        :root {
            --primary-color: #0d5d5d;
            --primary-dark: #094545;
            --secondary-color: #16a085;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
            --border-color: #e2e8f0;
            --bg-light: #f8f9fa;
        }

        .dashboard-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecef 100%);
            min-height: 100vh;
            padding: 40px 0;
        }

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

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.3; }
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .welcome-card h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .welcome-card p {
            font-size: 16px;
            opacity: 0.95;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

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

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .stat-card.success {
            border-left-color: var(--success-color);
        }

        .stat-card.success::after {
            background: var(--success-color);
        }

        .stat-card.warning {
            border-left-color: var(--warning-color);
        }

        .stat-card.warning::after {
            background: var(--warning-color);
        }

        .stat-card.info {
            border-left-color: var(--secondary-color);
        }

        .stat-card.info::after {
            background: var(--secondary-color);
        }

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

        .stat-card.success .stat-icon {
            background: var(--success-color);
        }

        .stat-card.warning .stat-icon {
            background: var(--warning-color);
        }

        .stat-card.info .stat-icon {
            background: var(--secondary-color);
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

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

        .properties-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .property-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .property-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: var(--bg-light);
        }

        .property-content {
            padding: 20px;
        }

        .property-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .property-meta {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .property-meta i {
            color: var(--primary-color);
        }

        .property-price {
            color: var(--primary-color);
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .property-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .property-actions {
            display: flex;
            gap: 10px;
            padding-top: 15px;
            border-top: 1px solid var(--border-color);
        }

        .btn-view {
            flex: 1;
            background: var(--primary-color);
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-view:hover {
            background: var(--primary-dark);
            color: white;
        }

        .btn-edit {
            flex: 1;
            background: white;
            color: var(--text-dark);
            padding: 10px 15px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            border: 2px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .btn-delete {
            background: white;
            color: var(--danger-color);
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: 600;
            border: 2px solid var(--border-color);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background: var(--danger-color);
            color: white;
            border-color: var(--danger-color);
        }

        .empty-state {
            background: white;
            border-radius: 16px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .empty-state i {
            font-size: 80px;
            color: var(--border-color);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--text-light);
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .welcome-card {
                padding: 25px;
            }

            .welcome-card h1 {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .properties-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }
    </style>

    <div class="dashboard-container">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Card -->
            <div class="welcome-card">
                <div class="welcome-content">
                    <h1>Тавтай морил, {{ Auth::user()->name }}!</h1>
                    <p>Таны үл хөдлөх хөрөнгийн захиалгыг удирдах самбар</p>
                </div>
            </div>

            <!-- Statistics Cards -->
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

            <!-- Properties Section -->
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
                                    <span><i class="fas fa-map-marker-alt"></i> {{ $property->city ?? 'N/A' }}</span>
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
