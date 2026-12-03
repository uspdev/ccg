<?php

namespace Tests\Feature;

use Barryvdh\Snappy\Facades\SnappyPdf;
use Tests\TestCase;

class PdfTest extends TestCase
{
    /**
     * O laravel-snappy 1.x gera PDF com o binário do h4cc/wkhtmltopdf-amd64 (config/snappy.php).
     */
    public function test_snappy_gera_pdf(): void
    {
        $pdf = SnappyPdf::loadHTML('<p>Contagem de Créditos da Graduação</p>')->output();

        $this->assertStringStartsWith('%PDF', $pdf);
    }
}
