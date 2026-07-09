<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Privacy Policy — Quick B2B (Quick Order)</title>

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

        .page-header .updated {
            font-size: 13px;
            color: var(--sl-text-secondary);
        }

        .page-content h2 {
            font-size: 18px;
            font-weight: 600;
            margin-top: 32px;
            margin-bottom: 12px;
            color: var(--sl-text);
        }

        .page-content h2:first-child { margin-top: 0; }

        .page-content h3 {
            font-size: 15px;
            font-weight: 600;
            margin-top: 20px;
            margin-bottom: 8px;
        }

        .page-content p {
            margin-bottom: 16px;
            color: var(--sl-text-secondary);
        }

        .page-content ul {
            margin-bottom: 16px;
            padding-left: 24px;
            color: var(--sl-text-secondary);
        }

        .page-content ul li { margin-bottom: 8px; }

        .page-content a {
            color: var(--sl-blue);
            text-decoration: none;
        }

        .page-content a:hover { text-decoration: underline; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 13px;
            color: var(--sl-text-secondary);
        }

        table th, table td {
            border: 1px solid var(--sl-border);
            padding: 10px 14px;
            text-align: left;
        }

        table th {
            background: var(--sl-bg);
            font-weight: 600;
            color: var(--sl-text);
        }

        .footer-note {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: var(--sl-text-secondary);
        }

        .footer-note a { color: var(--sl-blue); text-decoration: none; }
        .footer-note a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="page-container">
    <div class="page-card">
        <div class="page-header">
            <h1>Privacy Policy</h1>
            <p class="updated">Last updated: July 09, 2026</p>
        </div>

        <div class="page-content">

            <h2>1. Introduction</h2>
            <p>
                <strong>Quick B2B</strong> ("we," "our," or "us") operates the <strong>Quick Order</strong>
                application ("the App") available on the SHOPLINE App Store. We are committed to
                protecting the privacy and security of our merchants and their customers.
            </p>
            <p>
                This Privacy Policy describes how we collect, use, store, share, and protect your
                information when you install and use the Quick B2B — Quick Order App on your
                SHOPLINE store. By using the App, you agree to the collection and use of information
                in accordance with this policy.
            </p>

            <h2>2. Information We Collect</h2>

            <h3>2.1 Information Received from SHOPLINE via OAuth</h3>
            <p>When you install the App, SHOPLINE's OAuth 2.0 flow provides us access to:</p>
            <ul>
                <li><strong>Store Identity:</strong> Store handle/domain, store name, store owner email address, and preferred language.</li>
                <li><strong>Access Tokens:</strong> Encrypted OAuth access tokens used to authenticate API requests to SHOPLINE on your behalf.</li>
                <li><strong>Authorization Scopes:</strong> The specific API permissions you grant during installation (read_products, write_products, read_orders, write_orders).</li>
            </ul>

            <h3>2.2 Information Accessed via SHOPLINE APIs</h3>
            <p>To provide the bulk ordering functionality, we access the following data from your store through SHOPLINE's Admin REST API:</p>
            <ul>
                <li><strong>Product Catalog:</strong> Product titles, descriptions, SKUs, barcodes, variants, pricing, inventory quantities, product images, tags, product types, vendor information, and publication status.</li>
                <li><strong>Draft Orders:</strong> When a B2B customer submits a bulk order, we create draft orders on your behalf containing line items with product/variant IDs, quantities, and optional customer email.</li>
                <li><strong>Online Store Pages:</strong> We check for and manage the dedicated Quick Order page on your storefront.</li>
            </ul>

            <h3>2.3 Information Stored on Our Servers</h3>
            <table>
                <tr><th>Data Type</th><th>Purpose</th><th>Storage Duration</th></tr>
                <tr><td>Store handle &amp; name</td><td>Identify your store for API calls</td><td>Until uninstall</td></tr>
                <tr><td>Encrypted access tokens</td><td>Authenticate API requests</td><td>Until uninstall or expiry</td></tr>
                <tr><td>Cached product data (JSON)</td><td>Fast product search on Quick Order page</td><td>Refreshed periodically; deleted on uninstall</td></tr>
                <tr><td>App configuration settings</td><td>Your Quick Order page preferences (min/max qty, filters, etc.)</td><td>Until uninstall</td></tr>
                <tr><td>Quick Order page ID</td><td>Reference to your storefront page</td><td>Until uninstall</td></tr>
            </table>

            <h3>2.4 Information We Do NOT Collect</h3>
            <ul>
                <li>We do <strong>not</strong> store your customers' personal data (names, emails, phone numbers) beyond what is passed to SHOPLINE in draft order creation.</li>
                <li>We do <strong>not</strong> store or process payment information of any kind.</li>
                <li>We do <strong>not</strong> track your store visitors or customers across websites.</li>
                <li>We do <strong>not</strong> access orders, customers, or analytics beyond what is necessary for draft order creation.</li>
            </ul>

            <h2>3. How We Use Your Information</h2>
            <p>All information collected is used solely for operating and improving the Quick Order service:</p>
            <ul>
                <li><strong>App Functionality:</strong> Display your product catalog on the Quick Order page, enable product search by name/SKU/barcode, allow bulk quantity entry and CSV upload, and create draft orders in your SHOPLINE admin.</li>
                <li><strong>Authentication:</strong> OAuth tokens are used exclusively to make authorized API calls to your SHOPLINE store.</li>
                <li><strong>Product Sync:</strong> Product data is cached to ensure fast, responsive search on the storefront. Cache is refreshed via background jobs.</li>
                <li><strong>Support:</strong> We may use your store handle and owner email to communicate about service issues, updates, or support requests.</li>
            </ul>

            <h2>4. Data Storage &amp; Security</h2>
            <ul>
                <li><strong>Encryption:</strong> All SHOPLINE access tokens and storefront tokens are stored encrypted. Data transmission between our servers and SHOPLINE occurs exclusively over HTTPS/TLS.</li>
                <li><strong>Server Security:</strong> Our application is hosted on secure cloud infrastructure with firewall protection, regular security patches, and access controls.</li>
                <li><strong>Database:</strong> Store data is isolated in a MySQL database with access restricted to authorized application processes only.</li>
                <li><strong>Logging:</strong> Server logs may contain store handles and API request metadata for debugging. Logs are rotated and do not contain access tokens or customer personal data.</li>
            </ul>

            <h2>5. Data Sharing &amp; Disclosure</h2>
            <p>
                We do <strong>not</strong> sell, trade, rent, or otherwise share your store data with
                third parties for marketing or advertising purposes.
            </p>
            <p>Limited data sharing occurs only in these circumstances:</p>
            <ul>
                <li><strong>With SHOPLINE:</strong> Data flows back to SHOPLINE as part of normal API operations (e.g., creating draft orders, fetching products). This is inherent to the App's functionality.</li>
                <li><strong>Service Providers:</strong> Our hosting provider and infrastructure services process data on our behalf under strict confidentiality terms.</li>
                <li><strong>Legal Compliance:</strong> We may disclose data if required by applicable law, court order, or governmental regulation.</li>
            </ul>

            <h2>6. Data Retention &amp; Deletion</h2>
            <p>
                We retain your store data only while the App remains installed on your SHOPLINE store.
            </p>
            <ul>
                <li><strong>On Uninstall:</strong> When you uninstall the App, SHOPLINE sends an uninstall webhook. Our automated cleanup job (<code>CleanupUninstalledStoreJob</code>) permanently deletes all store-specific data — including tokens, cached products, settings, and page references — within 48 hours.</li>
                <li><strong>GDPR Compliance:</strong> We implement GDPR-mandated webhooks. Upon receiving a customer data redact request via SHOPLINE's GDPR webhook, we process the redaction as required. Upon receiving a shop data redact request, all store data is permanently deleted.</li>
                <li><strong>Manual Request:</strong> You may request immediate data deletion at any time by contacting us at the email below.</li>
            </ul>

            <h2>7. Your Rights &amp; Choices</h2>
            <p>As a merchant using our App, you have the right to:</p>
            <ul>
                <li><strong>Access:</strong> Request details of the data we hold about your store.</li>
                <li><strong>Rectification:</strong> Request correction of any inaccurate or incomplete data.</li>
                <li><strong>Erasure:</strong> Uninstall the App to trigger automatic data deletion, or contact us for manual deletion.</li>
                <li><strong>Restrict Processing:</strong> You may revoke API access scopes from your SHOPLINE admin at any time, though this may limit App functionality.</li>
                <li><strong>Data Portability:</strong> Your product data and orders remain in your SHOPLINE admin. We do not hold any data that cannot be re-exported from SHOPLINE directly.</li>
            </ul>

            <h2>8. Cookies &amp; Tracking</h2>
            <ul>
                <li><strong>Admin Interface:</strong> Our embedded admin app uses session cookies essential for maintaining your authenticated session within the SHOPLINE iframe. No third-party tracking cookies are used.</li>
                <li><strong>Storefront (Quick Order Page):</strong> The public Quick Order page does not set any cookies. It operates as a stateless iframe embedded on your store.</li>
                <li><strong>SHOPLINE Platform:</strong> SHOPLINE itself may use cookies. Please refer to <a href="https://www.shopline.com/privacy" target="_blank" rel="noopener">SHOPLINE's Privacy Policy</a> for details.</li>
            </ul>

            <h2>9. Third-Party Services</h2>
            <p>
                The App integrates exclusively with the SHOPLINE platform. We do not integrate with
                any third-party analytics, advertising, or tracking services. The App's UI uses
                Bootstrap and Bootstrap Icons loaded from CDN (jsDelivr), which may log standard
                HTTP access information.
            </p>

            <h2>10. Children's Privacy</h2>
            <p>
                Our App is designed for B2B/wholesale merchants and is not intended for use by
                individuals under the age of 18. We do not knowingly collect personal information
                from children.
            </p>

            <h2>11. Changes to This Privacy Policy</h2>
            <p>
                We may update this Privacy Policy from time to time to reflect changes in our
                practices or for other operational, legal, or regulatory reasons. Changes will be
                posted on this page with an updated "Last updated" date. Continued use of the App
                after changes constitutes acceptance of the updated policy.
            </p>

            <h2>12. Contact Information</h2>
            <p>
                If you have any questions, concerns, or requests regarding this Privacy Policy or
                our data practices, please contact us:
            </p>
            <ul>
                <li><strong>Email:</strong> <a href="mailto:pixiestoresupport@gmail.com">pixiestoresupport@gmail.com</a></li>
                <li><strong>App URL:</strong> <a href="https://spquickorderpage.pixiestore.in">https://spquickorderpage.pixiestore.in</a></li>
            </ul>

        </div>
    </div>

    <p class="footer-note">
        Quick B2B — Quick Order App for <a href="https://www.shopline.com" target="_blank" rel="noopener">SHOPLINE</a>
    </p>
</div>

</body>
</html>
