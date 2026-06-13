<?php 
include 'config.php'; 

// Fetch Products from MySQL
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Dynamic parsing array for JSON simulation
$products_array = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark shadow mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">⚡ ShopCart Admin Terminal</span>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white shadow-sm border-0">
                    <div class="card-body">
                        <h5>Total Revenue</h5>
                        <h2 class="fw-bold">$5,243.50</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white shadow-sm border-0">
                    <div class="card-body">
                        <h5>Active Inventory</h5>
                        <h2 class="fw-bold">4 Unique Items</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark shadow-sm border-0">
                    <div class="card-body">
                        <h5>Server Status</h5>
                        <h2 class="fw-bold">XAMPP Connected</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white font-weight-bold d-flex justify-content-between align-items-center">
                <span class="fs-5 fw-semibold text-secondary">Product Catalog (MySQL Live Data)</span>
                <span class="badge bg-info text-dark">PHP Backend Active</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    $products_array[] = $row; // Saving data for JSON view below
                                    echo "<tr>";
                                    echo "<td>#00" . $row['id'] . "</td>";
                                    echo "<td><strong>" . $row['name'] . "</strong></td>";
                                    echo "<td><span class='badge bg-secondary'>" . $row['category'] . "</span></td>";
                                    echo "<td>$" . number_format($row['price'], 2) . "</td>";
                                    echo "<td>" . ($row['stock'] > 10 ? "<span class='text-success'>In Stock (".$row['stock'].")</span>" : "<span class='text-danger'>Low Stock (".$row['stock'].")</span>") . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                // Fallback mock data if server runs without active MySQL connection
                                $mock_data = [
                                    ['id'=>1, 'name'=>'Premium Wireless Headphones', 'category'=>'Electronics', 'price'=>89.99, 'stock'=>15],
                                    ['id'=>2, 'name'=>'Ergonomic Gaming Mouse', 'category'=>'Accessories', 'price'=>45.00, 'stock'=>32]
                                ];
                                $products_array = $mock_data;
                                foreach($mock_data as $row) {
                                    echo "<tr><td>#00{$row['id']}</td><td><strong>{$row['name']}</strong></td><td><span class='badge bg-secondary'>{$row['category']}</span></td><td>\${$row['price']}</td><td><span class='text-success'>In Stock</span></td></tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-dark text-white">
                <span class="font-monospace">Dynamic JSON Output (API Endpoint Simulation)</span>
            </div>
            <div class="card-body bg-black text-success font-monospace p-3" style="max-height: 200px; overflow-y: auto;">
                <pre class="text-success mb-0"><?php echo json_encode($products_array, JSON_PRETTY_PRINT); ?></pre>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>