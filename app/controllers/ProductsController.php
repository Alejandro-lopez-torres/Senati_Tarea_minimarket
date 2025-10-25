<?php
class ProductsController extends Controller {
    public function index(){ $this->requireRole(['admin','assistant','secretary']); $data=(new Product())->all(); $this->view('products/index',['products'=>$data]); }
    public function create(){
        $this->requireRole(['admin','assistant','secretary']);
        $categories = (new Category())->all();
        if($this->isPost()){
            $this->checkCsrf();
            (new Product())->create($_POST); $this->redirect('products/index');
        }
        $this->view('products/create',['categories'=>$categories,'csrf'=>$this->csrfToken()]);
    }
    public function edit($id){
        $this->requireRole(['admin','assistant','secretary']);
        $model = new Product();
        $categories = (new Category())->all();
        if($this->isPost()){
            $this->checkCsrf();
            $model->update($id,$_POST); $this->redirect('products/index');
        }
        $this->view('products/edit',['product'=>$model->find($id),'categories'=>$categories,'csrf'=>$this->csrfToken()]);
    }
    public function delete($id){
        $this->requireRole(['admin','assistant','secretary']);
        (new Product())->delete($id); $this->redirect('products/index');
    }
}
