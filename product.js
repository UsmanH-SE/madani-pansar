function renderProducts(products) {
  const container = document.getElementById("productContainer");
  container.innerHTML = "";

  products.forEach(p => {
    container.innerHTML += `
      <div class="card">
        <img src="${p.image}">
        <h3>${p.name}</h3>
        <p class="price">Rs ${p.price}</p>
        <a href="${p.whatsapp}" target="_blank">
          <button>Buy on WhatsApp</button>
        </a>
      </div>
    `;
  });
}

function loadCategoryProducts(category) {
  const products = JSON.parse(localStorage.getItem("products")) || [];
  const container = document.getElementById("productContainer");

  container.innerHTML = "";

  products
    .filter(p => p.categories.includes(category))
    .forEach(p => {
      container.innerHTML += `
        <div class="card">
          <img src="${p.image}">
          <h3>${p.name}</h3>
          <p class="price">Rs ${p.price}</p>
          <a href="${p.whatsapp}" target="_blank">
            <button>Buy on WhatsApp</button>
          </a>
        </div>
      `;
    });
}
