@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Шинэ зар оруулах</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Гарчиг</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Үнэ</label>
            <input type="number" name="price" class="form-control" value="{{ old('price') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Хаяг</label>
            <input type="text" name="address" class="form-control" value="{{ old('address') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Хот</label>
            <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Улс</label>
            <input type="text" name="country" class="form-control" value="{{ old('country') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Унтлагын өрөө</label>
            <input type="number" name="beds" class="form-control" value="{{ old('beds') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Угаалгын өрөө</label>
            <input type="number" name="baths" class="form-control" value="{{ old('baths') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Талбай</label>
            <input type="number" name="area" class="form-control" value="{{ old('area') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Төрөл</label>
            <select name="property_type" class="form-control">
                <option value="">Select</option>
                <option value="apartment" {{ old('property_type')=='apartment' ? 'selected' : '' }}>Апартамент</option>
                <option value="house" {{ old('property_type')=='house' ? 'selected' : '' }}>Гэр</option>
                <option value="villa" {{ old('property_type')=='villa' ? 'selected' : '' }}>Вилла</option>
                <option value="land" {{ old('property_type')=='land' ? 'selected' : '' }}>Газар</option>
                <option value="office" {{ old('property_type')=='office' ? 'selected' : '' }}>Оффис</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Байдал</label>
            <select name="status" class="form-control">
                <option value="for_sale" {{ old('status','for_sale')=='for_sale' ? 'selected' : '' }}>Зарна</option>
                <option value="for_rent" {{ old('status')=='for_rent' ? 'selected' : '' }}>Түрээслэнэ</option>
                <option value="sold" {{ old('status')=='sold' ? 'selected' : '' }}>Зарагдсан</option>
                <option value="rented" {{ old('status')=='rented' ? 'selected' : '' }}>Түрээслэгдсэн</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Зураг</label>
            <input type="file" name="thumbnail" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Тайлбар</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="approved" value="1" class="form-check-input" id="approved" checked>
            <label class="form-check-label" for="approved">Батлагдсан</label>
        </div>

        <button class="btn btn-primary">Үүсгэх</button>
    </form>
</div>
@endsection
