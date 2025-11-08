<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<?php
// load LayoutTrangMoi.php
$this->layoutPath = "LayoutTTrong.php";
?>
<style>
    body {
        font-family: "Quicksand", sans-serif;
        background-color: #fafafa;
        margin: 0;
        padding: 0;
    }

    .edit-container {
        max-width: 700px;
        margin: 60px auto;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .edit-header {
        background-color: #F8E21C;
        color: #2c2c2c;
        text-align: center;
        padding: 30px 20px;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .edit-header i {
        font-size: 26px;
    }

    .edit-body {
        padding: 40px;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    label {
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    input {
        width: 100%;
        padding: 12px 15px;
        border-radius: 10px;
        border: 1px solid #ddd;
        background-color: #fdfdfd;
        transition: 0.3s ease;
        font-size: 15px;
    }

    input:focus {
        outline: none;
        border-color: #F8E21C;
        box-shadow: 0 0 0 4px rgba(248, 226, 28, 0.2);
    }

    .form-actions {
        text-align: center;
        margin-top: 25px;
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn-save,
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        padding: 12px 25px;
        border-radius: 50px;
        border: none;
        transition: 0.3s ease;
        font-size: 15px;
    }

    .btn-save {
        background-color: #F8E21C;
        color: #2c2c2c;
    }

    .btn-save:hover {
        background-color: #e0ca15;
        transform: scale(1.05);
        cursor: pointer;
    }

    .btn-cancel {
        background-color: #2c2c2c;
        color: #fff;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background-color: #444;
        transform: scale(1.05);
        cursor: pointer;
    }

    @media (max-width: 600px) {
        .edit-body {
            padding: 25px;
        }

        .edit-header {
            font-size: 22px;
        }
    }
</style>

<div class="edit-container">
    <div class="edit-header">
        <i class="fa-solid fa-user-pen"></i> Cập Nhật Thông Tin Tài Khoản
    </div>

    <div class="edit-body">
        <form method="post" action="index.php?controller=account&action=editPost<?= isset($_GET['from']) ? '&from=' . $_GET['from'] : '' ?>">

            <div>
                <label><i class="fa-solid fa-signature"></i> Họ tên</label>
                <input type="text" name="name" required value="<?= htmlspecialchars($user->name ?? '') ?>">
            </div>

            <div>
                <label><i class="fa-solid fa-envelope"></i> Email</label>
                <input type="email" name="email" readonly value="<?= htmlspecialchars($user->email ?? '') ?>">
            </div>

            <div>
                <label><i class="fa-solid fa-location-dot"></i> Địa chỉ</label>
                <input type="text" name="address" value="<?= htmlspecialchars($user->address ?? '') ?>">
            </div>

            <div>
                <label><i class="fa-solid fa-phone"></i> Số điện thoại</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user->phone ?? '') ?>">
            </div>

            <div>
                <label><i class="fa-solid fa-lock"></i> Mật khẩu mới (nếu muốn đổi)</label>
                <input type="password" name="password" placeholder="Để trống nếu không muốn đổi">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi
                </button>
                <a href="<?= isset($_GET['from']) && $_GET['from'] === 'order'
                                ? 'index.php?controller=order'
                                : 'index.php?controller=account&action=profile' ?>" class="btn-cancel">

                    <i class="fa-solid fa-xmark"></i> Hủy
                </a>
            </div>
        </form>
    </div>
</div>