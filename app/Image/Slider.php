<?php

namespace App\Image;

use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;

class Slider
{
    public function __construct(
        private string           $jsonUrl,
        private Renderer         $renderer,
        private Client           $httpClient,
        private ?LoggerInterface $logger = null
    ) {}

    private function fetchImageData(): array
    {
        try {
            $response = $this->httpClient->get($this->jsonUrl);
            $data = json_decode($response->getBody()->getContents(), false, 512, JSON_THROW_ON_ERROR);
            return is_array($data) ? $data : [];
        } catch (\Throwable $e) {
            $this->logger?->error('Failed to load slider images', [
                'url' => $this->jsonUrl,
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    public function render(): string
    {
        $images = $this->fetchImageData();
        if (!$images) {
            return "<div class='alert alert-danger'>Не вдалося завантажити зображення.</div>";
        }

        $slideId = 'mainSlider';
        $indicators = '';
        $slides = '';

        foreach ($images as $i => $image) {
            $isActive = $i === 0 ? 'active' : '';
            $downloadUrl = htmlspecialchars($image->download_url ?? '', ENT_QUOTES, 'UTF-8');
            $author = htmlspecialchars($image->author ?? 'Unknown', ENT_QUOTES, 'UTF-8');
            $imgTag = $this->renderer->renderImage($downloadUrl, $author);
            $indicators .= "<button type='button' data-bs-target='#{$slideId}' data-bs-slide-to='{$i}' class='{$isActive}'></button>";
            $slides .= "<div class='carousel-item {$isActive}'>{$imgTag}</div>";
        }

        return <<<HTML
        <div id="{$slideId}" class="carousel slide " data-bs-ride="carousel">
            <div class="carousel-indicators">{$indicators}</div>
                <div class="carousel-inner h-100">{$slides}</div>
            <button class="carousel-control-prev" type="button" data-bs-target="#{$slideId}" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#{$slideId}" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        HTML;
    }
}
