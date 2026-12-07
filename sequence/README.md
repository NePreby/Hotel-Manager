# Sơ đồ tuần tự — Hotel Manager (kiểu mẫu nhóm gửi)

| File | Nội dung |
|---|---|
| `sequence-dang-nhap.png` | **2.4.2.1. Đăng nhập và phân quyền** (bản cuối, dùng cho tài liệu) |
| `sequence-dang-nhap.puml` | Code PlantUML của sơ đồ (sửa rồi render lại) |

Render lại: `python3 ../usecase/render.py sequence-dang-nhap.puml`
(xài server plantuml.com, không cần Java).

Lưu ý: code thật KHÔNG có RateLimiter (không tự khóa sau N lần sai) nên sơ đồ
không vẽ cột RateLimiter như mẫu; tài khoản chỉ bị khóa khi Admin khóa thủ công.
