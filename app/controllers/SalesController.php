<?php
class SalesController extends Controller {
    public function index(){ $this->requireRole(['admin','assistant','secretary']); $data=(new Sale())->all(); $this->view('sales/index',['sales'=>$data]); }
    public function create(){
        $this->requireRole(['admin','assistant','secretary']);
        $customers = (new Customer())->all();
        $products = (new Product())->all();
        if($this->isPost()){
            $this->checkCsrf();
            (new Sale())->create($_POST); $this->redirect('sales/index');
        }
        $this->view('sales/create',['customers'=>$customers,'products'=>$products,'csrf'=>$this->csrfToken()]);
    }
    public function edit($id){
        $this->requireRole(['admin','assistant','secretary']);
        $model = new Sale();
        $customers = (new Customer())->all();
        $products = (new Product())->all();
        if($this->isPost()){
            $this->checkCsrf();
            $model->update($id,$_POST); $this->redirect('sales/index');
        }
        $this->view('sales/edit',['sale'=>$model->find($id),'customers'=>$customers,'products'=>$products,'csrf'=>$this->csrfToken()]);
    }
    public function delete($id){
        $this->requireRole(['admin','assistant','secretary']);
        (new Sale())->delete($id); $this->redirect('sales/index');
    }
}
