<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadFileRequest;
use App\Services\TakeDataFromFile;
use App\Services\WriteNewFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class SmallFileTxtController extends Controller
{
    public $isCorrect;

    public function upload(UploadFileRequest $request){
        $file = $request->file('file');
        $fileName = $request->file('file')->getClientOriginalName();

        $takeApiFilnService = new TakeDataFromFile($file);
        $contentInFile = $takeApiFilnService->encodingFileReduction();

        $writeNewFile = new WriteNewFile($fileName, $contentInFile);
        $tempPath = $writeNewFile->writeNewfile();

        return response()->download($tempPath)->deleteFileAfterSend(true);
    }
}
