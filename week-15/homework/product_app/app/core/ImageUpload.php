<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
namespace App\Core;
final class ImageUpload {
    private const MAX_BYTES=2097152;
    private const TYPES=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif'];
    public static function save(?array $file): ?string {
        if ($file===null || ($file['error']??null)===UPLOAD_ERR_NO_FILE) return null;
        if (($file['error']??null)!==UPLOAD_ERR_OK) throw new \InvalidArgumentException('Upload failed. Select a JPEG, PNG or GIF up to 2 MB.');
        $tmp=$file['tmp_name']??''; $original=$file['name']??'';
        if (!is_string($tmp)||!is_string($original)||!is_uploaded_file($tmp)) throw new \InvalidArgumentException('Invalid uploaded file.');
        $size=filesize($tmp);
        if ($size===false||$size<1||$size>self::MAX_BYTES) throw new \InvalidArgumentException('Images must be no larger than 2 MB.');
        $ext=strtolower(pathinfo($original,PATHINFO_EXTENSION));
        $finfo=finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo===false) throw new \RuntimeException('Image inspection is unavailable.');
        $mime=finfo_file($finfo,$tmp);
        finfo_close($finfo);
        $info=@getimagesize($tmp);
        if (!isset(self::TYPES[$ext])||self::TYPES[$ext]!==$mime||$info===false||($info['mime']??'')!==$mime) throw new \InvalidArgumentException('Only valid JPEG, PNG and GIF images are allowed.');
        $name=bin2hex(random_bytes(16)).'.'.($ext==='jpeg'?'jpg':$ext);
        $folder=dirname(__DIR__,2).'/public/uploads/';
        if (!is_dir($folder)||!is_writable($folder)||!move_uploaded_file($tmp,$folder.$name)) throw new \RuntimeException('The upload directory is not writable.');
        return $name;
    }
    public static function remove(?string $name): void {
        // Never remove bundled sample illustrations or arbitrary paths.
        if ($name===null||!preg_match('/^[a-f0-9]{32}\.(jpg|png|gif)$/D',$name)) return;
        $file=dirname(__DIR__,2).'/public/uploads/'.$name;
        if(is_file($file)&&!@unlink($file)) error_log('Forma: unable to remove uploaded image.');
    }
}
