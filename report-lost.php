<?php
$pageTitle = 'Report lost item';
require_once __DIR__ . '/includes/header.php';
require_login();
$error = $success = '';
$categories=[];$locations=[];
if($pdo){$categories=$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();$locations=$pdo->query("SELECT * FROM locations ORDER BY name")->fetchAll();}

if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){$error='Your session expired. Please try again.';}
 else{
  $name=trim($_POST['item_name']??'');$category=(int)($_POST['category_id']??0);$colour=trim($_POST['colour']??'');$description=trim($_POST['description']??'');$date=$_POST['lost_date']??'';$location=(int)($_POST['location_id']??0);$additional=trim($_POST['additional_info']??'');
  if(!$name||!$category||!$date||!$location){$error='Item name, category, date, and location are required.';}
  elseif($pdo){
   $photo='';
   if(!empty($_FILES['photo']['name'])){
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $type=uploaded_image_type($_FILES['photo']);
    if(!isset($allowed[$type])){$error='Upload a JPG, PNG, or WEBP image.';}
    elseif($_FILES['photo']['size']>5*1024*1024){$error='Image must be 5 MB or smaller.';}
    else{
      ensure_upload_directory('uploads/lost');
      $photo='uploads/lost/'.bin2hex(random_bytes(12)).'.'.$allowed[$type];
      if(!move_uploaded_file($_FILES['photo']['tmp_name'],__DIR__.'/'.$photo)){$error='The upload directory is not writable.';}
    }
   }
   if(!$error){
    $reportId='LF-'.strtoupper(bin2hex(random_bytes(4)));
    $locationName = $pdo->prepare("SELECT name FROM locations WHERE id=?");
    $locationName->execute([$location]);
    $locationLabel = (string)$locationName->fetchColumn();
    $stmt=$pdo->prepare("INSERT INTO items (report_id,user_id,report_type,name,item_name,category_id,colour,public_description,lost_or_found_date,report_date,location_id,location_name,location_text,photo,additional_info,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$reportId,(int)$_SESSION['user_id'],'lost',$name,$name,$category,$colour,$description,$date,$date,$location,$locationLabel,$locationLabel,$photo,$additional,'Active']);
    $itemId=(int)$pdo->lastInsertId();
    $success='Report submitted successfully. Your report ID is '.$reportId.'.';
    header('Location: '.base_url('item-details.php?id='.$itemId.'&created=1'));
    exit;
   }
  }else{$error='Database unavailable. Import find_it_db.sql and start MySQL.';}
 }
}
?>
<section class="page-wrap"><div class="container">
 <div class="page-heading"><span class="eyebrow" style="color:var(--dusty-coral)">Lost report</span><h1>Report a missing item</h1><p>Share enough detail to help the community recognize it—keep private identifiers in the description.</p></div>
 <?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
 <div class="report-layout">
  <form class="form-panel" method="post" enctype="multipart/form-data">
   <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
   <div class="form-grid">
    <div class="field"><label for="item_name">Item name</label><input id="item_name" name="item_name" required placeholder="e.g. Brown leather wallet" value="<?=e($_POST['item_name']??'')?>"></div>
    <div class="field"><label for="category_id">Category</label><select id="category_id" name="category_id" required><option value="">Select category</option><?php foreach($categories as $cat):?><option value="<?=$cat['id']?>" <?=((int)($_POST['category_id']??0)===$cat['id'])?'selected':''?>><?=e($cat['name'])?></option><?php endforeach;?></select></div>
    <div class="field"><label for="colour">Colour</label><input id="colour" name="colour" placeholder="Black, blue, brown…" value="<?=e($_POST['colour']??'')?>"></div>
    <div class="field"><label for="lost_date">Lost date</label><input id="lost_date" type="date" name="lost_date" max="<?=date('Y-m-d')?>" required value="<?=e($_POST['lost_date']??'')?>"></div>
    <div class="field full"><label for="location_id">Lost location</label><select id="location_id" name="location_id" required><option value="">Select location</option><?php foreach($locations as $loc):?><option value="<?=$loc['id']?>" <?=((int)($_POST['location_id']??0)===$loc['id'])?'selected':''?>><?=e($loc['name'])?></option><?php endforeach;?></select></div>
    <div class="field full"><label for="description">Public description</label><textarea id="description" name="description" placeholder="Describe visible details, but avoid highly private identifiers." required><?=e($_POST['description']??'')?></textarea></div>
    <div class="field full"><label for="additional_info">Additional information</label><textarea id="additional_info" name="additional_info" placeholder="Time, nearby landmarks, or anything else that may help"><?=e($_POST['additional_info']??'')?></textarea></div>
    <div class="field full"><label>Item photo <small>(optional)</small></label><div class="upload-box"><strong>Add a clear photo</strong><br><small>JPG, PNG or WEBP · 5 MB maximum</small><input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div></div>
   </div>
   <div class="form-actions"><a class="text-button" href="<?=e(base_url('index.php'))?>">Cancel</a><button class="btn btn-primary" type="submit">Submit lost report</button></div>
  </form>
  <aside class="side-panel"><h3>Before you submit</h3><ol><li>Include a recognizable public description.</li><li>Do not include PINs or access codes.</li><li>You can edit or close the report later.</li></ol></aside>
 </div>
</div></section>
<?php require_once __DIR__.'/includes/footer.php';?>
