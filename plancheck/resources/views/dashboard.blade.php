@extends('layouts.app')

@section('title', 'Welcome to Magic Order Cancellation')

@push('styles')
<style>
    .welcome-banner {
        border-left: 3px solid var(--success-neon);
        background: var(--secondary-dark);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .conversionList {
        width: 100%;
        border-collapse: collapse;
        background: var(--primary-dark);
    }
    
    .conversionList thead th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 1rem 0.75rem;
        border-bottom: 2px solid var(--accent-neon);
        background: var(--secondary-dark);
        color: var(--text-secondary);
        text-align: left;
    }
    
    .conversionList tbody td {
        padding: 1rem 0.75rem;
        border-bottom: 1px solid var(--border-color);
        background: var(--primary-dark);
        color: var(--text-primary);
        vertical-align: middle;
    }
    
    .conversionList tbody tr {
        transition: all 0.2s ease;
    }
    
    .conversionList tbody tr:hover {
        background-color: var(--table-hover-bg);
        border-left: 2px solid var(--accent-neon);
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem;
    }
    
    .empty-state img {
        max-width: 300px;
        opacity: 0.5;
    }
    
    .badge-status {
        padding: 0.4rem 0.75rem;
        border-radius: 0;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    .badge-pending {
        background-color: var(--warning-neon);
        color: var(--primary-dark);
    }
    
    .badge-partial {
        background-color: var(--accent-neon);
        color: var(--primary-dark);
    }
    
    .badge-full {
        background-color: var(--success-neon);
        color: var(--primary-dark);
    }
    
    .badge-refunded {
        background-color: var(--success-neon);
        color: var(--primary-dark);
    }
    
    .items-popover {
        position: relative;
    }
    
    .items-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .items-list li {
        padding: 0.5rem 0;
        border-bottom: 1px solid var(--border-color);
    }
    
    .items-list li:last-child {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
<script>
    window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Get shop handle from backend (passed to view)
    window.shopHandle = "{{ $shop->handle ?? '' }}";
</script>
<div class="container-fluid">
    <!-- What this app does / Getting Started -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-2"><i class="bi bi-info-circle"></i> What this app does</h5>
                    <p class="mb-2" style="color: var(--text-secondary);">
                        Lets customers cancel eligible orders from their order page. You define rules, reasons, and whether to auto‑refund. We keep a record and update when Shopline sends webhooks.
                    </p>
                    <ul class="mb-0" style="color: var(--text-secondary);">
                        <li>Storefront widget added by a script tag on your theme</li>
                        <li>Reasons appear as a dropdown in the widget</li>
                        <li>Auto‑refund can create a refund after cancellation (gateway‑dependent)</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light border h-100">
                        <h6 class="text-uppercase" style="letter-spacing: .5px;">Getting started</h6>
                        <ol class="mb-2 small" id="gsList">
                            <li id="gsEnabled">Enable customer cancellation <span class="badge bg-secondary">Check</span></li>
                            <li id="gsReasons">Add at least one reason <span class="badge bg-secondary">Check</span></li>
                            <li id="gsScript">Install storefront script <span class="badge bg-secondary">Check</span></li>
                            <li>Open a customer order page and test</li>
                        </ol>
                        <div class="d-grid gap-2">
                            <a class="btn btn-primary btn-sm" href="{{ shop_route('settings') }}"><i class="bi bi-gear"></i> Go to Settings</a>
                            <a class="btn btn-outline-secondary btn-sm" href="{{ shop_route('faq') }}"><i class="bi bi-question-circle"></i> Read FAQ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Welcome Banner -->
    <div id="welcomeBanner" class="welcome-banner alert alert-success" role="alert">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h5 class="alert-heading mb-2">
                    <i class="bi bi-check-circle-fill me-2"></i>Welcome to Magic Order Cancellation
                </h5>
                <p class="mb-2">
                    Check out our <a href="{{ shop_route('faq') }}" class="alert-link">FAQ</a> to learn more about how the app is working.
                </p>
                {{-- <p class="mb-0">
                    Like our app? We value reviews! Simply 
                    <a href="https://apps.shopline.com/magic-order-cancellation" target="_blank" class="alert-link">leave us a review</a> 
                    or <a href="mailto:support@smartecomtech.com" target="_blank" class="alert-link">email us</a> if you need any help!
                </p> --}}
            </div>
            <button type="button" class="btn-close" onclick="document.getElementById('welcomeBanner').style.display='none'"></button>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form id="searchForm" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Order Name</label>
                    <input type="text" class="form-control" id="orderName" name="order_name" placeholder="Search by order name">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Order Status</label>
                    <select class="form-select" id="orderStatus" name="order_status">
                        <option value="all">All</option>
                        <option value="canceled">Cancelled</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Refund Status</label>
                    <select class="form-select" id="refundStatus" name="refund_status">
                        <option value="all">All</option>
                        <option value="full">Fully refunded</option>
                        <option value="partial">Partially refunded</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="btn-group w-100" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="clearSearch()">
                            <i class="bi bi-x-circle"></i> Clear
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-list-ul"></i> Order Cancellation Records
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover conversionList mb-0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Issue Date</th>
                            <th>Customer Email</th>
                            <th>Items</th>
                            <th>Refunded Total</th>
                            <th>Refund Status</th>
                            <th>Cancel Actions</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="recordsTableBody">
                        <!-- Loading State -->
                        <tr id="loadingRow" style="display: none;">
                            <td colspan="8" class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>
                        <!-- Empty State -->
                        <tr id="emptyRow" style="display: none;">
                            <td colspan="8" class="empty-state">
                                <img src="https://cdn.shopify.com/s/files/1/0262/4071/2726/files/emptystate-files.png" alt="No records">
                                <p class="mt-3 text-muted">No cancellation records found</p>
                            </td>
                        </tr>
                        <!-- Records will be inserted here via JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <!-- Pagination -->
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mb-0" id="paginationContainer">
                    <!-- Pagination will be inserted here via JavaScript -->
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- Items Modal -->
<div class="modal fade" id="itemsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Items</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul class="items-list" id="itemsList">
                    <!-- Items will be inserted here -->
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Reason Modal -->
<div class="modal fade" id="reasonModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancellation Reason</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="reasonText"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentPage = 0;
    let isSearchMode = false;
    let searchParams = {};

    // Load records on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadStatus();
        loadRecords(0);
        
        // Search form handler
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            searchRecords();
        });
    });

    function loadStatus(){
        const qs = window.shopHandle ? `?shop=${window.shopHandle}` : '';
        // Settings status
        fetch(`/api/settings${qs}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(r=> r.ok ? r.json() : Promise.reject())
            .then(d=>{
                const badge1 = document.querySelector('#gsEnabled .badge');
                if (d.settings && d.settings.enabled) { badge1.className='badge bg-success'; badge1.innerText='Enabled'; } else { badge1.className='badge bg-warning'; badge1.innerText='Disabled'; }
                const badge3 = document.querySelector('#gsScript .badge');
                if (d.script_tag_id) { badge3.className='badge bg-success'; badge3.innerText='Installed'; } else { badge3.className='badge bg-warning'; badge3.innerText='Not installed'; }
            }).catch(()=>{});
        // Reasons status
        fetch(`/api/reasons${qs}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(r=> r.ok ? r.json() : Promise.reject())
            .then(d=>{
                const badge2 = document.querySelector('#gsReasons .badge');
                const count = (d.reasons||[]).filter(x=>x.enabled).length;
                if (count>0) { badge2.className='badge bg-success'; badge2.innerText=`${count} active`; } else { badge2.className='badge bg-warning'; badge2.innerText='None'; }
            }).catch(()=>{});
    }

    function loadRecords(page) {
        const tbody = document.getElementById('recordsTableBody');
        const loadingRow = document.getElementById('loadingRow');
        const emptyRow = document.getElementById('emptyRow');
        
        // Clear existing rows except loading/empty
        tbody.querySelectorAll('tr:not(#loadingRow):not(#emptyRow)').forEach(row => row.remove());
        
        loadingRow.style.display = 'table-row';
        emptyRow.style.display = 'none';
        
        const shopParam = window.shopHandle ? `shop=${window.shopHandle}` : '';
        const url = isSearchMode 
            ? `/api/records/search?page=${page}&${shopParam}&${new URLSearchParams(searchParams).toString()}`
            : `/api/records?page=${page}&${shopParam}`;
        
        fetch(url, {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            loadingRow.style.display = 'none';
            
            if (data.records && data.records.length > 0) {
                data.records.forEach(record => {
                    tbody.appendChild(createRecordRow(record));
                });
                renderPagination(data.pagination);
            } else {
                emptyRow.style.display = 'table-row';
            }
        })
        .catch(error => {
            loadingRow.style.display = 'none';
            showAlert('Error loading records: ' + error.message, 'danger');
        });
    }

    function createRecordRow(record) {
        const tr = document.createElement('tr');
        const date = new Date(record.date);
        
        tr.innerHTML = `
            <td>
                <a href="https://{{ $shop->handle }}.myshopline.com/admin/orders/${record.order_id}" 
                   target="_blank" 
                   class="text-decoration-none" 
                   style="color: var(--accent-neon);">
                    ${record.order_name}
                </a>
            </td>
            <td>${date.toLocaleString()}</td>
            <td>${record.customer_email || 'N/A'}</td>
            <td>
                <button class="btn btn-sm btn-outline-secondary" 
                        onclick="showItems(${JSON.stringify(record.products).replace(/"/g, '&quot;')})">
                    ${record.products.length} item${record.products.length !== 1 ? 's' : ''}
                </button>
            </td>
            <td>${record.price || 'N/A'}</td>
            <td>
                <span class="badge badge-status ${getRefundStatusClass(record.refund_status)}">
                    ${getRefundStatusText(record.refund_status)}
                </span>
            </td>
            <td>
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-secondary" 
                            onclick="showReason('${record.reason.replace(/'/g, "\\'")}')">
                        Reason
                    </button>
                    ${record.order_status === 'canceled' 
                        ? `<button class="btn btn-sm btn-secondary" disabled title="This order has been cancelled">Cancelled</button>`
                        : `<button class="btn btn-sm btn-primary" onclick="cancelOrder('${record.order_id}')">Cancel</button>`
                    }
                </div>
            </td>
            <td>
                <button class="btn btn-sm btn-danger" 
                        onclick="deleteRecord('${record.order_id}')"
                        title="Delete record">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        
        return tr;
    }

    function getRefundStatusClass(status) {
        switch(status) {
            case 'partial': return 'badge-partial';
            case 'full': return 'badge-full';
            case 'refunded': return 'badge-refunded';
            default: return 'badge-pending';
        }
    }

    function getRefundStatusText(status) {
        switch(status) {
            case 'partial': return 'Partially Refunded';
            case 'full': return 'Fully Refunded';
            case 'refunded': return 'Manually Refunded';
            default: return 'Pending';
        }
    }

    function showItems(products) {
        const list = document.getElementById('itemsList');
        list.innerHTML = '';
        products.forEach(item => {
            const li = document.createElement('li');
            li.textContent = `${item.name} (x${item.quantity})`;
            list.appendChild(li);
        });
        new bootstrap.Modal(document.getElementById('itemsModal')).show();
    }

    function showReason(reason) {
        document.getElementById('reasonText').textContent = reason;
        new bootstrap.Modal(document.getElementById('reasonModal')).show();
    }

    function cancelOrder(orderId) {
        if (!confirm('Are you sure you want to cancel this order?')) return;
        
        fetch(`/api/orders/${orderId}/cancel?shop=${window.shopHandle}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Order cancelled successfully', 'success');
                loadRecords(currentPage);
            } else {
                showAlert(data.message || 'Failed to cancel order', 'danger');
            }
        })
        .catch(error => {
            showAlert('Error cancelling order: ' + error.message, 'danger');
        });
    }

    function deleteRecord(orderId) {
        if (!confirm('Are you sure you want to delete this record?')) return;
        
        fetch(`/api/records/${orderId}?shop=${window.shopHandle}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Record deleted successfully', 'success');
                loadRecords(currentPage);
            } else {
                showAlert(data.message || 'Failed to delete record', 'danger');
            }
        })
        .catch(error => {
            showAlert('Error deleting record: ' + error.message, 'danger');
        });
    }

    function searchRecords() {
        searchParams = {
            order_name: document.getElementById('orderName').value,
            order_status: document.getElementById('orderStatus').value,
            refund_status: document.getElementById('refundStatus').value
        };
        isSearchMode = true;
        currentPage = 0;
        loadRecords(0);
    }

    function clearSearch() {
        document.getElementById('orderName').value = '';
        document.getElementById('orderStatus').value = 'all';
        document.getElementById('refundStatus').value = 'all';
        isSearchMode = false;
        searchParams = {};
        currentPage = 0;
        loadRecords(0);
    }

    function renderPagination(pagination) {
        const container = document.getElementById('paginationContainer');
        container.innerHTML = '';
        
        if (!pagination || pagination.total_pages <= 1) return;
        
        const prevDisabled = pagination.current_page === 0 ? 'disabled' : '';
        const nextDisabled = pagination.current_page >= pagination.total_pages - 1 ? 'disabled' : '';
        
        container.innerHTML = `
            <li class="page-item ${prevDisabled}">
                <a class="page-link" href="#" onclick="goToPage(${pagination.current_page - 1}); return false;">Previous</a>
            </li>
            <li class="page-item active">
                <span class="page-link">Page ${pagination.current_page + 1} of ${pagination.total_pages}</span>
            </li>
            <li class="page-item ${nextDisabled}">
                <a class="page-link" href="#" onclick="goToPage(${pagination.current_page + 1}); return false;">Next</a>
            </li>
        `;
    }

    function goToPage(page) {
        currentPage = page;
        loadRecords(page);
    }
</script>
@endpush
