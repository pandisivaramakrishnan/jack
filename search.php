<?php
$pageTitle='Search items';require_once __DIR__.'/includes/header.php';
$q=trim($_GET['q']??'');$category=trim($_GET['category']??'');$colour=trim($_GET['colour']??'');$status=trim($_GET['status']??'');
$items=[];$count=0;$categories=[];$pdoError=!$pdo;
if($pdo){
$categories=$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$sql="SELECT i.*,c.name category_name,l.name location_name FROM items i LEFT JOIN categories c ON c.id=i.category_id LEFT JOIN locations l ON l.id=i.location_id WHERE i.report_type='found'";
$params=[];
if($q!==''){$sql.=" AND (i.item_name LIKE ? OR i.public_description LIKE ?)";$params[]="%$q%";$params[]="%$q%";}
if($category!==''){$sql.=" AND c.name=?";$params[]=$category;}
if($colour!==''){$sql.=" AND i.colour LIKE ?";$params[]="%$colour%";}
if($status!==''){$sql.=" AND i.status=?";$params[]=$status;}
$sql.=" ORDER BY i.created_at DESC LIMIT 24";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$items=$stmt->fetchAll();$count=count($items);
}
?>
<section class="page-wrap"><div class="container"><div class="page-heading"><span class="eyebrow" style="color:var(--dusty-coral)">Found items</span><h1>Search the community board</h1><p>Browse public reports. Private ownership details are never displayed.</p></div>
<?php if($pdoError):?><div class="alert alert-error">Database unavailable. Import the SQL file and start MySQL.</div><?php endif;?>
<div class="search-layout"><aside class="filter-panel"><h3>Filters</h3><form method="get">
 <div class="field"><label for="q">Item name</label><input id="q" name="q" value="<?=e($q)?>" placeholder="Search"></div>
 <div class="field"><label for="category">Category</label><select id="category" name="category"><option value="">All categories</option><?php foreach($categories as $cat):?><option <?=($category===$cat['name'])?'selected':''?>><?=e($cat['name'])?></option><?php endforeach;?></select></div>
 <div class="field"><label for="colour">Colour</label><input id="colour" name="colour" value="<?=e($colour)?>" placeholder="Any colour"></div>
 <div class="field"><label for="status">Availability</label><select id="status" name="status"><option value="">All statuses</option><?php foreach(['Found','Claim Requested','Claim Accepted','Returned','Unavailable'] as $opt):?><option <?=($status==$opt)?'selected':''?>><?=$opt?></option><?php endforeach;?></select></div>
 <div class="form-actions"><a class="text-button" href="<?=e(base_url('search.php'))?>">Clear filters</a><button class="btn btn-primary" type="submit">Apply</button></div>
</form></aside>
<div><div class="search-toolbar"><strong><?= $count ?> <?= $count===1?'item':'items' ?> found</strong><a class="text-button" href="<?=e(base_url('report-found.php'))?>">Report found item</a></div>
<?php if(!$items):?><div class="form-panel"><h3>No items match this search</h3><p style="color:var(--secondary-text)">Try a broader keyword or clear some filters.</p></div>
<?php else:?><div class="items-grid"><?php foreach($items as $item):?><a class="item-card" href="<?=e(base_url('item-details.php?id='.$item['id']))?>"><div class="item-photo"><?php if($item['photo']):?><img src="<?=e(base_url($item['photo']))?>" alt="<?=e($item['item_name'])?>"><?php else:?><span style="font-size:42px">⌁</span><?php endif;?></div><div class="item-card-body"><span class="pill pill-found"><?=e($item['category_name'])?></span><h3><?=e($item['item_name'])?></h3><p><?=e($item['location_name']?:'Campus')?> · <?=e($item['report_date'])?></p></div></a><?php endforeach;?></div><?php endif;?>
</div></div></div></section>
<?php require_once __DIR__.'/includes/footer.php';?>
