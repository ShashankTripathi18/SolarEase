<?php require 'inc/db.php'; $err='';
if($_POST){chk();$s=$pdo->prepare('SELECT * FROM users WHERE mobile=? OR email=?');$s->execute([trim($_POST['id']),trim($_POST['id'])]);$r=$s->fetch();
 if($r&&password_verify($_POST['password'],$r['password_hash'])){session_regenerate_id(true);$_SESSION['u']=['id'=>$r['user_id'],'name'=>$r['name'],'role'=>$r['role']];$_SESSION['c']=bin2hex(random_bytes(16));header('Location: '.($r['role']=='admin'?'admin/':'dashboard.php'));exit;}
 $err='Mobile/email or password is incorrect.';}
$title='Log in';require 'inc/header.php'; ?>
<form method="post" class="card narrow"><h2>Log in</h2><?php if(isset($_GET['new']))echo '<p class="ok">Account created. Log in to continue.</p>'; if($err)echo '<p class="err">'.e($err).'</p>'; ?>
<input type="hidden" name="c" value="<?=csrf()?>"><label>Mobile number or email<input name="id" required></label><label>Password<input type="password" name="password" required></label><button>Log in</button></form>
<?php require 'inc/footer.php'; ?>
