<?php
// Local development only. Remove before deployment.
if(!in_array($_SERVER['REMOTE_ADDR']??'', ['127.0.0.1','::1'],true)){http_response_code(403);exit('Local setup only.');}
require 'config.php';require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_valid()){http_response_code(403);exit('Invalid token.');}
 $s=$db->prepare("INSERT INTO events(title,description,event_date,location) SELECT ?,?,?,? WHERE NOT EXISTS(SELECT 1 FROM events WHERE title=?)");
 foreach([['HTML & CSS Fundamentals','Build your first responsive web page.',7],['Introduction to PHP','Learn forms, sessions and server-side programming.',14],['SQLite Database Workshop','Practice database queries and relationships.',21]] as $v){$title='Demo: '.$v[0];$s->execute([$title,$v[1],gmdate('Y-m-d 10:00:00',time()+$v[2]*86400),'Demo training venue, Freetown',$title]);}
 header('Location: events.php');exit;
}
$page_title='Demo workshops';require 'header.php';?><section class="dash"><h1>Load sample workshops</h1><p>These fictional workshops are for local testing only. Existing workshops are not overwritten.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><button class="button">Add sample workshops</button></form></section><?php require 'footer.php';?>
