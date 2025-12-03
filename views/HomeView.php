<?php
// load LayoutTrangMoi.php
$this->layoutPath = "LayoutTChu.php";
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.page-content * {
  box-sizing: border-box;
}
.page-content .main-banner {
  display: flex;
  justify-content: space-between;
  align-items: stretch;
  width: 100vw;
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
  overflow: hidden;
  background-color: #fff;
}


  .banner-left { flex: 3; }
  .banner-mid { flex: 1; }
  .banner-right { flex: 1; }

  /* ===== CỘT SLIDE CHÍNH (60%) ===== */
  .banner-left {
    flex: 0 0 60%;
    position: relative;
    overflow: hidden;
  }

  .banner-left img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .banner-slide {
    position: relative;
    width: 100%;
    height: 100%;
  }

  .banner-slide img {
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity 1s ease-in-out;
  }

  .banner-slide img.active {
    opacity: 1;
  }

  /* Nút chọn slide */
  .banner-dots {
    position: absolute;
    bottom: 15px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    z-index: 10;
  }

  .banner-dots span {
    width: 12px;
    height: 12px;
    background-color: rgba(255, 255, 255, 0.6);
    border-radius: 50%;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .banner-dots span.active {
    background-color: rgba(0, 0, 0, 0.9);
  }
  /* ===== CỘT BANNER NHỎ (20%) ===== */
  .banner-mid {
    flex: 0 0 20%;
    background-color: #e9f3ff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
  }

  .banner-mid img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 0; /* bỏ bo góc */
  }

  /* ===== CỘT VIDEO (20%) ===== */
  .banner-right {
    flex: 0 0 20%;
    position: relative;
    overflow: hidden;
  }

  .banner-right video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 0;
  }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 1024px) {
    .main-banner {
      flex-direction: column;
    }

    .banner-left, .banner-mid, .banner-right {
      flex: 1 0 auto;
      width: 100%;
    }

    .banner-mid, .banner-right {
      height: 300px;
    }
  }
  
  /* ===== Reset ===== */
   body {
    font-family: 'Quicksand', sans-serif;
  }

  .welcome-section {
    text-align: center;
    margin: 50px 0 30px;
  }

  .welcome-section h2 {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 5px;
  }

  .welcome-section p {
    font-size: 16px;
    color: #555;
  }

  .page-content .benefit-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    margin: 30px auto;
    max-width: 1400px;
    padding: 0 20px;
  }
  .benefit-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 15px;
  margin-top: 20px;
}

.benefit-box {
  display: flex;
  align-items: center;
  background-color: #f8f8f8;
  border-radius: 6px;
  padding: 12px 20px;
  transition: all 0.25s ease;
  cursor: pointer;
  font-family: 'Quicksand', sans-serif;
}

.benefit-box img {
  width: 45px;
  height: 45px;
  margin-right: 10px;
  object-fit: contain;
}

.benefit-box span {
  font-weight: 600;
  color: #000;
  font-size: 15px;
  white-space: nowrap;
}

.benefit-box:hover {
  background-color: #fff;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  transform: translateY(-2px);
}

@media (max-width: 991px) {
  .benefit-grid {
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
  }
}

@media (max-width: 600px) {
  .benefit-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .benefit-box {
    padding: 10px 12px;
  }
  .benefit-box img {
    width: 36px;
    height: 36px;
  }
  .benefit-box span {
    font-size: 14px;
  }
}


  .page-content .benefit-item {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8f8f8;
    padding: 15px 20px;
    border-radius: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .page-content .benefit-item:hover {
    background: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transform: translateY(-3px);
  }

  .benefit-item img {
    width: 40px;
    height: 40px;
    object-fit: contain;
  }

  .benefit-item span {
    font-size: 15px;
    font-weight: 600;
    color: #333;
    white-space: nowrap;
  }

  /* Responsive */
  @media (max-width: 992px) {
    .benefit-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 576px) {
    .benefit-grid {
      grid-template-columns: 1fr;
    }
  }


  /* ===== Container ===== */
  .special-collection {
    margin: 40px 0;
  }

  .tabs-container h2 {
    font-size: 22px;
    margin-bottom: 15px;
  }

  /* ===== Product Grid ===== */
.product-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr); /* ✅ từ 5 → 6 sản phẩm mỗi hàng */
  gap: 18px; /* giảm nhẹ khoảng cách */
}

@media (max-width: 1400px) {
  .product-grid {
    grid-template-columns: repeat(5, 1fr);
  }
}

