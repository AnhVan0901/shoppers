<footer class="site-footer border-top pt-5">
  <div class="container">
    <div class="row">
      <!-- Điều hướng -->
      <div class="col-lg-4 mb-5 mb-lg-0">
        <h5 class="footer-heading mb-3">Điều hướng</h5>
        <div class="row">
          <div class="col-6">
            <ul class="list-unstyled mb-0">
              <li><a href="#" class="text-decoration-none text-dark">Bán hàng trực tuyến</a></li>
              <li><a href="#" class="text-decoration-none text-dark">Tính năng</a></li>
              <li><a href="#" class="text-decoration-none text-dark">Giỏ hàng</a></li>
              <li><a href="#" class="text-decoration-none text-dark">Trình tạo cửa hàng</a></li>
            </ul>
          </div>
          <div class="col-6">
            <ul class="list-unstyled mb-0">
              <li><a href="#" class="text-decoration-none text-dark">Thương mại di động</a></li>
              <li><a href="#" class="text-decoration-none text-dark">Giao hàng trung gian</a></li>
              <li><a href="#" class="text-decoration-none text-dark">Phát triển website</a></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Khuyến mãi -->
      <div class="col-lg-5 mb-5 mb-lg-0">
        <h5 class="footer-heading mb-3">Khuyến mãi</h5>
        <div class="promo-slider-wrapper" style="overflow:hidden; height:300px; position:relative;">
          <div id="promo-slider" class="d-flex flex-column align-items-stretch" style="transition: transform 0.5s linear;">
            <!-- JS sẽ thêm voucher -->
          </div>
        </div>
      </div>

      <!-- Thông tin liên hệ -->
      <div class="col-md-6 col-lg-3">
        <div class="block-5 mb-5">
          <h3 class="footer-heading mb-4">Thông tin liên hệ</h3>
          <ul class="list-unstyled">
            <li class="address">Số 73, Nguyễn Huệ, Phường Long Châu, Tp. Vĩnh Long</li>
            <li class="phone"><a href="tel://0963887651">+84 963 887 651</a></li>
            <li class="email">22004046@st.vlute.edu.vn</li>
          </ul>
        </div>

        <div class="block-7">
          <form action="#" method="post">
            <label for="email_subscribe" class="footer-heading">Đăng ký nhận tin</label>
            <div class="form-group">
              <input type="text" class="form-control py-4" id="email_subscribe" placeholder="Email">
              <input type="submit" class="btn btn-sm btn-primary" value="Gửi">
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Copyright -->
    <div class="row mt-5 text-center">
      <div class="col-md-12">
        <p class="small text-muted">
          &copy;<script>document.write(new Date().getFullYear());</script> | Giao diện được tạo với 
          <i class="icon-heart" aria-hidden="true"></i> bởi 
          <a href="https://colorlib.com" target="_blank" class="text-decoration-none text-primary">Dương Anh Văn</a>
        </p>
      </div>
    </div>
  </div>

  <style>
  /* Style nền cam cho ảnh voucher */
  .promo-item img {
    background-color: #FA6332;   /* Cam Shopee */
    border-radius: 50%;
    width: 70px;  /* tăng kích thước ảnh */
    height: 70px;
    object-fit: cover;
    margin: 0 auto 5px auto; /* căn giữa và cách chữ */
    display: block;
  }
  .promo-item {
    cursor: pointer;
    display: flex;
    flex-direction: column;  /* ảnh trên chữ */
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 10px;
    height: 120px; /* tăng chiều cao để vừa ảnh + chữ */
  }

  .voucher-info h6 {
    font-size: 0.9rem;
    margin-bottom: 4px;
    color: #000;
  }
  .voucher-info p {
    font-size: 0.75rem;
    margin: 0;
    color: #555;
  }
</style>

<script>
  const imgDefault = "{{ asset('images/default.png') }}"; // ảnh mặc định
  const slider = document.getElementById('promo-slider');
  let vouchers = [];
  let position = 0;

  function formatDate(dateStr) {
  const date = new Date(dateStr);
  const day = String(date.getDate()).padStart(2, '0'); // ngày 2 chữ số
  const month = String(date.getMonth() + 1).padStart(2, '0'); // tháng 2 chữ số, nhớ +1
  const year = date.getFullYear();
  return `${day}/${month}/${year}`;
}

fetch('/coupons-json')
  .then(res => res.json())
  .then(data => {
    if (data.status === 200 && data.data && data.data.data) {
      vouchers = data.data.data;

      vouchers.forEach(voucher => {
        const div = document.createElement("div");
        div.className = "promo-item shadow-sm mb-2 border rounded";

        const avatar = voucher.avatar && voucher.avatar.trim() !== '' ? voucher.avatar : imgDefault;
        const link = voucher.affLink && voucher.affLink.trim() !== '' ? voucher.affLink : '#';

        div.innerHTML = `
          <a href="${link}" target="_blank" class="text-decoration-none w-100">
            <img src="${avatar}" alt="Voucher">
            <div class="voucher-info">
              <h6>${voucher.title || 'Voucher'}</h6>
              ${
                voucher.startAt && voucher.expiredAt
                  ? `<p>${formatDate(voucher.startAt)} - ${formatDate(voucher.expiredAt)}</p>`
                  : ''
              }
            </div>
          </a>
        `;
        slider.appendChild(div);
      });

      // Clone voucher để chạy liên tục
      vouchers.forEach((voucher, idx) => {
        const clone = slider.children[idx].cloneNode(true);
        slider.appendChild(clone);
      });

      // Tự chạy slider dọc
      setInterval(() => {
        position -= 0.5; 
        if (Math.abs(position) >= slider.scrollHeight / 2) {
          position = 0;
        }
        slider.style.transform = `translateY(${position}px)`;
      }, 40);
    }
  })
  .catch(err => console.error('Lỗi fetch API:', err));

</script>

</footer>
