<?php
session_start();
if (!isset($_SESSION['assessment'])) {
    die("No assessment data. Please retake the test.");
}

$data = $_SESSION['assessment'];
$percent = $data['percent'];

// Check if GD library is enabled
if (!extension_loaded('gd')) {
    die("GD library is not enabled. Please enable it in php.ini");
}

// Create bar chart using GD library (built-in)
$datay = array_values($percent);
$streams = ['Science (Maths)', 'Science (Biology)', 'Commerce', 'Humanities'];

// Chart dimensions
$width = 500;
$height = 300;
$image = imagecreatetruecolor($width, $height);

// Colors
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);
$colors = [
    imagecolorallocate($image, 78, 115, 223),    // #4e73df
    imagecolorallocate($image, 28, 200, 138),    // #1cc88a
    imagecolorallocate($image, 246, 194, 62),    // #f6c23e
    imagecolorallocate($image, 231, 74, 59)      // #e74a3b
];

// Fill background
imagefill($image, 0, 0, $white);

// Draw chart
$margin = 50;
$chartWidth = $width - 2 * $margin;
$chartHeight = $height - 2 * $margin - 30;
$barWidth = ($chartWidth / count($datay)) - 10;
$maxValue = 100;

// Draw title
imagestring($image, 5, (int)($width / 2 - 80), 10, 'Stream Suitability (%)', $black);

// Draw bars
foreach ($datay as $index => $value) {
    $barHeight = ($value / $maxValue) * $chartHeight;
    $x = (int)($margin + ($index * ($barWidth + 10)) + 5);
    $y = (int)($height - $margin + 10 - $barHeight);
    
    // Draw bar
    imagefilledrectangle($image, $x, $y, (int)($x + $barWidth), $height - $margin + 10, $colors[$index]);
    
    // Draw percentage text
    imagestring($image, 2, (int)($x + $barWidth/4), $y - 15, $value . '%', $black);
    
    // Draw stream label
    imagestring($image, 2, (int)($x - 10), $height - $margin + 15, substr($streams[$index], 0, 8), $black);
}

// Save chart
$chartPath = sys_get_temp_dir() . '/chart_' . session_id() . '.png';
imagepng($image, $chartPath);
// Remove deprecated imagedestroy() - not needed in PHP 8.0+

// Generate PDF
require_once('vendor/autoload.php');

$pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator('Career Guidance System');
$pdf->SetAuthor('Career Guidance System');
$pdf->SetTitle('Career Stream Assessment Report');
$pdf->SetSubject('Psychometric Career Analysis');

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(20, 20, 20);
$pdf->SetAutoPageBreak(TRUE, 20);
$pdf->AddPage();


// Logo & Header
$pdf->SetFont('helvetica', 'B', 18);
$pdf->Cell(0, 10, 'Career Guidance Assessment Report', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 6, 'Generated on: ' . $data['timestamp'], 0, 1, 'C');
$pdf->Ln(10);

// Top Recommendation
$streamNames = [
    'maths' => 'Science (Mathematics)',
    'bio'   => 'Science (Biology)',
    'comm'  => 'Commerce',
    'arts'  => 'Humanities / Arts'
];

$pdf->SetFont('helvetica', 'B', 14);
$pdf->SetFillColor(230, 242, 255);
$pdf->Cell(0, 8, '🎯 Your Top Recommended Stream', 1, 1, 'C', true);
$pdf->Ln(5);

$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 7, "✓ " . $streamNames[$data['top']] . " (" . $percent[$data['top']] . "% match)", 0, 1);
$pdf->Ln(8);

// Career Options
$options = [
    'maths' => ['Engineering', 'Data Science', 'Architecture', 'Statistics', 'Economics'],
    'bio'   => ['Medicine (MBBS)', 'Nursing', 'Biotechnology', 'Pharmacy', 'Environmental Science'],
    'comm'  => ['Chartered Accountant (CA)', 'Company Secretary (CS)', 'B.Com', 'Management (BBA)', 'Banking & Finance'],
    'arts'  => ['Law (BA LLB)', 'Psychology', 'Journalism', 'Teaching', 'Civil Services (UPSC)']
];

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 7, 'Suggested Career Paths:', 0, 1);
$pdf->SetFont('helvetica', '', 11);
foreach ($options[$data['top']] as $opt) {
    $pdf->Cell(0, 6, "• " . $opt, 0, 1);
}
$pdf->Ln(10);

// Chart
$pdf->Cell(0, 7, '📊 Stream-wise Suitability', 0, 1);
$pdf->Ln(2);
$pdf->Image($chartPath, 25, $pdf->GetY(), 160, 96, 'PNG');
$pdf->Ln(100);

// Detailed Scores
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 7, '📈 Detailed Score Breakdown', 0, 1);
$pdf->SetFont('helvetica', '', 10);

$headers = ['Stream', 'Raw Score', 'Max (125)', '% Match'];
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(50, 7, $headers[0], 1, 0, 'C', true);
$pdf->Cell(35, 7, $headers[1], 1, 0, 'C', true);
$pdf->Cell(35, 7, $headers[2], 1, 0, 'C', true);
$pdf->Cell(35, 7, $headers[3], 1, 1, 'C', true);

$fill = false;
foreach ($percent as $stream => $p) {
    $pdf->SetFillColor($fill ? 245 : 255);
    $pdf->Cell(50, 6, $streamNames[$stream], 1, 0, 'L', $fill);
    $pdf->Cell(35, 6, $data['scores'][$stream], 1, 0, 'C', $fill);
    $pdf->Cell(35, 6, '125', 1, 0, 'C', $fill);
    $pdf->Cell(35, 6, $p . '%', 1, 1, 'C', $fill);
    $fill = !$fill;
}

// Disclaimer
$pdf->Ln(10);
$pdf->SetFont('helvetica', 'I', 9);
$pdf->SetTextColor(100);
$pdf->MultiCell(0, 5, 
    "Note: This assessment is indicative only. Please combine results with academic performance, personal interests, and professional career counseling before making final decisions.",
    0, 'C'
);

// Output
$pdf->Output('Career_Assessment_Report_' . date('Ymd') . '.pdf', 'D');

// Cleanup
unlink($chartPath);
session_destroy();