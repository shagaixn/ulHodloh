@extends('master.master')
@section('hero')
    <div
      class="hero page-inner overlay"
      style="background-image: url('images/hero_bg_1.jpg')"
    >
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up">Үйлчилгээ</h1>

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
                  Үйлчилгээ
                </li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <script>
      // Toggle details for service boxes (delegated)
      document.addEventListener('click', function(e){
        var t = e.target;
        if(t.matches && t.matches('.learn-more')){
          e.preventDefault();
          var box = t.closest('.box-feature');
          if(!box) return;
          var expanded = box.classList.toggle('expanded');
          t.textContent = expanded ? 'Хаах' : 'Дэлгэрэнгүй';
        }
      });
    </script>

@endsection
@section('content')
    <div class="section bg-light">
      <div class="container">
        <style>
          /* Compact feature summary: collapsed by default */
          .box-feature .text-black-50{ max-height:0; overflow:hidden; opacity:0; transition:max-height .28s ease, opacity .18s linear }
          .box-feature.expanded .text-black-50{ max-height:400px; opacity:1 }
          .learn-more{ cursor:pointer }
        </style>
        <div class="row">
          
          <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
            <div class="box-feature mb-4">
              <span class="flaticon-house-2 mb-4 d-block-3"></span>
              <h3 class="text-black mb-3 font-weight-bold">Хамгийн өндөр үнэлгээтэй агент</h3>
              <p class="text-black-50">
                Манай агентууд нь мэргэжлийн, итгэл даахуйц үйлчилгээ үзүүлдэг бөгөөд харилцагчийн сэтгэл ханамжийг тэргүүнд тавина.
              </p>
              <p><a href="#" class="learn-more">Дэлгэрэнгүй</a></p>
            </div>
          </div>
          <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="500">
            <div class="box-feature mb-4">
              <span class="flaticon-building mb-4 d-block"></span>
              <h3 class="text-black mb-3 font-weight-bold">
                Худалдах үл хөдлөх хөрөнгө
              </h3>
              <p class="text-black-50">
                  Бид таны хэрэгцээнд нийцсэн зар, хөрөнгө оруулалтын боломжуудыг олоход тусална.
              </p>
              <p><a href="#" class="learn-more">Дэлгэрэнгүй</a></p>
            </div>
          </div>
          <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="600">
            <div class="box-feature mb-4">
              <span class="flaticon-house-3 mb-4 d-block-1"></span>
              <h3 class="text-black mb-3 font-weight-bold">Худалдах байшин</h3>
              <p class="text-black-50">
                Манай байшин худалдаа нь өргөн сонголт, уян хатан нөхцөлтэй бөгөөд таны шаардлагад нийцнэ.
              </p>
              <p><a href="#" class="learn-more">Дэлгэрэнгүй</a></p>
            </div>
          </div>

          <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
            <div class="box-feature mb-4">
              <span class="flaticon-house-4 mb-4 d-block"></span>
              <h3 class="text-black mb-3 font-weight-bold">
                Чанарын шинж чанарууд
              </h3>
              <p class="text-black-50">
                Бидний үйлчилгээ нь чанарт суурилсан, хэрэглэгчдэд ээлтэй бөгөөд найдвартай.
              </p>
              <p><a href="#" class="learn-more">Дэлгэрэнгүй</a></p>
            </div>
          </div>
          
        </div>
      </div>
    </div>

    <div class="section sec-testimonials">
      <div class="container">
        <div class="row mb-5 align-items-center">
          <div class="col-md-6">
            <h2 class="font-weight-bold heading text-primary mb-4 mb-md-0">
              Хэрэглэгч хэлж байна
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
                <div class="rate">
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                </div>
                <h3 class="h5 text-primary mb-4">James Smith</h3>
                <blockquote>
                  <p>
                    &ldquo;Алсын зайд, үгийн уулсын араар, хэрэглэгчдээс хол оршихгүйгээр бид үнэ цэнийг нь нэмэгдүүлэхэд тусалсан.
                    Манай багийн мэргэжил, үйлчилгээ нь надад үнэхээр таалагдсан.&rdquo;
                  </p>
                </blockquote>
                <p class="text-black-50">Дизайнер, Хамтран үүсгэн байгуулагч</p>
              </div>
            </div>

            <div class="item">
              <div class="testimonial">
                <img
                  src="images/person_2-min.jpg"
                  alt="Image"
                  class="img-fluid rounded-circle w-25 mb-4"
                />
                <div class="rate">
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                </div>
                <h3 class="h5 text-primary mb-4">Mike Houston</h3>
                <blockquote>
                  <p>
                    &ldquo;Манай гэр бүлд зориулсан төгс байрлал олоход тусалсан. Үйлчилгээ нь найдвартай, шуурхай байв.&rdquo;
                  </p>
                </blockquote>
                <p class="text-black-50">Дизайнер, Хамтран үүсгэн байгуулагч</p>
              </div>
            </div>

            <div class="item">
              <div class="testimonial">
                <img
                  src="images/person_3-min.jpg"
                  alt="Image"
                  class="img-fluid rounded-circle w-25 mb-4"
                />
                <div class="rate">
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                </div>
                <h3 class="h5 text-primary mb-4">Cameron Webster</h3>
                <blockquote>
                  <p>
                    &ldquo;Ашигтай тохиролцоо хийж өгсөн. Хурдан бөгөөд мэргэжлийн үйлчилгээ байлаа.&rdquo;
                  </p>
                </blockquote>
                <p class="text-black-50">Дизайнер, Хамтран үүсгэн байгуулагч</p>
              </div>
            </div>

            <div class="item">
              <div class="testimonial">
                <img
                  src="images/person_4-min.jpg"
                  alt="Image"
                  class="img-fluid rounded-circle w-25 mb-4"
                />
                <div class="rate">
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                  <span class="icon-star text-warning"></span>
                </div>
                <h3 class="h5 text-primary mb-4">Dave Smith</h3>
                <blockquote>
                  <p>
                    &ldquo;Бидэнд хамгийн тохиромжтой санал олдсон. Бүх зүйл сайтар зохион байгуулалттай, ойлгомжтой байв.&rdquo;
                  </p>
                </blockquote>
                <p class="text-black-50">Дизайнер, Хамтран үүсгэн байгуулагч</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

@endsection