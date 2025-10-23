<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Image\Renderer;
use App\Image\Slider;
use GuzzleHttp\Client;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

$httpClient = new Client();
$renderer = new Renderer();
$logger = new Logger('slider');
$logger->pushHandler(new StreamHandler("logs/php.log"));

$json_url = 'https://picsum.photos/v2/list';

$slider = new Slider(
    $json_url,
    $renderer,
    $httpClient,
    $logger
);

$pageTitle = "Slider";
$sliderHtml = $slider->render();

require __DIR__ . '/layout.php';