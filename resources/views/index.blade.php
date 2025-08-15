@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
  



  {{-- Phần hero --}}
  <div class="site-blocks-cover" style="background-image: url({{ asset('images/hero_1.jpg') }});" data-aos="fade">
    <div class="container">
    <div class="row align-items-start align-items-md-center justify-content-end">
      <div class="col-md-5 text-center text-md-left pt-5 pt-md-0">
      <h1 class="mb-2">Tìm đôi giày hoàn hảo cho bạn</h1>
      <div class="intro-text text-center text-md-left">
        <p class="mb-4">Khám phá bộ sưu tập giày phong cách, chất lượng và phù hợp với mọi cá tính. Mua sắm dễ dàng và
        tiện lợi ngay hôm nay.</p>
        <p>
        <a href="#" class="btn btn-sm btn-primary">Mua ngay</a>
        </p>
      </div>
      </div>
    </div>
    </div>
  </div>

  <div class="site-section site-section-sm site-blocks-1">
    <div class="container">
    <div class="row">

      <!-- Miễn phí giao hàng -->
      <div class="col-md-6 col-lg-4 d-lg-flex mb-4 mb-lg-0 pl-4" data-aos="fade-up">
      <div class="icon mr-4 align-self-start">
        <span class="icon-truck"></span>
      </div>
      <div class="text">
        <h2 class="text-uppercase">Miễn phí giao hàng</h2>
        <p>Chúng tôi giao hàng toàn quốc với tốc độ nhanh chóng, miễn phí cho mọi đơn hàng và đảm bảo an toàn tuyệt
        đối trong suốt quá trình vận chuyển.</p>
      </div>
      </div>

      <!-- Đổi trả dễ dàng -->
      <div class="col-md-6 col-lg-4 d-lg-flex mb-4 mb-lg-0 pl-4" data-aos="fade-up" data-aos-delay="100">
      <div class="icon mr-4 align-self-start">
        <span class="icon-refresh2"></span>
      </div>
      <div class="text">
        <h2 class="text-uppercase">Đổi trả dễ dàng</h2>
        <p>Đổi trả sản phẩm đơn giản trong vòng 7 ngày kể từ khi nhận hàng nếu bạn không hài lòng hoặc sản phẩm gặp
        lỗi kỹ thuật từ nhà sản xuất.</p>
      </div>
      </div>

      <!-- Hỗ trợ khách hàng -->
      <div class="col-md-6 col-lg-4 d-lg-flex mb-4 mb-lg-0 pl-4" data-aos="fade-up" data-aos-delay="200">
      <div class="icon mr-4 align-self-start">
        <span class="icon-help"></span>
      </div>
      <div class="text">
        <h2 class="text-uppercase">Hỗ trợ khách hàng</h2>
        <p>Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn 24/7 qua điện thoại, email hoặc fanpage với đội ngũ tư vấn
        viên nhiệt tình và chuyên nghiệp.</p>
      </div>
      </div>

    </div>
    </div>
  </div>

  <div class="site-section site-blocks-2">
    <div class="container">
    <div class="row">

      <!-- Bộ sưu tập Nữ -->
      <div class="col-sm-6 col-md-6 col-lg-4 mb-4 mb-lg-0" data-aos="fade" data-aos-delay="">
      <a class="block-2-item" href="#">
        <figure class="image">
        <img src="{{ asset('images/women.jpg') }}" alt="Bộ sưu tập Nữ" class="img-fluid">
        </figure>
        <div class="text">
        <span class="text-uppercase">Bộ sưu tập</span>
        <h3>Thời trang Nữ</h3>
        </div>
      </a>
      </div>

      <!-- Bộ sưu tập Trẻ em -->
      <div class="col-sm-6 col-md-6 col-lg-4 mb-5 mb-lg-0" data-aos="fade" data-aos-delay="100">
      <a class="block-2-item" href="#">
        <figure class="image">
        <img src="{{ asset('images/children.jpg') }}" alt="Bộ sưu tập Trẻ em" class="img-fluid">
        </figure>
        <div class="text">
        <span class="text-uppercase">Bộ sưu tập</span>
        <h3>Thời trang Trẻ em</h3>
        </div>
      </a>
      </div>

      <!-- Bộ sưu tập Nam -->
      <div class="col-sm-6 col-md-6 col-lg-4 mb-5 mb-lg-0" data-aos="fade" data-aos-delay="200">
      <a class="block-2-item" href="#">
        <figure class="image">
        <img src="{{ asset('images/men.jpg') }}" alt="Bộ sưu tập Nam" class="img-fluid">
        </figure>
        <div class="text">
        <span class="text-uppercase">Bộ sưu tập</span>
        <h3>Thời trang Nam</h3>
        </div>
      </a>
      </div>

    </div>
    </div>
  </div>

  <div class="site-section block-3 site-blocks-2 bg-light">
    <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-7 site-section-heading text-center pt-4">
      <h2>Sản phẩm nổi bật</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
      <div class="nonloop-block-3 owl-carousel">

        <!-- Sản phẩm 1 -->
        <div class="item">
        <div class="block-4 text-center">
          <figure class="block-4-image">
          <img src="{{ asset('images/cloth_1.jpg') }}" alt="Áo ba lỗ" class="img-fluid">
          </figure>
          <div class="block-4-text p-4">
          <h3><a href="#">Áo ba lỗ</a></h3>
          <p class="mb-0">Thiết kế thoải mái, năng động cho mùa hè</p>
          <p class="text-primary font-weight-bold">₫1.200.000</p>
          </div>
        </div>
        </div>

        <!-- Sản phẩm 2 -->
        <div class="item">
        <div class="block-4 text-center">
          <figure class="block-4-image">
          <img src="{{ asset('images/shoe_1.jpg') }}" alt="Giày thể thao Corater" class="img-fluid">
          </figure>
          <div class="block-4-text p-4">
          <h3><a href="#">Giày Corater</a></h3>
          <p class="mb-0">Bền bỉ, êm ái – phù hợp cho mọi hoạt động</p>
          <p class="text-primary font-weight-bold">₫1.250.000</p>
          </div>
        </div>
        </div>

        <!-- Sản phẩm 3 -->
        <div class="item">
        <div class="block-4 text-center">
          <figure class="block-4-image">
          <img src="{{ asset('images/cloth_2.jpg') }}" alt="Áo Polo" class="img-fluid">
          </figure>
          <div class="block-4-text p-4">
          <h3><a href="#">Áo Polo</a></h3>
          <p class="mb-0">Phong cách thanh lịch, phù hợp mọi dịp</p>
          <p class="text-primary font-weight-bold">₫990.000</p>
          </div>
        </div>
        </div>

        <!-- Sản phẩm 4 -->
        <div class="item">
        <div class="block-4 text-center">
          <figure class="block-4-image">
          <img src="{{ asset('images/cloth_3.jpg') }}" alt="Mẫu áo thun" class="img-fluid">
          </figure>
          <div class="block-4-text p-4">
          <h3><a href="#">Mẫu áo thun</a></h3>
          <p class="mb-0">Chất vải cotton thoáng mát, dễ phối đồ</p>
          <p class="text-primary font-weight-bold">₫850.000</p>
          </div>
        </div>
        </div>

        <!-- Sản phẩm 5 -->
        <div class="item">
        <div class="block-4 text-center">
          <figure class="block-4-image">
          <img src="{{ asset('images/shoe_1.jpg') }}" alt="Giày Corater" class="img-fluid">
          </figure>
          <div class="block-4-text p-4">
          <h3><a href="#">Giày Corater</a></h3>
          <p class="mb-0">Thiết kế thể thao mạnh mẽ, bám đường tốt</p>
          <p class="text-primary font-weight-bold">₫1.250.000</p>
          </div>
        </div>
        </div>

      </div>
      </div>
    </div>
    </div>
  </div>

  <div class="site-section block-8">
    <div class="container">

    <div class="row justify-content-center mb-5">
      <div class="col-md-7 site-section-heading text-center pt-4">
      <h2>Giảm giá cực lớn!</h2>
      </div>
    </div>

    <div class="row align-items-center">
      <div class="col-md-12 col-lg-7 mb-5">
      <a href="#"><img src="{{ asset('images/blog_1.jpg') }}" alt="Khuyến mãi lớn" class="img-fluid rounded"></a>
      </div>
      <div class="col-md-12 col-lg-5 text-center pl-md-5">
      <h2><a href="#">Giảm 50% cho tất cả sản phẩm</a></h2>
      <p class="post-meta mb-4">Bởi <a href="#">Dương Anh Văn</a> <span class="block-8-sep">&bullet;</span> Ngày 2
        tháng 7, 2025</p>
      <p>Đừng bỏ lỡ cơ hội mua sắm tuyệt vời với mức giá không thể tốt hơn. Áp dụng cho toàn bộ sản phẩm trong thời
        gian giới hạn!</p>
      <p><a href="#" class="btn btn-primary btn-sm">Mua ngay</a></p>
      </div>
    </div>

    </div>
  </div>

@endsection