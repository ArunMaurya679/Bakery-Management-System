<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bakery_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize message variable
$message = "";
$message_type = "success";

// Handle Add Product Form Submission
if(isset($_POST['submit'])) {
    $product_code = mysqli_real_escape_string($conn, $_POST['product_code']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    
    $sql = "INSERT INTO products (product_code, product_name, price, stock_quantity) 
            VALUES ('$product_code', '$product_name', '$price', '$stock_quantity')";
    
    if ($conn->query($sql) === TRUE) {
        $message = "Product added successfully!";
    } else {
        $message = "Error: " . $conn->error;
        $message_type = "error";
    }
}

// Handle Delete Product
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM products WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $message = "Product deleted successfully!";
    } else {
        $message = "Error deleting record: " . $conn->error;
        $message_type = "error";
    }
}

// Handle Edit Product
if(isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $product_code = mysqli_real_escape_string($conn, $_POST['product_code']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    
    $sql = "UPDATE products SET 
            product_code='$product_code', 
            product_name='$product_name',
            price='$price', 
            stock_quantity='$stock_quantity'
            WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        $message = "Product updated successfully!";
    } else {
        $message = "Error updating record: " . $conn->error;
        $message_type = "error";
    }
}

// Check if editing
$edit_mode = false;
$edit_data = null;
if(isset($_GET['edit'])) {
    $edit_mode = true;
    $id = intval($_GET['edit']);
    $sql = "SELECT * FROM products WHERE id=$id";
    $result = $conn->query($sql);
    $edit_data = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakery Management System - Inventory</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">🥖 BMS</div>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="index.html#add-product">Add Product</a></li>
                <li><a href="#" class="active">View Inventory</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <section class="section section-gray">
        <div class="container">
            
            <?php if($message != "") { ?>
                <div class="message message-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <!-- Products Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>Bakery Inventory</h2>
                </div>
                
                <?php
                $sql = "SELECT * FROM products ORDER BY id DESC";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    echo "<div class='table-responsive'>";
                    echo "<table class='data-table'>";
                    echo "<thead>
                            <tr>
                                <th>ID</th>
                                <th>Code</th>
                                <th>Product Name</th>
                                <th>Price (₹)</th>
                                <th>Stock</th>
                            </tr>
                          </thead>
                          <tbody>";
                    
                    while($row = $result->fetch_assoc()) {
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td><span class='badge'>" . $row["product_code"] . "</span></td>";
                        echo "<td><strong>" . $row["product_name"] . "</strong></td>";
                        echo "<td>₹" . number_format($row["price"], 2) . "</td>";
                        echo "<td>" . $row["stock_quantity"] . "</td>";
                        echo "<td class='actions'>
                                <a href='index.php?delete=" . $row["id"] . "' class='btn-icon delete' title='Delete' onclick='return confirm(\"Are you sure you want to delete this product?\")'>🗑️</a>
                              </td>";
                        echo "</tr>";
                    }
                    echo "</tbody></table>";
                    echo "</div>";
                    
                    
                } else {
                    echo "<div class='empty-state'>
                            <div class='empty-icon'>🥐</div>
                            <h3>No Products Found</h3>
                            <p>Start by adding your first bakery product</p>
                            <a href='index.html#add-product' class='btn btn-primary'>Add Product</a>
                          </div>";
                }
                
                $conn->close();
                ?>
            </div>
        </div>
    </section>

</body>
</html>