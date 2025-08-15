@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')

  <div class="bg-light py-3">
    <div class="container">
    <div class="row">
      <div class="col-md-12 mb-0">
      <a href="{{ route('home') }}">Trang chủ</a>
      <span class="mx-2 mb-0">/</span>
      <strong class="text-black">Giỏ hàng</strong>
      </div>
    </div>
    </div>
  </div>

  <div class="site-section">
    <div class="container">
    <div class="row mb-5">
      <form class="col-md-12" method="post">
      <div class="site-blocks-table">
        <table class="table table-bordered">
        <thead>
          <tr>
          <th><input type="checkbox" id="checkAll" checked></th>
          <th class="product-thumbnail">Hình ảnh</th>
          <th class="product-name">Sản phẩm</th>
          <th class="product-price">Giá</th>
          <th class="product-quantity">Số lượng</th>
          <th class="product-total">Tổng</th>
          <th class="product-remove">Xóa</th>
          </tr>
        </thead>
        <tbody>
          <tr>
          <td><input type="checkbox" class="itemCheckbox" checked></td>
          <td class="product-thumbnail">
            <img src="images/cloth_1.jpg" alt="Image" class="img-fluid">
          </td>
          <td class="product-name">
            <h2 class="h5 text-black">Top Up T-Shirt</h2>
          </td>
          <td class="product-price">49,000₫</td>
          <td>
            <div class="input-group mb-3" style="max-width: 120px;">
            <div class="input-group-prepend">
              <button class="btn btn-outline-primary js-btn-minus" type="button">&minus;</button>
            </div>
            <input type="text" class="form-control text-center quantity" value="1">
            <div class="input-group-append">
              <button class="btn btn-outline-primary js-btn-plus" type="button">&plus;</button>
            </div>
            </div>
          </td>
          <td class="product-total">49,000₫</td>
          <td><a href="#" class="btn btn-primary btn-sm">X</a></td>
          </tr>
          <tr>
          <td><input type="checkbox" class="itemCheckbox" checked></td>
          <td class="product-thumbnail">
            <img src="images/cloth_2.jpg" alt="Image" class="img-fluid">
          </td>
          <td class="product-name">
            <h2 class="h5 text-black">Polo Shirt</h2>
          </td>
          <td class="product-price">59,000₫</td>
          <td>
            <div class="input-group mb-3" style="max-width: 120px;">
            <div class="input-group-prepend">
              <button class="btn btn-outline-primary js-btn-minus" type="button">&minus;</button>
            </div>
            <input type="text" class="form-control text-center quantity" value="1">
            <div class="input-group-append">
              <button class="btn btn-outline-primary js-btn-plus" type="button">&plus;</button>
            </div>
            </div>
          </td>
          <td class="product-total">59,000₫</td>
          <td><a href="#" class="btn btn-primary btn-sm">X</a></td>
          </tr>
        </tbody>
        </table>
      </div>
      </form>
    </div>

    <div class="row">
      <div class="col-md-6">
      <div class="row mb-5">
        <div class="col-md-6 mb-3 mb-md-0">
        <button class="btn btn-primary btn-sm btn-block">Cập nhật giỏ hàng</button>
        </div>
        <div class="col-md-6">
        <button class="btn btn-outline-primary btn-sm btn-block">Tiếp tục mua sắm</button>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12 mb-3">
        <label class="text-black h4" for="coupon">Mã giảm giá</label>
        <p>Chọn mã giảm giá nếu bạn có. Coupon sẽ được áp dụng ngay khi chọn.</p>

        <select id="coupon" class="form-control py-3">
          <option value="">Đang tải mã giảm giá...</option>
        </select>
        </div>
      </div>

      <!-- Thêm Select2 CSS & JS -->
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <style>
        /* Đồng bộ chiều cao Select2 với form-control */
        .select2-container--default .select2-selection--single {
        height: 45px;
        padding: 6px 12px;
        border-radius: 0.25rem;
        }

        .select2-container--default .select2-selection__rendered {
        line-height: 32px;
        /* căn giữa text */
        }

        .select2-container--default .select2-selection__arrow {
        height: 45px;
        }
      </style>
      </div>

      <div class="col-md-6 pl-5">
      <div class="row justify-content-end">
        <div class="col-md-7">
        <div class="row">
          <div class="col-md-12 text-right border-bottom mb-5">
          <h3 class="text-black h4 text-uppercase">Tổng giỏ hàng</h3>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><span class="text-black">Tạm tính</span></div>
          <div class="col-md-6 text-right"><strong class="text-black" id="subtotal">0₫</strong></div>
        </div>
        <div class="row mb-5">
          <div class="col-md-6"><span class="text-black">Tổng cộng</span></div>
          <div class="col-md-6 text-right"><strong class="text-black" id="total">0₫</strong></div>
        </div>
        <div class="row">
          <div class="col-md-12">
          <button class="btn btn-primary btn-lg py-3 btn-block" id="checkoutBtn">Tiến hành thanh toán</button>
          </div>
        </div>
        </div>
      </div>
      </div>

    </div>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function () {

    // ============================
    // 1. KHAI BÁO BIẾN & CẤU HÌNH
    // ============================
    const checkAll = document.getElementById("checkAll");
    const checkboxes = document.querySelectorAll(".itemCheckbox");
    const subtotalEl = document.querySelector("#subtotal");
    const totalEl = document.querySelector("#total");
    const select = $('#coupon');
    const STORAGE_KEY = "cartCheckStatus";
    const EXPIRY_HOURS = 2;

    // ============================
    // 2. HÀM HỖ TRỢ TIỀN VNĐ
    // ============================
    function parsePrice(priceStr) {
      return parseFloat(priceStr.replace(/[^\d]/g, "")) || 0;
    }
    function formatVND(amount) {
      return amount.toLocaleString("vi-VN") + "₫";
    }

    // ============================
    // 3. CẬP NHẬT TỔNG TỪNG HÀNG
    // ============================
    function updateRowTotal(row) {
      const priceCell = row.querySelector("td:nth-child(4)");
      const qtyInput = row.querySelector("input.quantity");
      const totalCell = row.querySelector("td:nth-child(6)");
      const price = parsePrice(priceCell.textContent);
      const qty = parseInt(qtyInput.value) || 1;
      totalCell.textContent = formatVND(price * qty);
    }

    // ============================
    // 4. ÁP DỤNG COUPON HIỆN TẠI
    // ============================
    function applySelectedCoupon() {
      const val = select.val();
      if (!val) {
      sessionStorage.removeItem("appliedCoupon");
      sessionStorage.removeItem("appliedDiscount");
      return 0;
      }

      const selectedOption = select.find('option:selected');
      const type = selectedOption.data('type');
      const amount = parseFloat(selectedOption.data('discount') || 0);
      let subtotal = parsePrice(subtotalEl.textContent);
      let discountValue = 0;

      if (type === 'percent') {
      discountValue = amount;
      } else if (type === 'money') {
      discountValue = subtotal ? (amount / subtotal) * 100 : 0;
      }

      sessionStorage.setItem("appliedCoupon", val);
      sessionStorage.setItem("appliedDiscount", discountValue);

      return discountValue;
    }

    // ============================
    // 5. TÍNH TỔNG GIỎ HÀNG
    // ============================
    function updateCartTotal() {
      let sum = 0;
      checkboxes.forEach(cb => {
      if (cb.checked) {
        const row = cb.closest("tr");
        sum += parsePrice(row.querySelector("td:nth-child(6)").textContent);
      }
      });

      // Áp dụng coupon mỗi lần update
      let discount = applySelectedCoupon();
      let discountedTotal = sum * (1 - discount / 100);

      subtotalEl.textContent = formatVND(sum);
      totalEl.textContent = formatVND(discountedTotal);

      return sum;
    }

    // ============================
    // 6. LƯU/LOAD TRẠNG THÁI GIỎ HÀNG
    // ============================
    function saveStatus() {
      const status = {
      allChecked: checkAll.checked,
      items: Array.from(checkboxes).map(cb => cb.checked),
      timestamp: Date.now()
      };
      localStorage.setItem(STORAGE_KEY, JSON.stringify(status));
    }

    function loadStatus() {
      const data = localStorage.getItem(STORAGE_KEY);
      if (!data) return false;
      const parsed = JSON.parse(data);
      if (Date.now() - parsed.timestamp > EXPIRY_HOURS * 60 * 60 * 1000) {
      localStorage.removeItem(STORAGE_KEY);
      return false;
      }
      checkAll.checked = parsed.allChecked;
      checkboxes.forEach((cb, i) => {
      if (parsed.items[i] !== undefined) cb.checked = parsed.items[i];
      });
      return true;
    }

    if (!loadStatus()) {
      checkAll.checked = true;
      checkboxes.forEach(cb => cb.checked = true);
      saveStatus();
    }

    // ============================
    // 7. KHỞI TẠO SELECT2 & LOAD COUPON
    // ============================
    select.select2({ placeholder: "Chọn mã giảm giá", allowClear: true, width: '100%' });

    function updateCouponOptions() {
      const subtotal = parsePrice(subtotalEl.textContent);
      fetch('/coupons-json')
      .then(res => res.json())
      .then(data => {
        select.empty().append('<option value="">Chọn mã giảm giá</option>');
        if (data.status === 200 && data.data && data.data.data) {
        data.data.data.forEach(voucher => {
          let discountText = voucher.voucherType === 'percent' ? `${voucher.voucherAmount}%` : `${voucher.voucherAmount}₫`;
          let text = `${voucher.title} - Giảm ${discountText}` +
          (voucher.minSpend ? ` (Đơn tối thiểu: ${voucher.minSpend}₫)` : '');

          if (!voucher.minSpend || subtotal >= voucher.minSpend) {
          select.append($('<option>', {
            value: voucher.voucherCode || voucher.id,
            text: text,
            'data-discount': voucher.voucherAmount,
            'data-type': voucher.voucherType
          }));
          }
        });
        }
        select.val(sessionStorage.getItem("appliedCoupon") || null).trigger('change.select2');
      })
      .catch(err => {
        console.error(err);
        select.empty().append('<option value="">Không tải được mã giảm giá</option>');
      });
    }

    // ============================
    // 8. REFRESH GIỎ HÀNG
    // ============================
    function refreshCart() {
      document.querySelectorAll("tbody tr").forEach(row => updateRowTotal(row));
      updateCartTotal();
      updateCouponOptions();
    }

    // ============================
    // 9. SỰ KIỆN CHECKBOX
    // ============================
    checkboxes.forEach(cb => {
      cb.addEventListener('change', () => {
      checkAll.checked = [...checkboxes].every(c => c.checked);
      saveStatus();
      refreshCart();
      });
    });

    checkAll.addEventListener('change', () => {
      checkboxes.forEach(cb => cb.checked = checkAll.checked);
      saveStatus();
      refreshCart();
    });

    // ============================
    // 10. CỘNG/TRỪ SỐ LƯỢNG
    // ============================
    document.querySelectorAll('.js-btn-plus').forEach(btn => {
      btn.addEventListener('click', () => {
      const row = btn.closest('tr');
      const qty = row.querySelector('input.quantity');
      qty.value = parseInt(qty.value) + 1;
      refreshCart();
      });
    });

    document.querySelectorAll('.js-btn-minus').forEach(btn => {
      btn.addEventListener('click', () => {
      const row = btn.closest('tr');
      const qty = row.querySelector('input.quantity');
      if (parseInt(qty.value) > 1) {
        qty.value = parseInt(qty.value) - 1;
        refreshCart();
      }
      });
    });

    // ============================
    // 11. ÁP DỤNG COUPON KHI CHỌN
    // ============================
    select.on('change', function () {
      applySelectedCoupon();
      updateCartTotal();
    });

    // ============================
    // 12. THANH TOÁN
    // ============================
    document.getElementById('checkoutBtn').addEventListener('click', () => {
      const rows = document.querySelectorAll('tbody tr');
      const selectedItems = [];
      rows.forEach(row => {
      const checkbox = row.querySelector('.itemCheckbox');
      if (checkbox && checkbox.checked) {
        const name = row.querySelector('.product-name h2').textContent.trim();
        const qty = parseInt(row.querySelector('input.quantity').value) || 1;
        const total = row.querySelector('td:nth-child(6)').textContent.trim();
        selectedItems.push({ name, qty, total });
      }
      });

      // Lưu vào sessionStorage
      sessionStorage.setItem('checkoutItems', JSON.stringify(selectedItems));
      sessionStorage.setItem('appliedCoupon', select.val());

      window.location.href = "{{ route('checkout') }}";
    });


    // ============================
    // 13. KHỞI TẠO LẦN ĐẦU
    // ============================
    refreshCart();

    });
  </script>

@endsection