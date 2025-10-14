<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<?php
// --- Safety defaults ---
if (!isset($comments) || (!is_array($comments) && !($comments instanceof Countable))) {
    $comments = [];
}

// 🔹 Lọc chỉ lấy bình luận đang hiển thị
$comments = array_filter($comments, function($c) {
    // Lấy giá trị visible, ép về chuỗi và cắt khoảng trắng
    $visible = null;

    if (is_object($c)) {
        $visible = property_exists($c, 'visible') ? trim((string)$c->visible) : null;
    } elseif (is_array($c)) {
        $visible = isset($c['visible']) ? trim((string)$c['visible']) : null;
    }

    // Nếu có cột visible => chỉ hiển thị khi nó là '1' hoặc 1 (chuỗi hoặc số)
    if ($visible !== null) {
        return $visible === '1' || $visible === 1;
    }

    // Nếu không có cột visible => cho hiển thị
    return true;
});

// 🔹 Nếu controller chưa truyền averageRating, tự tính lại từ $comments
if (!isset($averageRating)) {
    $sum = 0; $cnt = 0;
    foreach ($comments as $c) {
        $r = is_object($c) ? (int)($c->rating ?? 0) : (int)($c['rating'] ?? 0);
        if ($r > 0) { $sum += $r; $cnt++; }
    }
    $averageRating = $cnt ? ($sum / $cnt) : 0;
}

// 🔹 Nếu controller chưa truyền totalReviews, tính từ $comments (đã lọc)
if (!isset($totalReviews)) {
    $totalReviews = is_array($comments) || ($comments instanceof Countable) ? count($comments) : 0;
}

// 🔹 Nếu chưa có ratingCounts, tính lại
if (!isset($ratingCounts)) {
    $ratingCounts = [1=>0,2=>0,3=>0,4=>0,5=>0];
    foreach ($comments as $c) {
        $r = is_object($c) ? (int)($c->rating ?? 0) : (int)($c['rating'] ?? 0);
        if ($r >= 1 && $r <= 5) $ratingCounts[$r]++;
    }
}

// helper an toàn
function cv($item, $key, $default = '') {
    if (is_object($item)) return isset($item->$key) ? $item->$key : $default;
    if (is_array($item)) return isset($item[$key]) ? $item[$key] : $default;
    return $default;
}
?>

