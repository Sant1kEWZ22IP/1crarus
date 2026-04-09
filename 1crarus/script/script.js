document.addEventListener('DOMContentLoaded', function () {
    loadCart();
    setMinDate();
});
function setMinDate() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const minDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;
    document.getElementById('date').min = minDateTime;
}
function loadCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length > 0) {
        document.getElementById('cart-section').style.display = 'block';
        document.getElementById('single-product-section').style.display = 'none';
        let cartHTML = '<ul class="cart-items">';
        let totalPrice = 0;
        cart.forEach(item => {
            cartHTML += `<li>${item.name} - ${item.price} ₽ (${item.categoryName})</li>`;
            totalPrice += parseInt(item.price) || 0;
        });
        cartHTML += `</ul><p><strong>Итого: ${totalPrice} ₽</strong></p>`;
        document.getElementById('cart-items').innerHTML = cartHTML;
        document.getElementById('cart-items-input').value = JSON.stringify(cart);
        document.getElementById('price').value = totalPrice;
    }
}
function clearCart() {
    if (confirm('Очистить корзину?')) {
        localStorage.removeItem('cart');
        location.reload();
    }
}
function loadProducts() {
    const category = document.getElementById('product_type_select').value;
    const productSelect = document.getElementById('product_select');
    if (category) {
        productSelect.disabled = false;
        fetch(`get_products.php?category=${encodeURIComponent(category)}`)
            .then(response => response.json())
            .then(products => {
                productSelect.innerHTML = '<option value="">-- Выберите товар --</option>';
                products.forEach(product => {
                    const option = document.createElement('option');
                    option.value = product.name;
                    option.textContent = `${product.name} - ${product.price} ₽`;
                    option.dataset.price = product.price;
                    productSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                productSelect.innerHTML = '<option value="">Ошибка загрузки</option>';
            });
    } else {
        productSelect.disabled = true;
        productSelect.innerHTML = '<option value="">-- Сначала выберите категорию --</option>';
    }
}
function updatePrice() {
    const productSelect = document.getElementById('product_select');
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    if (selectedOption && selectedOption.dataset.price) {
        document.getElementById('price').value = selectedOption.dataset.price;
    }
}
document.getElementById('order-form').addEventListener('submit', function (e) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length === 0) {
        const productType = document.getElementById('product_type_select').value;
        const product = document.getElementById('product_select').value;
        const price = document.getElementById('price').value;
        if (!productType || !product || !price || price <= 0) {
            e.preventDefault();
            alert('Заполните информацию о товаре и укажите корректную цену!');
            return false;
        }
    }
    const required = ['street', 'home', 'date', 'payment'];
    for (let field of required) {
        const element = document.getElementById(field);
        if (!element.value.trim()) {
            e.preventDefault();
            alert(`Заполните поле: ${element.previousElementSibling.textContent}`);
            element.focus();
            return false;
        }
    }
    return true;
});