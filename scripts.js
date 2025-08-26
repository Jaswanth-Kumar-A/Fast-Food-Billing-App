let cart = [];


function fetchMenu() {
    fetch('backend/fetch_menu.php')
        .then(response => response.json())
        .then(data => {
            let menuDiv = document.getElementById('menu');
            data.forEach(item => {
                let itemDiv = document.createElement('div');
                itemDiv.className = 'menu-item';
                itemDiv.innerHTML = `
    <img src="images/${item.image}" alt="${item.name}" width="150" height="150">
    <h3>${item.name}</h3>
    <p>${item.description}</p>
    <h4>₹${item.price}</h4>
    <label for="quantity_${item.item_id}">Quantity:</label>
    <input type="number" id="quantity_${item.item_id}" min="1" value="1" style="width:50px;">
    <br><br>
    <button onclick='addToCartWithQuantity(${JSON.stringify(item)})'>Add to Cart</button>
`;
                menuDiv.appendChild(itemDiv);
            });
        });
}

function addToCart(item) {
    cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.push(item);
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(`${item.name} added to cart!`);
}

function displayCart() {
    cart = JSON.parse(localStorage.getItem('cart')) || [];
    let cartDiv = document.getElementById('cart');
    cartDiv.innerHTML = "";

    let total = 0;
    cart.forEach((item, index) => {
        let itemDiv = document.createElement('div');
        itemDiv.className = 'cart-item';
        itemDiv.innerHTML = `
            <img src="images/${item.image}" alt="${item.name}" width="100" height="100">
            <h3>${item.name}</h3>
            <p>₹${item.price}</p>
            <button onclick="removeFromCart(${index})">Remove</button>
        `;
        cartDiv.appendChild(itemDiv);
        total += parseFloat(item.price);
    });

    document.getElementById('total').innerHTML = `Total Amount: ₹${total}`;
}

function removeFromCart(index) {
    cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1); // Remove item at that index
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart(); // Refresh the cart
}

function placeOrder() {
    cart = JSON.parse(localStorage.getItem('cart')) || [];

    if (cart.length === 0) {
        alert("Your cart is empty!");
        return;
    }

    let itemsList = cart.map(item => `${item.name} (x${item.quantity || 1})`).join(', ');
    let total = cart.reduce((sum, item) => sum + (parseFloat(item.price) * (item.quantity || 1)), 0);
    let tax = total * 0.05;
    let grandTotal = total + tax;

    fetch('backend/place_order.php', {
        method: 'POST',
        body: JSON.stringify({
            items_list: itemsList,
            total_amount: total,
            tax_amount: tax,
            total_with_tax: grandTotal
        }),
        headers: {
            "Content-Type": "application/json"
        }
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);

        // Save full cart to sessionStorage
        sessionStorage.setItem('bill_cart', JSON.stringify(cart));
        localStorage.removeItem('cart'); // Clear cart
        window.location.href = "payment.php"; // Move to bill page
    });
}

function loadAdminMenu() {
    fetch('backend/fetch_menu.php')
        .then(response => response.json())
        .then(data => {
            let menuDiv = document.getElementById('menu_items');
            menuDiv.innerHTML = "";
            data.forEach(item => {
                let itemDiv = document.createElement('div');
                itemDiv.className = 'admin-menu-item';
                itemDiv.innerHTML = `
                    <h3>${item.name}</h3>
                    <p>${item.description}</p>
                    <p>Price: ₹${item.price}</p>
                    <p>Availability: ${item.availability}</p>

                    <form action="backend/admin_update_item.php" method="POST" style="margin-bottom:10px;">
                        <input type="hidden" name="item_id" value="${item.item_id}">
                        <input type="number" name="price" placeholder="New Price" required>
                        <select name="availability" required>
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>

                    <form action="backend/admin_delete_item.php" method="POST">
                        <input type="hidden" name="item_id" value="${item.item_id}">
                        <button type="submit" style="background:red;color:white;">Delete</button>
                    </form>
                `;
                menuDiv.appendChild(itemDiv);
            });
        });
}

