<?php 
$this->layoutPath = "LayoutTTrong.php";
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Quicksand', sans-serif;
}

/* WRAPPER */
.news-detail-page {
    max-width: 1120px;
    margin: 30px auto 60px;
    padding: 0 20px;
}

/* Back link – giống AB */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: #f8f8f8;
    border-radius: 30px;
    font-size: 14px;
    color: #444;
    text-decoration: none;
    transition: .25s ease;
    margin-bottom: 20px;
}

.back-btn:hover {
    background: #000;
    color: #fff;
}

/* Title */
.news-title {
    font-size: 32px;
    font-weight: 700;
    color: #222;
    margin-bottom: 15px;
    line-height: 1.35;
}

/* Meta */
.detail-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
}

.detail-meta .date-badge {
    background: #eee;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    color: #555;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Thumbnail */
.news-cover {
    width: 100%;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 30px;
}

.news-cover img {
    width: 100%;
    height: auto;
    object-fit: cover;
    transition: transform .4s ease;
}

.news-cover:hover img {
    transform: scale(1.03);
}

/* Article Content */
.news-content {
    font-size: 17px;
    line-height: 1.75;
    color: #333;
}

.news-content img {
    width: 100%;
    border-radius: 12px;
    margin: 20px 0;
}

.news-content p {
    margin-bottom: 18px;
}

/* Related Section */
.related-box {
    margin-top: 50px;
}

.related-title {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 22px;
    text-transform: uppercase;
    color: #222;
}

/* Related items */
.related-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.related-item {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #eee;
    overflow: hidden;
    transition: .25s ease;
}

.related-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
}

.related-thumb img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.related-body {
    padding: 12px 14px;
}

.related-body h4 {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 6px;
}

.related-body h4 a {
    color: #222;
    text-decoration: none;
}

.related-body h4 a:hover {
    color: #e53935;
}

.related-date {
    font-size: 13px;
    color: #777;
}

@media(max-width:768px){
    .related-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media(max-width:560px){
    .related-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="news-detail-page">

    <!-- BACK -->
    <a href="index.php?controller=news" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i> Tin tức
    </a>

    <!-- TITLE -->
    <h1 class="news-title">
        <?= htmlspecialchars($record->name); ?>
    </h1>

    <!-- META -->
    <div class="detail-meta">
        <span class="date-badge">
            <i class="fa-regular fa-calendar"></i>
            <?= isset($record->created_at) ? date("d/m/Y", strtotime($record->created_at)) : "Chưa cập nhật"; ?>
        </span>
    </div>

    <!-- MAIN IMAGE -->
    <div class="news-cover">
        <img src="assets/upload/news/<?= $record->photo; ?>" alt="<?= htmlspecialchars($record->name); ?>">
    </div>

    <!-- CONTENT -->
    <div class="news-content">
        <?= $record->content; ?>
    </div>


    <!-- RELATED NEWS (nếu bạn thêm vào Controller) -->
    <?php if(isset($relatedNews) && count($relatedNews) > 0): ?>
    <div class="related-box">
        <h3 class="related-title">TIN LIÊN QUAN</h3>

        <div class="related-grid">
            <?php foreach($relatedNews as $n): ?>
            <div class="related-item">

                <div class="related-thumb">
                    <a href="index.php?controller=news&action=detail&id=<?= $n->id; ?>">
                        <img src="assets/upload/news/<?= $n->photo; ?>">
                    </a>
                </div>

                <div class="related-body">
                    <h4>
                        <a href="index.php?controller=news&action=detail&id=<?= $n->id; ?>">
                            <?= htmlspecialchars($n->name); ?>
                        </a>
                    </h4>

                    <div class="related-date">
                        <i class="fa-regular fa-calendar"></i>
                        <?= date("d/m/Y", strtotime($n->created_at)); ?>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>
