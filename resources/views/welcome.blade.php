<?php ?>
<!DOCTYPE html>
<html>
<head>
    <title>Stock System</title>
</head>
<body>

<h1>Stock Management System</h1>

<!-- ================= LOGIN ================= -->
<div id="loginBox">
    <h2>Login</h2>

    <input type="text" id="login_username" placeholder="Username">
    <input type="password" id="login_password" placeholder="Password">
    <button onclick="login()">Login</button>

    <p id="login_msg"></p>

    <hr>

    <h3>No account? Sign Up</h3>

    <input type="text" id="signup_username" placeholder="Username">
    <input type="password" id="signup_password" placeholder="Password">
    <button onclick="signup()">Sign Up</button>

    <p id="signup_msg"></p>
</div>
<!-- ================= APP ================= -->
<div id="app" style="display:none;">

    <h2>Welcome to Stock System</h2>
    <button onclick="logout()">Logout</button>

    <hr>
    <!-- ADD STOCK -->
    <h3>Add Stock</h3>
    <input id="product" placeholder="Product Name">
<input id="qty" placeholder="Quantity">
<input id="price" placeholder="Price">

<button onclick="addStock()">Add Stock</button>

    <hr>

    <!-- STOCK IN -->
    <h3>Stock In</h3>
    <input type="number" id="stock_id_in" placeholder="Stock ID">
    <input type="number" id="qty_in" placeholder="Quantity">
    <input type="date" id="date_in">
    <button onclick="stockIn()">Save</button>

    <hr>

    <!-- STOCK OUT -->
    <h3>Stock Out</h3>
    <input type="number" id="stock_id_out" placeholder="Stock ID">
    <input type="number" id="qty_out" placeholder="Quantity">
    <input type="date" id="date_out">
    <button onclick="stockOut()">Save</button>

    <hr>

    <!-- VIEW STOCK -->
    <h3>All Stocks</h3>
    <button onclick="getStocks()">Load</button>
    <button onclick="printReport()">Print Report</button>

   <table border="1" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>
    </thead>

    <tbody id="list"></tbody>
</table>
</div>
<script>

const API = "http://127.0.0.1:8000/api";


// ================= CORE REQUEST FUNCTION =================
async function request(url, method = "GET", data = null) {

    const options = {
        method: method,
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        }
    };

    if (data) {
        options.body = JSON.stringify(data);
    }

    const res = await fetch(API + url, options);
    return await res.json();
}


// ================= SIGN UP =================
async function signup() {

    const data = await request("/signup", "POST", {
        username: signup_username.value,
        password: signup_password.value
    });

    signup_msg.innerText = data.message;
}


// ================= LOGIN =================
async function login() {

    const data = await request("/login", "POST", {
        username: login_username.value,
        password: login_password.value
    });

    login_msg.innerText = data.message;

    if (data.message === "Login success") {
        loginBox.style.display = "none";
        app.style.display = "block";
    }
}


// ================= LOGOUT =================
function logout() {
    loginBox.style.display = "block";
    app.style.display = "none";
}


// ================= ADD STOCK =================

function addStock() {

    fetch(API + "/stocks", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            product_name: document.getElementById("product").value,
            quantity: document.getElementById("qty").value,
            price: document.getElementById("price").value
        })
    })
    .then(res => res.json())
    .then(data => {
        alert("Stock saved");
        console.log(data);
        getStocks();
    });
}

function updateStock(id) {

let name = prompt("New name:");
let qty = prompt("New quantity:");
let price = prompt("New price:");

fetch(API + "/stocks/" + id, {
    method: "PUT",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
        product_name: name,
        quantity: qty,
        price: price
    })
})
.then(res => res.json())
.then(data => {
    alert(data.message);
    getStocks();
});
}
function deleteStock(id) {

fetch(API + "/stocks/" + id, {
    method: "DELETE"
})
.then(res => res.json())
.then(data => {
    alert(data.message);
    getStocks();
});
}

// ================= STOCK IN =================
async function stockIn() {

    await request("/stockin", "POST", {
        stock_id: stock_id_in.value,
        quantity: qty_in.value,
        date: date_in.value
    });

    alert("Stock Increased");
    getStocks();
}


// ================= STOCK OUT =================
async function stockOut() {

    await request("/stockout", "POST", {
        stock_id: stock_id_out.value,
        quantity: qty_out.value,
        date: date_out.value
    });

    alert("Stock Reduced");
    getStocks();
}


// ================= GET STOCKS =================
function getStocks() {

fetch(API + "/stocks")
.then(res => res.json())
.then(data => {

    let list = document.getElementById("list");
    list.innerHTML = "";

    data.forEach(s => {

       list.innerHTML += `
    <tr>
        <td>${s.id}</td>
        <td>${s.product_name}</td>
        <td>${s.quantity}</td>
        <td>${s.price}</td>
    </tr>
`;

    });

});
}
function printReport() {

    let table = document.querySelector("table").outerHTML;

    let win = window.open("", "", "width=900,height=700");

    win.document.write(`
        <html>
        <head>
            <title>Stock Report</title>

            <style>
                body{
                    font-family: Arial;
                    padding:20px;
                }

                table{
                    width:100%;
                    border-collapse: collapse;
                }

                th, td{
                    border:1px solid black;
                    padding:10px;
                    text-align:left;
                }

                h1{
                    text-align:center;
                }
            </style>
        </head>

        <body>

            <h1>Stock Management Report</h1>

            ${table}

        </body>
        </html>
    `);

    win.document.close();

    win.print();
}
</script>
</body>
</html>