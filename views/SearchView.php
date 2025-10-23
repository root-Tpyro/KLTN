<?php 
// layout gốc
$this->layoutPath = "LayoutTChu.php";
?>

<!-- FONT -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }
a { color: inherit; text-decoration: none; }

.search-page {
  width: 100%;
  background: #fff;
  padding: 18px 36px;
  font-family: 'Quicksand', sans-serif;
  color: #222;
}

.search-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 18px;
  flex-wrap: wrap;
  gap: 12px;
}

.search-header .title-block {
  display: flex;
  flex-direction: column;
}

.search-title {
  font-size: 24px;
  font-weight: 700;
  color: #111;
}

.search-count {
  font-size: 13px;
  color: #777;
  margin-top: 4px;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 20px;
}
@media (max-width: 1400px) { .product-grid { grid-template-columns: repeat(4, 1fr); } }
@media (max-width: 1100px) { .product-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 768px)  { .product-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 420px)  { .product-grid { grid-template-columns: 1fr; } }

.product-card {
  background: #fff;
  border: 1px solid #f0f0f0;
  border-radius: 8px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  position: relative;
  transition: box-shadow .18s ease, transform .18s ease;
  min-height: 360px;
}

.product-card:hover {
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
  transform: translateY(-4px);
}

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
  background: #333;
}

.pagination-wrap {
  margin-top: 22px;
  display:flex;
  justify-content:center;
  gap:6px;
}

.pag-item {
  padding: 8px 12px;
  border-radius: 6px;
  border: 1px solid #ddd;
  font-size: 14px;
  cursor: pointer;
}

.add-cart-btn i {
  font-size: 14px;
}

.pag-item:hover { background: #111; color: #fff; border-color: #111; }
</style>

<div class="search-page">
  <div class="search-header">
    <div class="title-block">
      <div class="search-title">KẾT QUẢ TÌM KIẾM</div>
      <div class="search-count">
        <?php echo isset($numPage) && isset($data) ? count($data) : 0; ?> sản phẩm được tìm thấy
      </div>
    </div>
  </div>

  <?php if (!empty($data)): ?>
  <div class="product-grid">
    <?php foreach ($data as $rows): ?>
      <div class="product-card">
        <?php if (isset($rows->discount) && $rows->discount > 0): ?>
          <div class="badge">-<?php echo $rows->discount; ?>%</div>
        <?php endif; ?>

        <div class="image-wrap">
          <a href="index.php?controller=products&action=detail&id=<?php echo $rows->id; ?>">
            <img src="assets/upload/products/<?php echo $rows->photo; ?>" alt="<?php echo htmlspecialchars($rows->name); ?>">
          </a>
        </div>

        <div class="info">
          <div class="name">
            <a href="index.php?controller=products&action=detail&id=<?php echo $rows->id; ?>">
              <?php echo htmlspecialchars($rows->name); ?>
            </a>
          </div>

          <div class="price-row">
            <div class="price-new">
              <?php echo number_format($rows->price - ($rows->price * $rows->discount) / 100); ?>₫
            </div>
            <?php if ($rows->discount > 0): ?>
              <div class="price-old"><?php echo number_format($rows->price); ?>₫</div>
            <?php endif; ?>
          </div>

          <div class="action-row">
            <a class="add-cart-btn" href="index.php?controller=cart&action=create&id=<?php echo $rows->id; ?>">
              <i class="fa fa-cart-plus"></i> Thêm vào giỏ
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php else: ?>
    <p style="padding:30px;text-align:center;">Không tìm thấy sản phẩm nào phù hợp.</p>
  <?php endif; ?>

  <!-- PHÂN TRANG -->
  <?php if (isset($numPage) && $numPage > 1): ?>
    <div class="pagination-wrap">
      <div class="pag-item">Trang</div>
      <?php for ($i = 1; $i <= $numPage; $i++): ?>
        <a class="pag-item" href="index.php?controller=search&page=<?php echo $i; ?>">
          <?php echo $i; ?>
        </a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
