@extends('layouts.app')

@section('title', 'Order Cancellation Settings')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="p-4 border-start border-4" style="border-color: var(--accent-neon); background: var(--secondary-dark);">
                <h2 class="mb-2 fw-bold text-uppercase" style="color: var(--accent-neon); letter-spacing: 2px;">
                    <i class="bi bi-gear"></i> Order Cancellation Settings
                </h2>
                <p class="mb-0" style="color: var(--text-secondary);">
                    Configure how order cancellations work in your store. Enable the feature, set a time window, manage reasons for the widget, and install the storefront script.
                </p>
            </div>
        </div>
    </div>

    <div class="alert alert-info d-flex justify-content-between align-items-center">
        <div>
            <strong>How it works:</strong> When enabled, customers see a Cancel Order button on their order page. They select a reason and submit. If eligible and within your time window, the order is cancelled. If Auto‑refund is on, we attempt a refund (depends on your payment gateway).
        </div>
        <a href="{{ shop_route('faq') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-question-circle"></i> FAQ</a>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-sliders"></i> Cancellation Rules</div>
        <div class="card-body">
            <form id="settingsForm" class="row g-3 align-items-center">
                <div class="col-md-4">
                    <label class="form-label d-block">Allow customer cancellation</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="enabled">
                        <label class="form-check-label" for="enabled">Enabled</label>
                    </div>
                    <div class="form-text">Only unfulfilled orders can be cancelled. Fulfilled/delivered orders are rejected by Shopline.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label d-block">Auto-refund on cancellation</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="auto_refund">
                        <label class="form-check-label" for="auto_refund">Enabled</label>
                    </div>
                    <div class="form-text">Issues a refund automatically when cancellation succeeds.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cancellation window (hours)</label>
                    <input type="number" min="0" max="168" class="form-control" id="eligible_hours" name="eligible_hours" />
                    <div class="form-text">Set 0 for no time limit.</div>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                </div>
            </form>

            <hr/>

    <div class="row g-3">
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-list-check"></i> Reasons (widget dropdown)</div>
                <div class="card-body">
                    <table class="table table-sm table-hover" id="reasonsTable">
                        <thead><tr><th style="width:80px;">Order</th><th>Name</th><th>Value</th><th style="width:120px;">Status</th><th style="width:100px;">Actions</th></tr></thead>
                        <tbody></tbody>
                    </table>
                    <form id="reasonForm" class="row g-2 align-items-end">
                        <input type="hidden" id="reason_id" />
                        <div class="col-md-2"><label class="form-label">Order</label><input placeholder="0" type="number" id="reason_order" class="form-control" /></div>
                        <div class="col-md-4"><label class="form-label">Name</label><input placeholder="Wrong item" type="text" id="reason_name" class="form-control" /></div>
                        <div class="col-md-4"><label class="form-label">Value</label><input placeholder="wrong_item" type="text" id="reason_value" class="form-control" /></div>
                        <div class="col-md-2 d-grid"><button type="submit" class="btn btn-outline-primary"><i class="bi bi-plus"></i> Add</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-braces"></i> Storefront Script</span>
                    <span id="scriptStatus" class="badge bg-secondary">Unknown</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Script URL</label>
                        <input type="text" id="script_src" class="form-control" value="{{ config('app.url') }}/cancel_order.js" />
                    </div>
                    <div class="d-grid gap-2">
                        <button id="enableScriptBtn" class="btn btn-success"><i class="bi bi-cloud-upload"></i> Enable Script</button>
                        <button id="disableScriptBtn" class="btn btn-outline-danger"><i class="bi bi-cloud-slash"></i> Disable Script</button>
                    </div>
                    <div class="mt-2 small text-muted">Script ID: <span id="scriptTagId">-</span></div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const shopHandle = "{{ $shop->handle ?? request('handle') }}";
    const qs = shopHandle ? `?shop=${shopHandle}` : '';
    document.addEventListener('DOMContentLoaded', () => {
        loadSettings();
        loadReasons();
        document.getElementById('settingsForm').addEventListener('submit', saveSettings);
        document.getElementById('reasonForm').addEventListener('submit', saveReason);
        document.getElementById('enableScriptBtn').addEventListener('click', (e)=>{e.preventDefault(); enableScript();});
        document.getElementById('disableScriptBtn').addEventListener('click', (e)=>{e.preventDefault(); disableScript();});
    });

    function loadSettings(){
        fetch(`/api/settings${qs}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(r=> r.ok ? r.json() : Promise.reject(new Error('Failed to load settings'))) 
        .then(d=>{
            const s = d.settings;
            document.getElementById('enabled').checked = !!s.enabled;
            document.getElementById('auto_refund').checked = !!s.auto_refund;
            document.getElementById('eligible_hours').value = s.eligible_hours ?? 24;
            document.getElementById('scriptTagId').innerText = d.script_tag_id || '-';
            updateScriptStatus();
        })
        .catch(()=> showAlert('Failed to load settings','danger'));
    }
    function saveSettings(e){ e.preventDefault();
        const body = {
            enabled: document.getElementById('enabled').checked,
            auto_refund: document.getElementById('auto_refund').checked,
            eligible_hours: parseInt(document.getElementById('eligible_hours').value||'24',10)
        };
        fetch(`/api/settings${qs}`,{method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN': csrfToken}, credentials: 'same-origin', body: JSON.stringify(body)})
        .then(r=> r.ok ? r.json() : Promise.reject())
        .then(()=>{
            showAlert('Settings saved','success');
        }).catch(()=>showAlert('Failed to save settings','danger'));
    }
    function loadReasons(){
        fetch(`/api/reasons${qs}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(r=> r.ok ? r.json() : Promise.reject(new Error('Failed to load reasons')))
        .then(d=>{
            const tbody = document.querySelector('#reasonsTable tbody');
            tbody.innerHTML='';
            d.reasons.forEach(r=>{
                const tr = document.createElement('tr');
                const statusBadge = r.enabled ? '<span class="badge bg-success">Enabled</span>' : '<span class="badge bg-secondary">Disabled</span>';
                tr.innerHTML = `<td>${r.order}</td><td>${r.name}</td><td>${r.value}</td><td>${statusBadge}</td><td>
                    <div class="btn-group btn-group-sm" role="group">
                        <button class='btn btn-outline-secondary' onclick='toggleReason(${r.id}, ${r.enabled ? 1:0})'>${r.enabled? 'Disable':'Enable'}</button>
                        <button class='btn btn-outline-danger' onclick='deleteReason(${r.id})'><i class="bi bi-trash"></i></button>
                    </div>
                </td>`;
                tbody.appendChild(tr);
            })
        })
        .catch(()=> showAlert('Failed to load reasons','danger'));
    }
    function saveReason(e){ e.preventDefault();
        const body = {
            id: document.getElementById('reason_id').value || undefined,
            order: parseInt(document.getElementById('reason_order').value||'0',10),
            name: document.getElementById('reason_name').value,
            value: document.getElementById('reason_value').value,
            enabled: true,
            shop: shopHandle
        };
        fetch(`/api/reasons${qs}`,{method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN': csrfToken}, credentials: 'same-origin', body: JSON.stringify(body)})
        .then(r=> r.ok ? r.json() : Promise.reject())
        .then(()=>{
            showAlert('Reason saved','success');
            (['reason_id','reason_order','reason_name','reason_value']).forEach(id=>document.getElementById(id).value='');
            loadReasons();
        }).catch(()=>showAlert('Failed to save reason','danger'));
    }
    function deleteReason(id){
        if(!confirm('Delete this reason?')) return;
        fetch(`/api/reasons/${id}${qs}`, {method:'DELETE', headers:{'Accept':'application/json','X-CSRF-TOKEN': csrfToken}, credentials: 'same-origin'})
        .then(r=> r.ok ? r.json() : Promise.reject())
        .then(()=>{
            showAlert('Reason deleted','success');
            loadReasons();
        }).catch(()=>showAlert('Failed to delete reason','danger'));
    }
    function toggleReason(id, current){
        const body = { id, enabled: !current, shop: shopHandle };
        fetch(`/api/reasons${qs}`,{method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN': csrfToken}, credentials: 'same-origin', body: JSON.stringify(body)})
        .then(r=> r.ok ? r.json() : Promise.reject())
        .then(()=>{ showAlert('Reason updated','success'); loadReasons(); })
        .catch(()=>showAlert('Failed to update reason','danger'));
    }
    function enableScript(){
        const src = document.getElementById('script_src').value;
        fetch(`/api/script-tag/enable${qs}`,{method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN': csrfToken}, credentials: 'same-origin', body: JSON.stringify({src})})
        .then(async r=> { const j = await r.json().catch(()=>({})); if(!r.ok || !j.success){ throw new Error(j.message||'Failed to enable script'); } return j; })
        .then(d=>{
            document.getElementById('scriptTagId').innerText = d.script_tag_id || '-';
            showAlert('Script enabled','success');
            updateScriptStatus();
        }).catch((e)=>showAlert(e.message||'Failed to enable script','danger'));
    }
    function disableScript(){
        fetch(`/api/script-tag/disable${qs}`,{method:'POST', headers:{'Accept':'application/json','X-CSRF-TOKEN': csrfToken}, credentials: 'same-origin'})
        .then(r=> r.ok ? r.text() : Promise.reject())
        .then(()=>{
            document.getElementById('scriptTagId').innerText = '-';
            showAlert('Script disabled','success');
            updateScriptStatus();
        }).catch(()=>showAlert('Failed to disable script','danger'));
    }
    function updateScriptStatus(){
        const id = document.getElementById('scriptTagId').innerText.trim();
        const el = document.getElementById('scriptStatus');
        if (!el) return;
        if (id && id !== '-') { el.className = 'badge bg-success'; el.innerText = 'Installed'; }
        else { el.className = 'badge bg-secondary'; el.innerText = 'Not installed'; }
    }
</script>
@endpush
