<?php 
$this->layoutPath = "LayoutTTrong.php";
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Quicksand', sans-serif;
}

.contact-wrapper {
    max-width: 1220px;
    margin: 20px auto 60px;
    padding: 0 20px;
}

/* ==================== BANNER ==================== */
.contact-banner {
    width: 100%;
    height: 260px;
    overflow: hidden;
    border-radius: 16px;
    margin-bottom: 40px;
}

.contact-banner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ==================== TITLE ==================== */
.contact-title {
    text-align: center;
    font-size: 34px;
    font-weight: 700;
    margin-bottom: 25px;
    color: #222;
    letter-spacing: 0.3px;
}

/* ==================== INFO GRID ==================== */
.contact-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    margin-bottom: 45px;
}

.info-card {
    background: #fff;
    border: 1px solid #eee;
    padding: 25px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    transition: .25s ease;
}

.info-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 26px rgba(0,0,0,0.12);
}

/* Icon style giống AB Beauty */
.info-icon {
    width: 60px;
    height: 60px;
    background: #FFF7CC;
    border-radius: 50%;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.info-icon i {
    font-size: 26px;
    color: #000;
}

.info-card h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 6px;
}

.info-card p {
    font-size: 14px;
    color: #555;
    line-height: 1.4;
}

/* ==================== MAP ==================== */
.map-box iframe {
    width: 100%;
    height: 380px;
    border-radius: 14px;
    border: none;
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    margin-bottom: 45px;
}

/* ==================== CONTACT FORM ==================== */
.contact-form-box {
    max-width: 760px;
    background: #fff;
    margin: auto;
    border-radius: 14px;
    padding: 35px 40px;
    border: 1px solid #eee;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

.contact-form-box h3 {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 25px;
    text-align: center;
}

.form-row {
    margin-bottom: 20px;
}

.form-row label {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: #333;
}

.form-row input,
.form-row textarea {
    width: 100%;
    padding: 14px 16px;
    font-size: 14px;
    background: #fafafa;
    border-radius: 12px;
    border: 1px solid #ddd;
    outline: none;
    transition: .25s;
}

.form-row input:focus,
.form-row textarea:focus {
    border-color: #000;
}

.form-row textarea {
    height: 160px;
    resize: none;
}

/* BUTTON */
.submit-btn {
    width: 100%;
    background: #000;
    color: #fff;
    padding: 14px;
    border: none;
    font-size: 15px;
    font-weight: 700;
    border-radius: 12px;
    cursor: pointer;
    transition: .25s ease;
}

.submit-btn:hover {
    background: #333;
}

@media(max-width: 900px){
    .contact-info-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media(max-width: 600px){
    .contact-info-grid {
        grid-template-columns: 1fr;
    }
    .contact-form-box {
        padding: 25px 20px;
    }
}
</style>

<div class="contact-wrapper">

    <!-- BANNER -->
    <div class="contact-banner">
        <img src="assets\frontend\images\1200x628_9c0d5f2492b442efb073588e34bdac36.png" alt="Liên hệ">
    </div>

    <h2 class="contact-title">LIÊN HỆ VỚI CHÚNG TÔI</h2>

    <!-- CONTACT INFO -->
    <div class="contact-info-grid">

        <div class="info-card">
            <div class="info-icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <h3>Địa chỉ</h3>
            <p>123 Đường ABC, Quận 1, TP. Hồ Chí Minh</p>
        </div>

        <div class="info-card">
            <div class="info-icon">
                <i class="fa-solid fa-phone-volume"></i>
            </div>
            <h3>Hotline</h3>
            <p>1900 88 68 99</p>
        </div>

        <div class="info-card">
            <div class="info-icon">
                <i class="fa-solid fa-envelope-open"></i>
            </div>
            <h3>Email</h3>
            <p>support@abbw.vn</p>
        </div>

    </div>

    <!-- MAP -->
    <div class="map-box">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.721149430552!2d106.66426547465613!3d10.832638789319565!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3175291b5ca1b44b%3A0xedcbbdc3d07be4b3!2sAB%20Beauty%20World!5e0!3m2!1svi!2s!4v1763382850279!5m2!1svi!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <!-- CONTACT FORM -->
    <div class="contact-form-box">
        <h3>Gửi tin nhắn cho chúng tôi</h3>

        <?php if(isset($success)): ?>
            <div style="background:#e6ffe6; padding:12px; border-radius:8px; margin-bottom:15px; color:#0a8a0a;">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <div style="background:#ffe5e5; padding:12px; border-radius:8px; margin-bottom:15px; color:#cc0000;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php?controller=contact&action=send">
            <div class="form-row">
                <label>Họ và tên *</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-row">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-row">
                <label>Số điện thoại</label>
                <input type="text" name="phone">
            </div>

            <div class="form-row">
                <label>Nội dung *</label>
                <textarea name="message" required></textarea>
            </div>

            <button class="submit-btn">Gửi tin nhắn</button>
        </form>
    </div>

</div>
