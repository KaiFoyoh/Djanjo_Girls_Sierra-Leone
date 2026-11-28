<?php
require 'config.php'; require_login();
$id=(int)$_SESSION['user_id'];
$s=$db->prepare('SELECT id FROM users WHERE id=?');$s->execute([$id]);if(!$s->fetchColumn()){session_destroy();header('Location: login.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_valid()){http_response_code(403);exit('Invalid form token. Refresh and try again.');}
 $event=filter_var($_POST['event_id']??'',FILTER_VALIDATE_INT);$action=$_POST['action']??'';
 if($event && $action==='register'){
  $s=$db->prepare("INSERT OR IGNORE INTO event_registrations(user_id,event_id) SELECT ?,id FROM events WHERE id=? AND datetime(event_date)>=datetime('now')");$s->execute([$id,$event]);
  $_SESSION['event_notice']=$s->rowCount()?'Registration successful.':'Already registered or event unavailable.';
 }elseif($event && $action==='cancel'){
  $s=$db->prepare("DELETE FROM event_registrations WHERE user_id=? AND event_id=? AND status='registered' AND event_id IN (SELECT id FROM events WHERE datetime(event_date)>=datetime('now'))");$s->execute([$id,$event]);$_SESSION['event_notice']=$s->rowCount()?'Registration cancelled.':'Registration cannot be cancelled.';
 }else{$_SESSION['event_notice']='Invalid request.';}
 header('Location: events.php');exit;
}
$notice=$_SESSION['event_notice']??'';unset($_SESSION['event_notice']);
$s=$db->prepare("SELECT e.*,r.status,datetime(e.event_date)>=datetime('now') AS upcoming FROM events e LEFT JOIN event_registrations r ON r.event_id=e.id AND r.user_id=? WHERE datetime(e.event_date)>=datetime('now') OR r.user_id IS NOT NULL ORDER BY upcoming DESC,e.event_date");$s->execute([$id]);$events=$s->fetchAll(PDO::FETCH_ASSOC);
$page_title='Events and workshops';require 'header.php';?>
<section class="dash"><span class="eyebrow">LEARN TOGETHER</span><h1>Events &amp; workshops</h1><p>Build your skills and connect with the community.</p><?php if($notice):?><p class="event-notice" role="status"><?=e($notice)?></p><?php endif;?><?php if(!$events):?><p>No workshops available yet.</p><?php endif;?><div class="grid event-grid"><?php foreach($events as $event):?><article><span class="event-tag"><?=e($event['status']?ucfirst($event['status']):'Open for registration')?></span><h3><?=e($event['title'])?></h3><p class="event-meta"><?=e(date('D, d M Y · H:i',strtotime($event['event_date'])))?> GMT</p><p><?=e($event['location'])?></p><p class="event-description"><?=e($event['description'])?></p><?php if($event['upcoming'] && $event['status']!=='attended'):?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="event_id" value="<?=(int)$event['id']?>"><button class="button <?=$event['status']?'secondary':''?>" name="action" value="<?=$event['status']?'cancel':'register'?>"><?=$event['status']?'Cancel registration':'Register for workshop'?></button></form><?php else:?><p>Event closed · <?=e($event['status']??'Not registered')?></p><?php endif;?></article><?php endforeach;?></div><p><a href="dashboard.php">Back to dashboard</a></p></section><?php require 'footer.php';?>
