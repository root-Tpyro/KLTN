
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
$category_id = isset($_GET["category_id"]) && is_numeric($_GET["category_id"]) ? $_GET["category_id"] : 0;
?>

<!-- START: Styles -->
<style>
/* Reset nhỏ */
* { box-sizing: border-box; }
a { color: inherit; text-decoration: none; }

/* BODY / CONTAINER */
.collection-page {
  width: 100%;
  background: #fff;
  padding: 18px 36px;
  font-family:  'Quicksand', sans-serif;
  color: #222;
}

/* LAYOUT: 2 columns */
.collection-layout {
  display: grid;
  grid-template-columns: 300px 1fr; /* left sidebar 300px, right flexible */
  gap: 24px;
  align-items: start;
}

/* responsive: collapse sidebar under 1100px */
@media (max-width: 1100px) {
  .collection-layout {
    grid-template-columns: 1fr;
  }
}

/* SIDEBAR */
.filter-sidebar {
  background: #fff;
  border: 1px solid #eee;
  border-radius: 8px;
  padding: 14px;
  max-height: calc(100vh - 160px);
  overflow: auto;
  position: sticky;
  top: 90px;
}

/* filter heading */
.filter-title {
  font-size: 16px;
  font-weight: 700;
  margin-bottom: 10px;
  color: #333;
}

/* filter section (collapsible) */
.filter-section {
  border-top: 1px solid #f0f0f0;
  padding: 12px 0;
}

.filter-section:first-of-type { border-top: 0; padding-top: 0; }

.filter-section .section-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
  user-select: none;
}

.section-head h4 {
  font-size: 14px;
  font-weight: 600;
}

.section-head .caret {
  width: 18px;
  height: 18px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transform: rotate(0deg);
  transition: transform .18s ease;
  color: #777;
}

/* rotated when open */
.filter-section.open .section-head .caret { transform: rotate(180deg); }

/* section content */
.section-content {
  margin-top: 10px;
  transition: max-height .22s ease;
  overflow: hidden;
}

/* checkbox list */
.filter-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.filter-list li {
  margin-bottom: 10px;
  font-size: 14px;
  display: flex;
  align-items: center;
}

.filter-list input[type="checkbox"] {
  margin-right: 10px;
  width: 16px;
  height: 16px;
}

/* small subtle divider */
.filter-divider {
  height: 1px;
  background: #f5f5f5;
  margin: 12px 0;
}

/* RIGHT AREA */
.products-area {
  display: flex;
  flex-direction: column;
}

/* header: title + count + sort */
.products-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 18px;
  gap: 12px;
  flex-wrap: wrap;
}

.products-header .title-block {
  display: flex;
  flex-direction: column;
}

.category-title {
  font-size: 24px;
  font-weight: 700;
  color: #111;
}

.category-count {
  font-size: 13px;
  color: #777;
  margin-top: 4px;
}

.sort-box {
  display: flex;
  align-items: center;
  gap: 10px;
}

.sort-select {
  appearance: none;
  border: 1px solid #ddd;
  padding: 8px 12px;
  border-radius: 6px;
  background: #fff;
  font-size: 14px;
}

/* product grid: 5 columns desktop */
.product-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 20px;
}

@media (max-width: 1400px) {
  .product-grid { grid-template-columns: repeat(4, 1fr); }
}
@media (max-width: 1100px) {
  .product-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 768px) {
  .product-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 420px) {
  .product-grid { grid-template-columns: 1fr; }
}

/* card */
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

/* hover */
.product-card:hover {
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
  transform: translateY(-4px);
}

/* discount badge (red) */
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

/* brand label above name, muted */
.product-card .brand {
  display: block;
  text-align: center;
  font-size: 12px;
  color: #999;
  margin-top: 8px;
  text-transform: uppercase;
  letter-spacing: .6px;
}

/* image block */
.product-card .image-wrap {
  width: 100%;
  aspect-ratio: 3 / 4; /* Tỉ lệ dọc cho sản phẩm mỹ phẩm */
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
  object-fit: contain; /* Giữ nguyên tỉ lệ ảnh, không cắt */
  transition: transform .25s ease;
}


/* info */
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
  height: 40px;             /* two lines max */
  overflow: hidden;
  text-overflow: ellipsis;
  text-align: center;
}

/* price area */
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

/* actions row: cart button + icon circle */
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

