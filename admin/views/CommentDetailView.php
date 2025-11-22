<?php  
$this->layoutPath = "Layout.php";
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
  --primary: #F8E21C;
  --primary-hover: #e0cb12;
  --danger: #ef4444;
  --border: #E5E7EB;
  --radius: 10px;
  --transition: all 0.25s ease;
  --bg: #F9FAFB;
}
body { font-family: "Quicksand", sans-serif; background: var(--bg); }

.panel {
  background:#fff; border:1px solid var(--border);
  border-radius:var(--radius); box-shadow:0 4px 10px rgba(0,0,0,0.05);
  margin-top:20px; padding-bottom: 20px;
}
.panel-heading {
  background:var(--primary); padding:14px 20px;
  font-weight:700; color:#111; font-size:18px;
  border-radius: var(--radius) var(--radius) 0 0;
  display:flex; align-items:center; justify-content:space-between;
}
.panel-body { padding:24px; display:flex; gap:20px; }

.left-col {
  flex: 0 0 300px;
  border-right:1px solid var(--border);
  padding-right:20px;
}
.right-col {
  flex:1;
}

.detail-row {
  display:flex; margin-bottom:14px;
  border-bottom:1px dashed var(--border);
  padding-bottom:10px;
}
.detail-label { flex:0 0 150px; font-weight:600; color:#374151; }
.detail-value { flex:1; color:#111; }

.comment-box {
  background:#F3F4F6;
  padding:15px;
  border-radius:var(--radius);
  border:1px solid var(--border);
  white-space:pre-line;
  margin-bottom:10px;
}

.reply-form { margin-top:15px; }
.reply-form textarea {
  width:100%; height:120px; padding:10px; border-radius:var(--radius); border:1px solid var(--border); resize:none;
  font-family:"Quicksand", sans-serif; font-size:14px;
}

.btn-back {
  display:inline-flex; align-items:center; gap:8px;
  background:var(--danger); /* màu đỏ */
  color:#fff; border:none;  
  padding:10px 18px; border-radius:var(--radius);
  font-weight:600; text-decoration:none;
  transition:var(--transition);
  cursor:pointer;
}
.btn-back:hover {
  background:#b91c1c; /* đỏ đậm khi hover */
  transform:translateY(-1px);
}

.btn-reply, .btn-send, .btn-view-product {
  display:inline-flex; align-items:center; gap:8px;
  background:#111; color:#fff; border:none;  
  padding:10px 18px; border-radius:var(--radius);
  font-weight:600; text-decoration:none;
  transition:var(--transition);
  cursor:pointer;
}
.btn-reply:hover, .btn-send:hover, .btn-view-product:hover { 
  background:#333; transform:translateY(-1px);  
}


.status-visible { color:#16A34A; font-weight:700; }
.status-hidden { color:#DC2626; font-weight:700; }

.star { color:#FBBF24; }
.star-empty { color:#E5E7EB; }

.product-photo { width:100%; border-radius:var(--radius); margin-bottom:15px; }
</style>

<div class="col-md-12">
  <div class="panel">
    <div class="panel-heading">
      <span><i class="fa fa-comment-dots"></i> Chi tiết bình luận #<?php echo $record->id; ?></span>
      <a href="index.php?controller=comments" class="btn-back"><i class="fa fa-arrow-left"></i> Quay lại</a>
    </div>

    <div class="panel-body">
<!-- Bên trái: Thông tin sản phẩm -->
<div class="left-col" style="display:flex; flex-direction:column; align-items:center; background:#F9FAFB; padding:15px; border-radius:10px; border:1px solid #E5E7EB; max-width:250px;">
    
    <!-- Ảnh sản phẩm -->
    <div style="width:150px; height:150px; margin-bottom:15px;">
        <?php if(!empty($record->photo) && file_exists("../assets/upload/products/".$record->photo)): ?>
            <img src="../assets/upload/products/<?php echo htmlspecialchars($record->photo); ?>" 
                 alt="<?php echo htmlspecialchars($record->product_name); ?>" 
                 style="width:150px; height:150px; object-fit:cover; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        <?php else: ?>
            <div style="width:150px; height:150px; background:#F3F4F6; display:flex; align-items:center; justify-content:center; border-radius:10px; color:#9CA3AF;">
                Chưa có ảnh
            </div>
        <?php endif; ?>
    </div>

    <!-- Tên sản phẩm -->
    <h4 style="text-align:center; font-size:16px; font-weight:600; margin-bottom:10px;"><?php echo htmlspecialchars($record->product_name ?? ''); ?></h4>

    <!-- Danh mục -->
    <div style="margin-bottom:5px; font-size:14px; color:#374151;">
        <strong>Danh mục:</strong> <?php echo htmlspecialchars($record->category_name ?? ''); ?>
    </div>

    <!-- Tổng bình luận -->
    <div style="margin-bottom:10px; font-size:14px; color:#374151;">
        <strong>Tổng bình luận:</strong> <?php echo $record->total_comments ?? 0; ?>
    </div>

    <!-- Nút Xem chi tiết -->
    <a href="../index.php?controller=products&action=detail&id=<?php echo $record->product_id; ?>" target="_blank"
      class="btn-view-product"
      style="display:inline-flex; align-items:center; gap:5px; padding:8px 12px; background:#111; color:#fff; font-size:14px; border-radius:8px; text-decoration:none; transition:all 0.25s;">
        <i class="fa fa-eye"></i> Xem chi tiết sản phẩm
    </a>

</div>


      <!-- Bên phải: Thông tin bình luận -->
      <div class="right-col">

        <!-- Thông tin khách hàng & ngày gửi -->
        <div class="detail-row">
          <div class="detail-label">Tên khách hàng:</div>
          <div class="detail-value"><?php echo htmlspecialchars($record->customer_name ?? ''); ?></div>
        </div>

        <div class="detail-row">
          <div class="detail-label">Ngày gửi:</div>
          <div class="detail-value"><?php echo !empty($record->created_at) ? date("d/m/Y H:i", strtotime($record->created_at)) : ''; ?></div>
        </div>

        <div class="detail-row">
          <div class="detail-label">Đánh giá:</div>
          <div class="detail-value">
            <?php 
              $rating = (int)($record->rating ?? 0); 
              for ($i = 1; $i <= 5; $i++): 
            ?>
              <i class="fa fa-star" style="color:<?php echo $i <= $rating ? '#FBBF24' : '#E5E7EB'; ?>;"></i>
            <?php endfor; ?>
          </div>
        </div>

        <div class="detail-row">
          <div class="detail-label">Trạng thái hiển thị:</div>
          <div class="detail-value">
            <?php if ($record->visible == 1): ?>
              <span class="status-visible"><i class="fa fa-eye"></i> Hiển thị</span>
            <?php else: ?>
              <span class="status-hidden"><i class="fa fa-eye-slash"></i> Ẩn</span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Nội dung bình luận -->
        <h4 style="margin-top:25px;"><i class="fa fa-comment"></i> Nội dung bình luận</h4>
        <div class="comment-box"><?php echo nl2br(htmlspecialchars($record->comment ?? '')); ?></div>

        <!-- Phản hồi admin -->
        <h4 style="margin-top:25px;"><i class="fa fa-reply"></i> Phản hồi của Admin</h4>
        <?php if (!empty($record->admin_reply)): ?>
          <div class="comment-box" style="background:#FFF4E5; border-color:#FCD34D;">
            <?php echo nl2br(htmlspecialchars($record->admin_reply ?? '')); ?>
          </div>
        <?php endif; ?>

        <!-- Nút hiển thị form phản hồi -->
        <button class="btn-reply" id="btnShowReply">Phản hồi</button>

        <!-- Form phản hồi (ẩn ban đầu) -->
        <form method="post" class="reply-form" id="replyForm" style="display:none;">
          <textarea name="admin_reply" placeholder="Nhập nội dung phản hồi..."><?php echo htmlspecialchars($record->admin_reply ?? ''); ?></textarea>
          <br>
          <button type="submit" class="btn-send">Gửi phản hồi</button>
        </form>

      </div>
    </div>
  </div>
</div>

<script>
  const btnShow = document.getElementById('btnShowReply');
  const form = document.getElementById('replyForm');
  btnShow.addEventListener('click', () => {
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
  });
</script>
