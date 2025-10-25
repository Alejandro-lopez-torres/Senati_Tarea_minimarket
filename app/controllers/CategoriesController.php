<?php
class CategoriesController extends Controller {
    public function index(){
        $this->requireRole(['admin']);
        $data = (new Category())->all();
        $this->view('categories/index', ['categories' => $data]);
    }

    public function create(){
        $this->requireRole(['admin']);
        if($this->isPost()){
            $this->checkCsrf();
            (new Category())->create($_POST);
            $this->redirect('categories/index');
        }
        $this->view('categories/create', ['csrf' => $this->csrfToken()]);
    }

    public function edit($id){
        $this->requireRole(['admin']);
        $model = new Category();
        if($this->isPost()){
            $this->checkCsrf();
            $model->update($id, $_POST);
            $this->redirect('categories/index');
        }
        $this->view('categories/edit', ['category' => $model->find($id), 'csrf' => $this->csrfToken()]);
    }

    public function delete($id){
        $this->requireRole(['admin']);
        (new Category())->delete($id);
        $this->redirect('categories/index');
    }
}
