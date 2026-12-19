'use strict';

const form = document.querySelector('#product-form');
const tbody = document.querySelector('#rows');
const status = document.querySelector('#status');
const idField = document.querySelector('#product-id');
const cancel = document.querySelector('#cancel-edit');
let products = [];

async function request(path, options = {}) {
    const response = await fetch(path, {
        ...options,
        headers: { 'Content-Type': 'application/json', ...(options.headers ?? {}) },
    });
    if (response.status === 204) return null;
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Request failed');
    return data;
}

function resetForm() {
    form.reset();
    idField.value = '';
    cancel.hidden = true;
    document.querySelector('#form-title').textContent = 'Add product';
}

function rowCell(row, text) {
    const cell = document.createElement('td');
    cell.textContent = String(text);
    row.appendChild(cell);
}

function button(label, handler, danger = false) {
    const element = document.createElement('button');
    element.type = 'button';
    element.textContent = label;
    if (danger) element.className = 'danger';
    element.addEventListener('click', handler);
    return element;
}

async function load() {
    products = await request('/api/products');
    tbody.replaceChildren();
    if (!products.length) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = 5;
        cell.textContent = 'No products yet.';
        row.appendChild(cell);
        tbody.appendChild(row);
    }
    for (const item of products) {
        const row = document.createElement('tr');
        rowCell(row, item.id);
        rowCell(row, item.name);
        rowCell(row, Number(item.price).toFixed(2));
        rowCell(row, item.quantity);
        const actions = document.createElement('td');
        actions.className = 'actions';
        actions.append(
            button('Edit', () => {
                idField.value = item.id;
                document.querySelector('#name').value = item.name;
                document.querySelector('#price').value = item.price;
                document.querySelector('#quantity').value = item.quantity;
                document.querySelector('#form-title').textContent = 'Edit product';
                cancel.hidden = false;
                form.scrollIntoView({ behavior: 'smooth' });
            }),
            button('Delete', async () => {
                if (!confirm('Delete this product?')) return;
                try {
                    await request('/api/products/' + item.id, { method: 'DELETE' });
                    status.textContent = 'Product deleted.';
                    await load();
                } catch (error) {
                    status.textContent = error.message;
                }
            }, true)
        );
        row.appendChild(actions);
        tbody.appendChild(row);
    }
}

form.addEventListener('submit', async event => {
    event.preventDefault();
    const id = idField.value;
    const payload = {
        name: document.querySelector('#name').value.trim(),
        price: Number(document.querySelector('#price').value),
        quantity: Number(document.querySelector('#quantity').value),
    };
    try {
        await request(id ? '/api/products/' + id : '/api/products', {
            method: id ? 'PUT' : 'POST',
            body: JSON.stringify(payload),
        });
        resetForm();
        status.textContent = id ? 'Product updated.' : 'Product created.';
        await load();
    } catch (error) {
        status.textContent = error.message;
    }
});

cancel.addEventListener('click', resetForm);
load().catch(error => { status.textContent = error.message; });
