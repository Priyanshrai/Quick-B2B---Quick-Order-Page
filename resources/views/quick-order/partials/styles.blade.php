<style>
/* ================================================================
   QuickB2B — SHOPLINE Official Design Language
   Clean, professional customer-facing bulk order page
   ================================================================ */

body {
    margin: 0;
    padding: 0;
    background: #F5F7FA;
}

:root {
    --qb-blue:        #1976D2;
    --qb-blue-hover:  #1565C0;
    --qb-blue-light:  #E3F2FD;
    --qb-bg:          #F5F7FA;
    --qb-surface:     #FFFFFF;
    --qb-text:        #1A1A1A;
    --qb-text-secondary: #6B7280;
    --qb-text-muted:  #9CA3AF;
    --qb-border:      #E5E7EB;
    --qb-border-light:#F0F1F3;
    --qb-success:     #10B981;
    --qb-success-light:#ECFDF5;
    --qb-warning:     #F59E0B;
    --qb-warning-light:#FFFBEB;
    --qb-danger:      #EF4444;
    --qb-danger-light:#FEF2F2;
    --qb-radius-sm:   6px;
    --qb-radius:      8px;
    --qb-shadow-sm:   0 1px 2px rgba(0,0,0,0.05);
    --qb-shadow:      0 1px 3px rgba(0,0,0,0.08);
    --qb-font:        'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.qb-app {
    font-family: var(--qb-font);
    color: var(--qb-text);
    font-size: 14px;
    line-height: 1.5;
    background: var(--qb-bg);
    margin: 0;
    padding: 0;
    min-height: 100vh;
    -webkit-font-smoothing: antialiased;
}

.qb-app *, .qb-app *::before, .qb-app *::after {
    box-sizing: border-box;
}

/* ── Header ── */
.qb-header {
    text-align: center;
    padding: 48px 20px 8px;
    margin-bottom: 24px;
}

.qb-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: var(--qb-text);
    margin: 0 0 8px 0;
    letter-spacing: -0.5px;
}

.qb-header p {
    color: var(--qb-text-secondary);
    margin: 0;
    font-size: 15px;
}

/* ── Main Container ── */
.qb-main {
    max-width: 1024px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ── Toolbar ── */
.qb-bar {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 12px;
    align-items: center;
}

.qb-sep {
    width: 1px;
    height: 20px;
    background: var(--qb-border);
    margin: 0 4px;
}

.qb-bar-spacer {
    flex: 1;
}

.qb-link-download {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 8px 12px;
    font-size: 13px;
    font-weight: 500;
    color: var(--qb-text-secondary);
    text-decoration: none;
    border-radius: var(--qb-radius-sm);
    transition: all 0.15s;
}

.qb-link-download:hover {
    color: var(--qb-blue);
    background: var(--qb-blue-light);
}

/* ── Buttons ── */
.qb-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: var(--qb-radius-sm);
    font-size: 13px;
    font-weight: 600;
    font-family: var(--qb-font);
    cursor: pointer;
    border: 1px solid transparent;
    background: var(--qb-surface);
    color: var(--qb-text);
    transition: all 0.15s ease;
    line-height: 1.4;
    white-space: nowrap;
}

.qb-btn:hover {
    background: #F9FAFB;
}

.qb-btn:active {
    transform: scale(0.98);
}

.qb-btn-primary {
    background: var(--qb-blue);
    color: #fff;
    border-color: var(--qb-blue);
}
.qb-btn-primary:hover {
    background: var(--qb-blue-hover);
}

.qb-btn-upload {
    background: var(--qb-success-light);
    color: #065F46;
    border-color: #A7F3D0;
}
.qb-btn-upload:hover {
    background: #D1FAE5;
}

.qb-btn-dark {
    background: #1F2937;
    color: #fff;
    border-color: #1F2937;
}
.qb-btn-dark:hover {
    background: #374151;
}

.qb-btn-danger {
    background: var(--qb-surface);
    color: var(--qb-danger);
    border-color: var(--qb-danger);
}
.qb-btn-danger:hover {
    background: var(--qb-danger-light);
}

.qb-btn-outline {
    background: var(--qb-surface);
    color: var(--qb-text);
    border-color: var(--qb-border);
}
.qb-btn-outline:hover {
    background: #F9FAFB;
    border-color: #D1D5DB;
}

