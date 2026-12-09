<?php
// Serves the PDF report from doc/, which sits outside the web root (php -S runs in src/).
$pdf = __DIR__ . '/../doc/mainDocument_EN.pdf';
if (!is_file($pdf)) { http_response_code(404); exit('Report not found: build doc/mainDocument_EN.pdf first.'); }
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="mainDocument_EN.pdf"');
readfile($pdf);