@media (max-width: 1200px) {
  .product-grid {
    grid-template-columns: repeat(4, 1fr);
  }
}

@media (max-width: 992px) {
  .product-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 768px) {
  .product-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 420px) {
  .product-grid {
    grid-template-columns: 1fr;
  }
}
/* ===== Product Card ===== */
.product-card {
  background: #fff;
  border: 1px solid #f0f0f0;
  border-radius: 8px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  position: relative;
  transition: box-shadow .18s ease, transform .18s ease;
  min-height: 180px; /* ✅ giảm từ 360px xuống 310px */
  max-width: 100%; /* đảm bảo không tràn */
}

.page-content .product-card:hover {
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
  transform: translateY(-4px);
}

/* Discount badge */
.product-card .badge {
  position: absolute;
  top: 12px;
  left: 12px;
  background: #e53935;
  color: #fff;
  padding: 4px 8px;
  font-size: 13px;
  border-radius: 6px;
  font-weight: 700;
  z-index: 5;
  box-shadow: 0 2px 6px rgba(0,0,0,0.06);
}

/* Brand label */
.product-card .brand {
  display: block;
  text-align: center;
  font-size: 12px;
  color: #999;
  margin-top: 8px;
  text-transform: uppercase;
  letter-spacing: .6px;
}

/* Image */
.product-card .image-wrap {
  width: 100%;
  aspect-ratio: 1 / 1;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fff;
  padding: 8px;
  border-bottom: 1px solid #f7f7f7;
  overflow: hidden;
}

.product-card .image-wrap img {
  width: 90%;
  height: 100%;
  object-fit: contain;
  transition: transform .25s ease;
}

.page-content .product-card:hover .image-wrap img {
  transform: scale(1.05);
}

/* Info */
.product-card .info {
  padding: 12px 14px 16px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  flex: 1;
}

.product-card .name {
  font-size: 14px;
  font-weight: 600;
  color: #222;
  line-height: 1.3;
  height: 40px;
  overflow: hidden;
  text-overflow: ellipsis;
  text-align: center;
}
.product-card .name a {
  color: #000; /* ✅ đen luôn khi là link */
  text-decoration: none;
}
/* Price */
.price-row {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
}

.price-old {
  color: #bdbdbd;
  text-decoration: line-through;
  font-size: 13px;
}

.price-new {
  color: #e53935;
  font-weight: 700;
}

.product-slider {
  overflow: hidden; /* ✅ Ẩn các sản phẩm ngoài khung nhìn */
  position: relative;
  width: 100%;
}

.product-track {
  display: flex;
  transition: transform 0.4s ease;
}

.product-card {
  flex: 0 0 calc(16.66% - 14px); /* ✅ đúng 6 sản phẩm mỗi slide */
}


/* Actions */
.action-row {
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
  margin-top: 6px;
}

.add-cart-btn {
  background: #000;
  color: #fff;
  padding: 8px 12px;
  border-radius: 20px;
  font-weight: 700;
  font-size: 13px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  border: none;
  cursor: pointer;
  transition: background .14s ease;
  text-decoration: none;
}

.page-content .add-cart-btn:hover {
  background: #222;
}

.add-cart-btn .cart-icon {
  width: 18px;
  height: 18px;
  display: inline-block;
  background: #fff0;
  border-radius: 50%;
  text-align: center;
  line-height: 18px;
  font-size: 12px;
}


  /* ===== DANH MỤC HOT ===== */
.hot-category-section {
  background: #fffbe6;
  padding: 30px 0;
  margin: 30px 0;
}

.hot-category-container {
  max-width: 1400px;
  margin: auto;
  display: flex;
  align-items: center;
  gap: 30px;
  overflow-x: auto;
  padding: 0 20px;
}

.hot-category-title {
  min-width: 180px;
  text-align: center;
}

.hot-category-title h3 {
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 15px;
}

.hot-category-title button {
  background: #000;
  color: #fff;
  padding: 10px 20px;
  border: none;
  border-radius: 20px;
  cursor: pointer;
  font-weight: 600;
}

.hot-category-list {
  display: flex;
  gap: 25px;
  align-items: center;
}

.hot-category-item {
  text-align: center;
  min-width: 110px;
  cursor: pointer;
  transition: transform 0.3s ease;
}

.page-content .hot-category-item:hover {
  transform: translateY(-5px);
}

.hot-category-item .icon-box {
  width: 90px;
  height: 90px;
  background: #fff;
  border-radius: 8px; /* bo góc nhẹ hiện đại, bạn có thể chỉnh 0 để vuông hoàn toàn */
  border: 1px solid #eee;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: auto;
  overflow: hidden;
}

