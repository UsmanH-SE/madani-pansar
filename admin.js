// 
function loadProducts() {
  fetch("api/getProducts.php")
    .then(res => res.json())
    .then(products => {
      renderAdminProducts(products);
    });
}

loadProducts();
function addProduct() {
  const name = document.getElementById("name").value;
  const price = document.getElementById("price").value;
  const image = document.getElementById("image").value;

  const categories = [];
  document.querySelectorAll('input[type="checkbox"]:checked')
    .forEach(cb => categories.push(cb.value));

  const product = {
    name,
    price,
    image,
    categories,
    whatsapp: `https://wa.me/923275694308?text=I want to buy ${name}`
  };

  fetch("api/addProduct.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(product)
  })
  .then(res => res.json())
  .then(() => {
    alert("Product Added Successfully!");
    loadProducts();
  });
}

//
function deleteProduct(id) {
  fetch("api/deleteProduct.php?id=" + id)
    .then(() => loadProducts());
}



function renderAdminProducts(products) {
  const list = document.getElementById("productList");
  list.innerHTML = "";

  if (products.length === 0) {
    list.innerHTML = "<p>No products found</p>";
    return;
  }

  products.forEach(p => {
    list.innerHTML += `
      <div style="border:1px solid #ccc; padding:10px; margin:10px">
        <img src="${p.image}" width="80"><br>
        <strong>${p.name}</strong><br>
        Rs ${p.price}<br>
        Categories: ${p.categories.join(", ")}<br>
        <button onclick="deleteProduct('${p.id}')">Delete</button>
      </div>
    `;
  });
}

function filterAdminProducts() {
  const selectedCategory = document.getElementById("categoryFilter").value;

  fetch("api/getProducts.php")
    .then(res => res.json())
    .then(products => {
      if (selectedCategory === "all") {
        renderAdminProducts(products);
      } else {
        const filtered = products.filter(p =>
          p.categories.includes(selectedCategory)
        );
        renderAdminProducts(filtered);
      }
    });
}

//
const categories = [];
document.querySelectorAll('input[type="checkbox"]:checked')
  .forEach(cb => categories.push(cb.value));

