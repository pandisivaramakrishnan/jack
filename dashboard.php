<?php
$pageTitle='Student dashboard';require_once __DIR__.'/../includes/header.php';require_login();
$uid=(int)$_SESSION['user_id'];$stats=['lost'=>0,'found'=>0,'active'=>0,'pending'=>0,'returned'=>0];$recent=[];
if($pdo){
$stats['lost']=$pdo->query("SELECT COUNT(*) FROM items WHERE user_id=$uid AND report_type='lost'")->fetchColumn();
$stats['found']=$pdo->query("SELECT COUNT(*) FROM items WHERE user_id=$uid AND report_type='found'")->fetchColumn();
$stats['active']=$pdo->query("SELECT COUNT(*) FROM items WHERE user_id=$uid AND status IN ('Active','Found','Claim Requested','Claim Accepted','Possible Match')")->fetchColumn();
$stats['pending']=$pdo->query("SELECT COUNT(*) FROM claims WHERE claimant_id=$uid AND status='Pending'")->fetchColumn();
$stats['returned']=$pdo->query("SELECT COUNT(*) FROM return_records WHERE received_by=$uid")->fetchColumn();
$stmt=$pdo->prepare("SELECT * FROM items WHERE user_id=? ORDER BY created_at DESC LIMIT 8");$stmt->execute([$uid]);$recent=$stmt->fetchAll();
}
?>
<section class="dashboard-shell"><aside class="dashboard-sidebar"><h3>My FIND IT</h3><nav class="dashboard-nav"><a class="active" href="<?=e(base_url('student/dashboard.php'))?>">Overview</a><a href="<?=e(base_url('search.php'))?>">My Lost Items</a><a href="<?=e(base_url('search.php'))?>">My Found Items</a><a href="<?=e(base_url('logout.php'))?>">Logout</a></nav></aside><div class="dashboard-content"><div class="page-heading"><span class="eyebrow" style="color:var(--dusty-coral)">Dashboard</span><h1>Hello, <?=e($_SESSION['full_name'])?></h1><p>Here is the latest activity across your reports.</p></div>
<div class="stat-cards"><div class="stat-card"><strong><?=$stats['lost']?></strong><span>Lost reports</span></div><div class="stat-card"><strong><?=$stats['found']?></strong><span>Found reports</span></div><div class="stat-card"><strong><?=$stats['active']?></strong><span>Active reports</span></div><div class="stat-card"><strong><?=$stats['pending']?></strong><span>Pending claims</span></div></div>
<div class="table-panel" style="margin-top:24px"><h2 style="font-family:var(--heading);margin-top:0">Recent reports</h2><?php if(!$recent):?><p style="color:var(--secondary-text)">No reports yet. <a class="text-button" href="<?=e(base_url('report-lost.php'))?>">Create your first report</a></p><?php else:?><div class="table-wrap"><table><thead><tr><th>Report</th><th>Type</th><th>Status</th><th>Date</th></tr></thead><tbody><?php foreach($recent as $row):?><tr><td><a class="text-button" href="<?=e(base_url('item-details.php?id='.$row['id']))?>"><?=e($row['item_name'])?></a></td><td><?=ucfirst(e($row['report_type']))?></td><td><span class="status-badge <?=strtolower(e($row['status']))==='returned'?'returned':''?>"><?=e($row['status'])?></span></td><td><?=e($row['created_at'])?></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></div></div></section>
<?php require_once __DIR__.'/../includes/footer.php';?>
