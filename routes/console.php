<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Book;
use App\Services\ImageGenerator;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('books:generate-covers {--missing} {--limit=}', function () {
    $missingOnly = $this->option('missing');
    $limit = $this->option('limit') ? (int) $this->option('limit') : null;

    $apiKey = env('OPENAI_API_KEY');
    if (empty($apiKey)) {
        $this->warn('OPENAI_API_KEY not set. The command will still generate SVG fallbacks only.');
    } else {
        $this->info('OPENAI_API_KEY detected — will attempt AI generation where possible.');
    }

    $query = Book::query();
    $count = 0;

    $this->info('Starting cover generation...');

    foreach ($query->cursor() as $book) {
        if ($limit !== null && $count >= $limit) break;

        $pngPath = 'covers/book_' . $book->id . '.png';
        if ($missingOnly && Storage::disk('public')->exists($pngPath)) {
            $this->line("[skip] {$book->id} - PNG already exists");
            continue;
        }

        $this->line("Processing book {$book->id}: {$book->title}...");

        try {
            $generated = null;
            if (!empty($apiKey)) {
                $gen = new ImageGenerator();
                $generated = $gen->generateForBook($book);
            }

            if ($generated && Storage::disk('public')->exists($generated)) {
                $this->info("Saved AI cover: {$generated}");
            } else {
                // Save SVG fallback
                $svg = $book->coverSvgRaw(512, 768);
                $svgPath = 'covers/book_' . $book->id . '.svg';
                Storage::disk('public')->put($svgPath, $svg);
                $this->info("Saved SVG fallback: {$svgPath}");
            }

            $count++;
            // sleep a little to avoid rate limits when using AI
            if (!empty($apiKey)) sleep(1);
        } catch (\Throwable $e) {
            $this->error('Failed for book ' . $book->id . ': ' . $e->getMessage());
        }
    }

    $this->info('Cover generation completed. Total processed: ' . $count);
})->describe('Generate book cover images (AI PNG or SVG fallback). Use --missing to only generate for missing PNGs.');
