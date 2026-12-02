# Sổ tay tự học phiếu thu, công nợ và báo cáo — Vũ Trung Đức

## Cách học và trình bày

Học theo vòng **nói nghiệp vụ → thao tác màn hình → chỉ ra code → trình diễn một thay đổi nhỏ**. Mỗi buổi chọn một quy tắc trong sổ tay, tự giải thích bằng lời trước rồi mới mở mã nguồn. Khi báo cáo, nói điều mình đã kiểm chứng; nếu chưa biết, chỉ rõ dữ liệu hoặc đoạn code cần kiểm tra tiếp.

### Lộ trình tự học

1. Tự tính một dòng công nợ bằng tay trước khi mở báo cáo.
2. Mở chứng từ nguồn và báo cáo chi tiết, đối chiếu ngày, đối tượng, số tiền.
3. Lần màn hình → API → service → PDF/Excel theo mục 9.
4. Thực hành đổi màu một dòng công nợ theo bài code cuối sổ tay.
5. Tự thuyết trình 5 phút, phân biệt số dư đầu kỳ, phát sinh và đã thu/đã trả.

**Quy tắc an toàn khi demo:** chỉ sửa giao diện trên nhánh/môi trường phát triển; số liệu demo phải truy ngược được về chuyến hoặc chứng từ.

## 0. Đích đến

Đức cần tạo được chứng từ đúng, tự tính được công nợ khách hàng/chủ xe/thuê lái, kiểm tra sổ chi tiết và xuất PDF hoặc Excel. Mọi số liệu công nợ phải lần được về chuyến hoàn tất hoặc chứng từ có ngày ghi nhận cụ thể.

## 1. Quy ước chung

- Chỉ chuyến `completed` và còn hoạt động mới tạo phát sinh công nợ.
- Ngày hoàn tất ưu tiên `actual_completed_at`; dữ liệu cũ chưa có giờ thực tế dùng `completed_at`.
- Khoảng báo cáo phải tính số dư đầu kỳ từ dữ liệu **trước** ngày bắt đầu lọc.
- Công nợ là báo cáo, không nhập/sửa trực tiếp trên trang Thu chi.
- Chứng từ khóa hoặc ngừng hoạt động không được sửa và không còn tác động theo quy tắc khóa/ngừng hoạt động của hệ thống.

## 2. Công thức công nợ đã chốt

| Đối tượng | Công nợ phát sinh | Đã thu/đã trả | Công thức số dư |
|---|---|---|---|
| Khách hàng | Cước xe công nhân hoàn tất + xe du lịch lịch sử còn liên kết khách hàng | Phiếu thu khách hàng | Nợ cũ + phát sinh − đã thu |
| Chủ xe/hãng vận tải | Tiền thuê xe công nhân/du lịch hoàn tất | Phiếu chi trả chủ xe | Nợ cũ + phát sinh − đã trả |
| Thuê lái | Tổng tiền thuê lái ở chuyến bật cờ thuê lái | Phiếu chi chung cùng tên lái thuê | Phát sinh − đã trả |

`partner_vehicle_cost` là nghĩa vụ thuê xe snapshot trên chuyến. `hired_driver_cost` là nghĩa vụ thuê lái snapshot trên chuyến. Không dùng một trong hai trường này thay cho chứng từ đã trả.

Với chuyến công nhân, cước snapshot lấy từ bảng giá **Tuyến × Loại xe**. Với chuyến du lịch, lương lái snapshot là `cước × tỷ lệ lương du lịch của Loại xe`. Vì vậy, sửa giá tuyến hoặc tỷ lệ loại xe sau này không làm đổi công nợ/lương của chuyến đã hoàn tất.

Xe du lịch mới nhập `customer_name` bằng tay; `customer_id` chỉ giữ cho lịch sử. Không tự gán hoặc tự tạo khách hàng danh mục từ tên này để làm đẹp báo cáo công nợ. Khi cần đối soát một khách du lịch mới, dùng tên snapshot trên chuyến và chứng từ nguồn.

## 3. Phiếu thu khách hàng

Tại **Tài chính và nhân sự** → **Thu chi** → **Phiếu thu khách hàng**, nhập:

