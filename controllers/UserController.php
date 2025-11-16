<?php
require_once __DIR__.'/../models/UserModel.php';

class UserController {

public function register(){
  $post=['username'=>'','password'=>''];
  $errors=[];

  if($_SERVER['REQUEST_METHOD']==='POST'){
    $post['username']=trim($_POST['username']??'');
    $post['password']=trim($_POST['password']??'');

    if($post['username']==='') $errors['username']='Username required.';
    if($post['password']==='') $errors['password']='Password required.';

    if(empty($errors)){
      $id=UserModel::createUser($post);
      if($id){ header("Location: profile.php?id=$id"); exit; }
      else $errors['db']='Database insert failed.';
    }
  }

  $user=null;
  require __DIR__.'/../views/profile/create.php';
}

public static function show(){
  $id=$_GET['id']??null;
  if(!$id){ header("Location: index.php?error=noid"); exit; }

  $user=UserModel::getUserById($id);
  if(!$user){ header("Location: index.php?error=notfound"); exit; }

  require __DIR__.'/../views/profile/show.php';
}

public static function edit(){
  $id=$_GET['id']??null;
  if($id){
    $user=UserModel::getUserById($id);
    if($user){
      $post=[]; $errors=[];
      require __DIR__.'/../views/profile/edit.php';
      return;
    }
  }
  header("Location: index.php?error=notfound"); exit;
}

public static function update(){
  $id=$_POST['id']??null;
  $u=trim($_POST['username']??'');
  $p=trim($_POST['password']??'');

  $errors=[];
  if($u==='') $errors['username']='Username required.';
  if($p==='') $errors['password']='Password required.';

  if(empty($errors) && $id){
    if(UserModel::updateUser($id,$u,$p)){
      header("Location: profile.php?id=$id&success=updated");
      exit;
    } else {
      $errors['db']='Update failed.';
    }
  }

  $user=['id'=>$id,'username'=>$u,'password'=>$p];
  $post=['username'=>$u,'password'=>$p];
  require __DIR__.'/../views/profile/edit.php';
}

public static function deactivate(){
  $id=$_POST['id']??$_GET['id']??null;

  if($_SERVER['REQUEST_METHOD']==='POST'){
    if($id && UserModel::deactivateUser($id)){
      header("Location: index.php?success=deactivated");
      exit;
    }
    header("Location: index.php?error=deactivatefail");
    exit;
  }

  if($id && $user=UserModel::getUserById($id)){
    require __DIR__.'/../views/profile/deactivate.php';
    return;
  }

  header("Location: index.php?error=notfound");
  exit;
}

}