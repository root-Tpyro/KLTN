<?php
$toastMessage = $_SESSION['toast_message'] ?? null;
$toastType = $_SESSION['toast_type'] ?? null;

// Xoá để không lặp lại khi reload
unset($_SESSION['toast_message'], $_SESSION['toast_type']);
?>
<script>
    window.toastMessage = <?= json_encode($toastMessage) ?>;
    window.toastType = <?= json_encode($toastType) ?>; // có thể là 'success', 'error', 'warning', ...
</script>

<div id="toast-root"></div>
<script type="module" src="/KLTN/vite-project/dist/assets/index-DbYymmFw.js"></script>