- Khách hàng;
- Loại thu;
- Ngày thu;
- Số tiền;
- Phương thức;
- Người nộp và diễn giải nếu có.

Khi mở sửa, ngày thu phải được đổ lại từ chứng từ. Trước khi lưu, kiểm tra số tiền không âm và khách hàng đúng với đối tượng thanh toán. Phiếu thu không phải là cước xe; nó chỉ giảm phần khách còn nợ.

## 4. Chi trả chủ xe và thuê lái

### Chi trả chủ xe

Tại tab **Chi trả chủ xe**, chọn đúng chủ xe/hãng vận tải, ngày chi, số tiền, phương thức và diễn giải. Chứng từ này giảm công nợ chủ xe, không tự thay đổi tiền thuê xe đã chốt trên chuyến.

### Thanh toán thuê lái

Tại tab **Phiếu chi chung**, chọn loại chi phù hợp và ghi chính xác `hired_driver_name`. Báo cáo thuê lái ghép theo tên này; sai chính tả/ký tự khác sẽ thành một đối tượng công nợ khác. Trước khi ghi chi, đối chiếu số tiền thuê lái của tất cả chuyến hoàn tất mang cùng tên.

## 5. Đọc báo cáo công nợ

Mở nhóm **Báo cáo**, không tìm Công nợ trong Finance. Các màn quan trọng:

- **Công nợ khách hàng**: tổng hợp và chi tiết theo khách hàng.
- **Công nợ chủ xe**: tổng hợp và chi tiết theo chủ xe/hãng vận tải.
- **Lợi nhuận xe**: có phần chi trả thuê lái; không tạo tab công nợ thuê lái riêng.

Trên báo cáo tổng hợp, kiểm tra các thành phần `nợ cũ`, `phát sinh`, `đã thu/đã trả`, `số dư cuối`. Khi mở chi tiết, số dư chạy phải bắt đầu bằng số dư đầu kỳ rồi cộng/trừ từng chứng từ/chuyến theo thứ tự ngày.

### Ví dụ tính tay khách hàng

Nợ cũ 2.000.000; trong kỳ có xe công nhân hoàn tất 2.500.000 và xe du lịch hoàn tất 6.000.000; đã lập hai phiếu thu tổng 4.000.000.

`Công nợ cuối = 2.000.000 + 2.500.000 + 6.000.000 − 4.000.000 = 6.500.000`.

Nếu không khớp, kiểm tra lần lượt: trạng thái/ngày hoàn tất chuyến, khách hàng trên chuyến, ngày/chủ thể/số tiền chứng từ, rồi dữ liệu trước ngày lọc.

## 6. Liên hệ với bảng lương lái xe

Chi tiết lương của tài xế công ty gồm:

`trách nhiệm + lương công nhân + lương du lịch - tạm ứng - lái xe thu khách + lái xe nộp công ty + lái xe tự chi`.

**Công ty thu** trên chuyến du lịch không thay đổi thực lĩnh. Báo cáo lương phải hiển thị riêng các khoản lái thu, lái nộp và lái tự chi để đối chiếu.

Kỳ lương một tháng có thể có Bản 1, Bản 2… Bản mới thay thế bản cũ trước thanh toán/khóa; báo cáo mặc định lấy `is_current = true`. Không dùng bản `superseded` để thanh toán, và không tạo bản mới nếu tháng đã có bản `paid` hoặc `locked`.

## 7. Xuất báo cáo

Chọn khoảng ngày và đối tượng trước khi xuất:

- **Xuất PDF** là định dạng chính, thay cho Word/DOCX. Tiêu đề, bảng, tổng cộng và chữ ký phải gần mẫu Word cũ; tất cả nhãn cột là tiếng Việt.
- **Xuất Excel** được giữ nguyên để lọc/tính toán thêm.

Các báo cáo phải kiểm tra: xe công nhân, xe du lịch, công nợ tổng hợp/chi tiết, bảng lương tổng hợp/chi tiết và lợi nhuận xe. Không hướng dẫn hoặc kiểm thử luồng xuất Word nữa.

## 8. Kịch bản kiểm thử thủ công

