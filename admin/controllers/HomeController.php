<?php
include "models/HomeModel.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class HomeController extends Controller
{
	use HomeModel;

	public function __construct()
	{
		$this->authentication();
	}

	// ==============================
	// DASHBOARD HIỂN THỊ CHÍNH
	// ==============================
	public function index()
	{
		$filterType = $_GET['filter_type'] ?? '';
		$year       = $_GET['year'] ?? date('Y');
		$month      = $_GET['month'] ?? '';
		$yearOnly   = $_GET['year_only'] ?? '';
		$selectedCategoryId = $_GET['category'] ?? null;

		$selectedYear = !empty($yearOnly) ? $yearOnly : $year;

		// ====== Tổng quan ======
		$totalOrders    = $this->getTotalOrdersByYear($selectedYear);
		$topCustomers   = $this->getTopCustomersByYear($selectedYear);
		$totalPosts     = $this->getTotalPosts();
		$totalProducts  = $this->getTotalProducts();
		$totalCustomers = $this->getTotalCustomers();

		if (empty($filterType)) {
			$filterType = 'default_year';
		}

		// ====== Thống kê lọc theo năm/tháng ======
		$filterData = $this->getFilteredStatistics(
			$filterType,
			$year,
			$month,
			$yearOnly
		);

		// ====== Gom dữ liệu category ======
		// ====== Gom dữ liệu category (biểu đồ tròn - không phụ thuộc danh mục chọn) ======
		$categorySales = [];
		if (!empty($filterData["category_sales"])) {
			foreach ($filterData["category_sales"] as $item) {
				$categorySales[$item->category_name] = (float)$item->total_revenue;
			}
		}

		// ====== Nếu có chọn danh mục thì lấy dữ liệu bán theo danh mục ======
		$productSales = [];
		if ($selectedCategoryId) {
			$productSales = $this->getProductSalesByCategory($selectedCategoryId);
		}

		// ====== Top sản phẩm ======
		$recordPerPage = 10;
		$topProducts = $this->getTopProducts($recordPerPage, $selectedYear);
		$numPages    = $this->getTopProductsTotalPage($recordPerPage);

		// ====== Danh mục sản phẩm ======
		$conn = Connection::getInstance();
		$categoriesQuery = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
		$categories = $categoriesQuery->fetchAll(PDO::FETCH_ASSOC);

		$this->loadView("HomeView.php", [
			"totalOrders"        => $totalOrders,
			"totalPosts"         => $totalPosts,
			"totalProducts"      => $totalProducts,
			"totalCustomers"     => $totalCustomers,
			"filterType"         => $filterType,
			"monthlyRevenue"     => $filterData["revenue"],
			"monthlyOrders"      => $filterData["orders"],
			"categorySales"      => $categorySales,
			"topCustomers"       => $topCustomers,
			"topProducts"        => $topProducts,
			"numPages"           => $numPages,
			"categories"         => $categories,
			"selectedCategoryId" => $selectedCategoryId,
			"productSales"       => $productSales, // 👈 thêm dòng này
		]);
	}



	// ==============================
	// XUẤT FILE EXCEL
	// ==============================
	public function exportExcel()
	{
		require_once __DIR__ . '/../../vendor/autoload.php';

		// ====== LẤY DỮ LIỆU ======
		$filterType = $_GET['filter_type'] ?? 'default_year'; // ✅ Sửa dòng này
		$year       = $_GET['year'] ?? date('Y');
		$month      = $_GET['month'] ?? '';
		$quarter    = $_GET['quarter'] ?? '';
		$yearOnly   = $_GET['year_only'] ?? '';
		$selectedYear = !empty($yearOnly) ? $yearOnly : $year;

		$totalOrders     = $this->getTotalOrdersByYear($selectedYear);
		$topCustomers    = $this->getTopCustomersByYear($selectedYear);
		$totalProducts   = $this->getTotalProducts();
		$totalCustomers  = $this->getTotalCustomers();

		$filterData = $this->getFilteredStatistics(
			$filterType,
			$year,
			$month,
			$yearOnly,
			$_GET['week_option'] ?? null,
			$_GET['from'] ?? null,
			$_GET['to'] ?? null
		);

		$categorySales = [];
		if (!empty($filterData["category_sales"])) {
			foreach ($filterData["category_sales"] as $item) {
				// nếu đã chọn danh mục thì chỉ lấy danh mục đó, còn không lấy tất cả
				if ($selectedCategoryId && $item->id != $selectedCategoryId) continue;
				$categorySales[$item->category_name] = (float)$item->total_revenue;
			}
		}

		$recordPerPage = 50;
		$topProducts = $this->getTopProducts($recordPerPage, $selectedYear);

		// ====== KHỞI TẠO FILE ======
		$spreadsheet = new Spreadsheet();
		$spreadsheet->getProperties()
			->setCreator("KLTN Dashboard")
			->setTitle("Báo cáo thống kê hệ thống")
			->setSubject("Export Dashboard Data");

		$mainColor = '4F81BD';
		$headerStyle = [
			'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
			'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
			'fill' => [
				'fillType' => Fill::FILL_SOLID,
				'startColor' => ['rgb' => $mainColor]
			]
		];
		$borderStyle = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => Border::BORDER_THIN,
					'color' => ['argb' => '888888']
				]
			]
		];

		// ==================== SHEET 1: TỔNG QUAN ====================
		$sheet1 = $spreadsheet->getActiveSheet();
		$sheet1->setTitle("Tổng quan");

		// ===== Tiêu đề lớn =====
		$sheet1->mergeCells('A1:C1');
		$sheet1->setCellValue('A1', "BÁO CÁO TỔNG QUAN NĂM $selectedYear");
		$sheet1->getStyle('A1')->getFont()->setSize(18)->setBold(true)->getColor()->setRGB('1F497D');
		$sheet1->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$sheet1->getRowDimension(1)->setRowHeight(30);

		// ===== Header cột =====
		$sheet1->fromArray(
			[['Chỉ tiêu', 'Giá trị', 'Ghi chú']],
			null,
			'A3'
		);
		$sheet1->getStyle('A3:C3')->applyFromArray([
			'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
			'fill' => [
				'fillType' => Fill::FILL_SOLID,
				'startColor' => ['rgb' => '4F81BD']
			],
			'alignment' => [
				'horizontal' => Alignment::HORIZONTAL_CENTER,
				'vertical' => Alignment::VERTICAL_CENTER
			]
		]);
		$sheet1->getRowDimension(3)->setRowHeight(22);

		// ===== Dữ liệu chính =====
		$data = [
			['Tổng đơn hàng', $totalOrders, 'Số lượng đơn hàng đã tạo'],
			['Tổng sản phẩm', $totalProducts, 'Sản phẩm đang kinh doanh'],
			['Tổng khách hàng', $totalCustomers, 'Khách hàng đã đăng ký / mua'],
			['Tổng doanh thu', array_sum($filterData["revenue"]), 'Tổng thu nhập năm']
		];
		$sheet1->fromArray($data, null, 'A4');

		// ===== Định dạng =====
		$lastRow = 3 + count($data);
		$sheet1->getStyle("A3:C{$lastRow}")->applyFromArray([
			'borders' => [
				'allBorders' => [
					'borderStyle' => Border::BORDER_THIN,
					'color' => ['argb' => '999999']
				]
			]
		]);

		// Căn giữa cột “Chỉ tiêu”
		$sheet1->getStyle("A4:A{$lastRow}")
			->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

		// Định dạng cột “Giá trị” và “Doanh thu”
		$sheet1->getStyle("B4:B{$lastRow}")
			->getNumberFormat()->setFormatCode('#,##0 "₫"');
		$sheet1->getStyle("B4:B6")
			->getNumberFormat()->setFormatCode('#,##0');

		// Căn giữa phần ghi chú
		$sheet1->getStyle("C4:C{$lastRow}")
			->getAlignment()->setWrapText(true)
			->setVertical(Alignment::VERTICAL_CENTER);

		// ===== Tổng kết dòng cuối =====
		$sheet1->setCellValue("A{$lastRow}", 'Tổng hợp:');
		$sheet1->getStyle("A{$lastRow}:C{$lastRow}")
			->getFont()->setBold(true);

		// ===== Nền xen kẽ (zebra stripe) =====
		for ($i = 4; $i < $lastRow; $i += 2) {
			$sheet1->getStyle("A{$i}:C{$i}")
				->getFill()->setFillType(Fill::FILL_SOLID)
				->getStartColor()->setRGB('F7F9FC');
		}

		// ===== Căn chỉnh độ rộng =====
		$sheet1->getColumnDimension('A')->setWidth(25);
		$sheet1->getColumnDimension('B')->setWidth(18);
		$sheet1->getColumnDimension('C')->setWidth(40);

		// ===== Freeze header + định dạng trang =====
		$sheet1->freezePane('A4');
		$sheet1->getPageSetup()
			->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
			->setFitToWidth(1);


		// ==================== SHEET 2: DOANH THU THÁNG ====================
		$sheet2 = $spreadsheet->createSheet();
		$sheet2->setTitle("Doanh thu tháng");
		$sheet2->fromArray(['Tháng', 'Doanh thu (₫)', 'Đơn hàng'], NULL, 'A1');
		$sheet2->getStyle('A1:C1')->applyFromArray($headerStyle);
		$months = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
		$r = 2;
		for ($i = 0; $i < 12; $i++) {
			$sheet2->fromArray([
				$months[$i],
				(float)($filterData["revenue"][$i] ?? 0),
				(int)($filterData["orders"][$i] ?? 0)
			], null, "A{$r}");
			$r++;
		}
		$sheet2->setCellValue("A{$r}", "Tổng");
		$sheet2->setCellValue("B{$r}", "=SUM(B2:B13)");
		$sheet2->setCellValue("C{$r}", "=SUM(C2:C13)");
		$sheet2->getStyle("A1:C{$r}")->applyFromArray($borderStyle);
		$sheet2->getStyle("B2:B{$r}")->getNumberFormat()->setFormatCode('#,##0 "₫"');
		$sheet2->getStyle("C2:C{$r}")->getNumberFormat()->setFormatCode('#,##0');
		foreach (range('A', 'C') as $col) $sheet2->getColumnDimension($col)->setAutoSize(true);
		$sheet2->freezePane('A2');

		// ==================== SHEET 3: TOP SẢN PHẨM ====================
		$sheet3 = $spreadsheet->createSheet();
		$sheet3->setTitle("Top sản phẩm");
		$sheet3->fromArray(['#', 'Tên sản phẩm', 'Giá bán (₫)', 'Số lượng', 'Tổng tiền (₫)'], null, 'A1');
		$sheet3->getStyle('A1:E1')->applyFromArray($headerStyle);
		$row = 2;
		foreach ($topProducts as $idx => $p) {
			$finalPrice = $p->price * (100 - $p->discount) / 100;
			$sheet3->fromArray([
				$idx + 1,
				$p->name,
				(int)$finalPrice,
				(int)$p->total_quantity,
				(int)$p->total_revenue
			], null, "A{$row}");
			$row++;
		}
		$sheet3->getStyle("A1:E{$row}")->applyFromArray($borderStyle);
		$sheet3->getStyle("C2:E{$row}")->getNumberFormat()->setFormatCode('#,##0 "₫"');
		foreach (range('A', 'E') as $col) $sheet3->getColumnDimension($col)->setAutoSize(true);
		$sheet3->freezePane('A2');

		// ==================== SHEET 4: KHÁCH HÀNG ====================
		$sheet4 = $spreadsheet->createSheet();
		$sheet4->setTitle("Khách hàng");
		$sheet4->fromArray(['Khách hàng', 'Số đơn', 'Tổng chi (₫)'], NULL, 'A1');
		$sheet4->getStyle('A1:C1')->applyFromArray($headerStyle);
		$r = 2;
		foreach ($topCustomers as $c) {
			$sheet4->fromArray([$c->customer_name, (int)$c->total_orders, (int)$c->total_spent], NULL, "A{$r}");
			$r++;
		}
		$sheet4->getStyle("A1:C{$r}")->applyFromArray($borderStyle);
		$sheet4->getStyle("C2:C{$r}")->getNumberFormat()->setFormatCode('#,##0 "₫"');
		foreach (range('A', 'C') as $col) $sheet4->getColumnDimension($col)->setAutoSize(true);
		$sheet4->freezePane('A2');

		// ==================== SHEET 5: DANH MỤC ====================
		$sheet5 = $spreadsheet->createSheet();
		$sheet5->setTitle("Danh mục");
		$sheet5->fromArray(['Danh mục', 'Doanh thu (₫)'], NULL, 'A1');
		$sheet5->getStyle('A1:B1')->applyFromArray($headerStyle);
		$r = 2;
		foreach ($categorySales as $cate => $rev) {
			$sheet5->fromArray([$cate, (int)$rev], NULL, "A{$r}");
			$r++;
		}
		$sheet5->getStyle("A1:B{$r}")->applyFromArray($borderStyle);
		$sheet5->getStyle("B2:B{$r}")->getNumberFormat()->setFormatCode('#,##0 "₫"');
		foreach (['A', 'B'] as $col) $sheet5->getColumnDimension($col)->setAutoSize(true);
		$sheet5->freezePane('A2');

		// ====== CÀI ĐẶT CHUNG ======
		foreach ($spreadsheet->getAllSheets() as $sheet) {
			$sheet->getPageSetup()
				->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
				->setFitToWidth(1);
		}

		// ====== XUẤT FILE ======
		$fileName = 'ThongKe_' . date('Ymd_His') . '.xlsx';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $fileName . '"');
		header('Cache-Control: max-age=0');
		$writer = new Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}
}
