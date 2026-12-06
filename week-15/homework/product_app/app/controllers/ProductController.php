<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Core\ImageUpload;
final class ProductController {
    private ProductModel $model;
    private CategoryModel $categories;
    public function __construct() { $this->model=new ProductModel(); $this->categories=new CategoryModel(); }
    public function index(): void {
        $search=input($_GET,'q'); $category=positive_id($_GET['category']??null); $categories=$this->categories->all();
        $total=$this->model->count($search,$category); $pages=max(1,(int)ceil($total/10)); $page=min($pages,positive_id($_GET['page']??null)??1);
        render('products/index',['title'=>'Product catalog','active'=>'products','products'=>$this->model->page($search,$category,10,($page-1)*10),'categories'=>$categories,'total'=>$total,'allTotal'=>$this->model->count(),'page'=>$page,'pages'=>$pages,'search'=>$search,'category'=>$category]);
    }
    private function record(): ?array { $id=positive_id($_GET['id']??null); $row=$id?$this->model->find($id):null; if(!$row) not_found(); return $row; }
    public function show(): void { if($row=$this->record()) render('products/show',['title'=>$row['name'],'active'=>'products','row'=>$row]); }
    private function form(array $data,array $errors=[]): void { $edit=isset($data['id']); render('products/'.($edit?'edit':'create'),['title'=>$edit?'Edit product':'New product','active'=>'products','data'=>$data,'errors'=>$errors,'categories'=>$this->categories->all()]); }
    public function create(): void { $this->form(['name'=>'','description'=>'','price'=>'','category_id'=>'','image'=>null]); }
    public function edit(): void { if($row=$this->record()) $this->form($row); }
    public function store(): void { $this->save(null); }
    public function update(): void { if($row=$this->record()) $this->save($row); }
    private function save(?array $row): void {
        [$data,$errors,$cat,$newImage] = \App\Core\ProductInput::validate($this->categories,$row);
        if($errors) { $this->form($data+($row?['id'=>$row['id']]:[]),$errors); return; }
        $data['category_id']=$cat; $data['image']=$newImage??$data['image'];
        try { if($row) $this->model->update((int)$row['id'],$data); else $this->model->create($data); }
        catch(\PDOException $ex) { ImageUpload::remove($newImage); if($ex->getCode()==='23000') { $data['image']=$row['image']??null; $this->form($data+($row?['id'=>$row['id']]:[]),['category_id'=>'The selected category changed. Please select it again.']); return; } throw $ex; }
        if($row&&$newImage!==null) ImageUpload::remove($row['image']);
        flash($row?'Product updated successfully.':'Product created successfully.'); redirect();
    }
    public function confirmDelete(): void { if($row=$this->record()) render('confirm',['title'=>'Delete product','active'=>'products','row'=>$row,'kind'=>'product','action'=>url('/products/delete',['id'=>$row['id']]),'back'=>url('/'),'detail'=>'This product will be removed permanently. Its category and other products are not affected.']); }
    public function delete(): void { if(!$row=$this->record()) return; $ok=$this->model->delete((int)$row['id']); if($ok) ImageUpload::remove($row['image']); flash($ok?'Product deleted successfully.':'Product already removed.',$ok?'success':'warning'); redirect(); }
}