.hot-category-item img {
  width: 70%;
  height: 70%;
  object-fit: contain;
}

.hot-category-item p {
  font-size: 14px;
  margin-top: 8px;
  font-weight: 600;
  color: #333;
}

/* Responsive */
@media (max-width: 768px) {
  .hot-category-container {
    gap: 15px;
  }
  .hot-category-item .icon-box {
    width: 70px;
    height: 70px;
  }
}

.sub-banner-section {
  max-width: 1400px;
  margin: 30px auto;
  padding: 0 20px;
}

.sub-banner-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 15px;
  margin-bottom: 15px;
}

.sub-banner-grid img {
  width: 100%;
  border-radius: 8px;
  object-fit: cover;
  display: block;
  transition: transform 0.3s;
}

.page-content .sub-banner-grid img:hover {
  transform: scale(1.02);
}

.category-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 10px 0 15px;
}

.category-title {
  flex: 1;
  text-align: center;
}

.category-title h2 {
  font-size: 28px;
  font-weight: 700;
  color: #222;
}

.category-banner-wrapper {
  width: 100vw; /* full chiều rộng trình duyệt */
  margin-left: calc(50% - 50vw); /* căn giữa tuyệt đối */
  margin-right: calc(50% - 50vw);
  text-align: center;
  overflow: hidden;
  background: #fff; /* tuỳ chọn, để tránh lộ nền ngoài */
  padding: 0;
  margin-bottom: -20px;
}

.category-banner {
  width: 100%;
  max-width: 500px; /* giới hạn bề rộng banner */
  height: auto;
  display: block;
  margin: 0 auto;
  object-fit: contain;
  transition: transform 0.3s ease;
}

.see-more {
  font-size: 14px;
  color: #e53935;
  text-decoration: none;
  transition: color 0.2s ease;
}

.page-content .see-more:hover {
  color: #b71c1c;
  text-decoration: underline;
}
.view-all-btn-wrapper {
  display: flex;
  justify-content: center;
  margin-top: 25px;
}

.view-all-btn {
  display: inline-block;
  padding: 10px 24px;
  border: 1px solid #000;
  border-radius: 8px;
  font-size: 15px;
  color: #000;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.25s ease;
}

.page-content .view-all-btn:hover {
  background: #000;
  color: #fff;
  transform: translateY(-2px);
}

.tabs-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.tabs-container h2 {
  font-size: 22px;
  font-weight: 700;
  color: #222;
}

.nav-buttons {
  display: flex;
  gap: 8px;
}

.nav-buttons button {
  background: #f3f3f3;
  border: none;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  font-size: 18px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.page-content .nav-buttons button:hover {
  background: #000;
  color: #fff;
}

/* Slider */
.product-slider {
  margin-top: 0; /* 👈 gần như dính banner */
}

.product-track {
  display: flex;
  gap: 16px;
  transition: transform 0.4s ease;
}

.product-card {
  flex: 0 0 calc(16.66% - 14px); /* 6 sản phẩm mỗi hàng */
}

.category-title {
  display: flex;
  align-items: center;
  gap: 10px;
}

.category-title img {
  width: 32px;
  height: 32px;
  object-fit: contain;
  margin-top: 2px;
}

.category-banner-row {
  position: relative;
  display: flex;
  justify-content: center;
  align-items: flex-start; /* giữ nút không căn giữa */
}

.category-banner-row .nav-buttons {
  position: absolute;
  bottom: 10px; /* 👈 nằm sát đáy ảnh */
  right: 60px; /* đặt góc phải ảnh */
  display: flex;
  gap: 8px;
  z-index: 2;
}

.category-banner-row .nav-buttons button {
  background: #f3f3f3;
  border: none;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  font-size: 18px;
  cursor: pointer;
  transition: all 0.25s ease;
}

.page-content .category-banner-row .nav-buttons button:hover {
  background: #000;
  color: #fff;
}

/* Giảm khoảng cách phần giới thiệu nước hoa */
.category-intro {
  text-align: center;
  margin: 25px 0 10px !important; /* giảm từ 40px xuống 25px */
}

.category-intro h2 {
  font-size: 22px !important;
  font-weight: 600;
  margin-bottom: 5px; /* giảm khoảng cách dưới */
}

.category-intro p {
  font-size: 15px !important;
  color: #555;
  margin: 0 auto !important;
  padding-bottom: 0 !important;
  max-width: 600px;
}

/* Giảm padding trong thẻ .info của sản phẩm */
.product-card .info {
  padding: 8px 10px 10px !important; /* giảm từ 12px 14px 16px */
  gap: 6px;
}

/* Giảm chiều cao tên sản phẩm để không chiếm quá nhiều chỗ */
.product-card .name {
  font-size: 13.5px !important;
  height: 34px !important;
}

/* Giảm padding nút thêm vào giỏ */
.add-cart-btn {
  padding: 6px 10px !important;
  font-size: 12.5px !important;
  border-radius: 18px;
}

/* Giảm khoảng cách lưới sản phẩm */
.product-grid {
  gap: 14px !important;
}

/* Giảm margin section sản phẩm */
.special-collection {
  margin: 25px 0 !important;
}

.info-banner {
  font-family: 'Quicksand', sans-serif;
  margin-top: 50px;
  background: #fff;
}

/* --- Dòng 1: Icon lợi ích & hotline --- */
.benefits {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: center;
  gap: 30px;
  padding: 30px 20px;
  text-align: center;
  border-bottom: 1px solid #eee;
}

.benefit-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 140px;
}

