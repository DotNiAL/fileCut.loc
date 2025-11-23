<?php

namespace App\Services;

class WriteNewFile{
    public $fileName;
    public $fileContent;

    public function __construct($fileName, $fileContent)
    {
        $this->fileName = $fileName;
        $this->fileContent = $fileContent;
    }

    public function writeNewfile(){
        $tempPath = storage_path('app/temp/' . $this->fileName);
        $this->makeDir($tempPath);
        file_put_contents($tempPath, $this->fileContent);
        return $tempPath;
    }

    private function makeDir($tempPath){
        if (!file_exists(dirname($tempPath))) mkdir(dirname($tempPath), 0755, true);
    }
}