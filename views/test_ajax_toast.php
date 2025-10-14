<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <title>Test Toast bằng AJAX (React Toastify)</title>

    <!-- jQuery chỉ để test AJAX, không cần React Toastify CSS -->


    <style>
        body {
            font-family: Inter, Arial, sans-serif;
            padding: 40px;
            background: #f9fafb;
        }

        h2 {
            color: #333;
        }

        .coupon-box {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: 20px;
        }

        input {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 220px;
        }

        button {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>
    <h2>Test hiển thị Toast bằng AJAX (React Toastify)</h2>

    <div class="coupon-box">
        <input type="text" id="coupon" placeholder="Nhập mã giảm giá..." />
        <button id="applyCoupon">Áp dụng</button>
    </div>

    <!-- React Toastify mount ở đây -->
    <div id="toast-root"></div>

    <!-- Import bundle React build từ Vite -->
    <script type="module" src="/KLTN/vite-project/dist/assets/index-B2cgOkHw.js"></script>

    <script>
        document.getElementById('applyCoupon').addEventListener('click', async () => {
            const code = document.getElementById('coupon').value.trim();

            try {
                const res = await fetch('ajax_toast_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'coupon=' + encodeURIComponent(code)
                });

                const data = await res.json();

                window.toastMessage = data.message;
                window.toastType = data.type;
                window.dispatchEvent(new Event('toast-update'));
            } catch (err) {
                window.toastMessage = "Lỗi kết nối tới server!";
                window.toastType = "error";
                window.dispatchEvent(new Event('toast-update'));
            }
        });
    </script>
</body>

</html>