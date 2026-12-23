<?php
require __DIR__.'/../config/database.php';
session_start();
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
$_SESSION['csrf']??=bin2hex(random_bytes(32));$db=db();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
if(!hash_equals($_SESSION['csrf'],$_POST['csrf']??'')){http_response_code(403);exit;}
$a=$_POST['action']??'';
if($a==='login'){
$q=$db->prepare("SELECT * FROM users WHERE email=?");$q->execute([$_POST['email']??'']);$u=$q->fetch();
if($u && password_verify($_POST['password']??'',$u['password_hash']) && $u['role']==='admin'){session_regenerate_id(true);$_SESSION['admin']=$u['id'];$_SESSION['csrf']=bin2hex(random_bytes(32));header('Location: admin.php');exit;}
$error='Credenciales incorrectas.';
}elseif(!empty($_SESSION['admin'])){
if($a==='logout'){session_destroy();header('Location: admin.php');exit;}
if($a==='page'){
$slug=$_POST['slug']??'';if(!preg_match('/^[a-z0-9-]{1,100}$/',$slug))exit('Identificador inválido');
$db->prepare('INSERT INTO pages(slug,title,body,published) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE title=VALUES(title),body=VALUES(body),published=VALUES(published)')->execute([$slug,$_POST['title'],$_POST['body'],isset($_POST['published'])?1:0]);
}
if($a==='project'){
$id=(int)($_POST['id']??0);$data=[$_POST['title'],$_POST['description'],$_POST['location'],$_POST['status'],isset($_POST['published'])?1:0];
if($id){$db->prepare('UPDATE projects SET title=?,description=?,location=?,status=?,published=? WHERE id=?')->execute([...$data,$id]);}else{$db->prepare('INSERT INTO projects(title,description,location,status,published) VALUES(?,?,?,?,?)')->execute($data);$id=(int)$db->lastInsertId();}
foreach($_FILES['photos']['tmp_name']??[] as $i=>$tmp){
if($_FILES['photos']['error'][$i]!==UPLOAD_ERR_OK||$_FILES['photos']['size'][$i]>8000000||!is_uploaded_file($tmp))continue;
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
if(!$ext||!getimagesize($tmp))continue;
$name=bin2hex(random_bytes(20)).'.'.$ext;
if(move_uploaded_file($tmp,__DIR__.'/uploads/'.$name))$db->prepare('INSERT INTO project_images(project_id,filename) VALUES(?,?)')->execute([$id,$name]);
}}
header('Location: admin.php');exit;
}}
function token(){echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administración CUBIK</title><link rel="stylesheet" href="assets/site.css"></head><body><header><a class="brand" href="./">CUBIK HOME</a> Administración</header><main class="section"><h1>Panel administrativo</h1><?php if(empty($_SESSION['admin'])):?><form method="post"><?php token();?><input type="hidden" name="action" value="login"><label>Correo<input type="email" name="email" required></label><label>Contraseña<input type="password" name="password" required></label><p><?=e($error)?></p><button class="cta">Ingresar</button></form><?php else:?><form method="post"><?php token();?><button name="action" value="logout">Cerrar sesión</button></form><h2>Contenido corporativo</h2><?php $pages=$db->query('SELECT * FROM pages')->fetchAll();$pages[]=['slug'=>'','title'=>'','body'=>'','published'=>0];foreach($pages as $p):?><details><summary><?=e($p['title']?:'Nueva página o política')?></summary><form method="post"><?php token();?><input type="hidden" name="action" value="page"><label>Identificador<input name="slug" required value="<?=e($p['slug'])?>"></label><label>Título<input name="title" required value="<?=e($p['title'])?>"></label><label>Contenido<textarea name="body" required><?=e($p['body'])?></textarea></label><label><input type="checkbox" name="published" <?=$p['published']?'checked':''?>> Publicar</label><button class="cta">Guardar</button></form></details><?php endforeach;?><h2>Proyectos</h2><?php $projects=$db->query('SELECT * FROM projects ORDER BY id DESC')->fetchAll();$projects[]=['id'=>0,'title'=>'','description'=>'','location'=>'','status'=>'design','published'=>0];foreach($projects as $p):?><details><summary><?=e($p['title']?:'Nuevo proyecto')?></summary><form method="post" enctype="multipart/form-data"><?php token();?><input type="hidden" name="action" value="project"><input type="hidden" name="id" value="<?=e($p['id'])?>"><label>Nombre<input name="title" required value="<?=e($p['title'])?>"></label><label>Descripción<textarea name="description" required><?=e($p['description'])?></textarea></label><label>Ubicación<input name="location" value="<?=e($p['location'])?>"></label><label>Estado<select name="status"><?php foreach(['design'=>'Diseño','active'=>'En ejecución','completed'=>'Finalizado'] as $k=>$v):?><option value="<?=$k?>" <?=$p['status']===$k?'selected':''?>><?=$v?></option><?php endforeach;?></select></label><label>Fotografías<input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp"></label><label><input type="checkbox" name="published" <?=$p['published']?'checked':''?>> Publicar</label><button class="cta">Guardar proyecto</button></form></details><?php endforeach;?><h2>Cotizaciones</h2><?php foreach($db->query('SELECT * FROM quotes ORDER BY id DESC') as $q):?><article><h3><?=e($q['name'])?></h3><p><?=e($q['email'])?> · <?=e($q['created_at'])?></p><p><?=nl2br(e($q['message']))?></p></article><?php endforeach;?><?php endif;?></main></body></html>