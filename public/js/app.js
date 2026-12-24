// ORBIT Mobile - JavaScript nhỏ, không cần thư viện
document.addEventListener('DOMContentLoaded', function () {
  // 1) Thanh kéo ngân sách ở "Trợ lý chọn máy": hiện số tiền đang chọn
  document.querySelectorAll('[data-budget]').forEach(function (range) {
    var output = document.getElementById(range.dataset.budget);
    var show = function () {
      var million = Number(range.value) / 1000000;
      output.textContent = million.toLocaleString('vi-VN') + ' triệu';
    };
    range.addEventListener('input', show);
    show();
  });

  // 2) Ô chọn sắp xếp / lọc: đổi lựa chọn là gửi form luôn
  document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
    el.addEventListener('change', function () { el.form.submit(); });
  });

  // 3) Hỏi lại trước khi xóa hoặc hủy
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!window.confirm(form.dataset.confirm)) { event.preventDefault(); }
    });
  });

  // 4) Đóng menu tài khoản khi bấm ra ngoài
  document.addEventListener('click', function (event) {
    document.querySelectorAll('details.menu[open]').forEach(function (menu) {
      if (!menu.contains(event.target)) { menu.removeAttribute('open'); }
    });
  });

  // 5) Ô chọn màu và ô nhập mã màu luôn khớp nhau
  document.querySelectorAll('[data-color-picker]').forEach(function (picker) {
    var text = document.getElementById(picker.dataset.colorPicker);
    picker.addEventListener('input', function () { text.value = picker.value.toUpperCase(); });
    text.addEventListener('input', function () {
      if (/^#[0-9A-Fa-f]{6}$/.test(text.value)) { picker.value = text.value; }
    });
  });

  // 6) Chỉ hiện ô "lý do hủy" khi chọn trạng thái Đã hủy
  document.querySelectorAll('[data-status-select]').forEach(function (select) {
    var box = document.getElementById(select.dataset.statusSelect);
    var toggle = function () { box.hidden = select.value !== 'cancelled'; };
    select.addEventListener('change', toggle);
    toggle();
  });
});
