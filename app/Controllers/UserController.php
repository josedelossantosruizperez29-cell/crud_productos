<?php
namespace App\Controllers;
use App\Models\User;
use Core\Controller;
use Core\View;

class UserController extends Controller{
    public function index(){
        $users = User::all();
         View::display('user/index',compact('users'));
    }
    public function create(){
        View::display('user/create');
    }
    public function store(){
        User::create($_POST);
        header('Location: /user');
    }
}