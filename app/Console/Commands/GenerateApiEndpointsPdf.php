<?php

namespace App\Console\Commands;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateApiEndpointsPdf extends Command
{
    protected $signature = 'carequeue:api-endpoints-pdf
                            {--output= : Absolute or relative path for the PDF file}';

    protected $description = 'Generate the CareQueue API / HTTP endpoints reference PDF';

    public function handle(): int
    {
        $defaultPath = base_path('docs/CareQueue_API_Endpoints.pdf');
        $outputPath = $this->option('output') ?: $defaultPath;

        if (! str_starts_with($outputPath, DIRECTORY_SEPARATOR) && ! preg_match('/^[A-Za-z]:\\\\/', $outputPath)) {
            $outputPath = base_path($outputPath);
        }

        File::ensureDirectoryExists(dirname($outputPath));

        $generatedAt = now()->format('F j, Y \a\t g:i A');
        $baseUrl = rtrim(config('app.url', 'http://localhost'), '/');

        Pdf::loadView('reports.api-endpoints-report', compact('generatedAt', 'baseUrl'))
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'defaultFont' => 'DejaVu Sans',
            ])
            ->save($outputPath);

        $this->info('API endpoints PDF generated successfully.');
        $this->line($outputPath);

        return self::SUCCESS;
    }
}
