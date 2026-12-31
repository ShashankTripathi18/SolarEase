<?php require 'inc/db.php'; $err='';
if($_POST){chk();$n=trim($_POST['name']);$m=trim($_POST['mobile']);$p=$_POST['password'];
 if(!$n||!preg_match('/^\d{10}$/',$m)||strlen($p)<6||$p!==$_POST['confirm'])$err='Enter your name, a 10-digit mobile number, and matching passwords of 6+ characters.';
 else try{$pdo->prepare('INSERT INTO users(name,mobile,email,password_hash) VALUES(?,?,?,?)')->execute([$n,$m,trim($_POST['email'])?:null,password_hash($p,PASSWORD_DEFAULT)]);header('Location: login.php?new=1');exit;}
 catch(PDOException $x){$err='That mobile number or email is already registered.';}}
$title='Register';require 'inc/header.php'; ?>
<form method="post" class="card narrow"><h2>Create your account</h2><?php if($err)echo '<p class="err">'.e($err).'</p>'; ?>
<input type="hidden" name="c" value="<?=csrf()?>"><label>Full name<input name="name" required></label><label>Mobile number<input name="mobile" inputmode="numeric" maxlength="10" required></label><label>Email (optional)<input type="email" name="email"></label><label>Password<input type="password" name="password" required></label><label>Confirm password<input type="password" name="confirm" required></label><button>Register</button></form>
<?php require 'inc/footer.php'; ?>