/* small circular icon on right bottom like original */
.card-icon-circle {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 1px solid #eee;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

/* pagination */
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

.pag-item:hover { background: #111; color: #fff; border-color: #111; }

/* small helpers */
.center { text-align: center; }
.small-muted { font-size: 13px; color: #777; }

/* style scrollbars lightly for sidebar */
.filter-sidebar::-webkit-scrollbar { width: 8px; }
.filter-sidebar::-webkit-scrollbar-thumb { background: #eee; border-radius: 6px; }
body, button, input, select, textarea {
  font-family: 'Quicksand', sans-serif !important;
}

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
<!-- END: Styles -->

<!-- START: HTML -->
<div class="collection-page">
  <div class="collection-layout">

    <!-- LEFT: FILTER SIDEBAR -->
    <aside class="filter-sidebar">
      <div class="filter-title">BỘ LỌC</div>

      <!-- FILTER: SUBCATEGORY -->
        <div class="filter-divider"></div>
        <div class="filter-section open" data-section="subcategory">
          <div class="section-head">
            <h4>Danh mục</h4>
            <div class="caret">▾</div>
          </div>
          <div class="section-content" style="max-height:1000px;">
            <ul class="filter-list">
              <?php if (isset($subcategories) && count($subcategories) > 0): ?>
                <li>
                  <label>
                    <input type="radio" name="subcategoryFilter" value="0"
                      onchange="location.href='index.php?controller=products&action=categories&category_id=<?php echo $category_id; ?>'">
                    Tất cả
                  </label>
                </li>
                <?php foreach ($subcategories as $sub): ?>
                  <li>
                    <label>
                      <input type="radio" name="subcategoryFilter" value="<?php echo $sub->id; ?>"
                        onchange="location.href='index.php?controller=products&action=categories&category_id=<?php echo $category_id; ?>&subcategory_id=<?php echo $sub->id; ?>'">
                      <?php echo htmlspecialchars($sub->name); ?>
                    </label>
                  </li>
                <?php endforeach; ?>
              <?php else: ?>
                <li><span class="small-muted">Không có danh mục</span></li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      <!-- Toggleable section -->
      <div class="filter-divider"></div>

      <div class="filter-section open" data-section="price">
        <div class="section-head">
          <h4>Mức giá</h4>
          <div class="caret">▾</div>
        </div>
        <div class="section-content" style="max-height:1000px;">
          <ul class="filter-list">
            <li><label><input type="radio" name="priceRange" value="0-200000"> Dưới 200.000₫</label></li>
            <li><label><input type="radio" name="priceRange" value="200000-500000"> 200.000₫ - 500.000₫</label></li>
            <li><label><input type="radio" name="priceRange" value="500000-1000000"> 500.000₫ - 1.000.000₫</label></li>
            <li><label><input type="radio" name="priceRange" value="1000000-999999999"> Trên 1.000.000₫</label></li>
            <li><label><input type="radio" name="priceRange" value="all" checked> Tất cả</label></li>
          </ul>
        </div>
      </div>

          <!-- FILTER: BRAND -->
    <div class="filter-divider"></div>
    <div class="filter-section open" data-section="brand">
      <div class="section-head">
        <h4>Thương hiệu</h4>
        <div class="caret">▾</div>
      </div>
      <div class="section-content" style="max-height:1000px;">
        <ul class="filter-list">
         <?php
            // Lấy danh sách thương hiệu theo category
            $brands = $this->modelGetBrands($category_id);
            foreach ($brands as $b):
          ?>
            <li>
              <label>
                <input type="checkbox" name="brandFilter" value="<?php echo $b->id; ?>">
                <?php echo htmlspecialchars($b->name); ?>
              </label>
            </li>
          <?php endforeach; ?>

          <li>
            <label><input type="checkbox" name="brandFilter" value="all" checked> Tất cả</label>
          </li>

        </ul>
      </div>
    </div>



      <!-- You can add more sections here -->
      <div style="font-size:13px;color:#666;margin-top:8px;">Gợi ý: tích nhiều ô để lọc chi tiết hơn.</div>
    </aside>

    <!-- RIGHT: PRODUCTS -->
    <section class="products-area">

      <div class="products-header">
        <div class="title-block">
          <div class="category-title"><?php echo strtoupper($this->getCategory($category_id)); ?>.</div>
          <div class="category-count small-muted"><?php echo isset($totalProductCount) ? $totalProductCount : (isset($numRecord) ? $numRecord : count($data)); ?> sản phẩm</div>
        </div>

        <div class="sort-box">
          <label class="small-muted" style="margin-right:6px;">Sắp xếp</label>
          <select class="sort-select" onchange="location.href='index.php?controller=products&action=categories&category_id=<?php echo $category_id; ?>&order='+this.value;">
            <option value="0">Mặc định</option>
            <option value="priceAsc">Giá tăng dần</option>
            <option value="priceDesc">Giá giảm dần</option>
            <option value="nameAsc">A-Z</option>
            <option value="nameDesc">Z-A</option>
          </select>
        </div>
      </div>

      <div class="product-grid">
        <?php foreach ($data as $rows): ?>
          <div class="product-card" data-brand="<?php echo $rows->brand_id; ?>">
            <!-- discount badge -->
            <?php if (isset($rows->discount) && $rows->discount > 0): ?>
              <div class="badge">-<?php echo $rows->discount; ?>%</div>
            <?php endif; ?>

            <!-- image -->
            <div class="image-wrap">
              <a href="index.php?controller=products&action=detail&id=<?php echo $rows->id; ?>">
                <img src="assets/upload/products/<?php echo $rows->photo; ?>" alt="<?php echo htmlspecialchars($rows->name); ?>">
              </a>
            </div>

            <!-- brand (if available) -->
            <div class="brand center">
                <?php echo $rows->brand_name ?? ""; ?>
            </div>

            <!-- info -->
            <div class="info">
              <div class="name">
                <a href="index.php?controller=products&action=detail&id=<?php echo $rows->id; ?>"><?php echo htmlspecialchars($rows->name); ?></a>
              </div>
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


              <div class="price-row">
                <div class="price-new"><?php echo number_format($rows->price - ($rows->price * $rows->discount) / 100); ?>₫</div>
              </div>
              <div class="price-row">
                              <div class="price-old"><?php echo number_format($rows->price); ?>₫</div>
              </div>
              <div class="action-row">
                <a class="add-cart-btn" href="index.php?controller=cart&action=create&id=<?php echo $rows->id; ?>">
                  <span class="cart-icon">🛒</span>
                  THÊM VÀO GIỎ
                </a>

              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- pagination -->
      <div class="pagination-wrap">
        <div class="pag-item">Trang</div>
        <?php for ($i = 1; $i <= $numPage; $i++): ?>
          <a class="pag-item" href="index.php?controller=products&action=categories&category_id=<?php echo $category_id; ?>&p=<?php echo $i; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
      </div>

    </section>

  </div>
</div>
<!-- END: HTML -->

<!-- START: JS (collapse + mobile improvements) -->
<script>
/* ======================= COLLAPSE SECTIONS ======================= */
(function () {
  var sections = document.querySelectorAll('.filter-section');
  sections.forEach(function(section){
    var head = section.querySelector('.section-head');
    var content = section.querySelector('.section-content');
    if(!content) return;

    head.addEventListener('click', function(){
      var isOpen = section.classList.toggle('open');
      content.style.maxHeight = isOpen ? content.scrollHeight + 'px' : '0px';
    });

    // initialize
    if(section.classList.contains('open'))
      content.style.maxHeight = content.scrollHeight + 'px';
    else
      content.style.maxHeight = '0px';
  });

  // Lazy loading for images
  document.querySelectorAll('.image-wrap img').forEach(function(img){
    if('loading' in HTMLImageElement.prototype)
      img.setAttribute('loading','lazy');
  });
})();



/* ======================= FILTER ======================= */
const priceRadios   = document.querySelectorAll('input[name="priceRange"]');
const brandCheckbox = document.querySelectorAll('input[name="brandFilter"]');
const productCards  = document.querySelectorAll('.product-card');

/* Sự kiện */
priceRadios.forEach(r => r.addEventListener("change", filterProducts));
brandCheckbox.forEach(cb => cb.addEventListener("change", filterProducts));

/* Hàm lọc */
function filterProducts() {
  
  // --- 1. Price filtering ---
  const priceValue = document.querySelector('input[name="priceRange"]:checked')?.value;
  
  // --- 2. Brand filtering ---
  let selectedBrands = Array.from(
    document.querySelectorAll('input[name="brandFilter"]:checked')
  ).map(cb => cb.value);

  const isAllBrand = selectedBrands.includes("all");

  productCards.forEach(card => {
    
    // ---- GET DATA ----
    const brandId = card.getAttribute("data-brand");

    const priceText = card.querySelector('.price-new').textContent.replace(/[₫,.]/g,'');
    const price = parseInt(priceText) || 0;


    /* ----- CHECK PRICE ----- */
    let passPrice = false;
    if(priceValue === "all") {
      passPrice = true;
    } else {
      const [min, max] = priceValue.split("-").map(Number);
      if(price >= min && price <= max) passPrice = true;
    }


    /* ----- CHECK BRAND (BY ID) ----- */
    let passBrand = false;
    if(isAllBrand) {
      passBrand = true;
    } else {
      passBrand = selectedBrands.includes(brandId);
    }


    /* ----- APPLY FINAL FILTER ----- */
    if(passPrice && passBrand)
      card.style.display = "flex";
    else
      card.style.display = "none";
  });
}
</script>

<!-- END: JS -->
