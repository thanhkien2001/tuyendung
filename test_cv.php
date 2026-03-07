<?php
require 'vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$text = (new \Smalot\PdfParser\Parser())->parseFile('Kien_Che_EU_Style_Developer_CV.pdf')->getText();
$agent = new \App\Ai\Agents\SmartCvParserAgent();
try {
    $resp = $agent->prompt("Nội dung CV:\n\n" . $text);
    print_r($resp->structured);
} catch (\Exception $e) {
    echo "Message: " . $e->getMessage() . "\n";
    if ($e->getPrevious()) {
        echo "Previous: " . $e->getPrevious()->getMessage() . "\n";
    }
}
