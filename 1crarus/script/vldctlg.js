document.addEventListener('DOMContentLoaded', function () {
    console.log('DOM загружен, инициализируем скрипт...');
    const data = {
        ShokKonf: ["var1a", "var1b"],
        VafKonf: ["var2a", "var2b", "var2c"],
        Led: ["Вариант 3А", "Вариант 3B", "Вариант 3C"],
        Tort: ["Вариант 4A", "Вариант 4B", "Вариант 4C"],
        Morozh: ["Вариант 5A", "Вариант 5B", "Вариант 5C"],
        Gifts: ["Вариант 6A", "Вариант 6B", "Вариант 6C"]
    };
    const productTypeSelect = document.getElementById("product_type_select");
    const productSelect = document.getElementById("product_select");
    console.log('productTypeSelect:', productTypeSelect);
    console.log('productSelect:', productSelect);
    if (!productTypeSelect || !productSelect) {
        console.error('Не найдены элементы select!');
        return;
    }
    productTypeSelect.addEventListener('change', function () {
        console.log('Выбрана категория:', this.value);
        const selectedCategory = this.value;
        productSelect.innerHTML = '';
        if (selectedCategory && data[selectedCategory]) {
            console.log('Доступные варианты:', data[selectedCategory]);
            data[selectedCategory].forEach(option => {
                const optionElement = document.createElement('option');
                optionElement.value = option;
                optionElement.textContent = option;
                productSelect.appendChild(optionElement);
            });
            productSelect.disabled = false;
            console.log('Второй список активирован');
        } else {
            console.log('Категория не выбрана');
            const defaultOption = document.createElement('option');
            defaultOption.value = "";
            defaultOption.textContent = "-- Сначала выберите категорию --";
            productSelect.appendChild(defaultOption);
            productSelect.disabled = true;
        }
    });
    productSelect.innerHTML = '<option value="">-- Сначала выберите категорию --</option>';
    productSelect.disabled = true;
    console.log('Скрипт инициализирован');
});