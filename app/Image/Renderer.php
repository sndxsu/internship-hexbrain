<?php

namespace App\Image;
class Renderer
{
    public function renderImage($imagePath, $author = ''): string
    {
        return '<img ' .
            'class="d-block w-100 img-fluid h-100" ' .
            'src="' . htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') . '" ' .
            'alt="' . htmlspecialchars($author, ENT_QUOTES, 'UTF-8') . '"' .
            ' />';

    }
}