<?php
require 'config.php'; require_login();
$id=(int)$_SESSION['user_id'];
$s=$db->prepare('SELECT id FROM users WHERE id=?');$s->execute([$id]);if(!$s->fetchColumn()){session_destroy();header('Location: login.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_valid()){http_response_code(403);exit('Invalid form token.');}
 $rid=filter_var($_POST['resource_id']??'',FILTER_VALIDATE_INT);$action=$_POST['action']??'';
 if($rid && in_array($action,['start','complete','reset'],true)){
 $p=['start'=>50,'complete'=>100,'reset'=>0][$action];
 $s=$db->prepare('INSERT INTO training_progress(user_id,resource_id,progress) SELECT ?,id,? FROM resources WHERE id=? ON CONFLICT(user_id,resource_id) DO UPDATE SET progress=excluded.progress');$s->execute([$id,$p,$rid]);
 $_SESSION['resource_notice']=$s->rowCount()?'Learning progress saved.':'Resource unavailable.';
 }
 header('Location: resources.php');exit;
}
$notice=$_SESSION['resource_notice']??'';unset($_SESSION['resource_notice']);
$category=is_string($_GET['category']??null)?$_GET['category']:'';
$categories=$db->query('SELECT DISTINCT category FROM resources ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
$s=$db->prepare('SELECT r.*,COALESCE(p.progress,0) AS progress FROM resources r LEFT JOIN training_progress p ON p.resource_id=r.id AND p.user_id=? WHERE (? = \'\' OR r.category=?) ORDER BY r.category,r.title');$s->execute([$id,$category,$category]);$rows=$s->fetchAll(PDO::FETCH_ASSOC);
$page_title='Learning resources';require 'header.php';?>
<section class="dash"><span class="eyebrow">BUILD YOUR SKILLS</span><h1>Learning resources</h1><p>Explore tutorials and record your own learning progress.</p>
<?php if($notice):?><p class="event-notice" role="status"><?=e($notice)?></p><?php endif;?>
<form method="get" class="resource-filter"><label for="category">Filter by category</label><select id="category" name="category"><option value="">All categories</option><?php foreach($categories as $c):?><option value="<?=e($c)?>" <?=$category===$c?'selected':''?>><?=e($c)?></option><?php endforeach;?></select><button class="button">Filter</button></form>
<?php if(!$rows):?><p>No resources available in this category.</p><?php endif;?>
<div class="grid event-grid"><?php foreach($rows as $r):$p=(int)$r['progress'];?><article><span class="event-tag"><?=e($r['category'])?></span><h3><?=e($r['title'])?></h3><p><?=e($r['description'])?></p><?php if(filter_var($r['url'],FILTER_VALIDATE_URL)&&in_array(parse_url($r['url'],PHP_URL_SCHEME),['http','https'],true)):?><p><a href="<?=e($r['url'])?>" target="_blank" rel="noopener noreferrer">Open tutorial ↗</a></p><?php endif;?><p><?= $p===100?'Completed':($p?'In progress':'Not started')?> · <?=$p?>%</p><progress max="100" value="<?=$p?>"></progress><form method="post" class="resource-actions"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="resource_id" value="<?=(int)$r['id']?>"><?php if($p===0):?><button class="button secondary" name="action" value="start">Mark in progress</button><?php endif;?><?php if($p<100):?><button class="button" name="action" value="complete">Mark completed</button><?php endif;?><?php if($p>0):?><button class="button secondary" name="action" value="reset">Reset progress</button><?php endif;?></form></article><?php endforeach;?></div><p><a href="dashboard.php">Back to dashboard</a></p></section><?php require 'footer.php';?>
