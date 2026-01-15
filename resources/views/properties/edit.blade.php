<x-app-layout>
    <x-slot name="header">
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

            .edit-container {
                background: linear-gradient(135deg, #f5f7fa 0%, #e8ecef 100%);
                min-height: 100vh;
                padding: 40px 0;
            }

            .edit-header {
                background: white;
                border-radius: 16px;
                padding: 30px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
                margin-bottom: 30px;
            }

            .edit-header h1 {
                font-size: 28px;
                font-weight: 800;
                color: var(--text-dark);
                margin-bottom: 10px;
            }

            .edit-header p {
                color: var(--text-light);
                font-size: 14px;
            }

            .form-card {
                background: white;
                border-radius: 16px;
                padding: 40px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            }

            .form-section {
                margin-bottom: 35px;
                padding-bottom: 35px;
                border-bottom: 2px solid var(--border-color);
            }

            .form-section:last-child {
                border-bottom: none;
                margin-bottom: 0;
                padding-bottom: 0;
            }

            .section-title {
                font-size: 20px;
                font-weight: 700;
                color: var(--primary-color);
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-label {
                display: block;
                font-size: 14px;
                font-weight: 600;
                color: var(--text-dark);
                margin-bottom: 8px;
            }

            .form-label .required {
                color: #e74c3c;
                margin-left: 3px;
            }

            .form-control {
                width: 100%;
                padding: 12px 16px;
                border: 2px solid var(--border-color);
                border-radius: 8px;
                font-size: 15px;
                transition: all 0.3s ease;
                background: white;
            }

            .form-control:focus {
                outline: none;
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgba(13, 93, 93, 0.1);
            }

            textarea.form-control {
                resize: vertical;
                min-height: 120px;
            }

            .form-grid {
                display: grid;
                gap: 20px;
            }

            .form-grid-2 {
                grid-template-columns: repeat(2, 1fr);
            }

            .form-grid-3 {
                grid-template-columns: repeat(3, 1fr);
            }

            .checkbox-group {
                display: flex;
                flex-wrap: wrap;
                gap: 15px;
                margin-top: 10px;
            }

            .checkbox-item {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .checkbox-item input[type="checkbox"] {
                width: 20px;
                height: 20px;
                border: 2px solid var(--border-color);
                border-radius: 4px;
                cursor: pointer;
                accent-color: var(--primary-color);
            }

            .checkbox-item label {
                font-size: 14px;
                color: var(--text-dark);
                cursor: pointer;
                margin-bottom: 0;
            }

            .current-image {
                margin-bottom: 15px;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }

            .current-image img {
                width: 200px;
                height: 150px;
                object-fit: cover;
            }

            .alert {
                padding: 15px 20px;
                border-radius: 8px;
                margin-bottom: 20px;
            }

            .alert-error {
                background: #fee;
                border: 1px solid #fcc;
                color: #c33;
            }

            .alert-error ul {
                margin: 0;
                padding-left: 20px;
            }

            .button-group {
                display: flex;
                gap: 15px;
                align-items: center;
                margin-top: 30px;
                padding-top: 30px;
                border-top: 2px solid var(--border-color);
            }

            .btn-primary {
                background: var(--primary-color);
                color: white;
                padding: 14px 30px;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }

            .btn-primary:hover {
                background: var(--primary-dark);
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(13, 93, 93, 0.3);
            }

            .btn-secondary {
                background: white;
                color: var(--text-dark);
                padding: 14px 30px;
                border: 2px solid var(--border-color);
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }

            .btn-secondary:hover {
                border-color: var(--primary-color);
                color: var(--primary-color);
            }

            @media (max-width: 768px) {
                .form-grid-2,
                .form-grid-3 {
                    grid-template-columns: 1fr;
                }

                .form-card {
                    padding: 25px;
                }

                .button-group {
                    flex-direction: column;
                    align-items: stretch;
                }

                .btn-primary,
                .btn-secondary {
                    width: 100%;
                    justify-content: center;
                }
            }
        </style>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="fas fa-edit"></i> Үл хөдлөх засах
        </h2>
    </x-slot>

    <div class="edit-container">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="edit-header">
                <h1><i class="fas fa-edit"></i> Үл хөдлөх хөрөнгийн мэдээлэл засах</h1>
                <p>Зарын мэдээллийг шинэчлэх, өөрчлөх</p>
            </div>

            <div class="form-card">
                <form action="{{ route('properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                        <div class="alert alert-error">
                            <strong><i class="fas fa-exclamation-triangle"></i> Алдаа гарлаа:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Үндсэн мэдээлэл -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-info-circle"></i> Үндсэн мэдээлэл
                        </h3>

                        <div class="form-group">
                            <label class="form-label">Гарчиг <span class="required">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $property->title) }}" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Slug <span class="required">*</span></label>
                            <input type="text" name="slug" value="{{ old('slug', $property->slug) }}" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Тайлбар</label>
                            <textarea name="description" class="form-control">{{ old('description', $property->description) }}</textarea>
                        </div>

                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Хот</label>
                                <input type="text" name="city" value="{{ old('city', $property->city) }}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Улс <span class="required">*</span></label>
                                <input type="text" name="country" value="{{ old('country', $property->country) }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Хаяг</label>
                            <input type="text" name="address" value="{{ old('address', $property->address) }}" class="form-control">
                        </div>
                    </div>

                    <!-- Барилгын мэдээлэл -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-building"></i> Барилгын мэдээлэл
                        </h3>

                        <div class="form-grid form-grid-3">
                            <div class="form-group">
                                <label class="form-label">Унтлагын өрөө</label>
                                <input type="number" name="beds" value="{{ old('beds', $property->beds) }}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Угаалгын өрөө</label>
                                <input type="number" name="baths" value="{{ old('baths', $property->baths) }}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Талбай (м²)</label>
                                <input type="text" name="area" value="{{ old('area', $property->area) }}" class="form-control">
                            </div>
                        </div>

                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Өмчийн төрөл</label>
                                <select name="property_type" class="form-control">
                                    <option value="">Сонгоно уу</option>
                                    <option value="Байшин" {{ old('property_type', $property->property_type) == 'Байшин' ? 'selected' : '' }}>Байшин</option>
                                    <option value="Орон сууц" {{ old('property_type', $property->property_type) == 'Орон сууц' ? 'selected' : '' }}>Орон сууц</option>
                                    <option value="Газар" {{ old('property_type', $property->property_type) == 'Газар' ? 'selected' : '' }}>Газар</option>
                                    <option value="Оффис" {{ old('property_type', $property->property_type) == 'Оффис' ? 'selected' : '' }}>Оффис</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Төлөв</label>
                                <select name="status" class="form-control">
                                    <option value="for_sale" {{ old('status', $property->status) == 'for_sale' ? 'selected' : '' }}>Зарах</option>
                                    <option value="for_rent" {{ old('status', $property->status) == 'for_rent' ? 'selected' : '' }}>Түрээслэх</option>
                                    <option value="sold" {{ old('status', $property->status) == 'sold' ? 'selected' : '' }}>Зарагдсан</option>
                                    <option value="rented" {{ old('status', $property->status) == 'rented' ? 'selected' : '' }}>Түрээслэгдсэн</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Үнэ -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-money-bill-wave"></i> Үнэ
                        </h3>

                        <div class="form-group">
                            <label class="form-label">Үнэ (₮)</label>
                            <input type="number" name="price" value="{{ old('price', $property->price) }}" class="form-control" placeholder="0">
                        </div>
                    </div>

                    <!-- Зураг -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-image"></i> Зураг
                        </h3>

                        <div class="form-group">
                            <label class="form-label">Үндсэн зураг</label>
                            @if($property->thumbnail)
                                <div class="current-image">
                                    <img src="{{ asset('storage/' . $property->thumbnail) }}" alt="Одоогийн зураг">
                                </div>
                                <p style="font-size: 13px; color: var(--text-light); margin-bottom: 10px;">
                                    <i class="fas fa-info-circle"></i> Шинэ зураг сонговол одоогийн зураг солигдоно
                                </p>
                            @endif
                            <input type="file" name="thumbnail" class="form-control" accept="image/*" style="border-style: dashed;">
                        </div>
                    </div>

                    <!-- Тохиргоо -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-cog"></i> Тохиргоо
                        </h3>

                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" name="featured" id="featured" value="1" {{ old('featured', $property->featured) ? 'checked' : '' }}>
                                <label for="featured">Онцлох зар</label>
                            </div>

                            <div class="checkbox-item">
                                <input type="checkbox" name="approved" id="approved" value="1" {{ old('approved', $property->approved) ? 'checked' : '' }}>
                                <label for="approved">Батлагдсан</label>
                            </div>
                        </div>
                    </div>

                    <!-- Товчнууд -->
                    <div class="button-group">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Хадгалах
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn-secondary">
                            <i class="fas fa-times"></i> Болих
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
