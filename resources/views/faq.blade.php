<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FAQ — Quick B2B (Quick Order)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sl-blue: #1976D2;
            --sl-bg: #F5F7FA;
            --sl-surface: #FFFFFF;
            --sl-text: #1A1A1A;
            --sl-text-secondary: #6B7280;
            --sl-border: #E5E7EB;
            --sl-radius: 8px;
            --sl-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--sl-bg);
            color: var(--sl-text);
            min-height: 100vh;
            line-height: 1.7;
        }

        .page-container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 48px 24px;
        }

        .page-card {
            background: var(--sl-surface);
            border: 1px solid var(--sl-border);
            border-radius: var(--sl-radius);
            box-shadow: var(--sl-shadow);
            padding: 48px 40px;
        }

        .page-header {
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--sl-border);
        }

        .page-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--sl-text);
            margin-bottom: 8px;
        }

        .page-header p {
            font-size: 14px;
            color: var(--sl-text-secondary);
        }

        .faq-section {
            margin-bottom: 32px;
        }

        .faq-section h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--sl-border);
            color: var(--sl-blue);
        }

        .faq-item {
            margin-bottom: 24px;
        }

        .faq-item h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--sl-text);
            margin-bottom: 8px;
        }

        .faq-item h3 i {
            color: var(--sl-blue);
            margin-right: 8px;
            font-size: 18px;
        }

        .faq-item p {
            color: var(--sl-text-secondary);
            margin-bottom: 8px;
            padding-left: 28px;
        }

        .faq-item ul {
            margin-bottom: 8px;
            padding-left: 52px;
            color: var(--sl-text-secondary);
        }

        .faq-item ul li { margin-bottom: 4px; }

        .faq-item a {
            color: var(--sl-blue);
            text-decoration: none;
        }

        .faq-item a:hover { text-decoration: underline; }

        .faq-item code {
            background: var(--sl-bg);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 13px;
            font-family: 'SF Mono', 'Fira Code', monospace;
        }

        .footer-note {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: var(--sl-text-secondary);
        }

        .footer-note a { color: var(--sl-blue); text-decoration: none; }
        .footer-note a:hover { text-decoration: underline; }

        .contact-box {
            background: #F0F7FF;
            border: 1px solid #BFDCFE;
            border-radius: var(--sl-radius);
            padding: 20px 24px;
            margin-top: 32px;
        }

        .contact-box h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--sl-blue);
            margin-bottom: 8px;
        }

        .contact-box p {
            color: var(--sl-text-secondary);
            margin-bottom: 4px;
        }
    </style>
</head>
<body>

