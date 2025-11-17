<?php 
$this->layoutPath = "LayoutTTrong.php";
?>

<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.news-page {
    font-family: 'Quicksand', sans-serif;
    max-width: 1200px;
    margin: 20px auto 50px;
    padding: 0 20px;
}

/* === Banner === */
.news-banner {
    width: 100%;
    height: 260px;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 35px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

.news-banner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .45s ease;
}

.news-banner:hover img {
    transform: scale(1.05);
}

/* === Title === */
.news-title {
    font-size: 28px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 30px;
    color: #222;
}

/* === News Grid === */
.news-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

@media(max-width:992px){
    .news-grid{
        grid-template-columns: repeat(2, 1fr);
    }
}
@media(max-width:600px){
    .news-grid{
        grid-template-columns: 1fr;
    }
}

/* === News Card === */
.news-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #eee;
    transition: all .25s ease;
    display: flex;
    flex-direction: column;
}

.news-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    transform: translateY(-3px);
}

.news-image {
    width: 100%;
    height: 180px;
    overflow: hidden;
    border-bottom: 1px solid #f1f1f1;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s ease;
}

.news-card:hover .news-image img {
    transform: scale(1.05);
}

.news-body {
    padding: 15px 18px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.news-body h3 {
    font-size: 17px;
    font-weight: 700;
    color: #222;
    line-height: 1.3;
}

.news-body h3 a {
    color: #222;
    text-decoration: none;
    transition: .2s ease;
}

.news-body h3 a:hover{
    color: #e53935;
}

.news-meta {
    font-size: 13px;
    color: #888;
}

.news-desc {
    font-size: 14px;
    color: #555;
    height: 42px;
    overflow: hidden;
    line-height: 1.4;
}

/* === Read More === */
.read-more {
    margin-top: auto;
}

.read-more a {
    display: inline-block;
    margin-top: 5px;
    color: #e53935;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
}

.read-more a:hover {
    text-decoration: underline;
}

/* === Pagination === */
.pagination {
    margin-top: 40px;
    display: flex;
    justify-content: center;
    gap: 8px;
}

.pagination a {
    padding: 8px 14px;
    border-radius: 6px;
    background: #f5f5f5;
    color: #333;
    text-decoration: none;
    border: 1px solid #ddd;
    transition: .2s ease;
}

.pagination a:hover {
    background: #000;
    color: #fff;
}

.pagination .active {
    background: #000;
    color: #fff;
}

</style>

<div class="news-page">

    <!-- Banner -->
    <div class="news-banner">
        <img src="assets\frontend\images\banner1.png" alt="">
    </div>

    <h2 class="news-title">TIN TỨC MỚI NHẤT</h2>

    <div class="news-grid">
        <?php foreach($data as $row): ?>
        <div class="news-card">

            <div class="news-image">
                <a href="index.php?controller=news&action=detail&id=<?php echo $row->id; ?>">
                    <img src="assets/upload/news/<?php echo $row->photo; ?>" alt="">
                </a>
            </div>

            <div class="news-body">
                <h3>
                    <a href="index.php?controller=news&action=detail&id=<?php echo $row->id; ?>">
                        <?php echo $row->name; ?>
                    </a>
                </h3>


                <div class="news-desc">
                    <?php echo mb_strimwidth(strip_tags($row->description), 0, 120, "..."); ?>
                </div>

                <div class="read-more">
                    <a href="index.php?controller=news&action=detail&id=<?php echo $row->id; ?>">Xem chi tiết →</a>
                </div>
            </div>

        </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="pagination">
        <?php for($i = 1; $i <= $numPage; $i++): ?>
            <a href="index.php?controller=news&p=<?php echo $i; ?>"
               class="<?php echo ($i == $p) ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
    </div>

</div>
