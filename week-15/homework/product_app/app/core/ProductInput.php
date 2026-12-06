<?php
// Le Thu Phuong | 23070512 | Homework 15
namespace App\Core;
use App\Models\CategoryModel;
final class ProductInput {
    public static function validate(CategoryModel $categories, ?array $row = null): array {
        $data=['name'=>input($_POST,'name'),'description'=>input($_POST,'description'),'price'=>input($_POST,'price'),'category_id'=>input($_POST,'category_id'),'image'=>$row['image']??null]; $errors=[];
        if($data['name']===''||length_of($data['name'])>200) $errors['name']='Enter a name of 1–200 characters.';
        if(length_of($data['description'])>5000) $errors['description']='Use no more than 5,000 characters.';
        if(!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D',$data['price'])||(float)$data['price']<=0) $errors['price']='Enter a positive price, up to 99,999,999.99.';
        $cat=positive_id($data['category_id']);
        if($data['category_id']!==''&&(!$cat||!$categories->find($cat))) $errors['category_id']='Select an existing category.';
        $newImage=null;
        if(!$errors) { try { $newImage=ImageUpload::save($_FILES['image']??null); } catch(\InvalidArgumentException $ex) { $errors['image']=$ex->getMessage(); } catch(\RuntimeException $ex) { $errors['image']='Image could not be saved. Check uploads folder permissions.'; } }
        return [$data, $errors, $cat, $newImage];
    }
}
