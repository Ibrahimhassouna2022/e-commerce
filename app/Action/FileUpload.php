<?php

namespace App\Action;

use Illuminate\Http\Request;

class FileUpload
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected Request $request)
    {
    }
    
   public function handleFileUpload(string $key, string $path,  string $disk = 'public'){
    $file = $this->request->file($key);
    $fileName = rand() . time() . '.' . $file->getClientOriginalExtension();  //ex: 122.22.2515.png
    $file = $file->storeAs($path, $fileName, $disk);
    return $fileName;
}
}
