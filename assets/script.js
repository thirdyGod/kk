document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('productForm');
    const list = document.getElementById('inventoryList');

    // Load Items
    const loadItems = async () => {
        const res = await fetch('api/read.php');
        const data = await res.json();
        list.innerHTML = data.map(item => `
            <tr>
                <td>${item.name}</td>
                <td>${item.quantity}</td>
                <td>$${item.price}</td>
                <td><button class="delete-btn" onclick="deleteItem(${item.id})">Delete</button></td>
            </tr>
        `).join('');
    };

    // Add Item
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const product = {
            name: document.getElementById('name').value,
            quantity: document.getElementById('quantity').value,
            price: document.getElementById('price').value
        };
        await fetch('api/create.php', { method: 'POST', body: JSON.stringify(product) });
        form.reset();
        loadItems();
    });

    // Delete Item
    window.deleteItem = async (id) => {
        if(confirm('Delete this item?')) {
            await fetch('api/delete.php', { method: 'POST', body: JSON.stringify({id}) });
            loadItems();
        }
    };

    loadItems();
});