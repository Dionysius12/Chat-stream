<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Locate and require TCPDF
$candidates = [
    __DIR__ . '/tcpdf/tcpdf.php',
    __DIR__ . '/tc-lib-pdf-main/tcpdf.php',
    __DIR__ . '/tc-lib-pdf-main/src/tcpdf.php',
    __DIR__ . '/tc-lib-pdf-main/resources/tcpdf.php',
];
$found = false;
foreach ($candidates as $path) {
    if (file_exists($path)) {
        require_once $path;
        $found = true;
        break;
    }
}
if (! $found) {
    http_response_code(500);
    echo "TCPDF not found. Please install TCPDF or update the require path.\n";
    exit;
}

class MYPDF extends TCPDF {
    // Page header
    public function Header() {
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Sample Company — Report', 0, 1, 'C');
        $this->Ln(2);
    }

    // Page footer
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C');
    }
}

// Create PDF
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sample Company');
$pdf->SetTitle('Monthly Report');
$pdf->SetSubject('Demo PDF');
$pdf->SetKeywords('TCPDF, PDF, report');
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);

// Password protection (change as needed)
$userPass = 'userpass123';
$ownerPass = 'ownerpass123';
$pdf->SetProtection([], $userPass, $ownerPass, 2, null);

// --- Cover page ---
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 20);
$pdf->Cell(0, 10, 'Monthly Report', 0, 1, 'C');
$pdf->Ln(6);
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 6, 'Prepared by: Sample Company', 0, 1, 'C');
$pdf->Cell(0, 6, 'Date: ' . date('Y-m-d'), 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('helvetica', '', 11);
$pdf->MultiCell(0, 6, "This report demonstrates a fully generated PDF using TCPDF. It includes a cover page, table of data, a generated QR code, and basic styling.\n\nPasswords are set on the document - use the configured user password to open.");

// --- Text-only page ---
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 8, 'Sales Summary', 0, 1);
$pdf->Ln(4);
$pdf->SetFont('helvetica', '', 11);
$pdf->MultiCell(0, 6, "This report contains only text content. The table has been removed, but the summary page still explains the report and the key information clearly.");

// --- QR code ---
$pdf->Ln(6);
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 6, 'Scan for more info:', 0, 1);
$style = array(
    'border' => 0,
    'vpadding' => 'auto',
    'hpadding' => 'auto',
    'fgcolor' => array(0,0,0),
    'bgcolor' => false,
);


// Inform user and provide a link when accessed via browser
if (php_sapi_name() !== 'cli') {
    $urlPath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $outFile);
    $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $urlPath;
    echo "PDF generated: <a href=\"$url\">Download full_report.pdf</a>\n";
} else {
    echo "PDF generated at: $outFile\n";
}
?>