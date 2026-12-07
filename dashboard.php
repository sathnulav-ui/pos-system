<?php
require_once 'includes/auth.php'; requireLogin();
$pageTitle='Dashboard';
$salesToday=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$salesCount=(int)$pdo->query("SELECT COUNT(*) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$productCount=(int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$customerCount=(int)$pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$recent=$pdo->query("SELECT s.*,c.name customer_name FROM sales s LEFT JOIN customers c ON c.id=s.customer_id ORDER BY s.id DESC LIMIT 6")->fetchAll();
require 'includes/header.php';
?>
<div class="welcome-banner"><div><span class="eyebrow light">YOUR BUSINESS AT A GLANCE</span><h2>Good business starts here.</h2><p>Manage sales, stock and customers from one simple place.</p><a class="btn white" href="pos.php">＋ Start a sale</a></div><div class="banner-art">▦</div></div>
<div class="stats-grid"><div class="stat-card"><span>Today's sales</span><strong>Rs. <?= number_format($salesToday,2) ?></strong><small class="positive">Total revenue today</small></div><div class="stat-card"><span>Orders today</span><strong><?= $salesCount ?></strong><small>Completed transactions</small></div><div class="stat-card"><span>Products</span><strong><?= $productCount ?></strong><small>Items in catalogue</small></div><div class="stat-card"><span>Customers</span><strong><?= $customerCount ?></strong><small>Registered customers</small></div></div>
<section class="panel"><div class="panel-head"><div><h2>Recent sales</h2><p>Your latest transactions</p></div><a class="text-link" href="sales.php">View all →</a></div><div class="table-wrap"><table><thead><tr><th>Invoice</th><th>Customer</th><th>Date</th><th>Total</th><th></th></tr></thead><tbody><?php foreach($recent as $s): ?><tr><td><b><?= e($s['invoice_no']) ?></b></td><td><?= e($s['customer_name'] ?: 'Walk-in customer') ?></td><td><?= e($s['created_at']) ?></td><td>Rs. <?= number_format($s['total'],2) ?></td><td><a class="text-link" href="receipts.php?id=<?= (int)$s['id'] ?>">Receipt</a></td></tr><?php endforeach; ?><?php if(!$recent): ?><tr><td colspan="5" class="empty">No sales yet. Start your first sale.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require 'includes/footer.php';