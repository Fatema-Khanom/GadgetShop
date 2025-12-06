<?php
session_start();
require_once '../includes/db.php';

$pageTitle = 'Search Results - GadgetShop';
include '../includes/header.php';

$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$products = [];

if ($search_query) {
    $search_term = '%' . $search_query . '%';
    $stmt = $conn->prepare("SELECT p.*, c.name as category_name, b.name as brand_name 
                            FROM products p 
                            LEFT JOIN categories c ON p.category_id = c.id 
                            LEFT JOIN brands b ON p.brand_id = b.id 
                            WHERE p.status='active' AND (
                                p.title LIKE ? OR 
                                p.description LIKE ? OR 
                                c.name LIKE ? OR 
                                b.name LIKE ?
                            )
                            ORDER BY p.created_at DESC");
    $stmt->bind_param('ssss', $search_term, $search_term, $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<div class="container my-5">
    <div class="mb-4">
        <h2>Search Results for "<?php echo htmlspecialchars($search_query); ?>"</h2>
        <p class="text-muted">Found <?php echo count($products); ?> product(s)</p>
    </div>

    <?php if (count($products) > 0): ?>
    <div class="row g-4">
        <?php foreach ($products as $p): ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="product-card card h-100 border-0 shadow-sm">
                <div class="product-image-wrapper">
                    <img src="/gadgetshop/assets/images/<?php echo htmlspecialchars($p['image']); ?>" 
                         class="card-img-top" alt="<?php echo htmlspecialchars($p['title']); ?>">
                    <?php if($p['stock'] < 10 && $p['stock'] > 0): ?>
                    <span class="badge bg-warning position-absolute top-0 end-0 m-2">Low Stock</span>
                    <?php elseif($p['stock'] == 0): ?>
                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">Out of Stock</span>
                    <?php endif; ?>
                </div>
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title mb-2"><?php echo htmlspecialchars($p['title']); ?></h6>
                    <p class="text-muted small mb-2">
                        <?php echo htmlspecialchars($p['category_name'] ?? 'N/A'); ?>
                        <?php if($p['brand_name']): ?>
                        | <?php echo htmlspecialchars($p['brand_name']); ?>
                        <?php endif; ?>
                    </p>
                    <div class="text-warning mb-2">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <small class="text-muted ms-1">(4.5)</small>
                    </div>
                    <p class="card-text mt-auto mb-3">
                        <strong class="text-primary fs-5">৳<?php echo number_format($p['price'], 2); ?></strong>
                    </p>
                    <a href="detail.php?id=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm w-100">View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-search fa-3x mb-3 text-muted"></i>
        <h4>No products found</h4>
        <p class="mb-0">Try searching with different keywords or <a href="list.php">browse all products</a></p>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
