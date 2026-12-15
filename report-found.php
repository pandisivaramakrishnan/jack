<?php
$pageTitle='Report found item';
require_once __DIR__.'/includes/header.php';require_login();
$error='';
$categories=$locations=[];if($pdo){$categories=$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();$locations=$pdo->query("SELECT * FROM locations ORDER BY name")->fetchAll();}
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){$error='Your session expired. Please try again.';}
 else{
  $name=trim($_POST['item_name']??'');$cat=(int)($_POST['category_id']??0);$colour=trim($_POST['colour']??'');$public=trim($_POST['public_description']??'');$private=trim($_POST['private_description']??'');$date=$_POST['found_date']??'';$loc=(int)($_POST['location_id']??0);$locationText=trim($_POST['location_text']??'');$current=$_POST['current_location']??'';
  if(!$name||!$cat||!$date||!$loc||!$public||!$private){$error='Complete all required item and verification fields.';}
  elseif($pdo){
   $photo='';
   if(!empty($_FILES['photo']['name'])){
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];$type=uploaded_image_type($_FILES['photo']);
    if(!isset($allowed[$type])){$error='Upload a JPG, PNG, or WEBP image.';}elseif($_FILES['photo']['size']>5*1024*1024){$error='Image must be 5 MB or smaller.';}else{ensure_upload_directory('uploads/found');$photo='uploads/found/'.bin2hex(random_bytes(12)).'.'.$allowed[$type];if(!move_uploaded_file($_FILES['photo']['tmp_name'],__DIR__.'/'.$photo)){$error='The upload directory is not writable.';}}
   }
   if(!$error){
    $reportId='FD-'.strtoupper(bin2hex(random_bytes(4)));
    $locationName = $pdo->prepare("SELECT name FROM locations WHERE id=?");
    $locationName->execute([$loc]);
    $locationLabel = (string)$locationName->fetchColumn();
    $stmt=$pdo->prepare("INSERT INTO items (report_id,user_id,report_type,name,item_name,category_id,colour,public_description,private_description,lost_or_found_date,report_date,location_id,location_name,location_text,current_location,photo,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$reportId,(int)$_SESSION['user_id'],'found',$name,$name,$cat,$colour,$public,$private,$date,$date,$loc,$locationLabel,$locationText,$current,$photo,'Found']);
    header('Location: '.base_url('item-details.php?id='.(int)$pdo->lastInsertId().'&created=1'));exit;
   }
  }else{$error='Database unavailable.';}
 }
}
?>
<section class="page-wrap"><div class="container"><div class="page-heading"><span class="eyebrow" style="color:var(--dusty-coral)">Found report</span><h1>Report something found</h1><p>Keep ownership clues private. They help the rightful owner claim the item safely.</p></div>
 <?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
 <div class="report-layout"><form class="form-panel" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
  <div class="form-grid">
   <div class="field"><label for="item_name">Item name</label><input id="item_name" name="item_name" required></div>
   <div class="field"><label for="category_id">Category</label><select id="category_id" name="category_id" required><option value="">Select category</option><?php foreach($categories as $cat):?><option value="<?=$cat['id']?>"><?=e($cat['name'])?></option><?php endforeach;?></select></div>
   <div class="field"><label for="colour">Colour</label><input id="colour" name="colour"></div><div class="field"><label for="found_date">Found date</label><input id="found_date" type="date" name="found_date" max="<?=date('Y-m-d')?>" required></div>
   <div class="field"><label for="location_id">Found location</label><select id="location_id" name="location_id" required><option value="">Select location</option><?php foreach($locations as $loc):?><option value="<?=$loc['id']?>"><?=e($loc['name'])?></option><?php endforeach;?></select></div>
   <div class="field"><label for="location_text">Exact area <small>(optional)</small></label><input id="location_text" name="location_text" placeholder="e.g. 2nd floor, bench 4"></div>
   <div class="field full"><label for="public_description">Public description</label><textarea id="public_description" name="public_description" required placeholder="Visible condition, brand, and colour."></textarea></div>
   <div class="field full"><label for="private_description">Private ownership clues</label><textarea id="private_description" name="private_description" required placeholder="Details only the owner may know. This is hidden from public search."></textarea></div>
   <div class="field full"><label for="current_location">Where is the item now?</label><select id="current_location" name="current_location" required><option>Still With Me</option><option>Security Office</option><option>College Canteen</option><option>Other Location</option></select></div>
   <div class="field full"><label>Item photo <small>(optional)</small></label><div class="upload-box"><strong>Add a clear photo</strong><br><small>JPG, PNG or WEBP · 5 MB maximum</small><input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div></div>
  </div><div class="form-actions"><a class="text-button" href="<?=e(base_url('index.php'))?>">Cancel</a><button class="btn btn-primary" type="submit">Submit found report</button></div>
 </form><aside class="side-panel"><h3>Safe handover</h3><ol><li>Keep private clues out of public descriptions.</li><li>Only staff-confirmed locations are collection locations.</li><li>Verify ownership before handing over an item.</li></ol></aside></div></div></section>
<?php require_once __DIR__.'/includes/footer.php';?>
