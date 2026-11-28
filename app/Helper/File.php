<?php

namespace App\Helper;

use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

trait File
{
    public $public_path = "/public/images/";
    public $storage_path = "/storage/images/";

    public function file($file, $path, $width, $height): string
    {
        if ($file) {

            $extension       = $file->getClientOriginalExtension();
            $file_name       = $path . '-' . Str::random(30) . '.' . $extension;
            $url             = $file->storeAs($this->public_path, $file_name);
            $public_path     = public_path($this->storage_path . $file_name);
            if (!is_null($width) || !is_null($height)) {
                $img             = Image::make($public_path)->resize($width, $height);
            } else {
                $img             = Image::make($public_path);
            }
            $url             = preg_replace("/public/", "", $url);
            return $img->save($public_path) ? '/storage' . $url : '';
        }
    }
}
