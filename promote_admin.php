<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/config.php';
$email=$argv[1]??'';if(!filter_var($email,FILTER_VALIDATE_EMAIL)){exit("Usage: php promote_admin.php email@example.com\n");}
$s=$db->prepare("UPDATE users SET role='admin' WHERE email=?");$s->execute([$email]);echo $s->rowCount()?"Administrator role assigned.\n":"Account not found.\n";
