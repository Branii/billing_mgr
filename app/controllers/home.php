<?php

class home extends Controller
{
    public function notfound()
    {
        $this->view("html/notfound");
        $this->view->render();
    }

    public function print()
    {
        $this->view('html/prints/print_admin_a4');
        $this->view->render();
    }

    public function index()
    {
        $this->view('html/index');
        $this->view->render();
    }

    public function app()
    {
        $this->view('html/signin');
        $this->view->render();
    }

    public function products()
    {
        $this->view('execute/products',[
            'flag' => 'products',
        ]);
        $this->view->render();
    }

    public function home()
    {
        $this->view('html/home');
        $this->view->render();
    }

    public function signin(string $data)
    {
        $this->view('execute/authen',[
            'flag' => 'signin',
            'data' => $data
        ]);
        $this->view->render();
    }

    public function signout()
    {
        $this->view('execute/authen', [
            'flag' => 'signout',
        ]);
        $this->view->render();
    }

    public function getAdmins(int $page, int $limit)
    {
        $this->view('execute/admin', [
            'flag' => 'getAdmins',
            'page' => $page,
            'limit' => $limit,
        ]);
        $this->view->render();
    }

    public function createAdmin(string $data)
    {
        $this->view('execute/admin', [
            'flag' => 'createAdmin',
            'data' => $data
        ]);
        $this->view->render();
    }

    public function updateAdmin(string $data)
    {
        $this->view('execute/admin', [
            'flag' => 'updateAdmin',
            'data' => $data
        ]);
        $this->view->render();
    }

    public function deleteAdmin(string $data)
    {
        $this->view('execute/admin', [
            'flag' => 'deleteAdmin',
            'data' => $data
        ]);
        $this->view->render();
    }

    public function updateAdminPermissions(string $data)
    {
        $this->view('execute/admin', [
            'flag' => 'updateAdminPermissions',
            'data' => $data
        ]);
        $this->view->render();
    }

    public function getAdminPermissions(string $data)
    {
        $this->view('execute/admin', [
            'flag' => 'getAdminPermissions',
            'data' => $data
        ]);
        $this->view->render();
    }

}