<div class="reviews-container">
    <div class="product-reviews">
    <!-- Tổng quan đánh giá -->
     <?php
        $fullStars = floor($averageRating);
        $halfStar  = ($averageRating - $fullStars >= 0.5) ? 1 : 0;
        $emptyStars = 5 - $fullStars - $halfStar;
    ?>
    <div class="review-summary">
    <div class="summary-left">
        <div class="average-rating">
            <span class="rating-point"><?php echo number_format((float)$averageRating, 1); ?></span>
            <span class="stars">
                <?php for ($i = 1; $i <= 5; $i++): 
                    $fill = min(max($averageRating - ($i-1), 0), 1) * 100;
                ?>
                    <span class="star-wrapper">
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star star-fill" style="width:<?php echo $fill; ?>%"></i>
                    </span>
                <?php endfor; ?>
            </span>
            <p><?php echo (int)$totalReviews; ?> người đã đánh giá</p>
        </div>
    </div>

    <div class="summary-right">
        <div class="rating-breakdown">
            <?php for($i = 5; $i >= 1; $i--): 
                $count = isset($ratingCounts[$i]) ? $ratingCounts[$i] : 0;
                $percent = $totalReviews > 0 ? round($count / $totalReviews * 100) : 0;
            ?>
                <div class="rating-row">
                    <span class="star-label"><?php echo $i; ?> <i class="fa fa-star"></i></span>
                    <div class="bar">
                        <div class="fill" style="width:<?php echo $percent; ?>%"></div>
                    </div>
                    <span class="percent"><?php echo $percent; ?>%</span>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

        <!-- Bộ lọc số sao -->
       <div class="rating-filters">
            <button class="btn-filter active" data-rating="0">
                Tất cả (<?php echo $totalReviews; ?>)
            </button>
            <?php for($i=5; $i>=1; $i--): ?>
                <button class="btn-filter" data-rating="<?php echo $i; ?>">
                    <?php echo $i; ?> sao (<?php echo isset($ratingCounts[$i]) ? $ratingCounts[$i] : 0; ?>)
                </button>
            <?php endfor; ?>
        </div>

    </div>

    <!-- Danh sách bình luận -->
    <div class="review-list">
        <?php if(!empty($comments)): ?>
            <?php foreach($comments as $comment): ?>
                <div class="review-item" data-rating="<?php echo (int)$comment->rating; ?>">
                    <div class="review-header">
                        <strong><?php echo htmlspecialchars($comment->customer_name); ?></strong>
                    </div>

                    <div class="review-meta">
                        <span class="rating-badge rating-<?php echo $comment->rating; ?>">
                            <?php echo $comment->rating; ?> ★ 
                        </span>
                        <span class="separator"> | </span>
                        <span class="review-date">
                            <?php echo date("Y-m-d, H:i", strtotime($comment->created_at)); ?>
                        </span>
                    </div>

                    <div class="review-product">
                        <?php echo htmlspecialchars($comment->product_name ?? $record->name ?? ''); ?>
                    </div>

                    <div class="review-content">
                        <p><?php echo nl2br(htmlspecialchars($comment->comment)); ?></p>
                    </div>

                    <?php if(!empty($comment->admin_reply)): ?>
                        <div class="admin-reply-box">
                            <div class="admin-reply-content">
                                <div class="admin-reply-header">
                                    <strong class="admin-name">AB Beauty World</strong>
                                    <span class="reply-label">Chính thức</span>
                                </div>
                                <p class="admin-reply-text">
                                    <?php echo nl2br(htmlspecialchars($comment->admin_reply)); ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Chưa có đánh giá nào cho sản phẩm này.</p>
        <?php endif; ?>
    </div>

    <!-- Form viết đánh giá -->
    <button id="btn-show-review" class="btn-submit" type="button">Viết đánh giá</button>

    <div class="review-form" id="review-form" style="display:none; margin-top:15px;">
        <h4>Chia sẻ nhận xét của bạn về sản phẩm này</h4>
        <form method="post" action="index.php?controller=products&action=addComment">
            <input type="hidden" name="product_id" value="<?php echo $record->id; ?>">

            <div class="form-group rating-stars">
                <label>Đánh giá sao:</label>
                <div class="stars" id="star-select">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <i class="fa fa-star-o" data-value="<?php echo $i; ?>"></i>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="rating" id="rating-value" value="0" required>
            </div>

            <div class="form-group">
                <label>Bình luận của bạn:</label>
                <textarea name="comment" required></textarea>
            </div>
            <button type="submit" class="btn-submit">Gửi đánh giá</button>
        </form>
    </div>
</div>
<br>
</div>

<!-- Giữ nguyên phần CSS + JS cũ -->




