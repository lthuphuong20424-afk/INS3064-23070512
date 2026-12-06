<?php
// Le Thu Phuong | 23070512 | Homework 14 | 2026-12-06
namespace App\Controllers;
use App\Models\CategoryModel;
final class CategoryController {
    private CategoryModel $model;
    public function __construct() { $this->model=new CategoryModel(); }
    public function index(): void { render('categories/index',['title'=>'Categories','active'=>'categories','categories'=>$this->model->all()]); }
    public function create(): void { $this->form(['name'=>'','description'=>'']); }
    public function edit(): void { if($row=$this->record()) $this->form($row); }
    private function record(): ?array { $id=positive_id($_GET['id']??null); $row=$id?$this->model->find($id):null; if(!$row) not_found(); return $row; }
    private function form(array $data,array $errors=[]): void { $edit=isset($data['id']); render('categories/'.($edit?'edit':'create'),['title'=>$edit?'Edit category':'New category','active'=>'categories','data'=>$data,'errors'=>$errors]); }
    public function store(): void { $this->save(null); }
    public function update(): void { if($row=$this->record()) $this->save($row); }
    private function save(?array $row): void {
        $data=['name'=>input($_POST,'name'),'description'=>input($_POST,'description')]; $errors=[];
        if($data['name']===''||length_of($data['name'])>100) $errors['name']='Enter a name of 1–100 characters.';
        if(length_of($data['description'])>5000) $errors['description']='Use no more than 5,000 characters.';
        if($errors) { $this->form($data+($row?['id'=>$row['id']]:[]),$errors); return; }
        if($row) $this->model->update((int)$row['id'],$data); else $this->model->create($data);
        flash($row?'Category updated successfully.':'Category created successfully.'); redirect('/categories');
    }
    public function confirmDelete(): void { if($row=$this->record()) render('confirm',['title'=>'Delete category','active'=>'categories','row'=>$row,'kind'=>'category','action'=>url('/categories/delete',['id'=>$row['id']]),'back'=>url('/categories'),'detail'=>'Products in this category will remain in the catalog as Uncategorized.']); }
    public function delete(): void { if(!$row=$this->record()) return; $ok=$this->model->delete((int)$row['id']); flash($ok?'Category deleted. Its products remain in the catalog.':'Category already removed.',$ok?'success':'warning'); redirect('/categories'); }
}
