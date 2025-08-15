@extends('layouts.app')

@section('title', 'Sản phẩm')

@section('content')
  <div class="bg-light py-3">
    <div class="container">
    <div class="row">
      <div class="col-md-12 mb-0">
      <a href="{{ route('home') }}">Trang chủ</a>
      <span class="mx-2 mb-0">/</span>
      <strong class="text-black">Sản phẩm</strong>
      </div>
    </div>
    </div>
  </div>

  <div class="site-section">
    <div class="container">
    <div class="row mb-5">
      <div class="col-md-9 order-2">
      <div class="row">
        <div class="col-md-12 mb-5">
        <div class="float-md-left mb-4">
          <h2 class="text-black h5">Tất cả sản phẩm</h2>
        </div>
        <div class="d-flex">
          <form method="POST" action="{{ route('shop') }}" id="genderForm" class="mr-2 ml-md-auto">
          @csrf
          <select name="gender" class="form-control form-control-sm"
            onchange="document.getElementById('genderForm').submit();">
            <option value="">-- Chọn loại --</option>
            <option value="Nam" {{ $gender == 'Nam' ? 'selected' : '' }}>Nam</option>
            <option value="Nữ" {{ $gender == 'Nữ' ? 'selected' : '' }}>Nữ</option>
            <option value="Trẻ em" {{ $gender == 'Trẻ em' ? 'selected' : '' }}>Trẻ em</option>
          </select>
          </form>

          <div class="btn-group">
          <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" id="dropdownMenuReference"
            data-toggle="dropdown">
            Sắp xếp theo
          </button>
          <div class="dropdown-menu" aria-labelledby="dropdownMenuReference">
            <a class="dropdown-item" href="#">Liên quan</a>
            <a class="dropdown-item" href="#">Tên, A đến Z</a>
            <a class="dropdown-item" href="#">Tên, Z đến A</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="#">Giá, thấp đến cao</a>
            <a class="dropdown-item" href="#">Giá, cao đến thấp</a>
          </div>
          </div>
        </div>
        </div>
      </div>

     <div class="row mb-4">
  @forelse ($products as $product)
    <div class="col-sm-6 col-lg-4 mb-3 d-flex align-items-stretch">
      <div class="card w-100 shadow-sm border">
        <a href="{{ route('shop.single', ['id' => $product->id]) }}">
          <div class="ratio ratio-4x3">
            <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}" style="object-fit: cover;">
          </div>
        </a>
        <div class="card-body d-flex flex-column text-center">
          <h5 class="card-title mb-2 text-dark">
            <a href="{{ route('shop.single', ['id' => $product->id]) }}" class="text-dark text-decoration-none">
              {{ $product->name }}
            </a>
          </h5>
          <p class="card-text text-muted mb-2 flex-grow-1" style="
              overflow: hidden;
              text-overflow: ellipsis;
              display: -webkit-box;
              -webkit-line-clamp: 2;
              -webkit-box-orient: vertical;
          ">
            {{ $product->description }}
          </p>
          <h6 class="text-primary font-weight-bold mb-0">{{ number_format($product->price, 0, ',', '.') }} đ</h6>
        </div>
      </div>
    </div>
  @empty
    <p class="text-center w-100">Không có sản phẩm nào.</p>
  @endforelse
