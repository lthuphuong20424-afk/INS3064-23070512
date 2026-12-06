<?php
// Le Thu Phuong | 23070512 | Homework 15
namespace App\Controllers;
use App\Core\ImageUpload;
use App\Core\ProductInput;
use App\Models\ProductModel;
use App\Models\CategoryModel;
final class ApiController {
    public static function respond(int $status, bool $success, $data = null, string $message = '', array $errors = [], array $extra = []): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success'=>$success,'data'=>$data,'message'=>$message,'errors'=>(object)$errors]+$extra, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
    }
    private function format(array $row): array {
        $row['id']=(int)$row['id'];
        $row['image_url']=image_url($row['image']);
        return $row;
    }
    public function index(): void {
        $search=input($_GET,'search'); $raw=input($_GET,'category_id'); $category=positive_id($raw);
        if(length_of($search)>200 || ($raw!=='' && !$category)) { self::respond(400,false,null,'Invalid search or category filter.'); return; }
        $model=new ProductModel(); $total=$model->count($search,$category);
        $pages=max(1,(int)ceil($total/10)); $page=min($pages,positive_id($_GET['page']??null)??1);
        $rows=array_map([$this,'format'],$model->page($search,$category,10,($page-1)*10));
        self::respond(200,true,$rows,'Products loaded.',[],['pagination'=>['page'=>$page,'pages'=>$pages,'total'=>$total,'per_page'=>10,'all_total'=>$model->count()]]);
    }
    public function categories(): void { self::respond(200,true,(new CategoryModel())->all(),'Categories loaded.'); }
    public function store(): void {
        $model=new ProductModel();
        [$data,$errors,$cat,$newImage]=ProductInput::validate(new CategoryModel());
        if($errors) { self::respond(400,false,null,'Validation failed.',$errors); return; }
        $data['category_id']=$cat; $data['image']=$newImage;
        try { $id=$model->create($data); }
        catch(\Throwable $ex) {
            ImageUpload::remove($newImage);
            if($ex instanceof \PDOException && (string)$ex->getCode()==='23000') { self::respond(400,false,null,'Validation failed.',['category_id'=>'The selected category changed. Please select it again.']); return; }
            throw $ex;
        }
        $row=$model->find($id);
        if(!$row) { self::respond(500,false,null,'Product was saved but could not be retrieved. Refresh the list before retrying.'); return; }
        $product=$this->format($row);
        self::respond(201,true,$product,'Product created successfully.',[],['product'=>$product]);
    }
    public function delete(int $id): void {
        $model=new ProductModel(); $row=$model->find($id);
        if(!$row || !$model->delete($id)) { self::respond(404,false,null,'Product not found.'); return; }
        ImageUpload::remove($row['image']);
        self::respond(200,true,['id'=>$id],'Product deleted successfully.');
    }
}
