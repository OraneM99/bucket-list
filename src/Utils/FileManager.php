<?php

namespace App\Utils;

use phpDocumentor\Reflection\Types\Boolean;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileManager
{
    public function __construct(private SluggerInterface $slugger)
    {
    }

    public function upload(UploadedFile $file, string $dir, string $title, string $oldRessourceToDelete = null): string
    {
        $title = $this->slugger->slug($title) . '-' . uniqid() . '.' . $file->guessExtension();
        $file->move($dir, $title);

        if ($oldRessourceToDelete) {
            $this->delete($dir, $oldRessourceToDelete);
        }

        return $title;
    }

    public function delete(string $dir, string $title): boolean
    {
        if (\file_exists($dir . '/' . $title)) {
            unlink($dir . '/' . $title);
            return true;
        }

        return false;
    }
}