</div>



      <div class="row" data-aos="fade-up">
        <div class="col-md-12 text-center">
        <div class="site-block-27">
          @if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
        {{ $products->links() }}
      @endif

        </div>
        </div>
      </div>
      </div>

      <div class="col-md-3 order-1 mb-5 mb-md-0">
      <div class="border p-4 rounded mb-4">
        <h3 class="mb-3 h6 text-uppercase text-black d-block">Danh mục</h3>
        <form method="POST" action="{{ route('shop') }}" id="categoryForm">
        @csrf
        <input type="hidden" name="category_id" id="selectedCategory">
        <ul class="list-unstyled mb-0">
          <li class="mb-1">
          <a href="#" class="d-flex" onclick="event.preventDefault(); selectCategory('')">
            <span>Tất cả</span>
          </a>
          </li>
          @foreach ($categories as $cat)
        @php
        $count = $cat->products()->when($gender, fn($q) => $q->where('gender', $gender))->count();
      @endphp
        @if ($count > 0)
        <li class="mb-1">
        <a href="#" class="d-flex" onclick="event.preventDefault(); selectCategory({{ $cat->id }})">
        <span>{{ $cat->name }}</span>
        <span class="text-black ml-auto">({{ $count }})</span>
        </a>
        </li>
      @endif
      @endforeach
        </ul>
        </form>
        <script>
        function selectCategory(id) {
          document.getElementById('selectedCategory').value = id;
          document.getElementById('categoryForm').submit();
        }
        </script>
      </div>

      <div class="border p-4 rounded mb-4">
        <div class="mb-4">
        <h3 class="mb-3 h6 text-uppercase text-black d-block">Lọc theo giá</h3>
        <div id="slider-range" class="border-primary"></div>
        <input type="text" id="amount" class="form-control border-0 pl-0 bg-white" disabled />
        <input type="hidden" id="price_min" />
        <input type="hidden" id="price_max" />
        </div>

        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <!-- jQuery UI -->
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

        <script>
        function formatVND(amount) {
          return amount.toLocaleString('vi-VN') + "₫";
        }

        var siteSliderRange = function () {
          $("#slider-range").slider({
          range: true,
          min: 50000,
          max: 1000000,
          step: 10000,
          values: [{{ session('filter_price_min', 75000) }}, {{ session('filter_price_max', 300000) }}],
          slide: function (event, ui) {
            $("#amount").val(formatVND(ui.values[0]) + " - " + formatVND(ui.values[1]));
            $("#price_min").val(ui.values[0]);
            $("#price_max").val(ui.values[1]);
          },
          change: function (event, ui) {
            // Gửi AJAX để lưu session
            $.ajax({
            url: "{{ route('shop.setPriceFilter') }}",
            type: "POST",
            data: {
              _token: '{{ csrf_token() }}',
              price_min: ui.values[0],
              price_max: ui.values[1]
            },
            success: function () {
              location.href = "{{ route('shop') }}"; // Không có query string
            }
            });
          }
          });

          $("#amount").val(
          formatVND($("#slider-range").slider("values", 0)) + " - " +
          formatVND($("#slider-range").slider("values", 1))
          );
        };

        $(document).ready(function () {
          siteSliderRange();
        });
        </script>

        <div class="mb-4">
        <h3 class="mb-3 h6 text-uppercase text-black d-block">Kích cỡ</h3>
        <label for="s_sm" class="d-flex align-items-center mb-2">
          <input type="checkbox" id="s_sm" class="mr-2">
          <span class="text-black">Nhỏ (2,319)</span>
        </label>
        <label for="s_md" class="d-flex align-items-center mb-2">
          <input type="checkbox" id="s_md" class="mr-2">
          <span class="text-black">Trung bình (1,282)</span>
        </label>
        <label for="s_lg" class="d-flex align-items-center">
          <input type="checkbox" id="s_lg" class="mr-2">
          <span class="text-black">Lớn (1,392)</span>
        </label>
        </div>

        <div class="mb-4">
        <h3 class="mb-3 h6 text-uppercase text-black d-block">Màu sắc</h3>
        <a href="#" class="d-flex align-items-center mb-2">
          <span class="bg-danger rounded-circle mr-2" style="width:16px; height:16px; display:inline-block;"></span>
          <span class="text-black">Đỏ (2,429)</span>
        </a>
        <a href="#" class="d-flex align-items-center mb-2">
          <span class="bg-success rounded-circle mr-2"
          style="width:16px; height:16px; display:inline-block;"></span>
          <span class="text-black">Xanh lá (2,298)</span>
        </a>
        <a href="#" class="d-flex align-items-center mb-2">
          <span class="bg-info rounded-circle mr-2" style="width:16px; height:16px; display:inline-block;"></span>
          <span class="text-black">Xanh dương (1,075)</span>
        </a>
        <a href="#" class="d-flex align-items-center">
          <span class="bg-primary rounded-circle mr-2"
          style="width:16px; height:16px; display:inline-block;"></span>
          <span class="text-black">Tím (1,075)</span>
        </a>
        </div>
      </div>
      </div>
    </div>
    </div>
  </div>
@endsection