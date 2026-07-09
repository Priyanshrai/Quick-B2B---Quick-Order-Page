@extends('layouts.app')

@section('title', 'Design - Customize Cancellation Form')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="p-4 border-start border-4" style="border-color: var(--accent-neon); background: var(--secondary-dark);">
                <h2 class="mb-2 fw-bold text-uppercase" style="color: var(--accent-neon); letter-spacing: 2px;">
                    <i class="bi bi-palette"></i> Design
                </h2>
                <p class="mb-0" style="color: var(--text-secondary);">
                    Customize the text and design of your cancellation form.
                </p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form id="textsForm" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Button</label>
                    <input type="text" class="form-control" id="button" />
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" id="description"></textarea>
                </div>
                <div class="col-md-4"><label class="form-label">Form Title</label><input type="text" class="form-control" id="form_title" /></div>
                <div class="col-md-4"><label class="form-label">Form Button</label><input type="text" class="form-control" id="form_button" /></div>
                <div class="col-md-4"><label class="form-label">Primary Color</label><input type="color" class="form-control form-control-color" id="color" value="#000000" /></div>
                <div class="col-12"><label class="form-label">Form Description</label><textarea class="form-control" id="form_description"></textarea></div>
                <div class="col-md-6"><label class="form-label">Success Message</label><input type="text" class="form-control" id="form_success_message" /></div>
                <div class="col-md-6"><label class="form-label">Failed Message</label><input type="text" class="form-control" id="form_failed_message" /></div>
                <div class="col-12 d-flex justify-content-end"><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button></div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const shopHandle = "{{ $shop->handle ?? request('handle') }}";
    const qs = shopHandle ? `?shop=${shopHandle}` : '';
    document.addEventListener('DOMContentLoaded', () => {
        load();
        document.getElementById('textsForm').addEventListener('submit', save);
    });
    function load(){
        fetch(`/api/settings${qs}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(r=> r.ok ? r.json() : Promise.reject(new Error('Failed to load settings')))
        .then(d=>{
            const t = d.settings.texts || {};
            const design = d.settings.design || {};
            ['title','description','button','form_title','form_description','form_button','form_success_message','form_failed_message'].forEach(k=>{
                const el = document.getElementById(k); if(el){ el.value = t[k] || el.value || ''; }
            })
            document.getElementById('color').value = design.color || '#000000';
        })
        .catch(()=> showAlert('Failed to load design settings','danger'));
    }
    function save(e){ e.preventDefault();
        const texts = {
            title: document.getElementById('title').value,
            description: document.getElementById('description').value,
            button: document.getElementById('button').value,
            form_title: document.getElementById('form_title').value,
            form_description: document.getElementById('form_description').value,
            form_button: document.getElementById('form_button').value,
            form_success_message: document.getElementById('form_success_message').value,
            form_failed_message: document.getElementById('form_failed_message').value,
        };
        fetch(`/api/settings${qs}`,{method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN': csrfToken}, credentials: 'same-origin', body: JSON.stringify({texts})})
        .then(r=> r.ok ? r.json() : Promise.reject())
        .then(()=>{
            const design = { color: document.getElementById('color').value };
            return fetch(`/api/design${qs}`, {method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN': csrfToken}, credentials: 'same-origin', body: JSON.stringify({design})})
        })
        .then(r=> r.ok ? r.json?.() : null)
        .then(()=>{
            showAlert('Design saved','success');
        }).catch(()=>showAlert('Failed to save design','danger'));
    }
</script>
@endpush
