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
    var maxQty     = S.max_qty ? parseInt(S.max_qty) : 0; // 0 = no limit

    var T = window.qbT || {};
    function __(key, fallback) { return T[key] || fallback || key; }

    // ─── Helpers ───────────────────────────────────────────────────
    function escapeHtml(str) {
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function qbMsg(type, text) {
        var el = document.getElementById('qb-msg');
        if (!el) return;
        el.textContent = text;
        el.style.display = 'block';
        var colors = { error: '#fff0f0', success: '#e8f5e9', warning: '#fff9ed' };
        var borders = { error: '#c62828', success: '#2e7d32', warning: '#f0ad4e' };
        var texts = { error: '#c62828', success: '#2e7d32', warning: '#e65100' };
        el.style.background = colors[type] || colors.error;
        el.style.border = '1px solid ' + (borders[type] || borders.error);
        el.style.color = texts[type] || texts.error;
        clearTimeout(el._timer);
        if (type === 'success') el._timer = setTimeout(function() { el.style.display = 'none'; }, 5000);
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
                showLoading(__('progressText', 'Loading product catalog...'));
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
            tbody.innerHTML = '<tr><td colspan="10">' + __('loading', 'Loading products...') + '</td></tr>';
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
            return '<option value="' + n + '"' + (currentPerPage === n ? ' selected' : '') + '>' + n + ' ' + __('perPage', 'per page') + '</option>';
        }).join('');

        container.innerHTML =
            '<span class="qb-pg-info">' + from + '–' + to + ' / ' + totalProducts + '</span>' +
            '<span class="qb-pg-actions">' +
                '<select class="qb-pg-select" onchange="changePerPage(this.value)">' + optionsHtml + '</select>' +
                '<button class="qb-pg-btn" onclick="goToPage(' + (currentPage - 1) + ')"' + (currentPage <= 1 ? ' disabled' : '') + '>' + __('prev', '← Prev') + '</button>' +
                '<span class="qb-pg-current">' + currentPage + ' / ' + totalPages + '</span>' +
                '<button class="qb-pg-btn" onclick="goToPage(' + (currentPage + 1) + ')"' + (currentPage >= totalPages ? ' disabled' : '') + '>' + __('next', 'Next →') + '</button>' +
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
                        document.getElementById('qb-progress-text').textContent = __('progressText', 'Updating product catalog...');
                        document.getElementById('qb-progress-pct').textContent = s.percent + '%' + (s.records && s.status === 'complete' ? ' (' + s.records + ' products)' : '');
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
            tbody.innerHTML = '<tr><td colspan="' + cols + '">' + __('noProducts', 'No products found.') + '</td></tr>';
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
                        (maxQty > 0 ? ' max="' + maxQty + '"' : '') +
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

        // Validate and highlight, but DON'T auto-change the value
        var valid = true;
        if (qty > 0 && qty < minQty) {
            markInvalid(input, 'Min ' + minQty);
            valid = false;
        } else if (maxQty > 0 && qty > maxQty) {
            markInvalid(input, 'Max ' + maxQty);
            valid = false;
        } else {
            markValid(input);
        }

        if (qty > 0) cartItems[id] = qty;
        else delete cartItems[id];
        updateCartCount();
    };

    function markInvalid(input, msg) {
        input.style.borderColor = '#c62828';
        input.style.background = '#fff5f5';
        input.title = msg;
    }

    function markValid(input) {
        input.style.borderColor = '';
        input.style.background = '';
        input.title = '';
    }

    window.clearTableQty = function() {
        if (!confirm(__('clearAllConfirm', 'Remove all quantities you entered?'))) return;
        cartItems = {};
        var csvStatus = document.getElementById('qb-csv-status');
        if (csvStatus) csvStatus.setAttribute('hidden', '');
        renderProducts();
    };

    function updateCartCount() {
        var count = Object.keys(cartItems).length;
        var info = document.getElementById('qb-selected-info');
        var qtyInfo = 'qty=' + (minQty || 1);
        if (maxQty > 0) qtyInfo += '–' + maxQty;
        if (info) info.textContent = count > 0
            ? count + ' product(s) selected'
            : 'All products included (' + qtyInfo + ')';
    }

    window.selectAllVisible = function() {
        products.forEach(function(p) {
            if (!isOutOfStock(p)) {
                cartItems[p.variant_id] = Math.min(minQty, maxQty > 0 ? maxQty : minQty);
            }
        });
        renderProducts();
    };

    window.selectAllPages = async function() {
        if (!confirm(__('selectAllPagesConfirm', 'Select ALL products across all pages? This may take a moment.'))) return;
        qbMsg('warning', __('selectingAll', 'Fetching all products...'));
        try {
            var url = window.qbApiBase + '/products?per_page=0&page=1';
            if (currentQuery) url += '&q=' + encodeURIComponent(currentQuery);
            if (currentFilter && currentFilter !== 'all') url += '&filter=' + currentFilter;
            var resp = await fetch(url);
            var data = await resp.json();
            var allProds = data.products || [];
            var selected = 0;
            allProds.forEach(function(p) {
                if (!isOutOfStock(p)) {
                    cartItems[p.variant_id] = Math.min(minQty, maxQty > 0 ? maxQty : minQty);
                    selected++;
                }
            });
            qbMsg('success', selected + ' ' + __('productsSelected', 'products selected across all pages.'));
            renderProducts();
            loadProducts(currentQuery, currentPage, currentPerPage); // refresh current page view
        } catch(e) {
            qbMsg('error', __('selectAllFailed', 'Could not select all products.'));
        }
    };

    window.addToCart = async function() {
        var allItems = [];
        Object.keys(cartItems).forEach(function(vid) {
            allItems.push({ variantId: 'gid://shopline/ProductVariant/' + vid, quantity: cartItems[vid] });
        });
        if (!allItems.length) { qbMsg('error', '⚠️ ' + __('enterQty', 'Please enter quantities first.')); return; }

        // SHOPLINE cart limit: max 100 unique line items per cart
        var CART_LIMIT = 100;
        if (allItems.length > CART_LIMIT) {
            qbMsg('error', '⚠️ ' + allItems.length + ' items selected, but cart supports max 100. '
                + __('cartLimitMsg', 'Please use "Create Draft Order" instead for large orders.'));
            return;
        }

        // Validate min/max quantities before submitting
        var belowMin = 0, aboveMax = 0;
        allItems.forEach(function(item) {
            if (item.quantity < minQty) belowMin++;
            if (maxQty > 0 && item.quantity > maxQty) aboveMax++;
        });
        if (belowMin || aboveMax) {
            var parts = [];
            if (belowMin) parts.push(belowMin + ' ' + __('belowMin', 'item(s) below min qty') + ' (' + minQty + ')');
            if (aboveMax) parts.push(aboveMax + ' ' + __('aboveMax', 'item(s) above max qty') + ' (' + maxQty + ')');
            qbMsg('error', '⚠️ ' + parts.join(' | ') + '. Fix highlighted fields.');
            return;
        }

        var btn = document.getElementById('qb-btn-cart');
        var orig = btn.textContent;
        btn.disabled = true;
        var BATCH = 50;  // keep well under 100 cart limit

        try {
            // Batch 1: cartCreate
            var batch1 = allItems.slice(0, BATCH);
            btn.textContent = __('creatingCart', 'Creating cart...');
            var r1 = await storefrontAPI('cartCreate', { input: { lines: batch1, isNeedReturnCartDetail: true } });
            if (!r1?.cart?.id) throw new Error(r1?.userErrors?.[0]?.message || 'Cart creation failed');

            var cartId = r1.cart.id;

            // Remaining batches: cartLinesAdd
            for (var i = BATCH; i < allItems.length; i += BATCH) {
                btn.textContent = __('addingItems', 'Adding') + ' ' + (i+1) + '/' + allItems.length + '...';
                var batch = allItems.slice(i, i + BATCH);
                var r2 = await storefrontAPI('cartLinesAdd', { input: { cartId: cartId, lines: batch, isNeedReturnCartDetail: true } });
                if (r2?.userErrors?.length) throw new Error(r2.userErrors[0].message);
            }

            // Redirect to checkout
            btn.textContent = __('redirecting', 'Redirecting...');
            if (r1.cart.checkoutUrl) {
                window.top.location.href = r1.cart.checkoutUrl;
            } else {
                window.top.location.href = 'https://' + window.qbStoreDomain + '/cart';
            }
        } catch(e) {
            qbMsg('error', '❌ ' + (e.message || __('cartFailed', 'Cart failed')));
            btn.textContent = orig;
            btn.disabled = false;
        }
    };

    async function storefrontAPI(mutation, variables) {
        var q = mutation === 'cartCreate'
            ? 'mutation($input: CartInput!) { cartCreate(input: $input) { cart { id checkoutUrl } userErrors { field message } } }'
            : 'mutation($input: CartLinesAddInput!) { cartLinesAdd(input: $input) { cart { id checkoutUrl } userErrors { field message } } }';
        var resp = await fetch('https://' + window.qbStoreDomain + '/storefront/graph/v20261201/graphql.json', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + window.qbStorefrontToken },
            body: JSON.stringify({ query: q, variables: variables })
        });
        var json = await resp.json();
        if (json.errors?.length) throw new Error(json.errors[0].message);
        return json.data?.cartCreate || json.data?.cartLinesAdd || null;
    }
    // ─── Draft Order ───────────────────────────────────────────────
    window.createDraftOrder = async function() {
        var items = [];
        Object.keys(cartItems).forEach(function(vid) {
            items.push({ variant_id: vid, quantity: cartItems[vid] });
        });

        if (!items.length) {
            qbMsg('error', '⚠️ ' + __('enterQty', 'Please enter quantities for at least one product.'));
            return;
        }

        // Validate min/max quantities
        var belowMinD = 0, aboveMaxD = 0;
        items.forEach(function(item) {
            if (item.quantity < minQty) belowMinD++;
            if (maxQty > 0 && item.quantity > maxQty) aboveMaxD++;
        });
        if (belowMinD || aboveMaxD) {
            var partsD = [];
            if (belowMinD) partsD.push(belowMinD + ' ' + __('belowMin', 'item(s) below min qty') + ' (' + minQty + ')');
            if (aboveMaxD) partsD.push(aboveMaxD + ' ' + __('aboveMax', 'item(s) above max qty') + ' (' + maxQty + ')');
            qbMsg('error', '⚠️ ' + partsD.join(' | ') + '. Fix highlighted fields.');
            return;
        }

        var email = prompt(__('draftEmail', 'Enter email to receive the draft order invoice:'));
        if (email === null) return; // cancelled

        var btn = document.getElementById('qb-btn-draft');
        if (!btn) return;
        var original = btn.textContent;
        btn.textContent = __('creatingDraft', 'Creating...');
        btn.disabled = true;

        try {
            var resp = await fetch(window.qbApiBase + '/draft-order', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items: items, email: email || null })
            });
            var data = await resp.json();

            if (data.error) {
                qbMsg('error', '❌ ' + data.error);
            } else if (data.queued) {
                qbMsg('success', '✅ ' + data.message);
            } else {
                qbMsg('success', '✅ ' + __('draftSuccess', 'Draft order created!'));
            }
        } catch (e) {
            qbMsg('error', '❌ ' + __('draftFailed', 'Draft order failed. Please try again.'));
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
            var allLines = e.target.result.split(/\r?\n/).filter(function(l) { return l.trim(); });
            // Skip header row if present
            var header = allLines[0] || '';
            var lines = (header.match(/SKU|Name|ID|Qty|Tag/i)) ? allLines.slice(1) : allLines;
            var matched = 0;
            var status = document.getElementById('qb-csv-status');
            status.removeAttribute('hidden');
            status.textContent = __('csvProcessing', 'Processing {n} rows...').replace('{n}', lines.length);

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

            status.textContent = '✅ ' + __('csvProcessed', 'CSV processed: {n} items matched.').replace('{n}', matched);
            renderProducts();
        };
        reader.readAsText(file);
    };

    // ─── Auto-resize iframe via postMessage ─────────────────────────
    function sendHeight() {
        var h = Math.max(
            document.body.scrollHeight,
            document.documentElement.scrollHeight,
            document.body.offsetHeight,
            document.documentElement.offsetHeight
        );
        if (window.parent && window.parent !== window) {
            window.parent.postMessage({ type: 'qb-resize', height: h }, '*');
        }
    }

    // Send height after every render and on any DOM change
    var resizeObserver = new MutationObserver(function() {
        sendHeight();
    });
    resizeObserver.observe(document.body, { childList: true, subtree: true, attributes: true });

    // Also send on load and resize
    window.addEventListener('load', sendHeight);
    window.addEventListener('resize', sendHeight);

    // ─── Init ──────────────────────────────────────────────────────
    loadProducts('', 1, 50);

})();
</script>
