<?php

namespace App\Console\Commands;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateProjectReportPdf extends Command
{
    protected $signature = 'carequeue:project-report
                            {--output= : Absolute or relative path for the PDF file}';

    protected $description = 'Generate the CareQueue detailed project report PDF';

    public function handle(): int
    {
        $defaultPath = base_path('docs/CareQueue_Project_Report.pdf');
        $outputPath = $this->option('output') ?: $defaultPath;

        if (! str_starts_with($outputPath, DIRECTORY_SEPARATOR) && ! preg_match('/^[A-Za-z]:\\\\/', $outputPath)) {
            $outputPath = base_path($outputPath);
        }

        File::ensureDirectoryExists(dirname($outputPath));

        $generatedAt = now()->format('F j, Y \a\t g:i A');

        Pdf::loadView('reports.carequeue-project-report', compact('generatedAt'))
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'defaultFont' => 'DejaVu Sans',
            ])
            ->save($outputPath);

        $this->info("Project report PDF generated successfully.");
        $this->line($outputPath);

        return self::SUCCESS;
    }
}
