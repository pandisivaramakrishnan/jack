<?php
$pageTitle='Request item';require_once __DIR__.'/includes/header.php';require_login();
$id=(int)($_GET['id']??0);$item=null;$error='';
if($pdo&&$id){$stmt=$pdo->prepare("SELECT i.*,u.full_name FROM items i JOIN users u ON u.id=i.user_id WHERE i.id=?");$stmt->execute([$id]);$item=$stmt->fetch();}
if($item&&(int)$item['user_id']===(int)$_SESSION['user_id']){$error='You cannot submit a claim for an item you reported.';}
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){$error='Your session expired. Please try again.';}
 elseif(!$item){$error='Item not found.';}elseif($error===''){
  $ownership=trim($_POST['ownership_description']??'');$proof=trim($_POST['proof_details']??'');
  if(strlen($ownership)<20){$error='Describe at least 20 characters of private ownership details.';}
  else{
   $check=$pdo->prepare("SELECT id,status FROM claims WHERE item_id=? AND claimant_id=?");
   $check->execute([$id,(int)$_SESSION['user_id']]);$existing=$check->fetch();
   if($existing&&$existing['status']!=='Rejected'){$error='You already have an active claim for this item.';}
   else{
    $claimId='CL-'.strtoupper(bin2hex(random_bytes(4)));
    $stmt=$pdo->prepare("INSERT INTO claims (claim_id,item_id,claimant_id,ownership_description,proof_details,status) VALUES (?,?,?,?,?, 'Pending')");
    $stmt->execute([$claimId,$id,(int)$_SESSION['user_id'],$ownership,$proof]);
    $link='item-details.php?id='.$id;
    $note=$pdo->prepare("INSERT INTO notifications (user_id,title,message,link) VALUES (?,?,?,?)");
    $note->execute([(int)$item['user_id'],'New claim request','A student submitted a claim request for '.$item['item_name'],$link]);
    $pdo->prepare("UPDATE items SET status='Claim Requested' WHERE id=?")->execute([$id]);
    header('Location: '.base_url('student/dashboard.php?claim=sent'));exit;
   }
  }
 }
}
?>
<section class="page-wrap"><div class="container"><div class="page-heading"><span class="eyebrow" style="color:var(--dusty-coral)">Private claim</span><h1>Request this item</h1><?php if($item):?><p><?=e($item['item_name'])?> · <?=e($item['report_id'])?></p><?php endif;?></div>
<?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<?php if(!$item):?><div class="form-panel"><h2>Item not found</h2></div>
<?php elseif((int)$item['user_id']!==(int)$_SESSION['user_id']):?><div class="report-layout"><form class="form-panel" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label for="ownership_description">Private ownership description</label><textarea id="ownership_description" name="ownership_description" required placeholder="Describe details only the rightful owner could know."><?=e($_POST['ownership_description']??'')?></textarea></div><div class="field"><label for="proof_details">Additional proof <small>(optional)</small></label><textarea id="proof_details" name="proof_details" placeholder="Receipts, hidden marks, contents, or other verifiable information."><?=e($_POST['proof_details']??'')?></textarea></div><div class="form-actions"><a class="text-button" href="<?=e(base_url('item-details.php?id='.$id))?>">Cancel</a><button class="btn btn-primary" type="submit">Send claim request</button></div></form><aside class="side-panel"><h3>How verification works</h3><ol><li>Your details stay private.</li><li>The finder reviews the description.</li><li>The item is handed over only after verification.</li></ol></aside></div><?php endif;?>
</div></section>
<?php require_once __DIR__.'/includes/footer.php';?>
