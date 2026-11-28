
// ===== STOCKNEST CUSTOMER BILLING =====

const productRows = document.getElementById("productRows");
const addProductButton = document.getElementById("addProduct");
const grandTotal = document.getElementById("grandTotal");
const emptyMessage = document.getElementById("emptyMessage");
const billingForm = document.getElementById("billingForm");

// Run only on the billing page
if (productRows && addProductButton) {

    // Add a new product row
    function addProductRow() {

        if (products.length === 0) {
            alert("No products are available in stock.");
            return;
        }

        const selectedIds = Array.from(
            productRows.querySelectorAll(".product-select")
        ).map(select => select.value).filter(value => value !== "");

        const availableProduct = products.find(
            product => !selectedIds.includes(String(product.id))
        );

        if (!availableProduct) {
            alert("All available products have already been selected.");
            return;
        }

        const row = document.createElement("tr");

        let options = '<option value="">Select Product</option>';

        products.forEach(function(product) {

            const disabled = selectedIds.includes(String(product.id))
                ? "disabled"
                : "";

            options += `
                <option value="${product.id}" ${disabled}>
                    ${escapeHTML(product.name)}
                </option>
            `;
        });

        row.innerHTML = `
            <td>
                <select class="product-select"
                        name="product_id[]"
                        required>
                    ${options}
                </select>
            </td>

            <td class="product-price">₹0.00</td>

            <td class="available-stock">-</td>

            <td>
                <input type="number"
                       class="product-quantity"
                       name="quantity[]"
                       min="1"
                       value="1"
                       required>
            </td>

            <td class="product-subtotal">₹0.00</td>

            <td>
                <button type="button" class="remove-button">
                    Remove
                </button>
            </td>
        `;

        productRows.appendChild(row);

        updateBill();
    }

    // Safely display product names
    function escapeHTML(value) {

        return String(value).replace(/[&<>"']/g, function(character) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            }[character];

        });
    }

    // Update available options in every dropdown
    function updateDropdowns() {

        const selects = productRows.querySelectorAll(".product-select");

        const selectedIds = Array.from(selects)
            .map(select => select.value)
            .filter(value => value !== "");

        selects.forEach(function(select) {

            Array.from(select.options).forEach(function(option) {

                if (option.value === "") {
                    return;
                }

                option.disabled =
                    selectedIds.includes(option.value) &&
                    select.value !== option.value;
            });

        });
    }

    // Update one product row
    function updateProductRow(row) {

        const select = row.querySelector(".product-select");
        const quantityInput = row.querySelector(".product-quantity");

        const product = products.find(function(item) {
            return String(item.id) === select.value;
        });

        if (!product) {

            row.querySelector(".product-price").textContent = "₹0.00";
            row.querySelector(".available-stock").textContent = "-";
            row.querySelector(".product-subtotal").textContent = "₹0.00";

            quantityInput.removeAttribute("max");

            return 0;
        }

        const stock = Number(product.quantity);

        quantityInput.max = stock;

        let quantity = parseInt(quantityInput.value);

        if (!Number.isInteger(quantity) || quantity < 1) {
            quantity = 1;
            quantityInput.value = 1;
        }

        row.querySelector(".product-price").textContent =
            "₹" + Number(product.price).toFixed(2);

        row.querySelector(".available-stock").textContent = stock;

        const subtotal = Number(product.price) * quantity;

        row.querySelector(".product-subtotal").textContent =
            "₹" + subtotal.toFixed(2);

        return subtotal;
    }

    // Calculate the complete bill
    function updateBill() {

        let total = 0;

        const rows = productRows.querySelectorAll("tr");

        rows.forEach(function(row) {
            total += updateProductRow(row);
        });

        grandTotal.textContent = "₹" + total.toFixed(2);

        emptyMessage.style.display =
            rows.length === 0 ? "block" : "none";

        updateDropdowns();
    }

    // Add product button
    addProductButton.addEventListener("click", addProductRow);

    // Handle product selection
    productRows.addEventListener("change", function(event) {

        if (event.target.classList.contains("product-select")) {
            updateBill();
        }
    });

    // Handle quantity changes
    productRows.addEventListener("input", function(event) {

        if (event.target.classList.contains("product-quantity")) {
            updateBill();
        }
    });

    // Remove product row
    productRows.addEventListener("click", function(event) {

        if (event.target.classList.contains("remove-button")) {

            event.target.closest("tr").remove();

            updateBill();
        }
    });

    // Validate bill before submitting
    billingForm.addEventListener("submit", function(event) {

        const rows = productRows.querySelectorAll("tr");

        if (rows.length === 0) {
            event.preventDefault();
            alert("Please add at least one product.");
            return;
        }

        for (const row of rows) {

            const select = row.querySelector(".product-select");
            const quantityInput = row.querySelector(".product-quantity");

            const product = products.find(function(item) {
                return String(item.id) === select.value;
            });

            const quantity = Number(quantityInput.value);

            if (!product) {
                event.preventDefault();
                alert("Please select a product in every row.");
                return;
            }

            if (
                !Number.isInteger(quantity) ||
                quantity < 1 ||
                quantity > Number(product.quantity)
            ) {
                event.preventDefault();

                alert(
                    "Please enter a valid quantity for " +
                    product.name +
                    ". Available stock: " +
                    product.quantity
                );

                quantityInput.focus();
                return;
            }
        }

    });

}
