<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
?>

<style>
    :root {
        --primary: #805bff;
        --secondary: #c4a1ff;
        --bg: #f8f8ff;
        --text-dark: #111;
        --text-muted: #666;
    }

    body {
        background: radial-gradient(circle at top left, #f3f1ff, #ffffff);
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
    }

    /* --- Container chính --- */
    .success-container {
        max-width: 520px;
        margin: 80px auto;
        padding: 60px 50px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        box-shadow:
            0 15px 40px rgba(128, 91, 255, 0.15),
            0 0 80px rgba(128, 91, 255, 0.1);
        text-align: center;
        animation: fadeIn 0.9s ease-out;
        position: relative;
        overflow: hidden;
    }

    /* --- Vòng tròn phát sáng --- */
    .success-icon {
        width: 130px;
        height: 130px;
        margin: 0 auto 30px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, #fff, #f4eeff);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        box-shadow: 0 0 0 6px rgba(128, 91, 255, 0.15);
        animation: pop 1s ease-out;
    }

    .success-icon::before {
        content: "";
        position: absolute;
        inset: -6px;
        border-radius: 50%;
        border: 4px solid transparent;
        background: linear-gradient(135deg, var(--primary), var(--secondary)) border-box;
        mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
        mask-composite: exclude;
        -webkit-mask-composite: destination-out;
        animation: ringGlow 3s infinite ease-in-out alternate;
    }

    @keyframes ringGlow {
        from {
            box-shadow: 0 0 20px rgba(128, 91, 255, 0.3);
        }

        to {
            box-shadow: 0 0 50px rgba(128, 91, 255, 0.6);
        }
    }

    /* --- Dấu tích --- */
    .success-icon svg {
        width: 70px;
        height: 70px;
        stroke-width: 5;
        stroke-linecap: round;
        stroke-linejoin: round;
        fill: none;
        stroke: url(#grad);
        stroke-dasharray: 90;
        stroke-dashoffset: 90;
        opacity: 0;
        animation: drawCheck 1.1s ease forwards;
        animation-delay: 0.6s;
    }

    @keyframes drawCheck {
        0% {
            stroke-dashoffset: 90;
            opacity: 1;
        }

        100% {
            stroke-dashoffset: 0;
            opacity: 1;
        }
    }

    /* --- Tiêu đề và nội dung --- */
    .success-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 10px;
        letter-spacing: 0.5px;
        opacity: 0;
        transform: translateY(10px);
        animation: fadeUp 0.7s ease forwards;
        animation-delay: 1.3s;
    }

    .success-text {
        font-size: 1.05rem;
        color: var(--text-muted);
        line-height: 1.6;
        opacity: 0;
        transform: translateY(10px);
        animation: fadeUp 0.7s ease forwards;
        animation-delay: 1.5s;
    }

    .total-price {
        display: block;
        margin-top: 8px;
        font-size: 1.2rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        color: transparent;
    }

    /* --- Nút hành động --- */
    .btn-gradient {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 30px;
        padding: 14px 36px;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 50px;
        color: #fff;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        box-shadow: 0 8px 25px rgba(128, 91, 255, 0.35);
        text-decoration: none;
        transition: all 0.3s ease;
        opacity: 0;
        transform: translateY(10px);
        animation: fadeUp 0.7s ease forwards;
        animation-delay: 2s;
    }

    .btn-gradient:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 10px 30px rgba(128, 91, 255, 0.45);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pop {
        0% {
            transform: scale(0.6);
            opacity: 0;
        }

        70% {
            transform: scale(1.15);
            opacity: 1;
        }

        100% {
            transform: scale(1);
        }
    }
</style>

<div class="success-container">
    <div class="success-icon">
        <svg viewBox="0 0 52 52">
            <defs>
                <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#805bff" />
                    <stop offset="100%" stop-color="#c4a1ff" />
                </linearGradient>
            </defs>
            <path d="M14 27l8 8 16-16" />
        </svg>
    </div>

    <div class="success-title">Thanh toán thành công 🎉</div>

    <?php if (!empty($_SESSION["last_order_total"])): ?>
        <div class="success-text">
            Cảm ơn bạn đã tin tưởng mua hàng!
            <span class="total-price"><?= number_format($_SESSION["last_order_total"]) ?>₫</span>
        </div>
    <?php else: ?>
        <div class="success-text">
            Cảm ơn bạn đã tin tưởng mua hàng!
            <span class="total-price">Chúng tôi đang xử lý đơn của bạn.</span>
        </div>
    <?php endif; ?>

    <a href="index.php?controller=customerorders&action=index" class="btn-gradient">
        <i class="fa-solid fa-box"></i> Xem đơn hàng
    </a>
</div>

<!-- Confetti effect -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
<script>
    // Confetti burst animation 🎊
    function launchConfetti() {
        const duration = 2.5 * 1000;
        const end = Date.now() + duration;

        (function frame() {
            confetti({
                particleCount: 4,
                angle: 60,
                spread: 55,
                origin: {
                    x: 0
                },
                colors: ['#7b61ff', '#a88bff', '#ffffff', '#f8e21c'],
            });
            confetti({
                particleCount: 4,
                angle: 120,
                spread: 55,
                origin: {
                    x: 1
                },
                colors: ['#7b61ff', '#a88bff', '#ffffff', '#f8e21c'],
            });

            if (Date.now() < end) {
                requestAnimationFrame(frame);
            }
        })();
    }

    // Gọi confetti khi trang tải xong
    window.addEventListener('load', () => {
        setTimeout(launchConfetti, 1000);
    });
</script>