<div class="page-container">
    <div class="page-card">
        <div class="page-header">
            <h1>Frequently Asked Questions</h1>
            <p>Everything you need to know about Quick B2B — the bulk ordering app for SHOPLINE</p>
        </div>

        <div class="page-content">

            <!-- ── General ── -->
            <div class="faq-section">
                <h2>General</h2>

                <div class="faq-item">
                    <h3><i class="bi bi-question-circle"></i> What is Quick B2B — Quick Order?</h3>
                    <p>Quick B2B is a SHOPLINE app that adds a powerful, dedicated <strong>Quick Order / Bulk Order</strong> page to your store. It enables your B2B and wholesale customers to search, browse, and add multiple products with quantities — all from a single page. No more clicking through individual product pages.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-question-circle"></i> Who is this app designed for?</h3>
                    <p>Quick B2B is built specifically for <strong>wholesale and B2B merchants</strong> on SHOPLINE. If your business customers place large, multi-product orders regularly, this app saves them significant time and reduces ordering friction.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-question-circle"></i> Is there a free trial?</h3>
                    <p>Yes! We offer a <strong>7-day free trial</strong> with full access to all features. No credit card required to start. You can test the complete functionality before choosing a plan.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-question-circle"></i> Does Quick B2B work alongside my existing store?</h3>
                    <p>Absolutely. The Quick Order page is a dedicated page that coexists with your existing store theme and product pages. It does not modify or interfere with your regular storefront.</p>
                </div>
            </div>

            <!-- ── Installation & Setup ── -->
            <div class="faq-section">
                <h2>Installation &amp; Setup</h2>

                <div class="faq-item">
                    <h3><i class="bi bi-download"></i> How do I install the app?</h3>
                    <p>Click <strong>"Install"</strong> on the SHOPLINE App Store listing. You'll go through SHOPLINE's OAuth authorization page where you grant the app permissions to read products, write products, read orders, and write orders. Once authorized, the app automatically creates a Quick Order page on your store at <code>/pages/quick-order</code> and redirects you to the setup dashboard.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-download"></i> What permissions does the app request and why?</h3>
                    <ul>
                        <li><strong>Read Products:</strong> To fetch and display your product catalog on the Quick Order page.</li>
                        <li><strong>Write Products:</strong> Required by SHOPLINE for app installation scope (not used to modify your products).</li>
                        <li><strong>Read Orders:</strong> To verify order-related operations.</li>
                        <li><strong>Write Orders:</strong> To create draft orders when your customers submit bulk orders.</li>
                    </ul>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-download"></i> How long does setup take?</h3>
                    <p>Installation and basic setup takes <strong>under 2 minutes</strong>. Your products sync automatically in the background, and the Quick Order page is live immediately. You can fine-tune settings anytime from the admin dashboard.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-download"></i> How do I access my Quick Order page?</h3>
                    <p>Your Quick Order page is available at <code>https://yourstore.myshopline.com/pages/quick-order</code>. You can link to it from your navigation menu, homepage, or share the URL directly with your B2B customers.</p>
                </div>
            </div>

            <!-- ── Features ── -->
            <div class="faq-section">
                <h2>Features &amp; Functionality</h2>

                <div class="faq-item">
                    <h3><i class="bi bi-star"></i> What ordering features are included?</h3>
                    <ul>
                        <li><strong>Bulk Add to Cart:</strong> Enter quantities for multiple products and add them all to cart with a single click.</li>
                        <li><strong>Smart Search:</strong> Search products by name, SKU, or barcode with real-time results.</li>
                        <li><strong>CSV Upload:</strong> Download a sample CSV, fill in SKUs and quantities, and upload for instant bulk ordering — perfect for large orders.</li>
                        <li><strong>Product Variants:</strong> Full support for product variants with individual pricing, SKUs, and inventory.</li>
                        <li><strong>Real-time Data:</strong> Product prices, inventory, and availability are fetched live from your SHOPLINE store.</li>
                        <li><strong>Out-of-Stock Handling:</strong> Option to hide or show out-of-stock products.</li>
                    </ul>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-star"></i> Can I control which products appear on the page?</h3>
                    <p>Yes! From the <strong>Settings</strong> page in the app dashboard, you can:</p>
                    <ul>
                        <li>Filter products by tags (hide products with specific tags).</li>
                        <li>Set minimum and maximum order quantities.</li>
                        <li>Toggle SKU, stock, and product image visibility.</li>
                        <li>Hide out-of-stock items.</li>
                        <li>Customize CSV columns.</li>
                    </ul>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-star"></i> How does CSV bulk upload work?</h3>
                    <p>Customers download a sample CSV template (available on the Quick Order page), fill in product SKUs and desired quantities, then upload the file. The app validates all SKUs against your catalog, highlights any mismatches, and auto-populates the order form. It's ideal for purchasers who maintain their own order sheets.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-star"></i> How are orders processed — cart or draft orders?</h3>
                    <p>Customers can either <strong>add items to cart</strong> and checkout normally, or if configured, submit a <strong>draft order</strong> directly to your SHOPLINE admin. Draft orders let you review, modify pricing, and send invoices to customers before they pay — giving you full control over B2B transactions.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-star"></i> Is the Quick Order page mobile-friendly?</h3>
                    <p>Yes. The page is fully responsive and works seamlessly on desktop, tablet, and mobile devices. The interface adapts to screen size while maintaining full functionality.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-star"></i> How often is product data updated?</h3>
                    <p>Product data is synced from your SHOPLINE store and cached for performance. You can trigger a manual refresh from the admin dashboard at any time. The cache ensures fast search and browsing even with thousands of products.</p>
                </div>
            </div>

            <!-- ── Billing ── -->
            <div class="faq-section">
                <h2>Billing &amp; Plans</h2>

                <div class="faq-item">
                    <h3><i class="bi bi-credit-card"></i> How does billing work?</h3>
                    <p>Billing is handled directly through SHOPLINE's billing system. After your 7-day free trial, you'll be charged according to the plan you select. You can manage your subscription from the <strong>Billing</strong> section within the app or through your SHOPLINE admin.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-credit-card"></i> Can I cancel my subscription?</h3>
                    <p>Yes, you can cancel anytime. Your Quick Order page remains active until the end of your current billing period. No cancellation fees or penalties.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-credit-card"></i> What happens if my subscription expires?</h3>
                    <p>If your subscription expires without renewal, the Quick Order page will become inaccessible to customers. Your settings and data are preserved — simply reactivate your plan to resume service.</p>
                </div>
            </div>

            <!-- ── Privacy & Data ── -->
            <div class="faq-section">
                <h2>Privacy &amp; Data</h2>

                <div class="faq-item">
                    <h3><i class="bi bi-shield-check"></i> What data does the app store?</h3>
                    <p>We store only the minimum data required to operate: your store handle, encrypted access tokens, cached product data (for performance), and your app settings. We do <strong>not</strong> store customer personal data, payment information, or browsing history.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-shield-check"></i> What happens to my data when I uninstall?</h3>
                    <p>Within 48 hours of uninstalling, all your store-specific data is automatically and permanently deleted — including tokens, cached products, settings, and page references. Your SHOPLINE store data (products, orders, customers) remains untouched. See our <a href="/privacy">Privacy Policy</a> for full details.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-shield-check"></i> Is the app GDPR compliant?</h3>
                    <p>Yes. We implement GDPR-mandated webhooks for customer data redaction and shop data redaction. When SHOPLINE sends a GDPR request, our system processes it accordingly. For details, review our <a href="/privacy">Privacy Policy</a>.</p>
                </div>
            </div>

            <!-- ── Troubleshooting ── -->
            <div class="faq-section">
                <h2>Troubleshooting</h2>

                <div class="faq-item">
                    <h3><i class="bi bi-tools"></i> My products are not showing on the Quick Order page.</h3>
                    <p>Check the following:</p>
                    <ul>
                        <li>Ensure products are <strong>active</strong> and published to your Online Store sales channel in SHOPLINE.</li>
                        <li>From the app dashboard, click <strong>"Refresh Product Cache"</strong> to trigger a manual sync.</li>
                        <li>Check if you have tag filters enabled in Settings that might be hiding products.</li>
                        <li>Verify that your storefront access token is valid (the app manages this automatically).</li>
                    </ul>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-tools"></i> The Quick Order page is blank or not loading.</h3>
                    <p>Try these steps:</p>
                    <ul>
                        <li>From the app dashboard, use <strong>"Sync Page"</strong> to ensure the page exists on your store.</li>
                        <li>If the page was deleted, use <strong>"Create Page"</strong> to recreate it.</li>
                        <li>Clear your browser cache or try in an incognito window.</li>
                        <li>Ensure your subscription is active (check Billing section).</li>
                    </ul>
                </div>

                <div class="faq-item">
                    <h3><i class="bi bi-tools"></i> CSV upload shows "invalid SKUs."</h3>
                    <p>This means some SKUs in your CSV don't match any product in your store. Double-check the SKUs, ensure products are active and published, and try downloading a fresh sample CSV from the Quick Order page.</p>
                </div>
            </div>

        </div>

        <div class="contact-box">
            <h3><i class="bi bi-envelope"></i> Still have questions?</h3>
            <p>We're here to help! Email us at <a href="mailto:pixiestoresupport@gmail.com">pixiestoresupport@gmail.com</a>. We typically respond within 24 hours on weekdays.</p>
        </div>
    </div>

    <p class="footer-note">
        Quick B2B — Quick Order App for <a href="https://www.shopline.com" target="_blank" rel="noopener">SHOPLINE</a>
        &nbsp;|&nbsp;
        <a href="/privacy">Privacy Policy</a>
    </p>
</div>

</body>
</html>
