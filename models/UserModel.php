<?php
require_once __DIR__.'/../db_connect.php';
class UserModel {
  protected static function getDB(){ global $pdo; return $pdo; }

  public static function createUser($p){
    $db=self::getDB();
    $s=$db->prepare("INSERT INTO users (username,password) VALUES (:u,:p)");
    $ok=$s->execute([':u'=>$p['username'],':p'=>$p['password']]);
    return $ok?$db->lastInsertId():false;
  }

  public static function getUserById($id){
    $db=self::getDB();
    $s=$db->prepare("SELECT * FROM users WHERE id=:id LIMIT 1");
    $s->execute([':id'=>$id]);
    return $s->fetch();
  }

  public static function updateUser($id,$u,$p){
    $db=self::getDB();
    $s=$db->prepare("UPDATE users SET username=:u,password=:p WHERE id=:id LIMIT 1");
    return $s->execute([':u'=>$u,':p'=>$p,':id'=>$id]);
  }

  public static function deactivateUser($id){
    $db=self::getDB();
    $s=$db->prepare("UPDATE users SET is_blocked=1 WHERE id=:id LIMIT 1");
    return $s->execute([':id'=>$id]);
  }
}