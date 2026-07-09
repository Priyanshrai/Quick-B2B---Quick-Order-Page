// Base URL for the app (origin of this script)
var http = new URL(document.currentScript.src).origin;

// Utility: remove error style when changed
function listenChange(element) {
  if (element.classList.contains("err")) {
    element.classList.remove("err");
  }
}

// Detect shop host and order identifier from the current page
function detectContext() {
  const host = window.location.host;
  const path = window.location.pathname || '';

  // Try to detect order identifier from URL (e.g., /customers/orders/12345 or /account/orders/12345)
  let orderId = null;
  const parts = path.split('/').filter(Boolean);
  const idx = parts.findIndex((p) => p === 'orders' || p === 'order');
  if (idx !== -1 && parts[idx + 1]) {
    orderId = decodeURIComponent(parts[idx + 1]);
  }

  // Try common data attributes
  if (!orderId) {
    const el = document.querySelector('[data-order-id], [data-orderid], [data-order]');
    if (el) {
      orderId = el.getAttribute('data-order-id') || el.getAttribute('data-orderid') || el.getAttribute('data-order');
    }
  }

  return { shop: host, orderId };
}

async function submitForm(data) {
  document.getElementById("edit_form").style.display = "none";
  document.getElementById("cancel_final_content").style.display = "block";
  var res = await postData(data, http + "/api/store/order/cancel");
  return res;
}

function cancelContentSwitch() {
  document.getElementById("after_cancel").style.display = "block";
  document.getElementById("before_cancel").style.display = "none";
}

function ensureStylesheet(nonce) {
  try {
    if (document.getElementById('moc-cancel-css')) return;
    const link = document.createElement('link');
    link.id = 'moc-cancel-css';
    link.rel = 'stylesheet';
    link.href = http + '/cancel_order.css';
    if (nonce) link.setAttribute('nonce', nonce);
    document.head.appendChild(link);
  } catch (e) { /* noop */ }
}

function renderWidget(order_statue, context) {
  const container = document.createElement('div');
  container.innerHTML = `
       <div id="cancel_btn_container">
          <div id="before_cancel">
              <h2>${order_statue.title}</h2>
             <p id="cancel_content">${order_statue.description}</p>
             <p id="cancel_btn">${order_statue.button}</p>
          </div>
          <div id="after_cancel">
              <p>${order_statue.form_success_message}</p>
          </div>
       </div>
       <div id="cancel_form">
          <div id="form_content">
              <span id="cancel_form_close">&times;</span>
              <div id="edit_form">
                  ${!context.orderId ? `<div class="alert alert-warning">Could not auto-detect your order number. Please enter it below.</div>
                  <div class="mb-2"><input type="text" id="manual_order_id" placeholder="Order number / ID" class="form-control"/></div>` : ''}
                  <h2>${order_statue.form_title}</h2><br/>
                  <p>${order_statue.form_description}</p>
                  <div class="cancel_select_section">
                      <div class="select_outer">
                          <select id="cancel_select">
                          ${order_statue.form_reason.map((reason) => {
                            return `<option value="${reason.value}">${reason.name}</option>`;
                          })}
                          </select>
                      </div>
                      <input type="text" id="other_reason"/>
                  </div>
                  <div>
                      <br/>
                      <p id="cancel_submit">${order_statue.form_button}</p>
                      <br/>
                  </div>
              </div>
              <div id="cancel_final_content">
              <div id="spinner" class="lds-roller"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
                  <p></p>
              </div>
          </div>
       </div>
       `
      // Defer mounting until a reliable container is present
      waitAndMount(container);

  // Apply dynamic color if provided
  try {
    const color = order_statue.color || null;
    if (color) {
      // Button backgrounds
      container.querySelectorAll('#cancel_btn, #cancel_submit').forEach(el => { el.style.background = color; });
      // Dropdown chevron color
      const so = container.querySelector('.select_outer');
      if (so) { so.style.setProperty('--select-arrow-color', color); }
    }
  } catch(e) { /* noop */ }

  initListener(order_statue, context);
}

    function mountWidget(container) {
      try {
        // Optional global override for theme placement
        if (window.MOC_WIDGET_TARGET) {
          const el = document.querySelector(window.MOC_WIDGET_TARGET);
          if (el) {
            const pos = (window.MOC_WIDGET_POSITION || 'beforeend');
            el.insertAdjacentElement(pos, container);
            return;
          }
        }
        // Preferred explicit anchors merchants can add in theme
        const anchors = [
          '#moc-cancel-anchor',
          '[data-moc-cancel-anchor]'
        ];
        for (const sel of anchors) {
          const el = document.querySelector(sel);
          if (el) {
            const pos = el.getAttribute('data-moc-insert') || 'afterend';
            el.insertAdjacentElement(pos, container);
            return;
          }
        }
        // Heuristics for common theme structures on order pages with desired positions
        const targets = [
          ['.order-detail__title', 'afterend'],       // place right below order header
          ['.order-detail__content', 'beforebegin'],  // above items table
          ['.order-detail__cost', 'beforebegin'],     // above totals
          ['.order-summary', 'beforebegin'],
          ['.customer-order .order-actions', 'beforeend'],
          ['.order-actions', 'beforeend'],
          ['.customer-order', 'beforeend'],
          ['.account-order', 'beforeend'],
          ['#MainContent', 'beforeend'],
          ['[data-order-id]', 'beforeend']
        ];
        for (const [sel, pos] of targets) {
          const el = document.querySelector(sel);
          if (el) { el.insertAdjacentElement(pos, container); return; }
        }
        // Fallback: insert at top of body (not bottom)
        document.body.insertAdjacentElement('afterbegin', container);
      } catch(e) {
        // Last resort
        document.body.insertAdjacentElement('beforeend', container);
      }
    }

    function waitAndMount(container) {
      const preferredSelectors = [
        // Strong candidates from provided page structure
        '.order-detail__title',
        '.order-detail__content',
        '.order-detail__cost',
        // Highly likely action areas on customer order pages
        '.order-actions',
        '.customer-order .order-actions',
        '.customer-order__actions',
        '.account-order__actions',
        // General order page containers
        '.customer-order',
        '.account-order',
        '.order-summary',
        '#MainContent',
        '[data-order-id]'
      ];

      // If explicit overrides are provided, try them first synchronously
      if (window.MOC_WIDGET_TARGET && document.querySelector(window.MOC_WIDGET_TARGET)) {
        mountWidget(container);
        return;
      }

      // If an anchor is already present, mount immediately
      const anchor = document.querySelector('#moc-cancel-anchor, [data-moc-cancel-anchor]');
      if (anchor) { mountWidget(container); return; }

      // Try immediate mount if any preferred container exists
      for (const sel of preferredSelectors) {
        if (document.querySelector(sel)) { mountWidget(container); return; }
      }

      // Observe DOM for up to 5 seconds to find a suitable container
      const observer = new MutationObserver(() => {
        if (document.querySelector('#moc-cancel-anchor, [data-moc-cancel-anchor]')) {
          observer.disconnect();
          mountWidget(container);
          return;
        }
        for (const sel of preferredSelectors) {
          if (document.querySelector(sel)) {
            observer.disconnect();
            mountWidget(container);
            return;
          }
        }
      });
      observer.observe(document.documentElement, { childList: true, subtree: true });
      setTimeout(() => { try { observer.disconnect(); } catch(e){} mountWidget(container); }, 5000);
    }

