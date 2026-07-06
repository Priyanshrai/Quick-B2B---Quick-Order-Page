{{-- QuickB2B JavaScript — All client-side logic --}}
<script>
(function() {
    var products = [];
    var cartItems = {};
    var currentPage = 1;
    var currentPerPage = 50;
    var currentQuery = '';
    var currentFilter = 'all';
    var totalProducts = 0;
    var totalPages = 1;

    var S = window.qbSettings || {};
    var showImage  = (S.show_images && window.qbStorefrontToken) ? true : false;
    var hideSku    = !!S.hide_sku;
    var hideStock  = !!S.hide_stock;
    var minQty     = S.min_qty ? parseInt(S.min_qty) : 1;

    // ─── Helper ────────────────────────────────────────────────────
    function escapeHtml(str) {
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // ─── Load Products ─────────────────────────────────────────────
    async function loadProducts(query, page, perPage) {
        query = query || '';
        page = page || 1;
        perPage = perPage || currentPerPage;

        var url = window.qbApiBase + '/products?page=' + page + '&per_page=' + perPage;
        if (query) url += '&q=' + encodeURIComponent(query);
        if (currentFilter && currentFilter !== 'all') url += '&filter=' + currentFilter;

        try {
            var resp = await fetch(url);
            var data = await resp.json();

            if (data.source === 'waiting') {
                showLoading('Loading product catalog for the first time...');
                pollCatalogStatus(function() { loadProducts(query, page, perPage); });
                return;
            }

            products = data.products || [];
            totalProducts = data.total || 0;
            totalPages = data.totalPages || 1;
            currentPage = page;
            currentPerPage = perPage;
            currentQuery = query;

            renderProducts();
            renderPagination();
        } catch (e) {
            var tbody = document.querySelector('#qb-table tbody');
            tbody.innerHTML = '<tr><td colspan="10">Could not load products. Please try again.</td></tr>';
        }
    }

    function showLoading(msg) {
        var cols = 3; if (showImage) cols++; if (!hideSku) cols++; if (!hideStock) cols++;
        document.querySelector('#qb-table tbody').innerHTML = '<tr><td colspan="' + cols + '">' + msg + '</td></tr>';
    }

    // ─── Search (debounced) ────────────────────────────────────────
    var searchTimer;
    window.filterProducts = function() {
        clearTimeout(searchTimer);
        var q = document.getElementById('qb-search').value;
        var f = document.getElementById('qb-filter');
        currentFilter = f ? f.value : 'all';
        searchTimer = setTimeout(function() {
            currentQuery = q;
            loadProducts(q, 1, currentPerPage);
        }, 300);
    };

    // ─── Pagination ─────────────────────────────────────────────────
    window.goToPage = function(page) {
        if (page < 1 || page > totalPages) return;
        loadProducts(currentQuery, page, currentPerPage);
    };

    window.changePerPage = function(perPage) {
        perPage = parseInt(perPage);
        currentPerPage = perPage;
        loadProducts(currentQuery, 1, perPage);
    };

    function renderPagination() {
        var container = document.getElementById('qb-pagination');
        if (!container) return;

        var from = totalProducts === 0 ? 0 : (currentPage - 1) * currentPerPage + 1;
        var to = Math.min(currentPage * currentPerPage, totalProducts);

        var perPageOptions = [50, 100, 200, 500];
        var optionsHtml = perPageOptions.map(function(n) {
            return '<option value="' + n + '"' + (currentPerPage === n ? ' selected' : '') + '>' + n + ' per page</option>';
        }).join('');

        container.innerHTML =
            '<span class="qb-pg-info">' + from + '–' + to + ' of ' + totalProducts + '</span>' +
            '<span class="qb-pg-actions">' +
                '<select class="qb-pg-select" onchange="changePerPage(this.value)">' + optionsHtml + '</select>' +
                '<button class="qb-pg-btn" onclick="goToPage(' + (currentPage - 1) + ')"' + (currentPage <= 1 ? ' disabled' : '') + '>← Prev</button>' +
                '<span class="qb-pg-current">' + currentPage + ' / ' + totalPages + '</span>' +
                '<button class="qb-pg-btn" onclick="goToPage(' + (currentPage + 1) + ')"' + (currentPage >= totalPages ? ' disabled' : '') + '>Next →</button>' +
            '</span>';
    }

    // ─── Catalog Progress Polling ──────────────────────────────────
    function pollCatalogStatus(onComplete) {
        var interval = setInterval(function() {
            fetch(window.qbApiBase + '/products/status')
                .then(function(r) { return r.json(); })
                .then(function(s) {
                    if (['starting','querying','processing','downloading','parsing'].indexOf(s.status) >= 0) {
                        var bar = document.getElementById('qb-progress');
                        bar.removeAttribute('hidden');
                        document.getElementById('qb-progress-text').textContent = 'Updating product catalog...';
                        document.getElementById('qb-progress-pct').textContent = s.percent + '%' + (s.records ? ' (' + s.records + ' records)' : '');
                    }
                    if (s.status === 'complete') {
                        clearInterval(interval);
                        document.getElementById('qb-progress').setAttribute('hidden', '');
                        if (onComplete) onComplete();
                    }
                    if (['failed','error'].indexOf(s.status) >= 0) {
                        clearInterval(interval);
                        document.getElementById('qb-progress').setAttribute('hidden', '');
                    }
                });
        }, 3000);
    }

    // ─── Render Products Table ─────────────────────────────────────
    function renderProducts() {
        var tbody = document.querySelector('#qb-table tbody');
        var cols = 3; if (showImage) cols++; if (!hideSku) cols++; if (!hideStock) cols++;

        if (!products.length) {
            tbody.innerHTML = '<tr><td colspan="' + cols + '">No products found.</td></tr>';
            return;
        }

        // Group variants by parent product id
        var groups = {};
        var groupOrder = [];
        products.forEach(function(p) {
            var pid = p.id || 'unknown';
            if (!groups[pid]) {
                groups[pid] = { product: p, variants: [] };
                groupOrder.push(pid);
            }
            groups[pid].variants.push(p);
        });

        var html = '';
        groupOrder.forEach(function(pid) {
            var g = groups[pid];
            var p = g.product;
            var variants = g.variants;

            var imgHtml = '';
            if (showImage && p.image_url) {
                imgHtml = '<td class="qb-col-img"><img src="' + escapeHtml(p.image_url) + '" width="50" height="50" style="object-fit:contain" loading="lazy" alt=""></td>';
            } else if (showImage) {
                imgHtml = '<td class="qb-col-img"></td>';
            }

            var headerColspan = 2;
            if (hideSku) headerColspan--;
            var afterTitleCols = 1 + (hideStock ? 0 : 1) + 1;

            html += '<tr class="qb-product-row">' +
                imgHtml +
                '<td colspan="' + (headerColspan + afterTitleCols) + '"><strong>' + escapeHtml(p.title) + '</strong></td>' +
                '</tr>';

            variants.forEach(function(v) {
                var qty = cartItems[v.variant_id] || '';
                var vLabel = (v.variant_title && v.variant_title !== 'Default Title')
                    ? v.variant_title : 'Default';
                var oos = isOutOfStock(v);
                var disabledAttr = oos ? ' disabled' : '';

                var imgCell = '';
                if (showImage) { imgCell = '<td class="qb-col-img"></td>'; }

                html += '<tr class="qb-variant-row">' +
                    imgCell +
                    '<td><span class="qb-variant-label">' + escapeHtml(vLabel) + '</span>' +
                        (oos ? ' <em style="color:#c62828;font-size:11px">OOS</em>' : '') + '</td>' +
                    (hideSku ? '' : '<td class="qb-col-sku">' + escapeHtml(v.sku || '—') + '</td>') +
                    '<td class="qb-col-price">' + formatPrice(v.price) + '</td>' +
                    (hideStock ? '' : '<td class="qb-col-stock">' + stockLabel(v.inventory, v.inventory_tracked) + '</td>') +
                    '<td class="qb-col-qty"><input type="number" min="' + (oos ? 0 : minQty) + '"' +
                        ' value="' + qty +
                        '" placeholder="0" data-id="' + escapeHtml(v.variant_id) +
                        '" onchange="updateCart(this)"' + disabledAttr + '></td>' +
                    '</tr>';
            });
        });

        tbody.innerHTML = html;
        updateCartCount();
    }

    function formatPrice(price) {
        var p = parseFloat(price);
        return isNaN(p) ? '—' : p.toFixed(2);
    }

    function stockLabel(inventory, tracked) {
        if (!tracked) return '<span class="qb-stock-pill qb-stock-ok">∞</span>';
        if (inventory > 10) return '<span class="qb-stock-pill qb-stock-ok">' + inventory + '</span>';
        if (inventory > 0) return '<span class="qb-stock-pill qb-stock-low">' + inventory + '</span>';
        return '<span class="qb-stock-pill qb-stock-oos">0</span>';
    }

    function isOutOfStock(p) {
        if (!p.inventory_tracked) return false;
        return (p.inventory || 0) <= 0;
    }

    // ─── Cart Operations ───────────────────────────────────────────
    window.updateCart = function(input) {
        var id = input.dataset.id;
        var qty = parseInt(input.value) || 0;
        if (qty > 0) cartItems[id] = qty;
        else delete cartItems[id];
        updateCartCount();
    };

    window.clearTableQty = function() {
        if (!confirm('Remove all quantities you entered?')) return;
        cartItems = {};
        var csvStatus = document.getElementById('qb-csv-status');
        if (csvStatus) csvStatus.setAttribute('hidden', '');
        renderProducts();
    };

    function updateCartCount() {
        var count = Object.keys(cartItems).length;
        var info = document.getElementById('qb-selected-info');
        if (info) info.textContent = count > 0
            ? count + ' product(s) selected'
            : 'All products included (qty=' + (minQty || 1) + ')';
    }

    window.selectAllVisible = function() {
        products.forEach(function(p) {
            if (!isOutOfStock(p)) {
                cartItems[p.variant_id] = minQty;
            }
        });
        renderProducts();
    };

    // ─── Add to Cart (Storefront GraphQL) ──────────────────────────
    window.addToCart = async function() {
        var items = [];
        Object.keys(cartItems).forEach(function(vid) {
            items.push({ variantId: vid, quantity: cartItems[vid] });
        });

        if (!items.length) {
            alert('Please enter quantities for at least one product.');
            return;
        }

        var btn = document.getElementById('qb-btn-cart');
        var original = btn.textContent;
        btn.textContent = 'Adding...';
        btn.disabled = true;

        try {
            var existingCartId = localStorage.getItem('qb_cart_id_' + window.qbHandle);

            if (existingCartId) {
                // Add to existing cart
                var result = await storefrontCartLinesAdd(existingCartId, items);
                if (result && result.cart) {
                    window.location.href = result.cart.checkoutUrl;
                    return;
                }
                // If cart expired, fall through to create new
                localStorage.removeItem('qb_cart_id_' + window.qbHandle);
            }

            // Create new cart
            var result = await storefrontCartCreate(items);
            if (result && result.cart) {
                localStorage.setItem('qb_cart_id_' + window.qbHandle, result.cart.id);
                if (result.cart.checkoutUrl) {
                    window.location.href = result.cart.checkoutUrl;
                }
            } else if (result && result.userErrors && result.userErrors.length) {
                alert('Could not add to cart: ' + result.userErrors[0].message);
            } else {
                window.open('https://' + window.qbStoreDomain + '/cart', '_blank');
            }
        } catch (e) {
            alert('Cart operation failed. Please try again.');
        } finally {
            btn.textContent = original;
            btn.disabled = false;
        }
    };

    async function storefrontCartCreate(items) {
        return storefrontGraphQL(
            'mutation cartCreate($input: CartInput!) { cartCreate(input: $input) { cart { id checkoutUrl } userErrors { field message } } }',
            { input: { lines: items.map(function(i) { return { variantId: i.variantId, quantity: i.quantity }; }), isNeedReturnCartDetail: true } }
        );
    }

    async function storefrontCartLinesAdd(cartId, items) {
        return storefrontGraphQL(
            'mutation cartLinesAdd($input: CartLinesAddInput!) { cartLinesAdd(input: $input) { cart { id checkoutUrl } userErrors { field message } } }',
            { input: { cartId: cartId, lines: items.map(function(i) { return { variantId: i.variantId, quantity: i.quantity }; }), isNeedReturnCartDetail: true } }
        );
    }

    async function storefrontGraphQL(query, variables) {
        var resp = await fetch(
            'https://' + window.qbStoreDomain + '/storefront/graph/v20261201/graphql.json',
            {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + window.qbStorefrontToken },
                body: JSON.stringify({ query: query, variables: variables })
            }
        );
        var json = await resp.json();
        if (json.data) {
            var key = Object.keys(json.data)[0];
            return json.data[key];
        }
        return null;
    }

    // ─── Draft Order ───────────────────────────────────────────────
    window.createDraftOrder = async function() {
        var items = [];
        Object.keys(cartItems).forEach(function(vid) {
            items.push({ variant_id: vid, quantity: cartItems[vid] });
        });

        if (!items.length) {
            alert('Please enter quantities for at least one product.');
            return;
        }

        var email = prompt('Enter email to receive the draft order invoice:');
        if (email === null) return; // cancelled

        var btn = document.getElementById('qb-btn-draft');
        if (!btn) return;
        var original = btn.textContent;
        btn.textContent = 'Creating...';
        btn.disabled = true;

        try {
            var resp = await fetch(window.qbApiBase + '/draft-order', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items: items, email: email || null })
            });
            var data = await resp.json();

            if (data.error) {
                alert(data.error);
            } else if (data.queued) {
                alert(data.message);
            } else {
                alert('✅ Draft order created! ' + (data.message || ''));
            }
        } catch (e) {
            alert('Draft order failed. Please try again.');
        } finally {
            btn.textContent = original;
            btn.disabled = false;
        }
    };

    window.clearStoreCart = function() {
        if (confirm('Clear all selected quantities?')) {
            cartItems = {};
            renderProducts();
        }
    };

    // ─── CSV Upload ─────────────────────────────────────────────────
    window.handleCSV = function(input) {
        var file = input.files[0];
        if (!file) return;

        var reader = new FileReader();
        reader.onload = function(e) {
            var lines = e.target.result.split(/\r?\n/).filter(function(l) { return l.trim(); });
            var matched = 0;
            var status = document.getElementById('qb-csv-status');
            status.removeAttribute('hidden');
            status.textContent = 'Processing ' + lines.length + ' rows...';

            lines.forEach(function(line) {
                var cols = line.split(',').map(function(c) { return c.trim(); });
                var col1 = cols[0] || '';
                var col2 = cols[1] || '';
                var col3 = parseInt(cols[2]) || 1;
                var col4 = cols[3] || '';

                products.forEach(function(p) {
                    if (col1 && (col1 === p.sku || col1 === p.variant_id || col1.toLowerCase() === p.title.toLowerCase())) {
                        cartItems[p.variant_id] = col3;
                        matched++;
                    } else if (col2 && col2.toLowerCase() === p.title.toLowerCase()) {
                        cartItems[p.variant_id] = col3;
                        matched++;
                    } else if (col4 && p.tags && p.tags.toLowerCase().indexOf(col4.toLowerCase()) >= 0) {
                        cartItems[p.variant_id] = col3;
                        matched++;
                    }
                });
            });

            status.textContent = '✅ CSV processed: ' + matched + ' items matched.';
            renderProducts();
        };
        reader.readAsText(file);
    };

    // ─── Init ──────────────────────────────────────────────────────
    loadProducts('', 1, 50);

})();
</script>
