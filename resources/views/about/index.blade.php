{{-- 
	Бидний тухай хуудас
	About us page - Information about the company and team
--}}
@extends('master.master')

{{-- CSS styles хэсэг - Custom styles section --}}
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

    .page-inner {
        padding: 80px 0;
    }

    .heading {
        color: var(--text-dark);
    }

    .text-primary {
        color: var(--primary-color) !important;
    }

    .feature-h {
        margin-bottom: 30px;
        padding: 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .feature-h:hover {
        background: var(--bg-light);
        transform: translateX(10px);
    }

    .wrap-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        flex-shrink: 0;
    }

    .feature-text h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--text-dark);
    }

    .img-about {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }

    .img-about img {
        transition: transform 0.5s ease;
    }

    .img-about:hover img {
        transform: scale(1.05);
    }

    .section-counter {
        padding: 60px 0;
    }

    .counter-wrap {
        text-align: center;
        padding: 30px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .counter-wrap:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    }

    .counter-wrap .number {
        display: block;
        font-size: 48px;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 15px;
    }

    .counter-wrap .caption {
        display: block;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .sec-testimonials {
        padding: 80px 0;
        background: var(--bg-light);
    }

    .testimonial {
        background: white;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .testimonial:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    }

    .testimonial img {
        border: 4px solid var(--primary-color);
    }

    .testimonial h3 {
        margin-top: 20px;
        margin-bottom: 5px;
    }

    .testimonial p:last-of-type {
        font-style: italic;
        color: var(--text-dark);
        margin-top: 20px;
    }

    .social a {
        display: inline-flex;
        width: 40px;
        height: 40px;
        background: var(--bg-light);
        border-radius: 50%;
        align-items: center;
        justify-content: center;
        color: var(--text-dark);
        transition: all 0.3s ease;
        margin: 0 5px;
    }

    .social a:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-3px);
    }

    #testimonial-nav span {
        cursor: pointer;
        padding: 10px 20px;
        background: var(--primary-color);
        color: white;
        border-radius: 8px;
        margin: 0 5px;
        transition: all 0.3s ease;
        display: inline-block;
    }

    #testimonial-nav span:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }

    .breadcrumb-item a {
        color: rgba(255,255,255,0.8);
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: white;
    }

    @media (max-width: 768px) {
        .page-inner {
            padding: 60px 0;
        }

        .counter-wrap .number {
            font-size: 36px;
        }

        .feature-h:hover {
            transform: translateX(0);
        }
    }
</style>
@endpush

@section('hero')
        <div
      class="hero page-inner overlay"
      style="background-image: url('images/hero_bg_3.jpg')"
    >
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up">Бидний тухай</h1>

            <nav
              aria-label="breadcrumb"
              data-aos="fade-up"
              data-aos-delay="200"
            >
              <ol class="breadcrumb text-center justify-content-center">
                <li class="breadcrumb-item"><a href="index.html">Нүүр</a></li>
                <li
                  class="breadcrumb-item active text-white-50"
                  aria-current="page"
                >
                  Бидний тухай
                </li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
