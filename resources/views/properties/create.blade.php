{{-- 
	Үл хөдлөх хөрөнгө үүсгэх хуудас
	Property create page - Form to add new property
--}}
@extends('master.master')

{{-- Hero хэсэг - Hero section --}}
@section('hero')
	<div class="hero page-inner overlay" style="background-image: url('{{ asset('images/hero_bg_1.jpg') }}')">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7">
					<h1 class="heading text-white">Үл хөдлөхөө байршуул</h1>
				</div>
			</div>
		</div>
	</div>
@endsection

{{-- Styles section - Формын дизайн --}}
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
    --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
    --shadow-md: 0 4px 20px rgba(0,0,0,0.12);
    --shadow-lg: 0 8px 30px rgba(0,0,0,0.15);
    --border-radius: 12px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  body {
    background: #f5f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .section {
    padding: 60px 0 !important;
  }

  .property-form-container {
    background: #ffffff;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-lg);
    padding: 50px;
    margin-bottom: 40px;
    position: relative;
    animation: fadeInUp 0.6s ease-out;
  }

  .property-form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--primary-color);
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .property-form-header {
    margin-bottom: 40px;
    padding-bottom: 25px;
    border-bottom: 3px solid var(--border-color);
  }

  .property-form-header h2 {
    color: var(--text-dark);
    font-weight: 700;
    font-size: 28px;
    margin: 0;
  }

  .form-section {
    margin-bottom: 40px;
    padding: 30px;
    background: var(--bg-light);
    border-radius: var(--border-radius);
    border-left: 5px solid var(--primary-color);
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
  }

  .form-section:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
  }

  .form-section-title {
    color: var(--primary-color);
    font-weight: 700;
    font-size: 20px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--border-color);
  }

  .form-section-title i {
    margin-right: 12px;
    color: var(--primary-color);
    font-size: 24px;
  }

  .form-label {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 10px;
    font-size: 14px;
    display: block;
    letter-spacing: 0.3px;
  }

  .required-field::after {
    content: " *";
    color: #e74c3c;
    font-weight: 700;
  }

  .form-control, .form-select, select.form-control {
    border: 2px solid var(--border-color);
    border-radius: 8px;
    padding: 14px 18px;
    font-size: 15px;
    transition: var(--transition);
    background: #ffffff;
    color: var(--text-dark);
    font-weight: 500;
  }

  .form-control:hover, .form-select:hover, select.form-control:hover {
    border-color: #cbd5e0;
    background: #f7fafc;
  }

  .form-control:focus, .form-select:focus, select.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(13, 93, 93, 0.1);
    background: #ffffff;
    outline: none;
  }

  .form-control::placeholder {
    color: var(--text-light);
    font-weight: 400;
  }

  textarea.form-control {
    resize: vertical;
    min-height: 120px;
  }

  .form-check {
    padding: 16px 20px;
    margin-bottom: 12px;
    background: #ffffff;
    border-radius: 8px;
    border: 2px solid var(--border-color);
    transition: var(--transition);
    cursor: pointer;
    position: relative;
  }

  .form-check::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--primary-color);
    transform: scaleY(0);
    transition: var(--transition);
    border-radius: 8px 0 0 8px;
  }

  .form-check:hover {
    background: var(--bg-light);
    border-color: var(--primary-color);
    transform: translateX(4px);
  }

  .form-check:hover::before {
    transform: scaleY(1);
  }

  .form-check-input {
    width: 22px;
    height: 22px;
    margin-top: 0;
    border: 2px solid #cbd5e0;
    border-radius: 6px;
    cursor: pointer;
    transition: var(--transition);
  }

  .form-check-input:checked {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
  }

  .form-check-input:focus {
    box-shadow: 0 0 0 4px rgba(13, 93, 93, 0.15);
  }

  .form-check-label {
    margin-left: 12px;
    font-weight: 500;
    color: var(--text-dark);
    cursor: pointer;
    line-height: 22px;
  }

  .text-muted {
    font-size: 13px;
    color: var(--text-light);
    margin-top: 6px;
    display: block;
    font-weight: 400;
  }

  .alert {
    border-radius: var(--border-radius);
    border: none;
    box-shadow: var(--shadow-sm);
    padding: 20px 24px;
    margin-bottom: 30px;
    border-left: 5px solid #e74c3c;
    background: #fff5f5;
  }

  .alert h6 {
    font-weight: 700;
    color: #c53030;
    margin-bottom: 12px;
  }

  .alert ul {
    padding-left: 20px;
    margin: 0;
  }

  .alert li {
    color: #742a2a;
    font-weight: 500;
    margin-bottom: 6px;
  }

  .row.g-3 > div {
    padding: 0 10px;
    margin-bottom: 20px;
  }

  .btn-submit {
    background: var(--primary-color);
    border: none;
    color: white;
    padding: 18px 60px;
    font-size: 17px;
    font-weight: 700;
    border-radius: 8px;
    transition: var(--transition);
    box-shadow: 0 4px 15px rgba(13, 93, 93, 0.3);
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .btn-submit:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(13, 93, 93, 0.4);
  }

  .btn-submit:active {
    transform: translateY(0);
  }

  .btn-submit i {
    margin-right: 10px;
    font-size: 18px;
  }

  /* Select arrow styling */
  select.form-control {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%230d5d5d' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 16px;
    padding-right: 45px;
  }

  /* Scrollbar styling */
  ::-webkit-scrollbar {
    width: 10px;
  }

  ::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
  }

  ::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 10px;
  }

  ::-webkit-scrollbar-thumb:hover {
    background: var(--primary-dark);
  }

  /* Responsive adjustments */
  @media (max-width: 768px) {
    .property-form-container {
      padding: 30px 20px;
    }

    .property-form-header h2 {
      font-size: 24px;
    }

    .form-section {
      padding: 20px 15px;
    }

    .btn-submit {
      padding: 16px 40px;
      font-size: 15px;
      width: 100%;
    }
  }
