<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
?>
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;700&display=swap" rel="stylesheet">
<style>
  .product-detail {
    display: flex;
    gap: 20px;
    margin: 20px 0 10px 0;
  }

  .product-images {
    width: 40%;
    display: flex;
    justify-content: right;
    border-right: 1px solid #eee;

  }

  .product-images .inner {
    width: 60%;
    height: 600px;
  }

  .product-images .main-img {
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 10px;
    margin-right: 20px;
  }

  .product-images .main-img img {
    width: 100%;
    object-fit: contain;
  }

  .product-thumbs {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  .product-thumbs img {
    width: 70px;
    height: 70px;
    border: 1px solid #ddd;
    border-radius: 6px;
    cursor: pointer;
    object-fit: cover;
    transition: border-color 0.3s;
  }

  .product-thumbs img:hover {
    border-color: #F8E21C;
  }

  .product-info {
    width: 60%;
    display: flex;
    justify-content: left;
    font-family: 'Quicksand', sans-serif;

  }

  .product-info .inner {
    width: 70%;
  }

  .product-info h1 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 10px;
  }

  .product-meta {
    margin-bottom: 15px;
    color: #666;
  }

  .product-price {
    margin: 15px 0;
  }

  .product-price .old-price {
    font-size: 18px;
    color: #888;
    text-decoration: line-through;
    margin-right: 10px;
  }

  .product-price .new-price {
    font-size: 22px;
    font-weight: bold;
    color: #FF0000;
  }

  .stock-status {
    margin: 10px 0;
    font-weight: bold;
    color: #28a745;
  }

  .btn-buy {
    display: inline-block;
    background: #FF0000;
    color: #ffffffff;
    font-size: 18px;
    padding: 12px 30px;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.3s;
    font-family: 'Quicksand', sans-serif;
    ;
  }

  .btn-buy:hover {
    background: #FF0000;
  }

  /* Mô tả sản phẩm */
  .product-desc {
    margin-top: 30px;
    position: relative;
    font-family: 'Quicksand', sans-serif;
    text-align: left;
  }

  .product-desc .short {
    max-height: 150px;
    overflow: hidden;
  }

  .product-desc.expanded .short {
    max-height: none;
  }

  .product-desc img {
    display: block;
    /* để có thể margin auto */
    margin: 15px auto;
    /* căn giữa ngang */
    max-width: 100%;
    /* co giãn theo khung */
    height: auto;
    /* giữ tỉ lệ */
  }

  .btn-toggle {
    display: block;
    /* chuyển thành block để căn giữa được */
    margin: 10px auto 0;
    /* auto giúp nút nằm giữa ngang */
    background: #fff;
    color: black;
    padding: 8px 18px;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
    border: 2px solid black;
    /* gộp border lại */
    text-align: center;
    /* căn chữ trong nút */
  }

  .btn-toggle:hover {
    background: #ffffffff;
  }

  /* Bình luận */
  .comments-section {
    margin-top: 50px;
  }

  .comments-section h3 {
    font-size: 22px;
    margin-bottom: 20px;
    font-weight: bold;
    color: #333;
    border-bottom: 2px solid #eee;
    padding-bottom: 8px;
  }

  .comment {
    background: #f9f9f9;
    border: 1px solid #ddd;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 8px;
  }

  .comment strong {
    color: #333;
  }

  .bot-main {
    width: 100%;
  }

  /* Tag giảm giá */
  .discount-tag {
    display: inline-block;
    background: #FF0000;
    color: #fff;
    font-size: 14px;
    font-weight: bold;
    padding: 4px 10px;
    border-radius: 4px;
    margin-left: 10px;
    height: 35px;
    font-family: 'Quicksand', sans-serif;
  }

  /* Phần giá chi tiết */
  .price-detail {
    font-size: 14px;
    color: #555;
    margin-top: 5px;

  }

  .price-detail .highlight {
    color: #FF0000;
    font-weight: bold;
  }

  /* Số lượng + giỏ hàng */
  .quantity-box {
    display: flex;
    align-items: center;
    margin: 20px 0;
    gap: 10px;
  }

  .quantity-box input {
    width: 60px;
    text-align: center;
    font-size: 16px;
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }

  .btn-cart {
    background: #ffffffff;
    color: #FF0000;
    padding: 10px 25px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s;
    border: 2px solid #FF0000;
  }

  .btn-cart:hover {
    background: #FF0000;
    color: #ffffffff;
  }

  .product-description-section {
    margin-top: 1px;
    margin-bottom: 20px;
  }

  .section-title {
    font-size: 18px;
    font-weight: bold;
    text-transform: uppercase;
    margin-bottom: 10px;
    display: inline-block;
    border-bottom: 2px solid #000;
    /* gạch dưới chữ */
    padding-bottom: 5px;
    font-family: 'Quicksand', sans-serif;
  }

  .divider {
    height: 2px;
    background: #eee;
    /* màu xám nhạt */
    margin-top: 10px;
    margin-bottom: 20px;
  }

  .extra-info {
    margin-top: 15px;
    font-size: 14px;
    color: #333;
    line-height: 1.6;
  }

  .extra-info .info-item {
    margin-bottom: 6px;
    display: flex;
    align-items: center;
  }

  .extra-info .info-item span {
    display: inline-block;
  }

  .extra-info a {
    color: #FF0000;
    /* đỏ cho nổi bật số hotline */
    font-weight: bold;
    text-decoration: none;
  }

  .quantity-control {
    display: flex;
    align-items: center;
    gap: 5px;
  }

  .quantity-control input {
    width: 50px;
    text-align: center;
    font-size: 16px;
    padding: 5px;
  }

  .btn-qty {
    width: 30px;
    height: 30px;
    font-size: 18px;
    border: 1px solid #ccc;
    background: #f9f9f9;
    cursor: pointer;
    border-radius: 4px;
  }

  .btn-qty:hover {
    background: #ddd;
  }

  .border-bot {
    border-bottom: 2px solid #eee;
  }