@endsection
@section('content')
    <div class="section">
      <div class="container">
        <div class="row text-left mb-5">
          <div class="col-12">
            <h2 class="font-weight-bold heading text-primary mb-4">Бидний тухай</h2>
          </div>
          <div class="col-lg-6">
            <p class="text-black-50">
              Бид бол итгэмжтэй, мэргэжлийн үл хөдлөх үйлчилгээ үзүүлэгч бөгөөд харилцагчдынхаа хэрэгцээнд зориулан шилдэг шийдлийг санал болгодог.
            </p>
            <p class="text-black-50">
              Манай баг нь олон жилийн туршлагатай, зах зээлийг сайн мэдэх мэргэжилтнүүдээс бүрдсэн бөгөөд та бүхэнд өндөр чанартай үйлчилгээ амлаж байна.
            </p>
            <p class="text-black-50">
              Бидний зорилго бол ил тод ажиллагаа, найдвартай харилцаа, хамгийн таатай нөхцлийг бүрдүүлэх явдал юм.
            </p>
          </div>
          <div class="col-lg-6">
            <p class="text-black-50">
              Манай үйлчилгээнд итгэж хандах шалтгаанууд нь: ил тод үнэ, түргэн шийдэл, харилцагчдэд чиглэсэн хандлага юм.
            </p>
            <p class="text-black-50">
              Enim, nisi labore exercitationem facere cupiditate nobis quod
              autem veritatis quis minima expedita. Cumque odio illo iusto
              reiciendis, labore impedit omnis, nihil aut atque, facilis
              necessitatibus asperiores porro qui nam.
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="section pt-0">
      <div class="container">
        <div class="row justify-content-between mb-5">
          <div class="col-lg-7 mb-5 mb-lg-0 order-lg-2">
            <div class="img-about dots">
              <img src="images/hero_bg_3.jpg" alt="Image" class="img-fluid" />
            </div>
          </div>
          <div class="col-lg-4">
            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-home2"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Чанарын шинж чанарууд</h3>
                <p class="text-black-50">
                  Бидний үйлчилгээний гол онцлогууд доорх байдлаар байна.
                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-person"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Дээд зэрэглэлийн агентууд</h3>
                <p class="text-black-50">
                  Манай агентууд нь туршлагатай, харилцагчдад ээлтэй, үр дүнтэй ажилладаг.
                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-security"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Хялбар бөгөөд аюулгүй</h3>
                <p class="text-black-50">
                  Манай систем нь найдвартай, аюулгүй, хэрэглэгчдэд ойлгомжтой.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="section pt-0">
      <div class="container">
        <div class="row justify-content-between mb-5">
          <div class="col-lg-7 mb-5 mb-lg-0">
            <div class="img-about dots">
              <img src="images/hero_bg_2.jpg" alt="Image" class="img-fluid" />
            </div>
          </div>
          <div class="col-lg-4">
            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-home2"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Чанарын шинж чанарууд</h3>
                <p class="text-black-50">
                  Манай үйлчилгээ нь чанартай, хэрэглэгчдэд чиглэсэн шийдлүүдийг санал болгодог.
                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-person"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Дээд зэрэглэлийн агентууд</h3>
                <p class="text-black-50">
                  Манай агентууд нь харилцагч бүрийн хэрэгцээг анхаарч ажилладаг.
                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-security"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Хялбар бөгөөд аюулгүй</h3>
                <p class="text-black-50">
                  Манай үйлчилгээ нь таны итгэлтэй найзалж болохуйц шинж чанартай.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="section">
      <div class="container">
        <div class="row">
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
            <img src="images/img_1.jpg" alt="Image" class="img-fluid" />
          </div>
          <div class="col-md-4 mt-lg-5" data-aos="fade-up" data-aos-delay="100">
            <img src="images/img_3.jpg" alt="Image" class="img-fluid" />
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <img src="images/img_2.jpg" alt="Image" class="img-fluid" />
          </div>
        </div>
        <div class="row section-counter mt-5">
          <div
            class="col-6 col-sm-6 col-md-6 col-lg-3"
            data-aos="fade-up"
            data-aos-delay="300"
          >
            <div class="counter-wrap mb-5 mb-lg-0">
              <span class="number"
                ><span class="countup text-primary">2917</span></span
              >
              <span class="caption text-black-50"># Үл хөдлөх хөрөнгө худалдаж авах</span>
            </div>
          </div>
          <div
            class="col-6 col-sm-6 col-md-6 col-lg-3"
            data-aos="fade-up"
            data-aos-delay="400"
          >
            <div class="counter-wrap mb-5 mb-lg-0">
              <span class="number"
                ><span class="countup text-primary">3918</span></span
              >
              <span class="caption text-black-50"># Зарах үл хөдлөх хөрөнгө</span>
            </div>
          </div>
          <div
            class="col-6 col-sm-6 col-md-6 col-lg-3"
            data-aos="fade-up"
            data-aos-delay="500"
          >
            <div class="counter-wrap mb-5 mb-lg-0">
              <span class="number"
                ><span class="countup text-primary">38928</span></span
              >
              <span class="caption text-black-50"># Бүх үл хөдлөх хөрөнгө</span>
            </div>
          </div>
          <div
            class="col-6 col-sm-6 col-md-6 col-lg-3"
            data-aos="fade-up"
            data-aos-delay="600"
          >
            <div class="counter-wrap mb-5 mb-lg-0">
              <span class="number"
                ><span class="countup text-primary">1291</span></span
              >
              <span class="caption text-black-50"># Агентууд</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="section sec-testimonials bg-light">
      <div class="container">
        <div class="row mb-5 align-items-center">
          <div class="col-md-6">
            <h2 class="font-weight-bold heading text-primary mb-4 mb-md-0">
              Баг
            </h2>
          </div>
          <div class="col-md-6 text-md-end">
            <div id="testimonial-nav">
              <span class="prev" data-controls="prev">Өмнөх</span>

              <span class="next" data-controls="next">Дараа нь</span>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4"></div>
        </div>
        <div class="testimonial-slider-wrap">
          <div class="testimonial-slider">
            <div class="item">
              <div class="testimonial">
                <img
                  src="images/person_1-min.jpg"
                  alt="Image"
                  class="img-fluid rounded-circle w-25 mb-4"
                />
                <h3 class="h5 text-primary">James Smith</h3>
                <p class="text-black-50">Дизайнер, Хамтран үүсгэн байгуулагч</p>

                <p>
                  Алсын зайд биш — бидэнд тулгамдсан асуудлыг шийдвэрлэхэд тусалсан. Үйлчилгээ нь найдвартай, шуурхай байв.
                </p>

                <ul class="social list-unstyled list-inline dark-hover">
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-twitter"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-facebook"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-linkedin"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-instagram"></span></a>
                  </li>
                </ul>
              </div>
            </div>

            <div class="item">
              <div class="testimonial">
                <img
                  src="images/person_2-min.jpg"
                  alt="Image"
                  class="img-fluid rounded-circle w-25 mb-4"
                />
                <h3 class="h5 text-primary">Carol Houston</h3>
                <p class="text-black-50">Дизайнер, Хамтран үүсгэн байгуулагч</p>

                <p>
                  Бидэнд хамгийн тохиромжтой байрлуулалтыг олж өгсөн. Бүх үйл явц ил тод, хялбар байлаа.
                </p>

                <ul class="social list-unstyled list-inline dark-hover">
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-twitter"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-facebook"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-linkedin"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-instagram"></span></a>
                  </li>
                </ul>
              </div>
            </div>

            <div class="item">
              <div class="testimonial">
                <img
                  src="images/person_3-min.jpg"
                  alt="Image"
                  class="img-fluid rounded-circle w-25 mb-4"
                />
                <h3 class="h5 text-primary">Synthia Cameron</h3>
                <p class="text-black-50">Дизайнер, Хамтран үүсгэн байгуулагч</p>

                <p>
                  Мэргэжлийн багийн ачаар хүссэн байранд амжилттай шилжсэн. Тэдний зөвлөгөө маш хэрэгтэй байсан.
                </p>

                <ul class="social list-unstyled list-inline dark-hover">
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-twitter"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-facebook"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-linkedin"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-instagram"></span></a>
                  </li>
                </ul>
              </div>
            </div>
             <div class="item">
              <div class="testimonial">
                <img
                  src="images/person_3-min.jpg"
                  alt="Image"
                  class="img-fluid rounded-circle w-25 mb-4"
                />
                <h3 class="h5 text-primary">Synthia Cameron</h3>
                <p class="text-black-50">Дизайнер, Хамтран үүсгэн байгуулагч</p>

                <p>
                  Мэргэжлийн багийн ачаар хүссэн байранд амжилттай шилжсэн. Тэдний зөвлөгөө маш хэрэгтэй байсан.
                </p>

                <ul class="social list-unstyled list-inline dark-hover">
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-twitter"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-facebook"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-linkedin"></span></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="#"><span class="icon-instagram"></span></a>
                  </li>
                </ul>
              </div>
            </div>
            
          </div>
        </div>
      </div>
    </div>
@endsection