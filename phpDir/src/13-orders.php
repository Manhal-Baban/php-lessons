<?php

require_once __DIR__ . '/auth/SupabaseAuth.php';
$auth = new SupabaseAuth();

$error = "";

// Fetch orders from Supabase
try {
    $orders = $auth->query('orders', [
        'select' => '*, customer_name',
        'order' =>  'customer_name.asc'
    ]);
} catch (Exception $e) {
    $orders = [];
    $error = $e->getMessage();
}

include "functions.php";
include "includes/header.php";
echo "<h1>orders Example</h1>";
?>

<section class="content">

<aside class= "col-xs-4">
    <?php Navigation() ?>
</aside>

<article class="main-content col-xs-8">
<h1>orders</h1>

<?php if ($auth->isLoggedIn()): ?>
    <p style="color:green;">You are logged in as <?php echo htmlspecialchars($auth->getCurrentUser()['email'] ?? 'Guest'); ?></p>
<?php else: ?>
    <p style="color:red;">You are not logged in - <a href=11-authentication.php>Login here</a></p>
<?php endif; ?>

<?php if ($error) : ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php elseif (!empty($orders)): ?>

<!-- Display orders -->
<table style="width:100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f5f5f5;">
            <th style="padding: 10px; text align: left; border: 1px solid #ddd;">Name</th>
            <th style="padding: 10px; text align: left; border: 1px solid #ddd;">Status</th>
            <th style="padding: 10px; text align: left; border: 1px solid #ddd;">Total Amount</th>
            <th style="padding: 10px; text align: left; border: 1px solid #ddd;">Notes</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $product): ?>
            <tr>
                <td  style="padding: 10px; border: 1px solid #ddd;">
                <?php echo htmlspecialchars($product['customer_name']); ?>
                </td>
                <td  style="padding: 10px; border: 1px solid #ddd;">
                <?php echo htmlspecialchars($product['status']); ?>
                </td>
                <td  style="padding: 10px; border: 1px solid #ddd;">
                <?php echo htmlspecialchars($product['total_amount'] ?? 0); ?>
                </td>
                <td  style="padding: 10px; border: 1px solid #ddd;">
                <?php echo htmlspecialchars($product['notes'] ?? "-"); ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p>No orders found.</p>
<?php endif; ?>
</article>
</section>
<?php include "includes/footer.php"; ?>
                