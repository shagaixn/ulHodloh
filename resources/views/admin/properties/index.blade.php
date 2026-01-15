@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Батлагдаагүй зарууд</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($properties->count())
        <table class="table">
            <thead>
                <tr>
                    <th>Гарчиг</th>
                    <th>Үнэ</th>
                    <th>Эзэмшигч</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($properties as $property)
                    <tr>
                        <td>{{ $property->title }}</td>
                        <td>₮{{ number_format($property->price, 0, '.', ',') }}</td>
                        <td>{{ optional($property->user)->name }}</td>
                        <td>
                            <form action="{{ route('admin.properties.approve', $property) }}" method="POST" style="display:inline">
                                @csrf
                                <button class="btn btn-sm btn-success">Батлах</button>
                            </form>
                            <form action="{{ route('admin.properties.destroy', $property) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Устгах</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $properties->links() }}
    @else
        <p>Батлагдаагүй зар байхгүй.</p>
    @endif
</div>
@endsection
