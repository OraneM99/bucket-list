<?php

namespace App\Utils;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileManager
{
    public function __construct(private SluggerInterface $slugger)
    {
    }

    public function upload(UploadedFile $file, string $dir, string $title, ?string $oldRessourceToDelete = null): string
    {
        $filename = $this->slugger->slug($title) . '-' . uniqid() . '.' . $file->guessExtension();

        $file->move($dir, $filename);

        if ($oldRessourceToDelete) {
            $this->delete($dir, $oldRessourceToDelete);
        }

        return $filename;
    }

    public function delete(string $dir, string $filename): bool
    {
        $path = $dir . '/' . $filename;

        if (\file_exists($path)) {
            unlink($path);
            return true;
        }

        return false;
    }
}
