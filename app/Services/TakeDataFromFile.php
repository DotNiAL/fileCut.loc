<?php

namespace App\Services;

class TakeDataFromFile{
    
    public $fileContent;

    public function __construct($file)
    {
        $fileContent = $file->get();
        $encoding = mb_detect_encoding($fileContent, [
        'UTF-8', 
        'Windows-1251', 
        'CP1251', 
        'KOI8-R', 
        'ISO-8859-1', 
        'ISO-8859-5',
        'CP866' ], true);
        if ($encoding && $encoding !== 'UTF-8') {
            $this->fileContent = mb_convert_encoding($fileContent, 'UTF-8', $encoding);
        }
        else if($encoding == 'UTF-8') $this->fileContent  = $fileContent;
        
        else{
            $this->fileContent = null;
        }
    }

    public function encodingFileReduction(){
        if($this->isContentVlidate() == false) return false;
        // delete space and \r\n\t and more
        $this->fileContent = trim(preg_replace("/\s+/", '', $this->fileContent));
        // delete repeat symbols
        $this->fileContent = preg_replace("/(.)\\1+/", '$1', $this->fileContent);
        return $this->fileContent;
        
    }

    private function isContentVlidate(){
        if($this->fileContent == null) return false;
        return true;
    }
}