function initListener(data, context) {
  var cancel_final_content = document.getElementById("cancel_final_content");
  var cancel_btn = document.getElementById("cancel_btn");
  var modal = document.getElementById('cancel_form');
  cancel_btn.onclick = function () {
    modal.style.display = "block";
  };
  var cancel_submit = document.getElementById("cancel_submit");
  var cancel_form_close = document.getElementById("cancel_form_close");
  var cancel_select = document.getElementById("cancel_select");
  var other_reason = document.getElementById("other_reason");

  other_reason.onchange = function () {
    listenChange(this);
  };
  cancel_form_close.onclick = function () {
    modal.style.display = "none";
  };
  cancel_select.onchange = function () {
    listenChange(this);
    if (this.value == "other#^*") {
      document.getElementById("other_reason").style.display = "block";
    } else {
      document.getElementById("other_reason").style.display = "none";
    }
  };
  window.onclick = function (event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  };
  cancel_submit.onclick = async function () {
    const orderIdInput = document.getElementById('manual_order_id');
    const resolvedOrderId = context.orderId || (orderIdInput ? orderIdInput.value.trim() : '');
    if (!resolvedOrderId) {
      if (orderIdInput) orderIdInput.classList.add('err');
      return;
    }
    if (cancel_select.value == "") {
      cancel_select.classList.add("err");
      return 0;
    }
    if (cancel_select.value == "other#^*" && other_reason.value == "") {
      other_reason.classList.add("err");
      return 0;
    }
    var postDataObj = {
      shop: window.location.host,
      name: resolvedOrderId,
      date: new Date(),
      reason:
        cancel_select.value == "other#^*"
          ? other_reason.value
          : cancel_select.value,
    };
    document.getElementById("spinner").style.display = "block";
    const cancelStatus = await submitForm(postDataObj);
    document.getElementById("spinner").style.display = "none";
    if (cancelStatus && cancelStatus.code === 'ALREADY_CANCELLED') {
      cancel_final_content.innerText = data.form_already_cancelled_message || data.form_failed_message;
      cancelContentSwitch();
    } else if (cancelStatus && cancelStatus.code === 'WINDOW_EXPIRED') {
      cancel_final_content.innerText = data.form_window_expired_message || data.form_failed_message;
      cancelContentSwitch();
    } else if (cancelStatus === false) {
      cancel_final_content.innerText = data.form_failed_message;
    } else if (cancelStatus === true || (cancelStatus && cancelStatus.ok === true)) {
      cancel_final_content.innerText = data.form_success_message;
      cancelContentSwitch();
    } else {
      // Fallback for unexpected shapes
      cancel_final_content.innerText = data.form_failed_message;
    }
  };
}

async function initPage() {
  const context = detectContext();
  // Try to propagate CSP nonce to stylesheet
  const nonce = (document.currentScript && document.currentScript.nonce) || (document.querySelector('meta[name="csp-nonce"]')?.content);
  ensureStylesheet(nonce);
  var order_statue = await postData(
    { shop: context.shop, checkout_token: context.orderId || '' },
    http + "/api/store/get/data"
  );
  if (order_statue && order_statue.status == 2) {
    renderWidget(order_statue, context);
  }
  if (order_statue && order_statue.status == 1 && order_statue.message) {
    const info = document.createElement('div');
    info.innerHTML = `<p>${order_statue.message}</p>`;
    (document.querySelector('#MainContent') || document.body).appendChild(info);
  }
}

async function postData(data, url) {
  try {
    const res = await fetch(url, {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
    });
    return await res.json();
  } catch (e) {
    return false;
  }
}

initPage();
