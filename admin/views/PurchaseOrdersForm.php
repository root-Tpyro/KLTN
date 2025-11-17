<?php  
$this->layoutPath = "Layout.php";
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
  --primary: #F8E21C;
  --primary-hover: #e0cb12;
  --danger: #ef4444;
  --danger-hover: #dc2626;
  --border: #E5E7EB;
  --radius: 10px;
  --transition: all 0.25s ease;
}
body { font-family: "Quicksand", sans-serif; }
.panel {
  background:#fff; border:1px solid var(--border);
  border-radius:var(--radius); box-shadow:0 4px 10px rgba(0,0,0,0.05);
  margin-top:20px;
}
.panel-heading { background:var(--primary); padding:14px 20px; font-weight:700; color:#111; }
.panel-body { padding:24px; }
.row { display:flex; margin-bottom:18px; align-items:center; flex-wrap:wrap; }
.col-md-2 { flex:0 0 160px; font-weight:600; }
.col-md-10 { flex:1; }

.form-control, select, input, textarea {
  width:100%; padding:10px; border:1px solid var(--border);
  border-radius:var(--radius); transition:var(--transition);
}
.form-control:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(248,226,28,0.3); outline:none; }

.btn-primary, .btn-back, .btn-add-row, .btn-remove {
  display:inline-flex; align-items:center; justify-content:center;
  padding:10px 18px; border-radius:var(--radius); font-weight:600;
  cursor:pointer; text-decoration:none; transition:var(--transition);
}
.btn-primary { background:var(--primary); color:#111; border:none; }
.btn-primary:hover { background:var(--primary-hover); transform:translateY(-1px); }
.btn-back { background:var(--danger); color:#fff; border:none; }
.btn-back:hover { background:var(--danger-hover); transform:translateY(-1px); }
.btn-add-row {
  background:#10B981; color:#fff; margin-top:10px; border:none;
}
.btn-add-row:hover { background:#059669; }
.btn-remove {
  background:var(--danger); color:#fff; border:none;
}
.btn-remove:hover { background:var(--danger-hover); }

.table {
  width:100%; border-collapse: collapse; margin-top:10px;
}
.table th, .table td {
  border:1px solid var(--border); padding:10px; text-align:center;
}
.table th { background:var(--primary); color:#111; }
.total-sum { font-weight:700; text-align:right; margin-top:20px; font-size:18px; }
</style>

<div class="col-md-12">
  <div class="panel">
    <div class="panel-heading">
      <i class="fa fa-clipboard-list"></i> 
      <?php echo isset($record) ? 'Cập nhật Phiếu Nhập' : 'Thêm Phiếu Nhập'; ?>
    </div>

    <div class="panel-body">
      <form method="post" action="<?php echo $action; ?>">

        <!-- Nhà cung cấp -->
        <div class="row">
          <div class="col-md-2">Nhà cung cấp</div>
          <div class="col-md-10">
            <select name="supplier_id" id="supplierSelect" class="form-control" required style="max-width:300px;">
              <option value="">-- Chọn nhà cung cấp --</option>
              <?php foreach($suppliers as $s): ?>
                <option value="<?php echo $s->id; ?>">
                  <?php echo $s->supplier_name; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- Bảng nhập sản phẩm -->
        <h4><i class="fa fa-box"></i> Danh sách sản phẩm</h4>
        <table class="table" id="productTable">
          <thead>
            <tr>
              <th style="width:40%;">Sản phẩm</th>
              <th style="width:15%;">Số lượng</th>
              <th style="width:20%;">Giá nhập (import_price)</th>
              <th style="width:20%;">Thành tiền</th>
              <th style="width:5%;"></th>
            </tr>
          </thead>
          <tbody id="productBody">
            <tr>
              <td>
                <select name="products[0][product_id]" class="form-control supplier-product" required onchange="updateProductPrice(this)">
                  <option value="">-- Chọn nhà cung cấp trước --</option>
                </select>
              </td>
              <td><input type="number" name="products[0][quantity]" class="form-control" min="1" value="1" onchange="updateRowTotal(this)"></td>
              <td><input type="number" name="products[0][unit_price]" class="form-control" readonly style="background:#f9f9f9;" value="0"></td>
              <td><input type="text" class="form-control total_display" readonly value="0"></td>
              <td><button type="button" class="btn-remove" onclick="removeRow(this)"><i class="fa fa-trash"></i></button></td>
            </tr>
          </tbody>
        </table>

        <button type="button" class="btn-add-row" onclick="addRow()"><i class="fa fa-plus"></i> Thêm sản phẩm</button>

        <!-- Tổng cộng -->
        <div class="total-sum">Tổng tiền: <span id="grandTotal">0</span> ₫</div>

        <!-- Ghi chú -->
        <div class="row" style="margin-top:20px;">
          <div class="col-md-2">Ghi chú</div>
          <div class="col-md-10">
            <textarea name="notes" class="form-control" rows="3"></textarea>
          </div>
        </div>

        <!-- Thanh toán -->
        <div class="row">
          <div class="col-md-2">Trạng thái thanh toán</div>
          <div class="col-md-10">
            <select name="payment_status" class="form-control" style="max-width:250px;">
              <option value="Chưa thanh toán">Chưa thanh toán</option>
              <option value="Đã thanh toán">Đã thanh toán</option>
            </select>
          </div>
        </div>

        <!-- Nút -->
        <div class="row" style="margin-top:25px;">
          <div class="col-md-2"></div>
          <div class="col-md-10" style="display:flex; gap:10px;">
            <a href="javascript:history.back()" class="btn-back"><i class="fa fa-arrow-left"></i> Quay lại</a>
            <button type="submit" class="btn-primary"><i class="fa fa-save"></i> Lưu phiếu nhập</button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>

<script>
let productIndex = 1;

// Thêm dòng sản phẩm mới
function addRow() {
  const tbody = document.getElementById("productBody");
  const newRow = document.createElement("tr");
  newRow.innerHTML = `
    <td>
      <select name="products[${productIndex}][product_id]" class="form-control supplier-product" required onchange="updateProductPrice(this)">
        <option value="">-- Chọn sản phẩm --</option>
      </select>
    </td>
    <td><input type="number" name="products[${productIndex}][quantity]" class="form-control" min="1" value="1" onchange="updateRowTotal(this)"></td>
    <td><input type="number" name="products[${productIndex}][unit_price]" class="form-control" readonly style="background:#f9f9f9;" value="0"></td>
    <td><input type="text" class="form-control total_display" readonly value="0"></td>
    <td><button type="button" class="btn-remove" onclick="removeRow(this)"><i class="fa fa-trash"></i></button></td>
  `;
  tbody.appendChild(newRow);
  productIndex++;
  updateProductsBySupplier(newRow.querySelector("select"));
  updateGrandTotal();
}

// Xóa dòng sản phẩm
function removeRow(btn) {
  btn.closest("tr").remove();
  updateGrandTotal();
}

// Cập nhật thành tiền dòng
function updateRowTotal(input) {
  const row = input.closest("tr");
  const qty = parseFloat(row.querySelector('input[name*="[quantity]"]').value) || 0;
  const price = parseFloat(row.querySelector('input[name*="[unit_price]"]').value) || 0;
  const total = qty * price;
  row.querySelector(".total_display").value = total.toLocaleString("vi-VN");
  updateGrandTotal();
}

// Cập nhật tổng cộng
function updateGrandTotal() {
  let grand = 0;
  document.querySelectorAll("#productBody tr").forEach(row => {
    const qty = parseFloat(row.querySelector('input[name*="[quantity]"]').value) || 0;
    const price = parseFloat(row.querySelector('input[name*="[unit_price]"]').value) || 0;
    grand += qty * price;
  });
  document.getElementById("grandTotal").innerText = grand.toLocaleString("vi-VN");
}

// Lấy danh sách sản phẩm theo nhà cung cấp
async function updateProductsBySupplier(targetSelect = null) {
  const supplierId = document.getElementById("supplierSelect").value;
  if (!supplierId) return;

  const res = await fetch(`index.php?controller=purchaseorders&action=getProductsBySupplier&supplier_id=${supplierId}`);
  const products = await res.json();

  const fillSelect = sel => {
    const currentValue = sel.value;
    sel.innerHTML = '<option value="">-- Chọn sản phẩm --</option>';
    products.forEach(p => {
      const opt = document.createElement("option");
      opt.value = p.id;
      opt.textContent = p.name;
      opt.dataset.import_price = p.import_price; // lấy từ DB
      sel.appendChild(opt);
    });
    sel.value = currentValue; // giữ lại lựa chọn cũ
  };

  if (targetSelect) fillSelect(targetSelect);
  else document.querySelectorAll(".supplier-product").forEach(fillSelect);
}

// Khi chọn sản phẩm → tự gán giá nhập
function updateProductPrice(selectEl) {
  const selectedOpt = selectEl.options[selectEl.selectedIndex];
  const importPrice = parseFloat(selectedOpt.dataset.import_price || 0);
  const row = selectEl.closest("tr");
  const priceInput = row.querySelector('input[name*="[unit_price]"]');
  priceInput.value = importPrice;
  updateRowTotal(priceInput);
}

// Khi đổi nhà cung cấp → load sản phẩm
document.getElementById("supplierSelect").addEventListener("change", () => updateProductsBySupplier());
</script>