// Modify window.onload to load Admin menu if on Admin Dashboard
window.onload = function() {
    if (document.getElementById('menu')) {
        fetchMenu();
    }
    if (document.getElementById('cart')) {
        displayCart();
    }
    if (document.getElementById('bill')) {
        displayBill();
    }

    if (document.getElementById('menu_items')) {
        loadAdminMenu();
    }
    if (document.getElementById('orders')) {
        loadAdminOrders();
    }
};
function loadAdminOrders() {
    fetch('backend/view_orders.php')
        .then(response => response.json())
        .then(data => {
            let ordersDiv = document.getElementById('orders');
            ordersDiv.innerHTML = "";
            data.forEach(order => {
                let orderDiv = document.createElement('div');
                orderDiv.className = 'order-item';
                orderDiv.innerHTML = `
                    <h3>Order ID: ${order.order_id}</h3>
                    <p><strong>Customer Name:</strong> ${order.customer_name}</p>
                    <p><strong>Items Ordered:</strong> ${order.items_list}</p>
                    <p><strong>Total Amount (with Tax):</strong> ₹${order.total_with_tax}</p>
                    <p><strong>Payment Status:</strong> ${order.payment_status}</p>
                    <p><strong>Order Date:</strong> ${order.order_date}</p>
                    <hr>
                `;
                ordersDiv.appendChild(orderDiv);
            });
        });
}
function displayCart() {
    cart = JSON.parse(localStorage.getItem('cart')) || [];
    let cartDiv = document.getElementById('cart');
    cartDiv.innerHTML = "";

    let total = 0;
    cart.forEach((item, index) => {
        let subtotal = parseFloat(item.price) * (item.quantity || 1);

        let itemDiv = document.createElement('div');
        itemDiv.className = 'cart-item';
        itemDiv.innerHTML = `
            <img src="images/${item.image}" alt="${item.name}" width="100" height="100">
            <h3>${item.name}</h3>
            <p>Price: ₹${item.price}</p>
            <label>Quantity:</label>
            <input type="number" min="1" value="${item.quantity || 1}" onchange="updateQuantity(${index}, this.value)">
            <p>Subtotal: ₹${subtotal.toFixed(2)}</p>
            <button onclick="removeFromCart(${index})">Remove</button>
        `;
        cartDiv.appendChild(itemDiv);
        total += subtotal;
    });

    document.getElementById('total').innerHTML = `Total Amount: ₹${total.toFixed(2)}`;
}
function displayBill() {
    let cartData = JSON.parse(sessionStorage.getItem('bill_cart')) || [];
    let billBody = document.getElementById('bill-body');
    billBody.innerHTML = "";

    let total = 0;

    cartData.forEach(item => {
        let subtotal = (item.price * (item.quantity || 1));
        total += subtotal;

        let row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.name}</td>
            <td>₹${parseFloat(item.price).toFixed(2)}</td>
            <td>${item.quantity || 1}</td>
            <td>₹${subtotal.toFixed(2)}</td>
        `;
        billBody.appendChild(row);
    });

    let tax = total * 0.05;
    let grandTotal = total + tax;

    document.getElementById('grandTotal').innerHTML = `
        <strong>Subtotal:</strong> ₹${total.toFixed(2)}<br>
        <strong>GST (5%):</strong> ₹${tax.toFixed(2)}<br>
        <strong>Grand Total:</strong> ₹${grandTotal.toFixed(2)}
    `;
}


function addToCartWithQuantity(item) {
    cart = JSON.parse(localStorage.getItem('cart')) || [];
    let quantityInput = document.getElementById(`quantity_${item.item_id}`);
    let quantity = parseInt(quantityInput.value) || 1;

    item.quantity = quantity;

    cart.push(item);
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(`${item.name} (x${quantity}) added to cart!`);
}
function updateQuantity(index, newQuantity) {
    cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart[index].quantity = parseInt(newQuantity) || 1;
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart();
}

