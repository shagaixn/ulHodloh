@extends('master.master')

@section('hero')
	@include('contact.index')
@endsection

@section('content')
	{{-- If you prefer the standalone contact view, include it here as well. --}}
	@include('contact.index')
@endsection
