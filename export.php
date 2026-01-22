<?php

require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request');
}

$cvHtml = $_POST['cvhtml'] ?? '';

ob_start();
include 'cv_fini.php';
$html = ob_get_clean();

$options = new Options();
$options->set('isRemoteEnabled', true); 
$options->set('isHtml5ParserEnabled', true);

$pdf = new Dompdf($options); 

$pdf->loadHtml($html);
$pdf->setPaper('A4');
$pdf->render();
$pdf->stream("cv.pdf");
exit;