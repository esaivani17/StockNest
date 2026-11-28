
<?php
require_once "../includes/auth.php";
checkRole("staff");

// Fetch available products
$stmt = $conn->query("
    SELECT id, name, price, quantity
    FROM products
    WHERE status = 1 AND quantity > 0
    ORDER BY name ASC
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Error messages
$error = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] == "failed") {
        $error = "Unable to generate bill. Please check the quantities and try again.";
    } elseif ($_GET['error'] == "invalid") {
        $error = "Please select valid products and quantities.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Bill - StockNest</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        .billing-container {
            padding: 25px;
        }

        .billing-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        }

        .billing-card h2 {
            color: #315e49;
            margin-bottom: 20px;
        }

        .customer-field {
            max-width: 450px;
            margin-bottom: 25px;
        }

        .customer-field label,
        .product-row label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #405449;
            font-size: 13px;
        }

        .customer-field input,
        .product-row select,
        .product-row input {
            width: 100%;
            padding: 11px;
            border: 1px solid #dce4dd;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .customer-field input:focus,
        .product-row select:focus,
        .product-row input:focus {
            border-color: #47765a;
        }

        .product-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
            padding: 15px;
            margin-bottom: 15px;
            background: #f8faf8;
            border-radius: 9px;
        }

        .product-row input[readonly] {
            background: #eef2ee;
        }

        .remove-button {
            background: #fce8e8;
            color: #b42318;
            border: none;
            padding: 11px 13px;
            border-radius: 7px;
            cursor: pointer;
        }

        .remove-button:hover {
            background: #fbdcd6;
        }

        .add-product-button {
            background: #e8f1eb;
            color: #315e49;
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 10px;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5eae6;
        }

        .total-section h3 {
            color: #315e49;
        }

        .generate-button {
            background: #315e49;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 20px;
        }

        .generate-button:hover {
            background: #214735;
        }

        .error-message {
            background: #fff0f0;
            color: #b42318;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .empty-message {
            color: #718176;
            padding: 15px;
            background: #f8faf8;
            border-radius: 8px;
        }

        @media (max-width: 850px) {
            .product-row {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 650px) {
            .billing-container {
                padding: 15px 0;
            }

            .product-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2>StockNest</h2>
        <p class="sidebar-subtitle">Management System</p>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="../logout.php">Logout</a>
        </nav>

        <div class="sidebar-bottom">
            <p>Logged in as</p>
            <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
            <small>Staff Member</small>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar">
            <h1>Create Customer Bill</h1>
            <p>Select products and enter quantities to generate a bill.</p>
        </header>

        <div class="billing-container">

            <section class="billing-card">

                <h2>New Bill</h2>

                <?php if ($error != ""): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if (count($products) > 0): ?>

                    <form action="process-sale.php"
                          method="POST"
                          id="billingForm">

                        <!-- Customer Name -->
                        <div class="customer-field">

                            <label for="customer_name">
                                Customer Name (Optional)
                            </label>

                            <input
                                type="text"
                                name="customer_name"
                                id="customer_name"
                                placeholder="Enter customer name"
                                maxlength="100"
                            >

                        </div>

                        <!-- Product Selection -->
                        <h3>Select Products</h3>

                        <div id="productRows"></div>

                        <button
                            type="button"
                            class="add-product-button"
                            onclick="addProductRow()"
                        >
                            + Add Product
                        </button>

                        <!-- Grand Total -->
                        <div class="total-section">

                            <h3>
                                Grand Total: ₹
                                <span id="grandTotal">0.00</span>
                            </h3>

                        </div>

                        <button
                            type="submit"
                            class="generate-button"
                        >
                            Generate Bill
                        </button>

                    </form>

                <?php else: ?>

                    <div class="empty-message">
                        No products are currently available for billing.
                    </div>

                <?php endif; ?>

            </section>

        </div>

    </main>

</div>

<script>

// Products received from database
const products = <?php
    echo json_encode(
        $products,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_QUOT |
        JSON_HEX_AMP
    );
?>;


// Escape product names
function escapeHTML(value) {

    return String(value).replace(/[&<>"']/g, function(character) {

        const entities = {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        };

        return entities[character];

    });

}


// Add a new product row
function addProductRow() {

    const container = document.getElementById("productRows");

    const row = document.createElement("div");

    row.className = "product-row";

    let options = '<option value="">Select Product</option>';

    products.forEach(product => {

        options += `
            <option value="${product.id}">
                ${escapeHTML(product.name)}
            </option>
        `;

    });

    row.innerHTML = `

        <div>
            <label>Product</label>

            <select name="product_id[]" class="product-select" required>
                ${options}
            </select>
        </div>

        <div>
            <label>Price (₹)</label>

            <input type="text"
                   class="product-price"
                   value="0.00"
                   readonly>
        </div>

        <div>
            <label>Available Stock</label>

            <input type="text"
                   class="available-stock"
                   value="0"
                   readonly>
        </div>

        <div>
            <label>Quantity</label>

            <input
                type="number"
                name="quantity[]"
                class="product-quantity"
                min="1"
                value="1"
                required
            >
        </div>

        <div>
            <button type="button" class="remove-button">
                Remove
            </button>
        </div>

        <div>
            <strong>
                Subtotal: ₹<span class="subtotal">0.00</span>
            </strong>
        </div>

    `;

    container.appendChild(row);

    const select = row.querySelector(".product-select");
    const quantity = row.querySelector(".product-quantity");
    const removeButton = row.querySelector(".remove-button");

    // Product selection
    select.addEventListener("change", function() {

        const selectedProduct = products.find(
            product => product.id == this.value
        );

        if (selectedProduct) {

            row.querySelector(".product-price").value =
                Number(selectedProduct.price).toFixed(2);

            row.querySelector(".available-stock").value =
                selectedProduct.quantity;

            quantity.max = selectedProduct.quantity;

        } else {

            row.querySelector(".product-price").value = "0.00";
            row.querySelector(".available-stock").value = "0";

            quantity.removeAttribute("max");

        }

        checkDuplicateProducts();
        calculateTotal();

    });

    // Quantity change
    quantity.addEventListener("input", calculateTotal);

    // Remove product row
    removeButton.addEventListener("click", function() {

        row.remove();

        checkDuplicateProducts();
        calculateTotal();

    });

    checkDuplicateProducts();

}


// Check duplicate product selections
function checkDuplicateProducts() {

    const selectedValues = [];

    document.querySelectorAll(".product-select").forEach(select => {

        const value = select.value;

        select.setCustomValidity("");

        if (value !== "") {

            if (selectedValues.includes(value)) {

                select.setCustomValidity(
                    "This product has already been selected."
                );

            } else {

                selectedValues.push(value);

            }

        }

    });

}


// Calculate subtotals and grand total
function calculateTotal() {

    let grandTotal = 0;

    document.querySelectorAll(".product-row").forEach(row => {

        const productId = row.querySelector(".product-select").value;

        const quantityInput = row.querySelector(".product-quantity");

        const quantity = Number(quantityInput.value) || 0;

        const product = products.find(
            item => item.id == productId
        );

        let subtotal = 0;

        if (product) {

            subtotal = Number(product.price) * quantity;

            if (quantity > Number(product.quantity)) {

                quantityInput.setCustomValidity(
                    "Quantity cannot exceed available stock."
                );

            } else if (quantity < 1 || !Number.isInteger(quantity)) {

                quantityInput.setCustomValidity(
                    "Please enter a valid quantity."
                );

            } else {

                quantityInput.setCustomValidity("");

            }

        } else {

            quantityInput.setCustomValidity("");

        }

        row.querySelector(".subtotal").textContent =
            subtotal.toFixed(2);

        grandTotal += subtotal;

    });

    document.getElementById("grandTotal").textContent =
        grandTotal.toFixed(2);

}


// Form validation
const billingForm = document.getElementById("billingForm");

if (billingForm) {

    billingForm.addEventListener("submit", function(event) {

        const rows = document.querySelectorAll(".product-row");

        if (rows.length === 0) {

            event.preventDefault();

            alert("Please add at least one product.");

            return;

        }

        checkDuplicateProducts();
        calculateTotal();

        if (!billingForm.checkValidity()) {

            event.preventDefault();

            billingForm.reportValidity();

        }

    });

}


// Add the first product row automatically
if (products.length > 0) {
    addProductRow();
}

</script>

</body>
</html>
