<?php
session_start();

// 1. SECURITY: Prevent Cache & Unauthorized Access
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Kick out if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// 2. DATABASE CONNECTION
require_once 'db.php'; 
global $conn;

// 3. DOMPDF LIBRARY SEARCHER
$possible_paths = [
    'assets/lib/dompdf/autoload.inc.php',
    'assets/lib/dompdf/dompdf/autoload.inc.php',
    'assets/lib/dompdf/vendor/autoload.php'
];
$loaded = false;
foreach ($possible_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $loaded = true;
        break;
    }
}
if (!$loaded) { die("Fatal Error: Dompdf library not found."); }

use Dompdf\Dompdf;
use Dompdf\Options;

// 4. DYNAMIC ID LOGIC
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No Bill ID provided.");
}

$id_param = $_GET['id'];
$user_id = $_SESSION['user_id']; // Ensure this is set during login
$role = $_SESSION['role'];       // Ensure this is set during login

// Handle "latest" vs specific ID
if ($id_param === 'latest') {
    $latest_query = "SELECT bill_id FROM bills ";
    // If not admin, only get the latest for THIS user
    if ($role !== 'admin') {
        $latest_query .= " WHERE customer_id = '$user_id' ";
    }
    $latest_query .= " ORDER BY bill_id DESC LIMIT 1";
    
    $latest_result = mysqli_query($conn, $latest_query);
    $latest_row = mysqli_fetch_assoc($latest_result);
    if (!$latest_row) { die("Error: No billing records found."); }
    $bill_id = $latest_row['bill_id'];
} else {
    $bill_id = mysqli_real_escape_string($conn, $id_param);
}

// 5. FETCH DATA (Aligned with Logged-in Account)
$query = "SELECT b.*, c.fullname, c.account_number, c.address 
          FROM bills b 
          JOIN customers c ON b.customer_id = c.customer_id 
          WHERE b.bill_id = '$bill_id'";

// If not admin, they can ONLY see their own bill ID
if ($role !== 'admin') {
    $query .= " AND b.customer_id = '$user_id'";
}

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) { 
    die("Access Denied: Record not found or you do not have permission to view it."); 
}

// 6. CALCULATIONS
$consumption = $data['cubic_meter_used'];
$rate_per_cum = 32.57; 
$basic_charge = $consumption * $rate_per_cum;
$vat = $basic_charge * 0.12;

// 7. HTML CONTENT
$html = '
<style>
    @page { margin: 10px; }
    body { font-family: "Courier", monospace; font-size: 11px; line-height: 1.2; width: 100%; margin: 0; }
    .header { text-align: center; margin-bottom: 5px; }
    .dashed-line { border-top: 1px dashed #000; margin: 4px 0; }
    table { width: 100%; border-collapse: collapse; table-layout: fixed; }
    .col-label { width: 90px; }
    .col-sep { width: 10px; text-align: center; }
    .col-val { font-weight: bold; }
    .bold { font-weight: bold; }
    .center { text-align: center; }
    .right { text-align: right; }
</style>

<div class="header">
    <span class="bold" style="font-size: 13px;">CIVICWATER ASINGAN</span><br>
    <span>Public Water Utility System</span><br>
    <span>Asingan, Pangasinan</span>
</div>

<div class="dashed-line"></div>
<div class="center bold">STATEMENT OF ACCOUNT</div>
<div class="dashed-line"></div>

<table>
    <tr><td class="col-label">ACCOUNT NO.</td><td class="col-sep">:</td><td class="col-val">'.$data['account_number'].'</td></tr>
    <tr><td class="col-label">NAME</td><td class="col-sep">:</td><td class="col-val">'.strtoupper($data['fullname']).'</td></tr>
</table>

<div class="dashed-line"></div>

<table>
    <tr><td class="col-label">PRESENT RDG</td><td class="col-sep">:</td><td>'.number_format($data['present_reading'], 2).'</td></tr>
    <tr><td class="col-label">PREVIOUS RDG</td><td class="col-sep">:</td><td>'.number_format($data['previous_reading'], 2).'</td></tr>
    <tr><td class="col-label">CONS. (CUM)</td><td class="col-sep">:</td><td class="bold">'.$consumption.' m3</td></tr>
</table>

<div class="dashed-line"></div>

<table>
    <tr><td width="150">BASIC CHARGE</td><td class="right">'.number_format($basic_charge, 2).'</td></tr>
    <tr><td width="150">VAT (12%)</td><td class="right">'.number_format($vat, 2).'</td></tr>
    <tr class="bold"><td width="150">TOTAL AMOUNT</td><td class="right">P'.number_format($data['amount'], 2).'</td></tr>
</table>

<div class="dashed-line"></div>
<div class="center" style="margin-top: 10px;">
    <span class="bold">THANK YOU FOR PAYING ON TIME!</span><br>
    <br>
    <span class="bold">Padayon, Asingan!</span><br>
    <small>User: '.$_SESSION['user'].'</small>
</div>';

// 8. RENDER & STREAM
$options = new Options();
$options->set('defaultFont', 'Courier');
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper([0, 0, 250, 450], 'portrait'); 
$dompdf->render();
$dompdf->stream("CivicWater_".$data['account_number'].".pdf", ["Attachment" => 0]);