const grid = document.getElementById('itemsGrid');
const emptyState = document.getElementById('emptyState');
const itemCount = document.getElementById('itemCount');
const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const statusFilter = document.getElementById('statusFilter');
const foundItemForm = document.getElementById('foundItemForm');
const submitButton = document.getElementById('submitFoundItem');
let items = [];

const icons = {
    location: '<svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>',
    date: '<svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>',
    placeholder: '<svg viewBox="0 0 24 24"><path d="M4 5h16v14H4V5Zm2 12 4-5 3 3 2-2 3 4H6Zm11-8.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/></svg>'
};

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

function formatDate(value) {
    if (!value) return 'Unknown date';
    const date = new Date(`${value}T00:00:00`);
    return Number.isNaN(date.getTime()) ? value : date.toLocaleDateString('en-US', {
        year: 'numeric', month: 'short', day: 'numeric'
    });
}

function showToast(message, isError = false) {
    document.getElementById('toastMessage').textContent = message;
    const icon = document.getElementById('toastIcon');
    icon.textContent = isError ? '!' : '✓';
    icon.style.background = isError ? '#c94f4f' : '#28a06b';
    bootstrap.Toast.getOrCreateInstance(document.getElementById('appToast'), { delay: 3500 }).show();
}

function cardTemplate(item) {
    const nextStatus = item.status === 'Available' ? 'Claimed' : item.status === 'Claimed' ? 'Returned' : 'Available';
    const statusClass = `status-${item.status}`;
    const image = item.image_path
        ? `<img src="${escapeHtml(item.image_path)}" alt="${escapeHtml(item.title)}">`
        : `<div class="image-placeholder">${icons.placeholder}</div>`;

    return `
        <div class="col-xl-4 col-md-6 item-column" data-id="${item.id}">
            <article class="item-card">
                <div class="item-image">
                    ${image}
                    <span class="status-badge ${statusClass}">${escapeHtml(item.status)}</span>
                </div>
                <div class="item-body">
                    <div class="item-category">${escapeHtml(item.category)}</div>
                    <h3 class="item-title">${escapeHtml(item.title)}</h3>
                    <p class="item-description">${escapeHtml(item.description)}</p>
                    <div class="item-meta">
                        <span>${icons.location}${escapeHtml(item.location)}</span>
                        <span>${icons.date}Found ${escapeHtml(formatDate(item.found_date))}</span>
                    </div>
                    <div class="item-actions">
                        <button class="btn status-action" type="button" data-action="status" data-id="${item.id}" data-status="${nextStatus}">
                            Mark ${nextStatus}
                        </button>
                        <button class="btn delete-action" type="button" data-action="delete" data-id="${item.id}" aria-label="Delete ${escapeHtml(item.title)}">×</button>
                    </div>
                </div>
            </article>
        </div>`;
}

function render() {
    itemCount.textContent = items.length;
    emptyState.classList.toggle('d-none', items.length !== 0);
    grid.classList.toggle('d-none', items.length === 0);
    grid.innerHTML = items.map(cardTemplate).join('');
}

async function loadItems() {
    const params = new URLSearchParams({
        search: searchInput.value,
        category: categoryFilter.value,
        status: statusFilter.value
    });

    try {
        const response = await fetch(`api/found_items.php?${params}`);
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Could not load found items.');
        items = data.items || [];
        render();
    } catch (error) {
        items = [];
        render();
        showToast(error.message, true);
    }
}

let searchTimer;
searchInput.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(loadItems, 250);
});
categoryFilter.addEventListener('change', loadItems);
statusFilter.addEventListener('change', loadItems);

document.getElementById('clearFilters').addEventListener('click', () => {
    searchInput.value = '';
    categoryFilter.value = 'All';
    statusFilter.value = 'All';
    loadItems();
});

document.getElementById('gridView').addEventListener('click', () => {
    grid.classList.remove('list-view-mode');
    document.getElementById('gridView').classList.add('active');
    document.getElementById('listView').classList.remove('active');
});

document.getElementById('listView').addEventListener('click', () => {
    grid.classList.add('list-view-mode');
    document.getElementById('listView').classList.add('active');
    document.getElementById('gridView').classList.remove('active');
});

foundItemForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const formAlert = document.getElementById('formAlert');
    submitButton.disabled = true;
    submitButton.textContent = 'Submitting...';

    try {
        const response = await fetch('api/found_items.php', {
            method: 'POST',
            body: new FormData(foundItemForm)
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Could not submit the report.');

        foundItemForm.reset();
        bootstrap.Modal.getInstance(document.getElementById('reportModal')).hide();
        showToast(data.message);
        await loadItems();
    } catch (error) {
        formAlert.textContent = error.message;
        formAlert.className = 'alert alert-danger';
        formAlert.classList.remove('d-none');
    } finally {
        submitButton.disabled = false;
        submitButton.textContent = 'Submit Report';
    }
});

grid.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-action]');
    if (!button) return;

    const id = button.dataset.id;
    if (button.dataset.action === 'delete') {
        if (!window.confirm('Delete this found item report?')) return;
        const response = await fetch(`api/found_items.php?id=${encodeURIComponent(id)}`, { method: 'DELETE' });
        const data = await response.json();
        if (!response.ok) {
            showToast(data.message || 'Could not delete the item.', true);
            return;
        }
        showToast(data.message);
        await loadItems();
    }

    if (button.dataset.action === 'status') {
        const body = new URLSearchParams({ id, status: button.dataset.status });
        const response = await fetch('api/found_items.php', { method: 'PATCH', body });
        const data = await response.json();
        if (!response.ok) {
            showToast(data.message || 'Could not update status.', true);
            return;
        }
        showToast(data.message);
        await loadItems();
    }
});

document.getElementById('foundDate').value = new Date().toISOString().split('T')[0];
document.getElementById('image').addEventListener('change', (event) => {
    const name = event.target.files[0]?.name;
    if (name) {
        document.querySelector('.upload-content strong').textContent = name;
    }
});

loadItems();
