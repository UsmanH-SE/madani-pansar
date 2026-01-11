<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.html");
  exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
  
<div class="admin-container">

  <h1 class="admin-title" style="color:white; padding-left: 5px; font-size: 25px;">Admin Dashboard</h1>
  <a href="logout.php"
   style="
     display: inline-flex;
     align-items: center;
     justify-content: center;
     width: 150px;
     height: 38px;
     margin: 12px;
     background-color: #f1ba21ff;
     color: #ffffff;
     text-decoration: none;
     font-family: Poppins, Arial, sans-serif;
     font-size: 14px;
     font-weight: 600;
     border-radius: 8px;
     box-shadow: 0 6px 18px rgba(0,0,0,0.15);
     transition: all 0.3s ease;
   "
   onmouseover="this.style.backgroundColor='#f1ba21ff'; this.style.transform='translateY(-2px)'"
   onmouseout="this.style.backgroundColor='#f1ba21ff'; this.style.transform='translateY(0)'"
>
  Logout
</a>

  <div class="card-box">

    <h3>Add Product</h3>

    <div class="form-grid">
      <input type="text" id="name" placeholder="Product Name">
      <input type="text" id="price" placeholder="Price">
      <input type="text" id="image" placeholder="Image URL">
    </div>

    <div class="category-box">
      <label><input type="checkbox" value="herbs"> Herbs</label>
      <label><input type="checkbox" value="supplements"> Supplements</label>
      <label><input type="checkbox" value="arqiyat"> Arqiyat</label>
      <label><input type="checkbox" value="murabajat"> Murabajat</label>
      <label><input type="checkbox" value="oils"> Oils</label>
      <label><input type="checkbox" value="remedies"> Remedies</label>
      <label><input type="checkbox" value="beauty_products"> Beauty Products</label>
      <label><input type="checkbox" value="others"> Others</label>
    </div>

    <br>
    <button class="btn" onclick="addProduct()">Add Product</button>
  </div>

  <div class="card-box">
    <div class="filter-bar">
      <h3>Products</h3>
      <select id="categoryFilter" onchange="filterAdminProducts()">
        <option value="all">All Categories</option>
        <option value="herbs">Herbs</option>
        <option value="supplements">Supplements</option>
        <option value="arqiyat">Arqiyat</option>
        <option value="murabajat">Murabajat</option>
        <option value="oils">Oils</option>
        <option value="remedies">Remedies</option>
        <option value="beauty_products">Beauty Products</option>
        <option value="others">Others</option>
      </select>
    </div>

    <div id="productList" class="admin-products"></div>
  </div>

</div>


<script src="admin.js"></script>
</body>
</html>