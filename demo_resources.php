<?php
if(!in_array($_SERVER['REMOTE_ADDR']??'', ['127.0.0.1','::1'],true)){http_response_code(403);exit('Local setup only.');}
require 'config.php';require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_valid()){http_response_code(403);exit('Invalid token.');}
 $s=$db->prepare('INSERT INTO resources(title,description,category,url) SELECT ?,?,?,? WHERE NOT EXISTS(SELECT 1 FROM resources WHERE title=?)');
 foreach([
 ['HTML fundamentals','Learn semantic page structure.','HTML','https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Structuring_content'],
 ['CSS fundamentals','Learn styling and responsive layouts.','CSS','https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Styling_basics'],
 ['PHP getting started','Learn PHP syntax and server-side programming.','PHP','https://www.php.net/manual/en/getting-started.php'],
 ['SQLite introduction','Explore relational database concepts.','SQLite','https://www.sqlite.org/quickstart.html'],
 ['JavaScript fundamentals','Learn browser programming.','JavaScript','https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide'],
 ['Django Girls tutorial','Build a web application with Python and Django.','Web Development','https://tutorial.djangogirls.org/en/']
 ] as $r){$s->execute([...$r,$r[0]]);}
 header('Location: resources.php');exit;
}
$page_title='Load learning resources';require 'header.php';?><section class="dash"><h1>Load sample learning resources</h1><p>Add six links to public tutorials. Existing resources and progress are preserved.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><button class="button">Add sample resources</button></form></section><?php require 'footer.php';?>