.benefit-item img {
  width: 65px;
  height: 65px;
  object-fit: contain;
  margin-bottom: 10px;
}

.benefit-item p {
  font-size: 15px;
  font-weight: 500;
  color: #222;
}

/* Hotline & Store */
.hotline, .store {
  display: flex;
  align-items: center;
  gap: 10px;
  background: #F8E21C;
  padding: 8px 18px;
  border-radius: 25px;
  font-weight: 600;
  color: #000;
}

.hotline img, .store img {
  width: 24px;
  height: 24px;
}

.hotline-text span {
  color: #c00;
  font-weight: 700;
  font-size: 16px;
}

.store-text span {
  font-size: 15px;
}

/* --- Dòng 2: Đăng ký email & MXH --- */
.subscribe {
  background: #f8f8f8;
  padding: 25px 40px;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  align-items: center;
}

.subscribe-left h3,
.subscribe-right h3 {
  font-size: 18px;
  font-weight: 600;
  color: #000;
  margin-bottom: 10px;
}

.subscribe-left form {
  display: flex;
  gap: 10px;
}

.subscribe-left input {
  border: 1px solid #ddd;
  border-radius: 30px;
  padding: 10px 15px;
  font-size: 14px;
  min-width: 220px;
  outline: none;
}

.subscribe-left button {
  background: #000;
  color: #fff;
  border: none;
  border-radius: 30px;
  padding: 10px 20px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s;
}

.page-content .subscribe-left button:hover {
  background: #222;
}

.socials {
  display: flex;
  gap: 10px;
}

.socials a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 35px;
  height: 35px;
  border: 1px solid #000;
  border-radius: 50%;
  color: #000;
  transition: 0.3s;
}

.page-content .socials a:hover {
  background: #000;
  color: #fff;
}

@media (max-width: 768px) {
  .benefits {
    gap: 20px;
  }
  .hotline, .store {
    padding: 6px 14px;
    font-size: 13px;
  }
  .subscribe {
    flex-direction: column;
    text-align: center;
    gap: 20px;
  }
  .subscribe-left form {
    justify-content: center;
    flex-wrap: wrap;
  }
}

.widebanner {
  width: 90%;
  max-width: 1200px;
  margin: 40px auto;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  background: linear-gradient(90deg, #d3f2ff 0%, #f7e6ff 100%);
}

.widebanner img {
  width: 100%;
  height: auto;
  object-fit: cover;
  transition: transform 0.6s ease, filter 0.6s ease;
}

.footer-banner {
  background: #fff;
  margin-top: 40px;
  border-top: 1px solid #eee;
  font-family: 'Quicksand', sans-serif;
}

/* --- Dòng lợi ích --- */
.footer-benefits {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 40px;
  padding: 30px 15px;
  text-align: center;
}

.footer-benefit-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  color: #222;
  transition: all 0.3s ease;
}

.footer-benefit-item i {
  font-size: 32px;
  color: #000;
  transition: transform 0.3s ease, color 0.3s ease;
  text-decoration: none !important; /* ✅ ngăn icon bị gạch chân */
}

.page-content .footer-benefit-item:hover i {
  color: #e53935;
  transform: translateY(-3px);
}

.footer-benefit-item p {
  font-size: 15px;
  font-weight: 600;
  margin: 0;
}

/* --- Đăng ký & MXH --- */
.footer-subscribe {
  background: #f8f8f8;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 40px;
  padding: 25px 50px;
  flex-wrap: wrap;
}

