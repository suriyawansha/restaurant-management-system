const input = document.getElementById('searchInput');
const results = document.getElementById('searchResults');
let timer;

if (input && results) {
    input.addEventListener('input', () => {
        clearTimeout(timer);
        const q = input.value.trim();
        if (q.length < 2) return;
        timer = setTimeout(async () => {
            try {
                const res = await fetch(`${BASE_URL}/api/search.php?q=${encodeURIComponent(q)}`);
                const data = await res.json();
                if (!data.results?.length) {
                    results.innerHTML = `<h4>Results for "${q}" (0)</h4><div class="alert alert-info">No items found matching your search.</div>`;
                    return;
                }
                let html = `<h4>Results for "${q}" (${data.count})</h4><div class="row g-3">`;
                data.results.forEach((item) => {
                    html += `<div class="col-md-4"><div class="card food-card shadow-sm"><div class="card-body">
                        <h5>${item.item_name}</h5>
                        <p class="text-success fw-bold">$${parseFloat(item.price).toFixed(2)}</p>
                        <span class="badge bg-secondary">${item.category}</span>
                        <form method="post" action="${BASE_URL}/api/cart-add.php" class="mt-2">
                            <input type="hidden" name="item_id" value="${item.item_id}">
                            <button class="btn btn-sm btn-restaurant">Add to Cart</button>
                        </form>
                    </div></div></div>`;
                });
                html += '</div>';
                results.innerHTML = html;
            } catch (e) {
                console.error(e);
            }
        }, 300);
    });
}
