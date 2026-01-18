{{-- 
	Холбоо барих хуудас - Contact index
	Холбоо барих форм болон холбоо барих мэдээллийг харуулна
	Displays contact form and contact information
--}}
@extends('master.master')

{{-- Hero хэсэг - Hero section --}}
@section('hero')
	<div class="hero page-inner overlay" style="background-image: url('{{ asset('images/hero_bg_1.jpg') }}')">
		<div class="container">
			<div class="row justify-content-center align-items-center">
				<div class="col-lg-9 text-center mt-5">
					{{-- Гарчиг - Title --}}
					<h1 class="heading" data-aos="fade-up">Бидэнтэй холбоо барина уу</h1>

					{{-- Breadcrumb навигаци - Breadcrumb navigation --}}
					<nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
						<ol class="breadcrumb text-center justify-content-center">
							<li class="breadcrumb-item">
								<a href="{{ route('properties.index') }}">Нүүр</a>
							</li>
							<li class="breadcrumb-item active text-white-50" aria-current="page">
								Холбоо барих
							</li>
						</ol>
					</nav>
				</div>
			</div>
		</div>
	</div>
@endsection

{{-- Үндсэн контент - Main content --}}
@section('content')
	<div class="section">
		<div class="container">
			<div class="row">
				{{-- Холбоо барих мэдээлэл - Contact information --}}
				<div class="col-lg-4 mb-5 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
					<div class="contact-info">
						{{-- Байршил - Location --}}
						<div class="address mt-2">
							<i class="icon-room"></i>
							<h4 class="mb-2">Байршил:</h4>
							<p>
								УБ, Сүхбаатар дүүрэг<br />
								Бага тойруу-44, 3 давхар
							</p>
						</div>

						{{-- Ажиллах цаг - Working hours --}}
						<div class="open-hours mt-4">
							<i class="icon-clock-o"></i>
							<h4 class="mb-2">Нээлттэй цаг:</h4>
							<p>
								ДАВАА-БААСАН:<br />
								09:00 - 18:00
							</p>
						</div>

						{{-- Имэйл хаяг - Email address --}}
						<div class="email mt-4">
							<i class="icon-envelope"></i>
							<h4 class="mb-2">Имэйл:</h4>
							<p>info@dreamhome.mn</p>
						</div>

						{{-- Утасны дугаар - Phone number --}}
						<div class="phone mt-4">
							<i class="icon-phone"></i>
							<h4 class="mb-2">Утас:</h4>
							<p>+976 7000-7000</p>
						</div>
					</div>
				</div>
				
				{{-- Холбоо барих форм - Contact form --}}
				{{-- Тэмдэглэл: contact.submit route үүсгэх шаардлагатай --}}
				{{-- Note: Need to create contact.submit route in web.php --}}
				<div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
					<form action="#" method="POST">
						@csrf
						<div class="row">
							{{-- Нэр - Name field --}}
							<div class="col-6 mb-3">
								<input type="text" 
									   name="name" 
									   class="form-control" 
									   placeholder="Таны нэр"
									   required />
							</div>
							
							{{-- Имэйл - Email field --}}
							<div class="col-6 mb-3">
								<input type="email" 
									   name="email" 
									   class="form-control" 
									   placeholder="Таны имэйл"
									   required />
							</div>
							
							{{-- Сэдэв - Subject field --}}
							<div class="col-12 mb-3">
								<input type="text" 
									   name="subject" 
									   class="form-control" 
									   placeholder="Сэдэв"
									   required />
							</div>
							
							{{-- Зурвас - Message textarea --}}
							<div class="col-12 mb-3">
								<textarea name="message" 
										  cols="30" 
										  rows="7" 
										  class="form-control" 
										  placeholder="Санал Хүсэлт"
										  required></textarea>
							</div>

							{{-- Илгээх товч - Submit button --}}
							<div class="col-12">
								<input type="submit" 
									   value="Илгээх" 
									   class="btn btn-primary" />
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
@endsection