1. Tạo một Phiếu thu khách hàng, sửa lại và kiểm tra Ngày thu không trống.
2. Tạo một Chi trả chủ xe và một Phiếu chi chung gắn đúng tên lái thuê.
3. Mở công nợ khách hàng/chủ xe đúng khoảng ngày; tính tay ít nhất một dòng.
4. Mở drill-down, kiểm tra chứng từ trước kỳ được đưa vào số dư đầu kỳ.
5. Mở Bảng lương lái xe, xem bản hiện hành và ba khoản đối soát du lịch.
6. Xuất PDF tổng hợp và chi tiết; kiểm tra tiêu đề/cột tiếng Việt. Xuất Excel lần nữa để chắc không bị ảnh hưởng.

## 9. Mốc source để debug

| Việc | Thành phần chính |
|---|---|
| Chứng từ tài chính | `app/Modules/Finance`, `src/modules/finance` |
| Công thức công nợ | `app/Modules/Other/Services/DebtReportService.php` |
| Kỳ lương, bản kỳ và thực lĩnh | `app/Modules/DriverPayroll/Services/DriverPayrollService.php` |
| PDF | `RestoredReportController.php`, `resources/views/reports/pdf.blade.php` |

Thứ tự truy vết: bộ lọc báo cáo → dòng tổng hợp → dòng chi tiết → chuyến/chứng từ nguồn. Không sửa số dư báo cáo bằng tay.

## 10. Bài code giao diện: đánh dấu số dư cần chú ý

Frontend dùng Vue 3, TypeScript và Tailwind CSS. `class` gắn kiểu cố định; `:class` chọn lớp theo điều kiện; `{{ }}` hiển thị dữ liệu; `@click` nhận thao tác. Bài tập chỉ làm nổi bật dòng đang xem, không sửa công thức công nợ.

Mở `HALINHTRAVEL-CLIENT/src/modules/reports/ReportsPage.vue` và tìm bảng báo cáo công nợ. Thử mẫu rút gọn trong component thử nghiệm:

```vue
<template>
  <div
    class="flex items-center justify-between rounded-lg border p-4"
    :class="isOverdue ? 'border-destructive/40 bg-destructive/10' : 'border-border bg-card'"
  >
    <div>
      <p class="font-semibold text-foreground">Công nợ khách hàng</p>
      <p class="text-sm text-muted-foreground">Số dư cuối kỳ</p>
    </div>
    <strong :class="isOverdue ? 'text-destructive' : 'text-primary'">
      {{ isOverdue ? 'Quá hạn · 6.500.000 đ' : '6.500.000 đ' }}
    </strong>
    <button
      class="rounded-md bg-primary px-3 py-2 text-primary-foreground"
      @click="isOverdue = !isOverdue"
    >
      Đổi trạng thái mẫu
    </button>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const isOverdue = ref(false)
</script>
```

`isOverdue` là biến trạng thái; `:class` đổi màu chữ (`text-destructive`, `text-primary`) và nền (`bg-destructive/10`, `bg-card`); `@click` bật/tắt trạng thái trình diễn. Thử thêm `text-lg`, `font-bold`, `rounded-xl` hoặc đổi nền thành `bg-amber-100`. Khi gắn vào dữ liệu thật, điều kiện phải dựa vào trường/trạng thái do API trả về, không dựa vào một biến demo cố định.

Cú pháp CSS tương ứng là `color: #1769c2; background-color: #e8f1fc; font-size: 14px;`. `color` đổi màu chữ, `background-color` đổi màu nền, `font-size` đổi cỡ chữ. Tailwind đóng gói các kiểu này thành lớp ngắn để tái sử dụng.

### Lời dẫn 30 giây

> “Số dư cuối kỳ bắt đầu từ nợ cũ, cộng phát sinh trong kỳ rồi trừ tiền đã thu hoặc đã trả. Muốn kiểm tra một con số, em mở chi tiết và lần từng dòng về chuyến hoàn tất hoặc chứng từ có ngày ghi nhận. Màu đỏ trong ví dụ chỉ minh họa trạng thái; không làm thay đổi phép tính.”

Nếu kết quả không khớp, kiểm tra lần lượt khoảng ngày và số dư đầu kỳ, trạng thái/ngày hoàn tất, đối tượng thanh toán, rồi số tiền trên chứng từ.
