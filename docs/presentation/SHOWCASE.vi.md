<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Chứng chỉ SSL cho BILLmanager"></p>

# Showcase: HiTechCloud Chứng chỉ SSL cho BILLmanager

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Module xử lý BILLmanager 6 đặt Chứng chỉ SSL của HiTechCloud theo biểu giá của bạn.

Tải về: [PowerPoint](hitechcloud-billmanager-ssl-vi.pptx) · [PDF](hitechcloud-billmanager-ssl-vi.pdf)

## Bán, gia hạn, tính tiền chứng chỉ ở một nơi

| Trước đây | Với dự án này |
| --- | --- |
| Chứng chỉ đặt bằng tay, đến hạn lại dễ quên gia hạn | open tự đặt đơn và trả bằng số dư của bạn |
| Thanh toán lỗi dễ thành đặt trùng đơn | Chạy lại chỉ trả hoá đơn còn mở, không đặt lần hai |
| Thao tác lỗi chỉ được biết khi khách phàn nàn | Lỗi được ghi vào thao tác; sau 10 lần thử thì mở task |

## Module xử lý làm được gì

<img src="images/features-vi.png" alt="Đặt đơn và trả tiền; Gắn biểu giá; Gia hạn đúng một lần mỗi kỳ; Đồng bộ trạng thái; Tạm ngưng minh bạch; Lỗi thành task">

## Từ hoá đơn đã trả đến đơn chứng chỉ

<img src="images/flow-vi.png" alt="Đơn đã trả tiền → Tra biểu giá → Đặt và trả tiền → Đã đặt chứng chỉ">

## install.sh chép những gì

| Thành phần | Nhiệm vụ |
| --- | --- |
| processing/pmhitechcloudssl | Tệp chạy mà BILLmanager gọi cho từng lệnh |
| etc/xml/ | billmgr_mod_pmhitechcloudssl.xml: mô tả module, form cấu hình, form biểu giá |
| lib/ + vendor/ | hitechcloud-billmanager-core và SDK PHP HiTechCloud |
| install.sh, uninstall.sh | Chép vào /usr/local/mgr5 và xoá cache XML, hoặc gỡ ra |
| Loại sản phẩm | hitechcloudssl (nên dùng) |

## Cài lên BILLmanager 6

1. Đối chiếu SHA256SUMS, giải nén, chạy install.sh bằng root
2. Thêm loại sản phẩm hitechcloudssl
3. Thêm module xử lý, chọn OTE và kiểm tra kết nối
4. Tạo biểu giá và gắn mỗi biểu giá với một sản phẩm HiTechCloud

```bash
unzip hitechcloud-billmanager-ssl-vX.Y.Z.zip
sh hitechcloud-billmanager-ssl/install.sh

# list products, cycles and marked-up prices
export HITECHCLOUD_TOKEN=hbuat_...
cd /usr/local/mgr5/lib/hitechcloud-billmanager-ssl
vendor/bin/hitechcloud-billmanager-catalog \
  ssl --markup=1.2 --rounding=1000
```

## Cần kiểm tra trước khi bán

- **Chưa chạy trên BILLmanager thật.** Đã kiểm bằng mô phỏng BILLmanager và sandbox OTE. Hãy thử trên bản cài của bạn với OTE trước
- **Yêu cầu.** BILLmanager 6, php-cli 8.1+ có pdo_mysql, simplexml, dom, proc_open; token và số dư HiTechCloud
- **Chưa làm.** Nhập biểu giá, thống kê, đổi mật khẩu, đăng nhập control panel; thay đổi addon không được chuyển tiếp
- **Cấp chứng chỉ ở cổng khách.** CSR và xác thực tên miền làm ở my.hitechcloud.vn sau khi đặt đơn

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-billmanager-ssl-vi.pdf)
