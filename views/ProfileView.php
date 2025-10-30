<?php
// View: Profile Page
// Biến $user được truyền từ Controller
?>
<?php
// load LayoutTrangMoi.php
$this->layoutPath = "LayoutTTrong.php";
?>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        font-family: "Quicksand", sans-serif;
        background: linear-gradient(145deg, #fffde7, #fafafa);
        margin: 0;
        padding: 0;
    }

    .profile-container {
        max-width: 760px;
        margin: 70px auto;
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        position: relative;
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .profile-header {
        background: linear-gradient(135deg, #f8e21c, #fdf59a);
        color: #2c2c2c;
        text-align: center;
        padding: 60px 20px 100px;
        font-weight: 700;
        font-size: 26px;
        position: relative;
    }

    .avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 5px solid #fff;
        object-fit: cover;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        background-color: #fff;
    }

    .profile-body {
        padding: 100px 45px 60px;
    }

    .profile-info {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 10px;
        align-items: center;
        transition: all 0.25s ease;
    }

    .info-item:hover {
        background: #fffcea;
        border-radius: 8px;
        padding: 10px 15px;
    }

    .info-item label {
        font-weight: 600;
        color: #333;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-item label i {
        color: #333;
        font-size: 16px;
    }

    .info-item span {
        color: #555;
        font-size: 15px;
        text-align: right;
    }

    .profile-actions {
        text-align: right;
        margin-top: 45px;
    }

    .btn-edit,
    .btn-logout {
        padding: 10px 26px;
        border-radius: 50px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 15px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-edit {
        background-color: #f8e21c;
        color: #2c2c2c;
    }

    .btn-edit:hover {
        background-color: #e7d31a;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(248, 226, 28, 0.3);
    }

    .btn-logout {
        background-color: #2c2c2c;
        color: #fff;
        margin-left: 12px;
    }

    .btn-logout:hover {
        background-color: #444;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    @media (max-width: 650px) {
        .profile-container {
            margin: 40px 15px;
        }

        .profile-body {
            padding: 80px 25px;
        }

        .info-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

        .profile-header {
            font-size: 22px;
            padding: 50px 10px 80px;
        }

        .info-item span {
            text-align: left;
        }

        .btn-edit,
        .btn-logout {
            width: 100%;
            justify-content: center;
            margin: 6px 0;
        }
    }

    .profile-avatar-wrapper {
        position: absolute;
        bottom: -90px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .profile-name {
        margin-top: 12px;
        font-size: 20px;
        font-weight: 600;
        color: #2c2c2c;
    }
</style>

<div class="profile-container">
    <div class="profile-header">
        Thông Tin Tài Khoản
        <div class="profile-avatar-wrapper">
            <img
                src="<?= htmlspecialchars($user->avatar ?? 'public/upload/avatar-default.png') ?>"
                alt="Avatar"
                class="avatar"
                onerror="this.src='public/upload/avatar-default.png'">
            <div class="profile-name">
                <?= htmlspecialchars($user->name ?? '') ?>
            </div>
        </div>
    </div>

    <div class="profile-body">
        <div class="profile-info">
            <div class="info-item">
                <label><i class="fa-solid fa-envelope"></i> Email:</label>
                <span><?= htmlspecialchars($user->email ?? '') ?></span>
            </div>
            <!-- Thông tin Họ và Tên -->
            <div class="info-item">
                <label><i class="fa-solid fa-user"></i> Họ và tên:</label>
                <span><?= htmlspecialchars($user->name ?? 'Chưa cập nhật') ?></span>
            </div>
            <div class="info-item">
                <label><i class="fa-solid fa-location-dot"></i> Địa chỉ:</label>
                <span><?= htmlspecialchars($user->address ?? '') ?></span>
            </div>
            <div class="info-item">
                <label><i class="fa-solid fa-phone"></i> Số điện thoại:</label>
                <span><?= htmlspecialchars($user->phone ?? '') ?></span>
            </div>

        </div>

        <div class="profile-actions">
            <a href="index.php?controller=account&action=edit">
                <button class="btn-edit">
                    <i class="fa-solid fa-pen-to-square"></i>Chỉnh sửa thông tin
                </button>
            </a>

        </div>
    </div>
</div>