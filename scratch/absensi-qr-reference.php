<?php
require 'vendor/autoload.php';

use BaconQrCode\Common\BitArray;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Common\Version;
use BaconQrCode\Encoder\ByteMatrix;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Encoder\MatrixUtil;

$results = [];
foreach (json_decode(stream_get_contents(STDIN), true) as $code) {
    $data = new BitArray();
    $data->appendBits(4, 4);
    $data->appendBits(strlen($code), 8);
    (new ReflectionMethod(Encoder::class, 'append8BitBytes'))->invoke(null, $code, $data, 'ISO-8859-1');
    (new ReflectionMethod(Encoder::class, 'terminateBits'))->invoke(null, 34, $data);
    $complete = (new ReflectionMethod(Encoder::class, 'interleaveWithEcBytes'))->invoke(null, $data, 44, 34, 1);
    $matrix = new ByteMatrix(25, 25);
    MatrixUtil::buildMatrix($complete, ErrorCorrectionLevel::L(), Version::getVersionForNumber(2), 0, $matrix);
    $rows = [];
    for ($y = 0; $y < 25; $y++) {
        $row = [];
        for ($x = 0; $x < 25; $x++) $row[] = (bool) $matrix->get($x, $y);
        $rows[] = $row;
    }
    $results[] = $rows;
}
echo json_encode($results);
