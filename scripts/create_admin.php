<?php
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/../config/database.php';
$email=$argv[1]??'';if(!filter_var($email,FILTER_VALIDATE_EMAIL))exit("Uso: php scripts/create_admin.php correo\n");
fwrite(STDOUT,"Contraseña (mínimo 12 caracteres): ");$password=rtrim(fgets(STDIN),"\r\n");if(strlen($password)<12)exit("Contraseña demasiado corta\n");
db()->prepare("INSERT INTO users(email,password_hash,role) VALUES(?,?,'admin')")->execute([$email,password_hash($password,PASSWORD_DEFAULT)]);
echo "Administrador creado.\n";