.qb-btn-ghost {
    background: transparent;
    color: var(--qb-text-secondary);
    border-color: transparent;
}
.qb-btn-ghost:hover {
    background: #F3F4F6;
    color: var(--qb-text);
}

.qb-btn-lg {
    padding: 10px 22px;
    font-size: 14px;
    border-radius: var(--qb-radius);
}

/* ── Search ── */
.qb-search-row {
    display: flex;
    gap: 8px;
    margin-bottom: 16px;
}

.qb-filter {
    padding: 10px 12px;
    border: 1px solid var(--qb-border);
    border-radius: var(--qb-radius-sm);
    font-size: 13px;
    font-family: var(--qb-font);
    background: var(--qb-surface);
    color: var(--qb-text);
    min-width: 120px;
    flex-shrink: 0;
    cursor: pointer;
}

.qb-filter:focus {
    outline: none;
    border-color: var(--qb-blue);
    box-shadow: 0 0 0 3px rgba(25,118,210,0.1);
}

.qb-search-wrap {
    flex: 1;
    position: relative;
}

.qb-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--qb-text-muted);
    pointer-events: none;
}

.qb-search {
    width: 100%;
    padding: 10px 12px 10px 36px;
    border: 1px solid var(--qb-border);
    border-radius: var(--qb-radius-sm);
    font-size: 14px;
    font-family: var(--qb-font);
    background: var(--qb-surface);
    color: var(--qb-text);
    transition: border-color 0.15s, box-shadow 0.15s;
}

.qb-search:focus {
    outline: none;
    border-color: var(--qb-blue);
    box-shadow: 0 0 0 3px rgba(25,118,210,0.1);
}

.qb-search::placeholder {
    color: var(--qb-text-muted);
}

/* ── Card & Table ── */
.qb-card {
    background: var(--qb-surface);
    border: 1px solid var(--qb-border);
    border-radius: var(--qb-radius);
    box-shadow: var(--qb-shadow-sm);
    overflow: hidden;
    margin-bottom: 16px;
}

.qb-table-wrap {
    overflow-x: auto;
}

#qb-table {
    border-collapse: collapse;
    font-size: 13px;
    width: 100%;
    table-layout: auto;
}

#qb-table thead th {
    padding: 10px 14px;
    text-align: left;
    font-weight: 600;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--qb-text-muted);
    border-bottom: 1px solid var(--qb-border);
    background: var(--qb-bg);
    white-space: nowrap;
}

#qb-table tbody td {
    padding: 8px 14px;
    border-bottom: 1px solid var(--qb-border-light);
    color: var(--qb-text);
    vertical-align: middle;
}

#qb-table tbody tr:hover {
    background: #F0F7FF;
}

#qb-table tbody tr:last-child td {
    border-bottom: none;
}

.qb-loading {
    text-align: center;
    padding: 32px 14px !important;
    color: var(--qb-text-muted);
}

/* ── Column Styles ── */
.qb-col-price {
    text-align: right;
    width: 1%;
    white-space: nowrap;
    font-weight: 600;
}

.qb-col-sku {
    width: 1%;
    white-space: nowrap;
    font-size: 12px;
    color: var(--qb-text-muted);
    font-family: 'SF Mono', 'Fira Code', monospace;
}

.qb-col-stock {
    text-align: center;
    width: 1%;
    white-space: nowrap;
}

.qb-col-qty {
    text-align: center;
    width: 1%;
    white-space: nowrap;
    padding: 6px 6px !important;
}

.qb-col-img {
    width: 1%;
    padding: 6px 6px !important;
}

.qb-col-img img {
    display: block;
    border-radius: 4px;
    border: 1px solid var(--qb-border-light);
}

/* ── Stock Pills ── */
.qb-stock-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.3;
    white-space: nowrap;
}

