{{-- 
	Холбоо барих хуудас
	Contact page - Displays contact information and form
--}}
@extends('master.master')

{{-- Hero хэсэг - Hero section --}}
@section('hero')
	@include('contact.index')
@endsection

{{-- Үндсэн контент - Main content --}}
{{-- Тайлбар: contact.index файл нь hero ба content хоёуланд багтсан байгаа тул давхар дуудах шаардлагагүй --}}
{{-- Note: The contact.index file contains both hero and content sections, so no need to include it again --}}
@section('content')
	{{-- Хоосон - Content already included in hero section --}}
@endsection