</style>

<div class="product-detail">
  <!-- Ảnh sản phẩm -->
  <div class="product-images">
    <span class="discount-tag">-<?= $record->discount ?>% <br>OFF</span>
    <div class="inner">
      <div class="main-img">
        <img src="assets/upload/products/<?= $record->photo ?>" id="mainProductImg">
      </div>
      <div class="product-thumbs">
        <img src="assets/upload/products/<?= $record->photo ?>" onclick="changeImg(this)">
        <!-- Lặp thêm thumbnail nếu có nhiều ảnh -->
      </div>
    </div>
  </div>

  <!-- Thông tin sản phẩm -->
  <div class="product-info">
    <div class="inner">
      <h1><?= $record->name ?></h1>
      <div class="product-meta">
        Danh mục: <span><?= $this->getCategory($record->category_id) ?></span>
      </div>
      <a>Tình Trạng:</a>
      <div class="stock-status">
        <?= (isset($record->stock) && $record->stock == 0) ? 'Hết hàng' : 'Còn hàng' ?>
      </div>
      <div class="product-price">

        <span class="new-price"><?= number_format($record->price - ($record->price * $record->discount) / 100) ?>VNĐ</span>
      </div>

      <div class="price-detail">
        (Đã bao gồm VAT)<br>
        Giá hãng: <span><?= number_format($record->price) ?>VNĐ</span> -
        Tiết kiệm: <span class="highlight">
          <?= number_format(($record->price * $record->discount) / 100) ?>VNĐ
          (-<?= $record->discount ?>%)
        </span>
      </div>

      <div class="quantity-box">
        <label for="quantity">Số lượng:</label>
        <div class="quantity-control">
          <button class="btn-qty" onclick="decreaseQty()">-</button>
          <input type="number" id="quantity" name="quantity" value="1" min="1">
          <button class="btn-qty" onclick="increaseQty()">+</button>
        </div>

      </div>
      <a href="index.php?controller=cart&action=create&id=<?= $record->id ?>"
        class="btn-cart">THÊM VÀO GIỎ HÀNG</a>
      <a href="index.php?controller=cart&action=create&id=<?= $record->id ?>" class="btn-buy">MUA NGAY</a>

      <div class="extra-info">
        <div class="info-item">
          <span>✔️ Cam kết chất lượng chính hãng</span>
        </div>
        <div class="info-item">
          <span>🚚 Miễn phí giao hàng nội thành HCM cho đơn từ 179.000đ</span>
        </div>
        <div class="info-item">
          <span>📞 Hotline: <a href="tel:1900886899">1900 88 68 99</a></span>
        </div>
        <div class="info-item">
          <span>📦 Đồng kiểm với Shipper</span>
        </div>
        <div class="info-item">
          <span>⏰ Hỗ trợ đổi hàng trong 48 giờ</span>
        </div>
      </div>






    </div>
  </div>
</div>


<div class="product-description-section">
  <h2 class="section-title">MÔ TẢ SẢN PHẨM</h2>
  <div class="divider"></div>
</div>
<!-- Mô tả -->
<div class="bot-main">
  <div class="product-desc" id="descBox">
    <div class="short">
      <?= $record->description ?>
      <?= $record->content ?>
    </div>
    <button class="btn-toggle" onclick="toggleDesc()">+ Xem thêm nội dung</button>
  </div>
</div>

<!-- Bình luận -->
<div class="comments-section">
  <h2 class="section-title">ĐÁNH GIÁ & BÌNH LUẬN</h2>
  <div class="border-bot"></div>
  <br>
  <?php include "CommentView.php"; ?>
</div>

<script>
  function changeImg(el) {
    document.getElementById('mainProductImg').src = el.src;
  }

  function toggleDesc() {
    const box = document.getElementById('descBox');
    box.classList.toggle('expanded');
    const btn = box.querySelector('.btn-toggle');
    btn.textContent = box.classList.contains('expanded') ? 'Thu gọn' : '+ Xem thêm nội dung';
  }

  function decreaseQty() {
    let qty = document.getElementById("quantity");
    if (qty.value > 1) qty.value--;
  }

  function increaseQty() {
    let qty = document.getElementById("quantity");
    qty.value++;
  }
</script>