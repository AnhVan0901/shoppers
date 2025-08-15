@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')

  <div class="bg-light py-3">
    <div class="container">
    <div class="row">
      <div class="col-md-12 mb-0"><a href="{{ route('home') }}">Trang chủ</a> <span class="mx-2 mb-0">/</span> <a
        href="{{ route('cart') }}">Giỏ hàng</a> <span class="mx-2 mb-0">/</span> <strong class="text-black">Thanh
        toán</strong></div>
    </div>
    </div>
  </div>

  <div class="site-section">
    <div class="container">
    <div class="row mb-5">
      <div class="col-md-12">
      <div class="border p-4 rounded" role="alert">
        Khách hàng đã mua trước? <a href="#">Bấm vào đây</a> để đăng nhập
      </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 mb-5 mb-md-0">
      <h2 class="h3 mb-3 text-black">Chi tiết thanh toán</h2>
      <div class="p-3 p-lg-5 border">
        <div class="form-group row">
        <div class="col-md-6">
          <label for="c_lname" class="text-black">Họ <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="c_lname" name="c_lname" placeholder="Nhập họ của bạn">
        </div>
        <div class="col-md-6">
          <label for="c_fname" class="text-black">Tên <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="c_fname" name="c_fname" placeholder="Nhập tên của bạn">
        </div>
        </div>

        <div class="form-group row">
        <div class="col-md-12">
          <label for="c_companyname" class="text-black">Tên công ty</label>
          <input type="text" class="form-control" id="c_companyname" name="c_companyname"
          placeholder="Nhập tên công ty">
        </div>
        </div>

        <style>
        /* Giới hạn chiều cao dropdown + thanh cuộn riêng */
        .select2-container--bootstrap4 .select2-results__options {
          max-height: 250px;
          /* chiều cao tối đa */
          overflow-y: auto;
          /* bật thanh cuộn */
        }

        /* Tùy chỉnh thanh cuộn cho đẹp */
        .select2-container--bootstrap4 .select2-results__options::-webkit-scrollbar {
          width: 6px;
        }

        .select2-container--bootstrap4 .select2-results__options::-webkit-scrollbar-thumb {
          background-color: rgba(0, 0, 0, 0.2);
          border-radius: 3px;
        }

        .select2-container--bootstrap4 .select2-results__options::-webkit-scrollbar-thumb:hover {
          background-color: rgba(0, 0, 0, 0.4);
        }

        /* Đồng bộ chiều cao và style với .form-control */
        .select2-container--bootstrap4 .select2-selection {
          display: flex !important;
          align-items: center;
          height: calc(2.25rem + 2px) !important;
          /* như Bootstrap input */
          padding: 0 0.75rem;
          font-size: 1rem;
          line-height: 1.5;
          border: 1px solid #ced4da;
          border-radius: 0.25rem;
          background-color: #fff;
          transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        /* Khi focus: giống Bootstrap */
        .select2-container--bootstrap4.select2-container--focus .select2-selection {
          border-color: #80bdff;
          outline: 0;
          box-shadow: 0 0 0 .2rem rgba(0, 123, 255, .25);
        }

        /* Placeholder + text */
        .select2-container--bootstrap4 .select2-selection__rendered {
          flex: 1;
          padding: 0;
          margin: 0;
          color: #495057;
        }

        /* Mũi tên */
        .select2-container--bootstrap4 .select2-selection__arrow {
          position: relative;
          top: auto;
          right: auto;
          margin-left: 0.5rem;
        }

        /* Nút clear (x) căn giữa, nằm trước mũi tên */
        .select2-container--bootstrap4 .select2-selection__clear {
          order: 2;
          margin-left: 0.5rem;
          font-size: 1rem;
          color: #6c757d;
          cursor: pointer;
          opacity: 0.7;
        }

        .select2-container--bootstrap4 .select2-selection__clear:hover {
          opacity: 1;
          color: #dc3545;
        }

        /* Fix menu dropdown */
        .select2-container--bootstrap4 .select2-dropdown {
          border: 1px solid #ced4da;
          border-radius: 0.25rem;
        }
        </style>

        <div class="form-group">
        <label for="c_diff_country" class="text-black">Tỉnh / Thành phố <span class="text-danger">*</span></label>
        <select id="c_diff_country" class="form-control">
          <option value=""></option>
        </select>
        </div>

        <div class="form-group">
        <label for="c_state_country" class="text-black">Phường / Xã <span class="text-danger">*</span></label>
        <select id="c_state_country" class="form-control">
          <option value=""></option>
        </select>
        </div>

        <!--<div class="form-group row">
      <div class="col-md-6">
      <label for="c_state_country" class="text-black">Phường / Xã <span class="text-danger">*</span></label>
      <select id="c_state_country" class="form-control">
      <option value=""></option>
      </select>
      </div>
      <div class="col-md-6">
      <label for="c_postal_zip" class="text-black">Mã bưu chính <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="c_postal_zip" readonly>
      </div>
      </div>-->

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.1/dist/js/select2.min.js"></script>

        <script>
        $(document).ready(function () {
          // Khởi tạo Select2 với placeholder + nút xóa (allowClear)
          $('#c_diff_country').select2({
          theme: 'bootstrap4',
          placeholder: 'Chọn tỉnh / thành phố',
          allowClear: true,
          width: '100%'
          });

          $('#c_state_country').select2({
          theme: 'bootstrap4',
          placeholder: 'Chọn phường / xã',
          allowClear: true,
          width: '100%'
          });

          $(document).on('select2:open', function (e) {
          document.querySelector('.select2-container--open .select2-search__field').focus();
          });

          let provincesData = [];

          // Lấy dữ liệu tỉnh/thành phố từ API
          $.getJSON("https://provinces.open-api.vn/api/v2/?depth=2", function (data) {
          provincesData = data;
          data.forEach(p => {
            $('#c_diff_country').append(`<option value="${p.code}">${p.name}</option>`);
          });
          // Giữ placeholder
          $('#c_diff_country').val('').trigger('change');
          });

          // Khi chọn tỉnh/thành phố
          $('#c_diff_country').on('change', function () {
          let code = $(this).val();
          $('#c_state_country').empty().append('<option value=""></option>').trigger('change');
          //$('#c_postal_zip').val('');

          if (code) {
            let selectedProvince = provincesData.find(p => p.code == code);
            if (selectedProvince && selectedProvince.wards) {
            selectedProvince.wards.forEach(w => {
              $('#c_state_country').append(
              `<option value="${w.code}" data-codename="${w.codename}">${w.name}</option>`
              );
            });
            $('#c_state_country').val('').trigger('change');
            }
          }
          });

          // Khi chọn phường/xã => hiện mã bưu chính
          $('#c_state_country').on('change', function () {
          let codename = $(this).find(':selected').data('codename');
          //$('#c_postal_zip').val(postCodeMap[codename] || '');
          });
        });

        // Mapping mã bưu chính mẫu
        const postCodeMap = {
          phuong_hoan_kiem: '110000',
          phuong_cua_nam: '110001',
          phuong_ba_dinh: '110002'
        };
        </script>

        <div class="form-group row">
        <div class="col-md-12">
          <label for="c_address" class="text-black">Địa chỉ <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="c_address" name="c_address" placeholder="Địa chỉ đường">
        </div>
        </div>

        <div class="form-group">
        <input type="text" class="form-control" placeholder="Căn hộ, tầng, đơn vị,... (tuỳ chọn)">
        </div>

        <div class="form-group row mb-5">
        <div class="col-md-6">
          <label for="c_email_address" class="text-black">Địa chỉ Email <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="c_email_address" name="c_email_address"
          placeholder="Nhập địa chỉ email">
        </div>
        <div class="col-md-6">
          <label for="c_phone" class="text-black">Số điện thoại <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="c_phone" name="c_phone" placeholder="Nhập số điện thoại">
        </div>
        </div>

        <div class="form-group">
        <label for="c_create_account" class="text-black" data-toggle="collapse" href="#create_an_account"
          role="button" aria-expanded="false" aria-controls="create_an_account">
          <input type="checkbox" value="1" id="c_create_account"> Tạo tài khoản?
        </label>
        <div class="collapse" id="create_an_account">
          <div class="py-2">
          <p class="mb-3">Tạo tài khoản bằng cách nhập thông tin bên dưới. Nếu bạn là khách hàng cũ, vui lòng đăng
            nhập ở đầu trang.</p>
          <div class="form-group">
            <label for="c_account_password" class="text-black">Mật khẩu tài khoản</label>
            <div style="position: relative;">
            <input type="text" class="form-control" id="c_account_password" placeholder="">
            <i id="togglePassword" class="fa fa-eye"
              style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
            </div>
            <div class="progress mt-2" style="height: 8px;">
            <div id="passwordStrength" class="progress-bar" role="progressbar" style="width: 0%;"></div>
            </div>
            <small id="strengthText" class="form-text text-muted"></small>
          </div>

          <script>
            const passwordInput = document.getElementById('c_account_password');
            const togglePassword = document.getElementById('togglePassword');
            const passwordStrength = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('strengthText');

            let hidden = true;      // trạng thái ẩn/mật khẩu
            let realValue = '';     // lưu giá trị thật

            // Hàm đánh giá mật khẩu
            function checkPasswordStrength(password) {
            let score = 0;
            if (password.length >= 8) score++;
            if (password.match(/[a-z]/)) score++;
            if (password.match(/[A-Z]/)) score++;
            if (password.match(/[0-9]/)) score++;
            if (password.match(/[\W_]/)) score++;
            return score;
            }

            // Cập nhật progress bar
            function updateStrengthBar(password) {
            const score = checkPasswordStrength(password);
            const width = (score / 5) * 100;
            let color = '', text = '';

            switch (score) {
              case 0: case 1: color = 'bg-danger'; text = 'Rất yếu'; break;
              case 2: color = 'bg-warning'; text = 'Yếu'; break;
              case 3: color = 'bg-info'; text = 'Trung bình'; break;
              case 4: color = 'bg-primary'; text = 'Mạnh'; break;
              case 5: color = 'bg-success'; text = 'Rất mạnh'; break;
            }

            passwordStrength.style.width = width + '%';
            passwordStrength.className = 'progress-bar ' + color;
            strengthText.textContent = text;
            }

            // Khi nhập liệu
            passwordInput.addEventListener('input', (e) => {
            const newValueArr = Array.from(e.target.value);
            const oldValueArr = Array.from(realValue);

            if (hidden) {
              // Thêm ký tự
              if (newValueArr.length > oldValueArr.length) {
              const addedChar = newValueArr.slice(oldValueArr.length).join('');
              realValue += addedChar;
              }
              // Xóa ký tự
              else if (newValueArr.length < oldValueArr.length) {
              realValue = oldValueArr.slice(0, newValueArr.length).join('');
              }

              passwordInput.value = '•'.repeat(Array.from(realValue).length);
            } else {
              realValue = e.target.value;  // hiển thị trực tiếp
            }

            if (realValue) updateStrengthBar(realValue);
            else {
              passwordStrength.style.width = '0%';
              strengthText.textContent = '';
            }
            });

            // Toggle show/hide
            togglePassword.addEventListener('click', () => {
            hidden = !hidden;
            if (hidden) {
              passwordInput.value = '•'.repeat(Array.from(realValue).length);
              togglePassword.classList.remove('fa-eye-slash');
              togglePassword.classList.add('fa-eye');
            } else {
              passwordInput.value = realValue;
              togglePassword.classList.remove('fa-eye');
              togglePassword.classList.add('fa-eye-slash');
            }
            });
          </script>

          </div>
        </div>
        </div>



        <div class="form-group">
        <label for="c_ship_different_address" class="text-black" data-toggle="collapse"
          href="#ship_different_address" role="button" aria-expanded="false" aria-controls="ship_different_address">
          <input type="checkbox" value="1" id="c_ship_different_address">
          Giao hàng tới địa chỉ khác?
        </label>
        <!-- 
      <div class="collapse" id="ship_different_address">
      <div class="py-2">

      <div class="form-group">
      <label for="c_diff_country" class="text-black">Country <span class="text-danger">*</span></label>
      <select id="c_diff_country" class="form-control">
      <option value="1">Select a country</option>
      <option value="2">bangladesh</option>
      <option value="3">Algeria</option>
      <option value="4">Afghanistan</option>
      <option value="5">Ghana</option>
      <option value="6">Albania</option>
      <option value="7">Bahrain</option>
      <option value="8">Colombia</option>
      <option value="9">Dominican Republic</option>
      </select>
      </div>


      <div class="form-group row">
      <div class="col-md-6">
      <label for="c_diff_fname" class="text-black">First Name <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="c_diff_fname" name="c_diff_fname">
      </div>
      <div class="col-md-6">
      <label for="c_diff_lname" class="text-black">Last Name <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="c_diff_lname" name="c_diff_lname">
      </div>
      </div>

      <div class="form-group row">
      <div class="col-md-12">
      <label for="c_diff_companyname" class="text-black">Company Name </label>
      <input type="text" class="form-control" id="c_diff_companyname" name="c_diff_companyname">
      </div>
      </div>

      <div class="form-group row">
      <div class="col-md-12">
      <label for="c_diff_address" class="text-black">Address <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="c_diff_address" name="c_diff_address"
      placeholder="Street address">
      </div>
      </div>

      <div class="form-group">
      <input type="text" class="form-control" placeholder="Apartment, suite, unit etc. (optional)">
      </div>

      <div class="form-group row">
      <div class="col-md-6">
      <label for="c_diff_state_country" class="text-black">State / Country <span
      class="text-danger">*</span></label>
      <input type="text" class="form-control" id="c_diff_state_country" name="c_diff_state_country">
      </div>
      <div class="col-md-6">
      <label for="c_diff_postal_zip" class="text-black">Posta / Zip <span
      class="text-danger">*</span></label>
      <input type="text" class="form-control" id="c_diff_postal_zip" name="c_diff_postal_zip">
      </div>
      </div>

      <div class="form-group row mb-5">
      <div class="col-md-6">
      <label for="c_diff_email_address" class="text-black">Email Address <span
      class="text-danger">*</span></label>
      <input type="text" class="form-control" id="c_diff_email_address" name="c_diff_email_address">
      </div>
      <div class="col-md-6">
      <label for="c_diff_phone" class="text-black">Phone <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="c_diff_phone" name="c_diff_phone"
      placeholder="Phone Number">
      </div>
      </div>

      </div>

      </div>-->
        </div>

        <div class="form-group">
        <label for="c_order_notes" class="text-black">Ghi chú đơn hàng</label>
        <textarea name="c_order_notes" id="c_order_notes" cols="30" rows="5" class="form-control"
          placeholder="Viết ghi chú của bạn ở đây..."></textarea>
        </div>

      </div>
      </div>
      <div class="col-md-6">

      <div class="row mb-5">
        <div class="col-md-12">
        <h2 class="h3 mb-3 text-black">Mã giảm giá</h2>
        <div class="p-3 p-lg-5 border">

          <label for="c_code" class="text-black mb-3">Nhập mã giảm giá nếu bạn có</label>
          <div class="input-group w-75">
          <input type="text" class="form-control" id="c_code" placeholder="Nhập mã giảm giá"
            aria-label="Mã giảm giá" aria-describedby="button-addon2">
          <div class="input-group-append">
            <button class="btn btn-primary btn-sm" type="button" id="button-addon2">Áp dụng</button>
          </div>

          </div>

        </div>
        </div>
      </div>
      <script>
        document.addEventListener("DOMContentLoaded", function () {
        const couponInput = document.getElementById("c_code");
        const applyBtn = document.getElementById("button-addon2");

        // Lấy mã giảm giá từ giỏ hàng nếu có
        const savedCoupon = sessionStorage.getItem("appliedCoupon");
        if (couponInput && savedCoupon) {
          couponInput.value = savedCoupon;
        }

        // Áp dụng/Thay đổi mã giảm giá
        if (couponInput && applyBtn) {
          applyBtn.addEventListener("click", function () {
          const code = couponInput.value.trim();
          if (code) {
            sessionStorage.setItem("appliedCoupon", code);
            alert("Mã giảm giá đã được cập nhật: " + code);
          } else {
            sessionStorage.removeItem("appliedCoupon");
            alert("Mã giảm giá đã được xóa");
          }
          });
        }
        });
      </script>

      <div class="row mb-5">
        <div class="col-md-12">
        <h2 class="h3 mb-3 text-black">Đơn hàng của bạn</h2>
        <div class="p-3 p-lg-5 border">
          <table class="table" id="orderTable">
          <thead>
            <tr>
            <th>Sản phẩm</th>
            <th>Tổng cộng</th>
            </tr>
          </thead>
          <tbody></tbody>
          </table>

          <script>
          document.addEventListener("DOMContentLoaded", function () {
            const tableBody = document.querySelector("#orderTable tbody");
            const items = JSON.parse(sessionStorage.getItem("checkoutItems") || "[]");
            let subtotal = 0;

            items.forEach(item => {
            const row = document.createElement("tr");

            const tdName = document.createElement("td");
            tdName.innerHTML = `${item.name} <strong>x</strong> ${item.qty}`;
            row.appendChild(tdName);

            const tdTotal = document.createElement("td");
            tdTotal.textContent = item.total;
            row.appendChild(tdTotal);

            tableBody.appendChild(row);

            subtotal += parseFloat(item.total.replace(/[^\d]/g, ""));
            });

            // Row tạm tính
            const rowSubtotal = document.createElement("tr");
            rowSubtotal.innerHTML = `<td><strong>Tạm tính</strong></td>
           <td>${subtotal.toLocaleString('vi-VN')}₫</td>`;
            tableBody.appendChild(rowSubtotal);

            // Row tổng đơn hàng
            const rowTotal = document.createElement("tr");
            rowTotal.innerHTML = `<td><strong>Tổng đơn hàng</strong></td>
          <td><strong>${subtotal.toLocaleString('vi-VN')}₫</strong></td>`;
            tableBody.appendChild(rowTotal);
          });
          </script>


          <div class="border p-3 mb-3">
          <h3 class="h6 mb-0">
            <a class="d-block" data-toggle="collapse" href="#collapsebank" role="button" aria-expanded="false"
            aria-controls="collapsebank">Chuyển khoản ngân hàng</a>
          </h3>
          <div class="collapse" id="collapsebank">
            <div class="py-2">
            <p class="mb-0">Vui lòng chuyển khoản trực tiếp vào tài khoản ngân hàng của chúng tôi. Sử dụng Mã
              đơn hàng làm nội dung chuyển khoản. Đơn hàng sẽ không được giao cho đến khi thanh toán hoàn tất.
            </p>
            </div>
          </div>
          </div>

          <div class="border p-3 mb-3">
          <h3 class="h6 mb-0">
            <a class="d-block" data-toggle="collapse" href="#collapsecheque" role="button" aria-expanded="false"
            aria-controls="collapsecheque">Thanh toán bằng séc</a>
          </h3>
          <div class="collapse" id="collapsecheque">
            <div class="py-2">
            <p class="mb-0">Vui lòng thanh toán trực tiếp vào tài khoản ngân hàng của chúng tôi. Sử dụng Mã đơn
              hàng làm nội dung chuyển khoản. Đơn hàng sẽ không được giao cho đến khi thanh toán hoàn tất.</p>
            </div>
          </div>
          </div>

          <div class="border p-3 mb-5">
          <h3 class="h6 mb-0">
            <a class="d-block" data-toggle="collapse" href="#collapsepaypal" role="button" aria-expanded="false"
            aria-controls="collapsepaypal">Thanh toán qua Paypal</a>
          </h3>
          <div class="collapse" id="collapsepaypal">
            <div class="py-2">
            <p class="mb-0">Vui lòng thanh toán trực tiếp vào tài khoản ngân hàng của chúng tôi. Sử dụng Mã đơn
              hàng làm nội dung chuyển khoản. Đơn hàng sẽ không được giao cho đến khi thanh toán hoàn tất.</p>
            </div>
          </div>
          </div>

          <div class="form-group">
          <button class="btn btn-primary btn-lg py-3 btn-block" onclick="window.location='thankyou.html'">Đặt
            hàng</button>
          </div>
        </div>
        </div>
      </div>


      </div>
    </div>
    <!-- </form> -->
    </div>
  </div>


@endsection