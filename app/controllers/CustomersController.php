<?php
class CustomersController extends Controller {
    public function index(){ $this->requireRole(['admin','assistant','secretary']); $data=(new Customer())->all(); $this->view('customers/index', ['customers'=>$data]); }
    public function create(){
        $this->requireRole(['admin','assistant','secretary']);
        if($this->isPost()){
            $this->checkCsrf();
            (new Customer())->create($_POST);
            $this->redirect('customers/index');
        }
        $this->view('customers/create',['csrf'=>$this->csrfToken()]);
    }
    public function edit($id){
        $this->requireRole(['admin','assistant','secretary']);
        $model = new Customer();
        if($this->isPost()){
            $this->checkCsrf();
            $model->update($id,$_POST); $this->redirect('customers/index');
        }
        $this->view('customers/edit',['customer'=>$model->find($id),'csrf'=>$this->csrfToken()]);
    }
    public function delete($id){
        $this->requireRole(['admin','assistant','secretary']);
        (new Customer())->delete($id); $this->redirect('customers/index');
    }
}