<style>
.reviews-container {
    max-width: 800px;   /* Giới hạn chiều rộng */
    margin: 0 auto;     /* Căn giữa */
    padding: 20px;
    background: #fff;   /* Nền trắng nổi bật */
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.product-reviews { font-family: 'Quicksand', sans-serif; margin-top:20px; padding-bottom: 20px; }
.review-summary { border-bottom:1px solid #ddd; padding-bottom:15px; margin-bottom:20px; }
.average-rating { font-size:24px; }
.rating-point {
    font-size: 46px;
    color: #f6a623;
    font-weight: bold;
    display: block;
    line-height: 1;
}
/* Ngôi sao đầy (có rating) */
.fa-star {
    color: #f6a623; /* vàng */
}

/* Ngôi sao rỗng */
.fa-star-o {
    color: #ccc; /* xám nhạt */
}
.review-item .fa-star {
    color: #f6a623;
}
.review-item .fa-star-o {
    color: #ccc;
}
/* Bộ lọc sao */
.rating-filters {
    margin: 15px 0;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.btn-filter {
    padding: 6px 14px;
    border: 1px solid #ddd;
    border-radius: 20px;
    background: #fff;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.25s ease;
}

.btn-filter:hover {
    border-color: #1f1f1fff;
    color: #000000ff;
}

.btn-filter.active {
    background: #1f1f1fff;
    color: #fff;
    border-color: #1f1f1fff;
    box-shadow: 0 2px 6px rgba(255, 102, 0, 0.3);
}

/* Nút Viết đánh giá */
#btn-show-review,
.review-form .btn-submit {
    display: inline-block;
    background: #000000ff;
    color: #fff;
    border: none;
    border-radius: 6px; /* Bo nhẹ, không còn dạng viên thuốc */
    padding: 10px 20px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s ease;
}

#btn-show-review:hover,
.review-form .btn-submit:hover {
    background: #F8E21C;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(255, 102, 0, 0.3);
}


.review-item { border-bottom:1px solid #eee; padding:10px 0; }
.review-header strong {
    font-size: 16px;
    display: block;
    margin-bottom: 4px;
}
.review-meta {
    font-size: 13px;
    color: #555;
    margin-bottom: 4px;
}
.review-product {
    margin-bottom: 6px;
    color: #555;
}
.review-content {
    margin: 8px 0;
}
.review-date { color:#888; font-size:12px; margin-left:auto; }
.review-reply { background:#f9f9f9; border-left:3px solid #f60; padding:10px; margin-top:5px; }
.review-form textarea { width:100%; height:100px; padding:8px; }
.btn-submit { background:black; color:#fff; border:none; padding:8px 15px; margin-top:10px; cursor:pointer; padding-bottom: 20px; }
.rating-stars .fa-star,
.rating-stars .fa-star-o {
    font-size: 24px;
    cursor: pointer;
    color: #f6a623;
    transition: color 0.2s;
}

.rating-stars .fa-star.selected,
.rating-stars .fa-star-o.selected {
    color: #f6a623; /* vàng khi chọn */
}

.rating-stars .fa-star.hovered,
.rating-stars .fa-star-o.hovered {
    color: #ffcc33; /* vàng nhạt khi hover */
}
.star-wrapper {
    position: relative;
    display: inline-block;
    font-size: 24px;
    width: 1em;
    height: 1em;
    line-height: 1em;
}

/* sao rỗng */
.star-wrapper .fa-star-o {
    color: #f6a623;
    position: absolute;
    top: 0;
    left: 0;
}

/* sao vàng (được cắt theo % width) */
.star-wrapper .star-fill {
    color: #f6a623;
    position: absolute;
    top: 0;
    left: 0;
    width: 0; /* sẽ set bằng inline style PHP */
    overflow: hidden;
    white-space: nowrap;
}

.rating-badge {
    display: inline-block;
    background: #ff6600; /* cam */
    color: #fff;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: bold;
    width: 30px;
    text-align: center;
}

.rating-badge.rating-5 { background: #F8E21C; } /* Rất hài lòng */
.rating-badge.rating-4 { background: #F8E21C; } /* Hài lòng */
.rating-badge.rating-3 { background: #F8E21C; } /* Bình thường */
.rating-badge.rating-2 { background: #F8E21C; } /* Chưa tốt */
.rating-badge.rating-1 { background: #F8E21C; } /* Tệ */

.rating-breakdown {
    margin-top: 10px;
    max-width: 400px;
}

.rating-row {
    display: flex;
    align-items: center;
    margin: 6px 0;
    font-size: 14px;
    color: #333;
}

.star-label {
    width: 40px;
    text-align: right;
    margin-right: 6px;
    font-weight: 500;
}

.bar {
    flex: 1;
    background: #eee;
    height: 10px;
    border-radius: 10px;
    overflow: hidden;
    margin: 0 6px;
}

.bar .fill {
    height: 100%;
    background: #ff9900; /* cam nổi bật */
    border-radius: 10px;
    transition: width 0.3s ease;
}

.percent {
    width: 40px;
    text-align: left;
    font-weight: 500;
}
.review-summary {
    display: flex;
    gap: 40px; /* khoảng cách giữa 2 cột */
    align-items: center;
}

/* Bên trái */
.summary-left {
    flex: 0 0 200px; /* cố định chiều rộng */
    text-align: center;
}

.average-rating .rating-point {
    font-size: 46px;
    color: #f6a623;
    font-weight: bold;
    line-height: 1;
}
.average-rating .stars {
    display: block;
    margin: 8px 0;
}
.average-rating p {
    font-size: 14px;
    margin: 0;
    color: #666;
}

/* Bên phải */
.summary-right {
    padding-left: 40px;
    flex: 1;
}
.rating-breakdown {
    max-width: 400px;
}

/* --- Giao diện phản hồi của Admin --- */
.admin-reply-box {
    display: flex;
    align-items: flex-start;
    background: #fdfdfd;
    border: 1px solid #eee;
    border-left: 4px solid #F8E21C;
    border-radius: 8px;
    padding: 12px 14px;
    margin-top: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    animation: fadeIn 0.4s ease;
}

.admin-avatar {
    width: 40px;
    height: 40px;
    background: #000;
    color: #fff;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 18px;
    margin-right: 12px;
}

.admin-reply-content {
    flex: 1;
}

.admin-reply-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 4px;
}

.admin-name {
    color: #000;
    font-weight: 600;
}

.reply-label {
    background: #F8E21C;
    color: #000;
    font-size: 12px;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.admin-reply-text {
    margin: 0;
    font-size: 14px;
    color: #333;
    line-height: 1.5;
}

/* hiệu ứng mượt khi hiện ra */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}



</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // --- Toggle form ---
    const btnShow = document.getElementById('btn-show-review');
    const formWrap = document.getElementById('review-form');
    if (btnShow && formWrap) {
        btnShow.addEventListener('click', function() {
            formWrap.style.display = 'block';
            btnShow.style.display = 'none';
        });
    }

    // --- Rating stars ---
    const stars = document.querySelectorAll('#star-select i');
    const ratingInput = document.getElementById('rating-value');

    function highlightStars(count) {
        stars.forEach(star => {
            const value = parseInt(star.getAttribute('data-value'));
            if (value <= count) {
                star.classList.remove('fa-star-o');
                star.classList.add('fa-star', 'selected');
            } else {
                star.classList.remove('fa-star', 'selected');
                star.classList.add('fa-star-o');
            }
        });
    }

    stars.forEach(star => {
        // Hover preview
        star.addEventListener('mouseover', function() {
            let value = parseInt(this.getAttribute('data-value'));
            highlightStars(value);
        });
        // Reset khi rời chuột
        star.addEventListener('mouseout', function() {
            let current = parseInt(ratingInput.value);
            highlightStars(current);
        });
        // Click để chọn
        star.addEventListener('click', function() {
            let value = parseInt(this.getAttribute('data-value'));
            ratingInput.value = value;
            highlightStars(value);
        });
    });

    // --- Ngăn submit nếu chưa chọn sao ---
    const reviewForm = formWrap ? formWrap.querySelector("form") : null;
    if (reviewForm) {
        reviewForm.addEventListener("submit", function(e){
            if (parseInt(ratingInput.value) === 0) {
                e.preventDefault();
                alert("Vui lòng chọn số sao trước khi gửi đánh giá!");
            }
        });
    }
        const filterButtons = document.querySelectorAll(".btn-filter");
    const reviews = document.querySelectorAll(".review-item");

    filterButtons.forEach(btn => {
        btn.addEventListener("click", function() {
            // Bỏ active cũ, thêm active mới
            filterButtons.forEach(b => b.classList.remove("active"));
            this.classList.add("active");

            const rating = parseInt(this.getAttribute("data-rating"));

            reviews.forEach(item => {
                const itemRating = parseInt(item.getAttribute("data-rating"));
                if (rating === 0 || itemRating === rating) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });
        });
    });
});
</script>


