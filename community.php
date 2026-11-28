<?php
require 'config.php'; require_login(); $id=(int)$_SESSION['user_id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_valid()){http_response_code(403);exit('Invalid form token.');}
 $body=trim(is_string($_POST['content']??null)?$_POST['content']:''); $title=trim(is_string($_POST['title']??null)?$_POST['title']:''); $action=$_POST['action']??''; $notice='Please enter valid text.';
 if($body!=='' && strlen($body)<=5000){
 if($action==='post' && $title!=='' && strlen($title)<=150){$s=$db->prepare('INSERT INTO posts(user_id,title,content) VALUES(?,?,?)');$s->execute([$id,$title,$body]);$notice='Discussion published.';}
 if($action==='comment' && ($pid=filter_var($_POST['post_id']??'',FILTER_VALIDATE_INT))){$s=$db->prepare('INSERT INTO comments(post_id,user_id,content) SELECT id,?,? FROM posts WHERE id=?');$s->execute([$id,$body,$pid]);$notice=$s->rowCount()?'Comment published.':'Discussion unavailable.';}}
 $_SESSION['community_notice']=$notice;header('Location: community.php');exit;
}
$notice=$_SESSION['community_notice']??'';unset($_SESSION['community_notice']);
$posts=$db->query('SELECT p.*,u.name FROM posts p JOIN users u ON u.id=p.user_id ORDER BY p.id DESC')->fetchAll(PDO::FETCH_ASSOC);
$comments=$db->prepare('SELECT c.*,u.name FROM comments c JOIN users u ON u.id=c.user_id WHERE c.post_id=? ORDER BY c.id');
$page_title='Community forum';require 'header.php';?>
<section class="dash"><span class="eyebrow">CONNECT AND SHARE</span><h1>Community forum</h1><p>Ask questions and share your learning experiences.</p><?php if($notice):?><p class="event-notice" role="status"><?=e($notice)?></p><?php endif;?>
<article class="community-card"><h2>Start a discussion</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Title<input name="title" maxlength="150" required></label><label>Message<textarea name="content" maxlength="5000" rows="4" required></textarea></label><button class="button" name="action" value="post">Publish discussion</button></form></article>
<?php if(!$posts):?><p>No discussions yet. Start the conversation!</p><?php endif;foreach($posts as $p):?><article class="community-card"><h2><?=e($p['title'])?></h2><p class="eyebrow"><?=e($p['name'])?> · <?=e($p['created_at'])?> UTC</p><p class="discussion-text"><?=e($p['content'])?></p><h3>Comments</h3><?php $comments->execute([$p['id']]);foreach($comments->fetchAll(PDO::FETCH_ASSOC) as $c):?><div class="comment"><strong><?=e($c['name'])?></strong><p class="discussion-text"><?=e($c['content'])?></p></div><?php endforeach;?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="post_id" value="<?=(int)$p['id']?>"><label>Your comment<textarea name="content" rows="2" maxlength="5000" required></textarea></label><button class="button" name="action" value="comment">Post comment</button></form></article><?php endforeach;?><p><a href="dashboard.php">Back to dashboard</a></p></section><?php require 'footer.php';?>