</style>
@endpush

{{-- Үндсэн контент - Main content --}}
@section('content')
  <div class="section" style="padding: 60px 0;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          {{-- Формын контейнер - Form container --}}
          <div class="property-form-container">
            {{-- Гарчиг - Header --}}
            <div class="property-form-header">
              <h2>Үл хөдлөх хөрөнгө нэмэх</h2>
            </div>

            {{-- Алдааны мэдэгдэл - Error messages --}}
            @if($errors->any())
              <div class="alert alert-danger mb-4">
                <h6 class="mb-2"><strong>Алдаа гарлаа:</strong></h6>
                <ul class="mb-0">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            {{-- Үл хөдлөх хөрөнгийн форм - Property form --}}
            <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              
              {{-- Үндсэн мэдээлэл хэсэг - Basic information section --}}
              <div class="form-section">
                <h5 class="form-section-title"><i class="fas fa-info-circle"></i> Үндсэн мэдээлэл</h5>
                
                <div class="row g-3">
                  {{-- Гарчиг талбар - Title field --}}
                  <div class="col-md-12">
                    <label class="form-label required-field">Зарах гарчиг</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="Жишээ: 2 өрөө орон сууц, Сүхбаатар дүүрэг">
                    <small class="text-muted">80 тэмдэгт хэтрэхгүй байх</small>
                  </div>

                  {{-- Төлөв - Status field --}}
                  <div class="col-md-6">
                    <label class="form-label">Төлөв</label>
                    <select name="status" class="form-control">
                      <option value="for_sale" {{ old('status','for_sale')=='for_sale' ? 'selected' : '' }}>Зарагдах</option>
                      <option value="for_rent" {{ old('status')=='for_rent' ? 'selected' : '' }}>Түрээслэх</option>
                      <option value="sold" {{ old('status')=='sold' ? 'selected' : '' }}>Зарагдсан</option>
                      <option value="rented" {{ old('status')=='rented' ? 'selected' : '' }}>Түрээслэгдсэн</option>
                    </select>
                  </div>

                  {{-- Төрөл - Property type field --}}
                  <div class="col-md-6">
                    <label class="form-label">Төрөл</label>
                    <select name="property_type" class="form-control">
                      <option value="">Сонгох</option>
                      <option value="apartment" {{ old('property_type')=='apartment' ? 'selected' : '' }}>Апартамент</option>
                      <option value="house" {{ old('property_type')=='house' ? 'selected' : '' }}>Байшин</option>
                      <option value="villa" {{ old('property_type')=='villa' ? 'selected' : '' }}>Вилла</option>
                      <option value="land" {{ old('property_type')=='land' ? 'selected' : '' }}>Газар</option>
                      <option value="office" {{ old('property_type')=='office' ? 'selected' : '' }}>Оффис</option>
                    </select>
                  </div>

                  {{-- Тайлбар - Description field --}}
                  <div class="col-md-12">
                    <label class="form-label">Тайлбар</label>
                    <textarea name="description" class="form-control" rows="5" placeholder="Үл хөдлөх хөрөнгийн дэлгэрэнгүй мэдээлэл...">{{ old('description') }}</textarea>
                    <small class="text-muted">10000 тэмдэгт хэтрэхгүй байх</small>
                  </div>
                </div>
              </div>

              {{-- Барилгын мэдээлэл хэсэг - Building information section --}}
              <div class="form-section">
                <h5 class="form-section-title"><i class="fas fa-building"></i> Барилгын мэдээлэл</h5>
                
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Талбай</label>
                    <input type="number" name="area" class="form-control" value="{{ old('area') }}" placeholder="0">
                    <small class="text-muted">м²</small>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Хаалга</label>
                    <select name="address" class="form-control">
                      <option value="">Сонгох</option>
                      <option value="address1" {{ old('address')=='address1' ? 'selected' : '' }}>Бүргэд</option>
                      <option value="address2" {{ old('address')=='address2' ? 'selected' : '' }}>Модон</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Гараж</label>
                    <select name="garage" class="form-control">
                      <option value="">Сонгох</option>
                      <option value="yes" {{ old('garage')=='yes' ? 'selected' : '' }}>Тийм</option>
                      <option value="no" {{ old('garage')=='no' ? 'selected' : '' }}>Үгүй</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Тагт</label>
                    <select name="terrace" class="form-control">
                      <option value="">Сонгох</option>
                      <option value="yes" {{ old('terrace')=='yes' ? 'selected' : '' }}>Тийм</option>
                      <option value="no" {{ old('terrace')=='no' ? 'selected' : '' }}>Үгүй</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Цонх</label>
                    <select name="windows" class="form-control">
                      <option value="">Сонгох</option>
                      <option value="1" {{ old('windows')=='1' ? 'selected' : '' }}>Вакум</option>
                      <option value="2" {{ old('windows')=='2' ? 'selected' : '' }}>Модон</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Шал</label>
                    <select name="floor_type" class="form-control">
                      <option value="">Сонгох</option>
                      <option value="wood" {{ old('floor_type')=='wood' ? 'selected' : '' }}>Модон</option>
                      <option value="tile" {{ old('floor_type')=='tile' ? 'selected' : '' }}>Паркет</option>
                      <option value="carpet" {{ old('floor_type')=='carpet' ? 'selected' : '' }}>Плита</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Цонхны тоо</label>
                    <select name="roof_type" class="form-control">
                      <option value="">Сонгох</option>
                      @for($i = 1; $i <= 8; $i++)
                      <option value="type{{ $i }}" {{ old('roof_type')=="type$i" ? 'selected' : '' }}>{{ $i }}</option>
                      @endfor
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Барилгын давхар</label>
                    <select name="building_floor" class="form-control">
                      <option value="">Сонгох</option>
                      @for($i = 1; $i <= 25; $i++)
                      <option value="{{ $i }}" {{ old('building_floor')==$i ? 'selected' : '' }}>{{ $i }}</option>
                      @endfor
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Хэдэн давхарт</label>
                    <select name="total_floors" class="form-control">
                      <option value="">Сонгох</option>
                      @for($i = 1; $i <= 25; $i++)
                      <option value="{{ $i }}" {{ old('total_floors')==$i ? 'selected' : '' }}>{{ $i }}</option>
                      @endfor
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Ашиглалтанд орсон он</label>
                    <select name="usage_type" class="form-control">
                      <option value="">Сонгох</option>
                      @for($year = 2026; $year >= 1980; $year--)
                      <option value="{{ $year }}" {{ old('usage_type')==$year ? 'selected' : '' }}>{{ $year }}</option>
                      @endfor
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Барилгын явц</label>
                    <select name="building_status" class="form-control">
                      <option value="">Сонгох</option>
                      <option value="operational" {{ old('building_status')=='operational' ? 'selected' : '' }}>Ашиглалтад орсон</option>
                      <option value="under_construction" {{ old('building_status')=='under_construction' ? 'selected' : '' }}>Ашиглалтад ороогүй</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Унтлагын өрөө</label>
                    <input type="number" name="beds" class="form-control" value="{{ old('beds') }}" placeholder="0">
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Ариун цэврийн өрөө</label>
                    <input type="number" name="baths" class="form-control" value="{{ old('baths') }}" placeholder="0">
                  </div>
                </div>
              </div>

              <!-- Үнэ ба төлбөр -->
              <div class="form-section">
                <h5 class="form-section-title"><i class="fas fa-dollar-sign"></i> Үнэ ба төлбөрийн нөхцөл</h5>
                
                <div class="row g-3">
                  <div class="col-md-12">
                    <label class="form-label required-field">Үнэ</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price') }}" required placeholder="0">
                    <small class="text-muted">₮ (төгрөг)</small>
                  </div>

                  <div class="col-md-12">
                    <div class="form-check">
                      <input type="checkbox" name="has_house" value="1" class="form-check-input" id="hasHouse" {{ old('has_house') ? 'checked' : '' }}>
                      <label class="form-check-label" for="hasHouse">Үнэ тохирно</label>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <label class="form-label">Төлбөрийн нөхцөл</label>
                    <div class="form-check">
                      <input type="checkbox" name="payment_conditions[]" value="installment" class="form-check-input" id="paymentInstallment" {{ is_array(old('payment_conditions')) && in_array('installment', old('payment_conditions')) ? 'checked' : '' }}>
                      <label class="form-check-label" for="paymentInstallment">Хувь лизингээр авах боломжтой</label>
                    </div>
                    <div class="form-check">
                      <input type="checkbox" name="payment_conditions[]" value="bank_loan" class="form-check-input" id="paymentBankLoan" {{ is_array(old('payment_conditions')) && in_array('bank_loan', old('payment_conditions')) ? 'checked' : '' }}>
                      <label class="form-check-label" for="paymentBankLoan">Банкны зээлээр авах боломжтой</label>
                    </div>
                    <div class="form-check">
                      <input type="checkbox" name="payment_conditions[]" value="cash" class="form-check-input" id="paymentCash" {{ is_array(old('payment_conditions')) && in_array('cash', old('payment_conditions')) ? 'checked' : '' }}>
                      <label class="form-check-label" for="paymentCash">Бэлэн төлөлтөөр зарах боломжтой</label>
                    </div>
                    <div class="form-check">
                      <input type="checkbox" name="payment_conditions[]" value="barter" class="form-check-input" id="paymentBarter" {{ is_array(old('payment_conditions')) && in_array('barter', old('payment_conditions')) ? 'checked' : '' }}>
                      <label class="form-check-label" for="paymentBarter">Бартераар зарах боломжтой</label>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Зураг ба файл -->
              <div class="form-section">
                <h5 class="form-section-title"><i class="fas fa-images"></i> Зураг ба файлууд</h5>
                
                <div class="row g-3">
                  <div class="col-md-12">
                    <label class="form-label">Товч зураг</label>
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    <small class="text-muted">JPG, JPEG, PNG форматтай файл, 4MB хүртэл</small>
                  </div>
                </div>
              </div>

              <!-- Hidden fields -->
              <input type="hidden" name="slug" id="slugField" value="property-{{ time() }}">
              <input type="hidden" name="city" value="Улаанбаатар">
              <input type="hidden" name="country" value="Монгол">

              <div class="text-center mt-4">
                <button type="submit" class="btn-submit">
                  <i class="fas fa-check-circle me-2"></i> Үл хөдлөх хөрөнгө нэмэх
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

<script>
  // Auto-generate slug from title
  document.querySelector('input[name="title"]').addEventListener('input', function(e) {
    const title = e.target.value;
    const slug = title
      .toLowerCase()
      .replace(/[^\w\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-')
      .trim();
    document.getElementById('slugField').value = slug || 'property-' + Date.now();
  });
</script>

@endsection
