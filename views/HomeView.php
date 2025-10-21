<?php
// load LayoutTrangMoi.php
$this->layoutPath = "LayoutTChu.php";
?>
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

  .benefit-item:hover {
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
  min-height: 310px; /* ✅ giảm từ 360px xuống 310px */
  max-width: 100%; /* đảm bảo không tràn */
}

.product-card:hover {
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
  transform: translateY(-4px);
  width: 85%; /* ✅ nhỏ hơn 90% */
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
  aspect-ratio: 3 / 4;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fff;
  padding: 10px;
  border-bottom: 1px solid #f7f7f7;
  overflow: hidden;
}

.product-card .image-wrap img {
  width: 90%;
  height: 100%;
  object-fit: contain;
  transition: transform .25s ease;
}

.product-card:hover .image-wrap img {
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

.add-cart-btn:hover {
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

  /* Banner */
  .widebanner img {
    width: 100%;
    margin: 20px 0;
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

.hot-category-item:hover {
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

.sub-banner-grid img:hover {
  transform: scale(1.02);
}

.category-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 10px 0 15px;
}

.category-title {
  font-size: 20px;
  font-weight: 700;
  color: #333;
}

.see-more {
  font-size: 14px;
  color: #e53935;
  text-decoration: none;
  transition: color 0.2s ease;
}

.see-more:hover {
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

.view-all-btn:hover {
  background: #000;
  color: #fff;
  transform: translateY(-2px);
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
  <div class="benefit-item">
    <img src="assets/frontend/icons/1.png" alt="">
    <span>ƯU ĐÃI MEMBER</span>
  </div>
  <div class="benefit-item">
    <img src="assets/frontend/icons/2.png" alt="">
    <span>OUTLET GIÁ TỐT</span>
  </div>
  <div class="benefit-item">
    <img src="assets/frontend/icons/3.png" alt="">
    <span>MUA LÀ CÓ QUÀ</span>
  </div>
  <div class="benefit-item">
    <img src="assets/frontend/icons/4.png" alt="">
    <span>ĐỘC QUYỀN TẠI ABBW</span>
  </div>
    <div class="benefit-item">
    <img src="assets/frontend/icons/5.png" alt="">
    <span>SẢN PHẨM MỚI</span>
  </div>
  <div class="benefit-item">
    <img src="assets/frontend/icons/6.png" alt="">
    <span>FLASH SALE TỪ 99K</span>
  </div>
  <div class="benefit-item">
    <img src="assets/frontend/icons/7.png" alt="">
    <span>HOT DEAL</span>
  </div>
  <div class="benefit-item">
    <img src="assets/frontend/icons/8.png" alt="">
    <span>TÌM NƯỚC HOA</span>
  </div>
  <div class="benefit-item">
    <img src="assets/frontend/icons/9.png" alt="">
    <span>TÌM CỬA HÀNG ABBW</span>
  </div>
    <div class="benefit-item">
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


<!-- Banner -->
<div class="widebanner">
  <img src="assets/frontend/images/banner5.png" alt="Banner">
</div>

<!-- Danh mục sản phẩm -->
<?php
$categories = $this->modelGetCategories();
foreach ($categories as $rowsCategories):
?>
<div class="special-collection">
  <div class="tabs-container">
    <h2><?php echo $rowsCategories->name; ?></h2>
  </div>
  <div class="product-grid">
    <?php
    $products = $this->modelGetProducts($rowsCategories->id);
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
        <span class="brand">
            <?php echo htmlspecialchars($rows->brand); ?>
        </span>

          <h3 class="name">
            <a href="index.php?controller=products&action=detail&id=<?php echo $rows->id; ?>">
              <?php echo $rows->name; ?>
            </a>
          </h3>
          
          <div class="price-row">
            <span class="price-new"><?php echo number_format($rows->price - ($rows->price * $rows->discount) / 100); ?>₫</span>
          </div>
          <div class="price-row">
            <span class="price-old"><?php echo number_format($rows->price); ?>₫</span>
          </div>          


          <div class="action-row">
            <a href="index.php?controller=cart&action=create&id=<?php echo $rows->id; ?>" class="add-cart-btn">
              <i class="fas fa-shopping-cart cart-icon"></i> Thêm vào giỏ
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
        <div class="view-all-btn-wrapper">
      <a a href="index.php?controller=products&action=categories&category_id=<?php echo $rowsCategories->id; ?>" 
   class="view-all-btn">
          Xem tất cả <strong><?php echo $rowsCategories->name; ?></strong>
        </a>
      </div>
</div>

<?php endforeach; ?>

<!-- Banner 2 -->
<div class="widebanner">
  <img src="assets/frontend/images/banner8.png" alt="Banner">
</div>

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
</script>
