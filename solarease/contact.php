<?php require 'inc/db.php'; $ok=false;
if($_POST){chk();$n=trim($_POST['name']);$m=trim($_POST['mobile']);if($n&&preg_match('/^\d{10}$/',$m)){$pdo->prepare('INSERT INTO leads(name,mobile,message) VALUES(?,?,?)')->execute([$n,$m,trim($_POST['message'])]);$ok=true;}}
$title='Contact'; require 'inc/header.php'; ?>
<h2>Request a free solar quote</h2>
<form method="post" class="card narrow"><?php if($ok)echo '<p class="ok">Thanks, we will call you soon.</p>'; ?><input type="hidden" name="c" value="<?=csrf()?>"><label>Name<input name="name" required></label><label>Mobile number<input name="mobile" maxlength="10" required></label><label>What do you need?<textarea name="message" rows="3"></textarea></label><button>Send request</button></form>
<?php require 'inc/footer.php'; ?>
