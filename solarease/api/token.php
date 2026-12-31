<?php // api/token.php — token generation + live queue status (FIFO by token_id)
require '../inc/db.php'; $u=need(); $a=$_GET['action']??$_POST['action']??''; if($_POST)chk();
if($a=='services')json(SERVICES);
if($a=='generate'){$svc=$_POST['service']??'';if(!in_array($svc,SERVICES,true))json(['error'=>'Choose a valid service'],422);
 $d=$pdo->prepare("SELECT 1 FROM tokens WHERE user_id=? AND service_type=? AND status IN('waiting','in_progress')");$d->execute([$u['id'],$svc]);
 if($d->fetch())json(['error'=>'You already have an active token for this service'],409);
 try{$pdo->beginTransaction();
  $n=$pdo->query("SELECT COUNT(*) FROM tokens WHERE DATE(created_at)=CURDATE() FOR UPDATE")->fetchColumn()+1;
  $no='T'.date('ymd').'-'.str_pad($n,3,'0',STR_PAD_LEFT);
  $pos=$pdo->query("SELECT COUNT(*) FROM tokens WHERE status='waiting'")->fetchColumn()+1;
  $pdo->prepare('INSERT INTO tokens(user_id,token_no,service_type) VALUES(?,?,?)')->execute([$u['id'],$no,$svc]);
  $pdo->prepare('INSERT INTO queues(token_id,position_no,estimated_wait) VALUES(?,?,?)')->execute([$pdo->lastInsertId(),$pos,$pos*MIN_PER_TOKEN]);
  $pdo->commit();json(['token_no'=>$no,'position'=>$pos,'wait'=>$pos*MIN_PER_TOKEN]);
 }catch(PDOException $x){$pdo->rollBack();json(['error'=>'Could not issue token, try again'],500);}}
if($a=='status'){$s=$pdo->prepare("SELECT t.token_id,token_no,service_type,status,counter_id FROM tokens t JOIN queues q USING(token_id) WHERE user_id=? AND status IN('waiting','in_progress') ORDER BY token_id DESC LIMIT 1");$s->execute([$u['id']]);$t=$s->fetch();
 if($t){if($t['status']=='waiting'){$c=$pdo->prepare("SELECT COUNT(*) FROM tokens WHERE status='waiting' AND token_id<?");$c->execute([$t['token_id']]);$t['position']=$c->fetchColumn()+1;}else $t['position']=0;
  $t['wait']=$t['position']*MIN_PER_TOKEN;}
 json(['token'=>$t?:null]);}
json(['error'=>'Unknown action'],400);
