<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ProcessImageUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $filePath,
        public string $storagePath,
        public ?int $width = 1200,
        public ?int $height = 800,
        public bool $createThumbnail = true
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Vérifier que le fichier existe
            if (!Storage::disk('public')->exists($this->filePath)) {
                \Log::error("Image non trouvée: {$this->filePath}");
                return;
            }

            $fullPath = Storage::disk('public')->path($this->filePath);

            // Charger et optimiser l'image
            $image = Image::make($fullPath);

            // Redimensionner si nécessaire
            if ($this->width || $this->height) {
                $image->resize($this->width, $this->height, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }

            // Optimiser la qualité (80% pour réduire la taille)
            $image->save($fullPath, 80);

            // Créer une miniature si demandé
            if ($this->createThumbnail) {
                $thumbnailPath = str_replace(basename($this->filePath), 'thumb_' . basename($this->filePath), $this->filePath);
                $thumbnail = Image::make($fullPath);
                $thumbnail->fit(300, 300);
                $thumbnail->save(Storage::disk('public')->path($thumbnailPath), 70);
            }

            \Log::info("Image traitée avec succès: {$this->filePath}");
        } catch (\Exception $e) {
            \Log::error("Erreur traitement image {$this->filePath}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        \Log::error("Échec traitement image {$this->filePath}: " . $exception->getMessage());
    }
}