.qb-stock-ok  { background: var(--qb-success-light); color: #065F46; }
.qb-stock-low { background: var(--qb-warning-light); color: #92400E; }
.qb-stock-oos { background: var(--qb-danger-light);  color: #991B1B; }

/* ── Qty Input ── */
.qb-col-qty input {
    width: 68px;
    padding: 6px 4px;
    text-align: center;
    border: 1px solid var(--qb-border);
    border-radius: var(--qb-radius-sm);
    font-size: 13px;
    font-family: var(--qb-font);
    transition: border-color 0.15s, box-shadow 0.15s;
}

.qb-col-qty input:focus {
    outline: none;
    border-color: var(--qb-blue);
    box-shadow: 0 0 0 3px rgba(25,118,210,0.1);
}

/* ── Grouped Rows ── */
.qb-product-row td {
    background: var(--qb-bg);
    font-weight: 600;
    padding-top: 12px;
    padding-bottom: 8px;
    border: none !important;
    font-size: 14px;
}

.qb-variant-row td {
    padding-top: 6px;
    padding-bottom: 6px;
    border-bottom: 1px solid var(--qb-border-light);
}

.qb-variant-label {
    color: var(--qb-text-secondary);
    font-size: 12px;
}

/* ── Action Bar ── */
.qb-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 12px;
}

/* ── Messages ── */
#qb-msg {
    display: none;
    text-align: center;
    padding: 10px 16px;
    border-radius: var(--qb-radius-sm);
    margin: 8px 0;
    font-size: 13px;
    font-weight: 500;
}

#qb-selected-info {
    text-align: center;
    font-size: 12px;
    color: var(--qb-text-muted);
    margin: 4px 0 20px;
}

/* ── Pagination ── */
#qb-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    padding: 14px 20px;
    border-top: 1px solid var(--qb-border-light);
    font-size: 12px;
    color: var(--qb-text-secondary);
}

.qb-pg-info {
    font-weight: 500;
    color: var(--qb-text-secondary);
}

.qb-pg-current {
    font-weight: 600;
    color: var(--qb-text);
    min-width: 60px;
    text-align: center;
    font-size: 12px;
}

.qb-pg-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.qb-pg-select {
    padding: 5px 10px;
    border: 1px solid var(--qb-border);
    border-radius: var(--qb-radius-sm);
    font-size: 12px;
    font-family: var(--qb-font);
    background: var(--qb-surface);
    color: var(--qb-text);
}

.qb-pg-btn {
    padding: 5px 12px;
    font-size: 12px;
    border-radius: var(--qb-radius-sm);
    border: 1px solid var(--qb-border);
    background: var(--qb-surface);
    color: var(--qb-text);
    cursor: pointer;
    font-family: var(--qb-font);
    font-weight: 500;
    transition: all 0.15s;
}

.qb-pg-btn:hover {
    background: #F9FAFB;
    border-color: #D1D5DB;
}

.qb-pg-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

/* ── Progress Bar ── */
#qb-progress {
    padding: 12px 20px;
    background: var(--qb-blue);
    color: #fff;
    text-align: center;
    font-weight: 600;
    font-size: 13px;
    border-radius: var(--qb-radius-sm);
    margin: 0 24px 16px;
}

#qb-progress small {
    opacity: 0.85;
    margin-left: 8px;
}

/* ── Footer ── */
.qb-footer {
    text-align: center;
    padding: 32px 20px;
    color: var(--qb-text-muted);
    font-size: 12px;
}

.qb-help {
    text-align: left;
    max-width: 620px;
    margin: 0 auto 16px;
    padding: 16px 20px;
    background: var(--qb-surface);
    border: 1px solid var(--qb-border);
    border-radius: var(--qb-radius);
    font-size: 12px;
    color: var(--qb-text-secondary);
    line-height: 1.7;
}

.qb-help p {
    margin: 0 0 6px;
}

.qb-help p:last-child {
    margin: 0;
}

.qb-help strong {
    color: var(--qb-text);
}

/* ── Responsive ── */
@media (max-width: 640px) {
    .qb-header h1 {
        font-size: 22px;
    }
    .qb-header p {
        font-size: 13px;
    }
    .qb-main {
        padding: 0 12px;
    }
    .qb-btn {
        padding: 6px 12px;
        font-size: 12px;
    }
    .qb-search {
        padding: 8px 10px 8px 32px;
        font-size: 13px;
    }
    .qb-filter {
        padding: 8px 10px;
        font-size: 12px;
        min-width: 100px;
    }
    .qb-help {
        margin: 0 0 16px;
        padding: 12px 14px;
        font-size: 11px;
    }
    #qb-pagination {
        justify-content: center;
        gap: 6px;
        font-size: 11px;
    }
    .qb-pg-actions {
        gap: 4px;
    }
}
</style>
