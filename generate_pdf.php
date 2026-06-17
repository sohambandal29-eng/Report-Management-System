<?php
ob_start();
error_reporting(E_ERROR | E_PARSE);

require("fpdf.php");
require("db_connect.php");

// Safe UTF-8 handling
function safeText($t){ return utf8_decode($t); }

// Border function for ALL pages
function drawBorder($pdf){
    $pdf->SetLineWidth(0.6);
    $pdf->Rect(10, 10, 190, 277);
}

// Fetch report
$report_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($report_id == 0) die("Invalid report ID.");

$sql = "SELECT event_name, reporter_name, description, event_date, event_time,
        image_path, custom_fields, image_path1, image_path2, image_path3 
        FROM reports WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $report_id);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();
if(!$report) die("Report not found.");

$pdf = new FPDF("P","mm","A4");
$pdf->SetAutoPageBreak(true, 20); // ENABLE MULTIPAGE
$pdf->AddPage();
drawBorder($pdf);

/* ---------- HEADER ---------- */
$logo = "sw1.png";
if(file_exists($logo)) $pdf->Image($logo, 10, 10, 25);

$pdf->SetXY(40, 10);
$pdf->SetFont("Arial","B",16);
$pdf->Cell(0, 8, "ARVIND GAVALI COLLEGE OF ENGINEERING, SATARA", 0, 1);

$pdf->SetX(40);
$pdf->SetFont("Arial","",12);
$pdf->Cell(0, 6, "DEPARTMENT OF COMPUTER SCIENCE AND ENGINEERING", 0, 1);

$pdf->SetX(40);
$pdf->SetFont("Arial","I",11);
$pdf->Cell(0, 6, "COLLEGE EVENT REPORT MANAGEMENT SYSTEM", 0, 1);

$pdf->Ln(4);
$pdf->SetLineWidth(0.5);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
$pdf->Ln(8);

/* ---------- TITLE ---------- */
$pdf->SetFont("Arial","B",20);
$pdf->Cell(0, 12, strtoupper($report["event_name"]), 0, 1, "C");

$y = $pdf->GetY();
$pdf->Line(40, $y, 170, $y);
$pdf->Ln(5);

/* ---------- REPORTER / DATE / TIME ---------- */
$pdf->SetFont("Arial","B",12);
$pdf->Cell(40, 7, "REPORTER :", 0, 0);
$pdf->SetFont("Arial","",12);
$pdf->Cell(0, 7, safeText($report["reporter_name"]), 0, 1);

$pdf->SetFont("Arial","B",12);
$pdf->Cell(40, 7, "Date :", 0, 0);
$pdf->SetFont("Arial","",12);
$pdf->Cell(0, 7, safeText($report["event_date"]), 0, 1);

// Convert time to AM/PM
$timeFormatted = date("h:i A", strtotime($report["event_time"]));

$pdf->SetFont("Arial","B",12);
$pdf->Cell(40, 7, "Time :", 0, 0);
$pdf->SetFont("Arial","",12);
$pdf->Cell(0, 7, safeText($timeFormatted), 0, 1);
$pdf->Ln(5);

/* ---------- CUSTOM FIELDS ---------- */
$raw = $report["custom_fields"];
if(substr($raw,0,1) == '"' && substr($raw,-1) == '"'){
    $raw = trim($raw,'"');
    $raw = stripslashes($raw);
}
$custom = json_decode($raw, true);

if(is_array($custom) && !empty($custom)){
    foreach($custom as $k => $v){
        $pdf->SetFont("Arial","B",12);
        $pdf->Cell(40, 7, ucfirst($k)." :", 0, 0);

        $pdf->SetFont("Arial","",12);
        $pdf->Cell(0, 7, safeText($v), 0, 1);
    }
}
$pdf->Ln(5);

/* ---------- DESCRIPTION (AUTOMATIC MULTIPAGE) ---------- */
$pdf->SetFont("Arial","B",14);
$pdf->Cell(0, 10, "EVENT DESCRIPTION :", 0, 1);

$pdf->SetFont("Arial","",11);
$pdf->MultiCell(0, 6, safeText($report["description"]), 1, "L");
$pdf->Ln(5);

/* ---------- EVENT IMAGES ---------- */
$pdf->SetFont("Arial","B",14);
$pdf->Cell(0, 10, "", 0, 1);

$imgW = 80;
$startY = $pdf->GetY();

/* Check if images will overflow; if yes → new page */
if($startY + 90 > 287){
    $pdf->AddPage();
    drawBorder($pdf);
    $startY = $pdf->GetY();
}

/* ---------- EVENT IMAGES (2×2 LAYOUT) ---------- */
$pdf->SetFont("Arial","B",14);
$pdf->Cell(0, 10, "EVENT IMAGES :", 0, 1);

$imgW = 85;   // width for each image
$imgH = 55;   // height (auto adjusts but keeps layout stable)

$startY = $pdf->GetY();

/* If not enough space → new page */
if ($startY + 120 > 287) {
    $pdf->AddPage();
    drawBorder($pdf);
    $startY = $pdf->GetY();
}

/* ROW 1: IMAGE 1 (LEFT) + IMAGE 2 (RIGHT) */
$pdf->SetFont("Arial","B",12);
$pdf->SetXY(15, $startY);
$pdf->Cell(80, 8, "IMAGE 1:", 0, 1);

if (!empty($report["image_path"]) && file_exists($report["image_path"])) {
    $pdf->Image($report["image_path"], 15, $pdf->GetY(), $imgW, $imgH);
}

$pdf->SetXY(110, $startY);
$pdf->Cell(80, 8, "IMAGE 2:", 0, 1);

if (!empty($report["image_path1"]) && file_exists($report["image_path1"])) {
    $pdf->Image($report["image_path1"], 110, $pdf->GetY(), $imgW, $imgH);
}

/* ROW 2: IMAGE 3 (LEFT) + IMAGE 4 (RIGHT) */
$row2Y = $startY + $imgH + 20;

$pdf->SetXY(15, $row2Y);
$pdf->Cell(80, 8, "IMAGE 3:", 0, 1);

if (!empty($report["image_path2"]) && file_exists($report["image_path2"])) {
    $pdf->Image($report["image_path2"], 15, $pdf->GetY(), $imgW, $imgH);
}

$pdf->SetXY(110, $row2Y);
$pdf->Cell(80, 8, "IMAGE 4:", 0, 1);

if (!empty($report["image_path3"]) && file_exists($report["image_path3"])) {
    $pdf->Image($report["image_path3"], 110, $pdf->GetY(), $imgW, $imgH);
}
/* Final border redraw */
drawBorder($pdf);

ob_end_clean();
$pdf->Output("D", "Report_".$report_id.".pdf");
exit;
?>