.subscribe-left h3,
.subscribe-right h3 {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 10px;
  color: #000;
  display: flex;
  align-items: center;
  gap: 8px;
}

.subscribe-left form {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.subscribe-left input {
  padding: 10px 16px;
  border-radius: 30px;
  border: 1px solid #ddd;
  outline: none;
  min-width: 240px;
  font-size: 14px;
}

.subscribe-left button {
  background: #000;
  color: #fff;
  border: none;
  padding: 10px 22px;
  border-radius: 30px;
  cursor: pointer;
  font-weight: 600;
  transition: background 0.3s;
}

.page-content .subscribe-left button:hover {
  background: #222;
}

.social-icons {
  display: flex;
  gap: 12px;
}

.social-icons a {
  width: 38px;
  height: 38px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  border: 1px solid #000;
  color: #000;
  text-decoration: none !important; /* ✅ không gạch chân icon */
  transition: all 0.3s;
}

.page-content .social-icons a:hover {
  background: #000;
  color: #fff;
}

@media (max-width: 768px) {
  .footer-subscribe {
    flex-direction: column;
    text-align: center;
    padding: 25px 20px;
  }
  .subscribe-left form {
    justify-content: center;
  }
}

/* Rating stars & sold count */
/* Star Rating */
.product-rating {
    display: flex;
    align-items: center;
    gap: 4px;
}

.stars-container {
    display: inline-flex;
    gap: 2px;
    position: relative;
}

.star-item {
    width: 16px;
    height: 16px;
    position: relative;
    display: inline-block;
}

.star-item svg {
    width: 100%;
    height: 100%;
    display: block;
}

.star-bg {
    fill: #e0e0e0; /* không cần nữa, dùng trực tiếp trong SVG */
}

.star-fg {
    fill: #ffc107; /* không cần nữa, dùng trực tiếp trong SVG */
}

.rating-count {
    font-size: 13px;
    color: #777;
    margin-left: 4px;
}








  
</style>

<div class="page-content">
<div class="main-banner">
  <!-- Slide chính (Trái 60%) -->
  <div class="banner-left">
    <div class="banner-slide">
      <img src="assets/frontend/images/banner1.png" class="active" alt="Banner 1">
      <img src="assets/frontend/images/banner2.png" alt="Banner 2">
      <img src="assets/frontend/images/banner3.png" alt="Banner 3">
      <img src="assets/frontend/images/banner4.png" alt="Banner 4">
      <img src="assets/frontend/images/banner5.png" alt="Banner 5">
      <img src="assets/frontend/images/banner6.png" alt="Banner 6">
      <img src="assets/frontend/images/banner7.png" alt="Banner 7">
      <img src="assets/frontend/images/banner8.png" alt="Banner 8">
      <img src="assets/frontend/images/banner9.png" alt="Banner 9">
      <img src="assets/frontend/images/banner10.png" alt="Banner 10">
    </div>
    <div class="banner-dots">
      <span class="active" data-index="0"></span>
      <span data-index="1"></span>
      <span data-index="2"></span>
      <span data-index="3"></span>
      <span data-index="4"></span>
      <span data-index="5"></span>
      <span data-index="6"></span>
      <span data-index="7"></span>
      <span data-index="8"></span>
      <span data-index="9"></span>
      <span data-index="10"></span>
    </div>
  </div>

  <!-- Banner nhỏ (Giữa 20%) -->
  <div class="banner-mid">
    <img src="assets/frontend/images/midmain-banner.png" alt="Banner giữa">
  </div>

  <!-- Video thương hiệu (Phải 20%) -->
  <div class="banner-right">
    <video autoplay muted loop playsinline>
      <source src="assets/frontend/videos/ab.mp4" type="video/mp4">
    </video>
  </div>
</div>

<!-- HTML SECTION -->
<div class="welcome-section">
  <h2>Rất vui khi gặp bạn</h2>
  <p>Đăng nhập để nhận nhiều ưu đãi</p>
</div>

<div class="benefit-grid"> 
  <div class="benefit-box">
    <img src="assets/frontend/icons/1.png" alt="">
    <span>ƯU ĐÃI MEMBER</span>
  </div>
  <div class="benefit-box">
    <img src="assets/frontend/icons/2.png" alt="">
    <span>OUTLET GIÁ TỐT</span>
  </div>
  <div class="benefit-box">
    <img src="assets/frontend/icons/3.png" alt="">
    <span>MUA LÀ CÓ QUÀ</span>
  </div>
  <div class="benefit-box">
    <img src="assets/frontend/icons/4.png" alt="">
    <span>ĐỘC QUYỀN TẠI ABBW</span>
  </div>
  <div class="benefit-box">
    <img src="assets/frontend/icons/5.png" alt="">
    <span>SẢN PHẨM MỚI</span>
  </div>
  <div class="benefit-box">
    <img src="assets/frontend/icons/6.png" alt="">
    <span>FLASH SALE TỪ 99K</span>
  </div>
  <div class="benefit-box">
    <img src="assets/frontend/icons/7.png" alt="">
    <span>HOT DEAL</span>
  </div>
  <div class="benefit-box">
    <img src="assets/frontend/icons/8.png" alt="">
    <span>TÌM NƯỚC HOA</span>
  </div>
  <div class="benefit-box">
    <img src="assets/frontend/icons/9.png" alt="">
    <span>TÌM CỬA HÀNG ABBW</span>
  </div>
  <div class="benefit-box">
    <img src="assets/frontend/icons/10.png" alt="">
    <span>LA BEAUTY SPA</span>
  </div>
</div>


<!-- DANH MỤC HOT -->
<div class="hot-category-section">
  <div class="hot-category-container">
    <div class="hot-category-title">
      <h3>DANH MỤC HOT</h3>
      <button>XEM NGAY</button>
    </div>
    <div class="hot-category-list">
      <div class="hot-category-item">
        <div class="icon-box">
          <img src="assets/frontend/categorize/categorize_1_img.jpg" alt="Sữa tắm">
        </div>
        <p>Sữa tắm</p>
      </div>
      <div class="hot-category-item">
        <div class="icon-box">
          <img src="assets/frontend/categorize/categorize_2_img.jpg" alt="Phấn trang điểm">
        </div>
        <p>Phấn trang điểm</p>
      </div>
      <div class="hot-category-item">
        <div class="icon-box">
          <img src="assets/frontend/categorize/categorize_3_img.jpg" alt="Son môi">
        </div>
        <p>Son môi</p>
      </div>
      <div class="hot-category-item">
        <div class="icon-box">
          <img src="assets/frontend/categorize/categorize_4_img.jpg" alt="Nước hoa nam">
        </div>
        <p>Nước hoa nam</p>
      </div>
      <div class="hot-category-item">
        <div class="icon-box">
          <img src="assets/frontend/categorize/categorize_5_img.jpg" alt="Nước hoa nữ">
        </div>
        <p>Nước hoa nữ</p>
      </div>
      <div class="hot-category-item">
        <div class="icon-box">
          <img src="assets/frontend/categorize/categorize_6_img.jpg" alt="Thực phẩm chức năng">
        </div>
        <p>Thực phẩm chức năng</p>
      </div>
      <div class="hot-category-item">
        <div class="icon-box">
          <img src="assets/frontend/categorize/categorize_7_img.jpg" alt="Dầu gội">
        </div>
        <p>Dầu gội</p>
      </div>
      <div class="hot-category-item">
        <div class="icon-box">
          <img src="assets/frontend/categorize/categorize_8_img.jpg" alt="Dầu xả">
        </div>
        <p>Dầu xả</p>
      </div>
    </div>
  </div>
</div>


<!-- Banner phụ -->
<div class="sub-banner-section">
  <div class="sub-banner-grid">
    <img src="assets\frontend\banners\sub\home_9banner_image_desktop_1.png" alt="Khuyến mãi 1">
    <img src="assets\frontend\banners\sub\home_9banner_image_desktop_2.png" alt="Khuyến mãi 2">
    <img src="assets\frontend\banners\sub\home_9banner_image_desktop_3.png" alt="Khuyến mãi 3">
  </div>
  <div class="sub-banner-grid">
    <img src="assets\frontend\banners\sub\home_9banner_image_desktop_4.png" alt="Khuyến mãi 4">
    <img src="assets\frontend\banners\sub\home_9banner_image_desktop_5.png" alt="Khuyến mãi 5">
    <img src="assets\frontend\banners\sub\home_9banner_image_desktop_6.png" alt="Khuyến mãi 6">
  </div>
   <div class="sub-banner-grid">
    <img src="assets\frontend\banners\sub\home_9banner_image_desktop_7.png" alt="Khuyến mãi 4">
    <img src="assets\frontend\banners\sub\home_9banner_image_desktop_8.png" alt="Khuyến mãi 5">
    <img src="assets\frontend\banners\sub\home_9banner_image_desktop_9.png" alt="Khuyến mãi 6">
  </div>
</div>




<!-- Danh mục sản phẩm -->
<?php
$categories = $this->modelGetCategories();
foreach ($categories as $rowsCategories):
?>
<div class="special-collection">
  <div class="tabs-container">
    <?php
      $name = strtolower(trim($rowsCategories->name));
      if ($name == "chăm sóc da mặt" || $name == "skincare") {
        echo '
        <div class="category-banner-wrapper">
          <div class="category-banner-row">
            <img class="category-banner" src="assets/frontend/banners/sub/home_imagebgitl.png" alt="Chăm sóc da mặt">
            <div class="nav-buttons">
              <button class="prev-btn" data-category="'.$rowsCategories->id.'">&#10094;</button>
              <button class="next-btn" data-category="'.$rowsCategories->id.'">&#10095;</button>
            </div>
          </div>
        </div>';
        
      } elseif ($name == "make up") {
        echo '
        <div class="category-banner-wrapper">
          <div class="category-banner-row">
            <img class="category-banner" src="assets/frontend/banners/sub/home_imagebgitl2.png" alt="MAKE UP">
            <div class="nav-buttons">
              <button class="prev-btn" data-category="'.$rowsCategories->id.'">&#10094;</button>
              <button class="next-btn" data-category="'.$rowsCategories->id.'">&#10095;</button>
            </div>
          </div>
        </div>';
      } else {
        echo '
        <div class="tabs-container">
          <div class="category-intro" style="text-align:center; margin: 40px 0 20px;">
            <h2 style="font-size: 24px; font-weight: 600;">DEAL NƯỚC HOA BÙNG NỔ</h2>
            <p style="font-size: 16px; color: #555; max-width: 700px; margin: 10px auto; float: left; padding-bottom: -10px;">
              Chốt đơn ngay hôm nay
            </p>
          </div>
        </div>';
      }
      ?>

  </div>
  </div>

  <div class="product-slider" id="slider-<?php echo $rowsCategories->id; ?>">
    <div class="product-track">
      <?php
      $products = $categoryProducts[$rowsCategories->id];
      foreach ($products as $rows):
      ?>
        <div class="product-card">
          <?php if($rows->discount > 0): ?>
            <div class="badge">-<?php echo $rows->discount; ?>%</div>
          <?php endif; ?>
          <div class="image-wrap">
            <a href="index.php?controller=products&action=detail&id=<?php echo $rows->id; ?>">
              <img src="assets/upload/products/<?php echo $rows->photo; ?>" alt="<?php echo $rows->name; ?>">
            </a>
          </div>
          <div class="info">

            <!-- BRAND -->
            <span class="brand"><?php echo htmlspecialchars($rows->brand_name); ?></span>

            <!-- PRODUCT NAME -->
            <h3 class="name">
                <a href="index.php?controller=products&action=detail&id=<?php echo $rows->id; ?>">
                    <?php echo htmlspecialchars($rows->name); ?>
                </a>
            </h3>
            <!-- RATING -->
            <?php 
            $rating = $this->modelGetRating($rows->id);
            $avg = floatval($rating->avg_rating);
            $count = intval($rating->total_reviews);
            ?>

            <?php if ($count > 0): ?>
                <div class="product-rating">
                    <div class="stars-container">
                        <?php for ($i = 1; $i <= 5; $i++): 
                            // Tính % fill cho mỗi ngôi sao
                            $fill_percent = max(0, min(100, ($avg - ($i - 1)) * 100));
                        ?>
                            <div class="star-item">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <!-- Gradient riêng cho mỗi sao với ID unique -->
                                        <linearGradient id="star-gradient-<?php echo $rows->id; ?>-<?php echo $i; ?>">
                                            <stop offset="<?php echo $fill_percent; ?>%" stop-color="#ffc107"/>
                                            <stop offset="<?php echo $fill_percent; ?>%" stop-color="#e0e0e0"/>
                                        </linearGradient>
                                    </defs>
                                    <!-- Star path -->
                                    <path 
                                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" 
                                        fill="url(#star-gradient-<?php echo $rows->id; ?>-<?php echo $i; ?>)"
                                        stroke="#ddd" 
                                        stroke-width="0.5"
                                    />
                                </svg>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <span class="rating-count"><?php echo number_format($avg, 1); ?> (<?php echo $count; ?>)</span>
                </div>
            <?php endif; ?>
            <!-- PRICE NEW -->
            <div class="price-row">
                <div class="price-new">
                    <?php echo number_format($rows->price - ($rows->price * $rows->discount) / 100); ?>₫
                </div>
            </div>

            <!-- PRICE OLD -->
            <div class="price-row">
                <div class="price-old">
                    <?php echo number_format($rows->price); ?>₫
                </div>
            </div>

            <!-- ADD TO CART -->
            <div class="action-row">
                <a class="add-cart-btn" href="index.php?controller=cart&action=create&id=<?php echo $rows->id; ?>">
                    <span class="cart-icon">🛒</span> THÊM VÀO GIỎ
                </a>
            </div>

        </div>

        </div>
      <?php endforeach; ?>
    </div>

      <div class="view-all-btn-wrapper">
        <a href="index.php?controller=products&action=categories&category_id=<?php echo $rowsCategories->id; ?>" class="view-all-btn">
          Xem tất cả <strong><?php echo $rowsCategories->name; ?></strong>
        </a>
      </div>
  </div>

</div>

<?php endforeach; ?>

 <!-- Banner -->
<div class="widebanner">
  <img src="assets/frontend/images/banner5.png" alt="Banner">
</div>

<!-- Banner giới thiệu & đăng ký -->
<section class="info-banner">
  <div class="benefits">
    <div class="benefit-item">
      <img src="assets\frontend\icons\slogan_item_img_1.png" alt="">
      <p>Thanh toán khi nhận hàng</p>
    </div>
    <div class="benefit-item">
      <img src="assets\frontend\icons\slogan_item_img_2.png" alt="">
      <p>Hàng chính hãng 100%</p>
    </div>
    <div class="benefit-item">
      <img src="assets\frontend\icons\slogan_item_img_3.png" alt="">
      <p>Săn sale mỗi ngày</p>
    </div>
    <div class="benefit-item">
      <img src="assets\frontend\icons\slogan_item_img_4.png" alt="">
      <p>Nước hoa giá tốt</p>
    </div>

    <div class="hotline">
      <img src="assets\frontend\icons\slogan_hotline.png" alt="">
      <div class="hotline-text">
        <span>1900 88 68 99</span>
      </div>
    </div>
    <div class="store">
      <img src="assets\frontend\icons\slogan_branch.png" alt="">
      <div class="store-text">
        <span>Hệ thống cửa hàng ABBW</span>
      </div>
    </div>
  </div>
    
  <div class="footer-subscribe">
    <div class="subscribe-left">
      <form>
        <h3><i class="fa-solid fa-envelope-open-text"></i> Đăng ký nhận tin</h3>
        <input type="email" placeholder="Nhập email của bạn..." required>
        <button type="submit">Đăng ký</button>
      </form>
    </div>
    <div class="subscribe-right">
      <h3>Kết nối với chúng tôi</h3>
      <div class="social-icons">
        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
        <a href="#"><i class="fa-brands fa-youtube"></i></a>
      </div>
    </div>
  </div>
</section>



</div>
<script>
let current = 0;
const slides = document.querySelectorAll('.banner-slide img');
const dots = document.querySelectorAll('.banner-dots span');

function showSlide(index) {
  slides[current].classList.remove('active');
  dots[current].classList.remove('active');
  current = index;
  slides[current].classList.add('active');
  dots[current].classList.add('active');
}

// Tự động chuyển slide
setInterval(() => {
  let next = (current + 1) % slides.length;
  showSlide(next);
}, 4000);

// Bấm chọn slide
dots.forEach(dot => {
  dot.addEventListener('click', () => {
    const index = parseInt(dot.getAttribute('data-index'));
    showSlide(index);
  });
});

// === SLIDER LOGIC CHO DANH MỤC ===
document.querySelectorAll('.product-slider').forEach(slider => {
  const track = slider.querySelector('.product-track');
  const cards = track.querySelectorAll('.product-card');
  const id = slider.id.replace('slider-', '');
  const nextBtn = document.querySelector(`.next-btn[data-category="${id}"]`);
  const prevBtn = document.querySelector(`.prev-btn[data-category="${id}"]`);

  const visible = 6; // số lượng sản phẩm hiển thị
  let index = 0;

  function updateSlider() {
    const cardWidth = cards[0].offsetWidth + 16; // tính cả gap
    track.style.transform = `translateX(-${index * cardWidth}px)`;
  }

  nextBtn?.addEventListener('click', () => {
    if (index < cards.length - visible) {
      index++;
      updateSlider();
    }
  });

  prevBtn?.addEventListener('click', () => {
    if (index > 0) {
      index--;
      updateSlider();
    }
  });
});

</script>