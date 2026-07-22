<!DOCTYPE html>
<html>
<head>
<style>
    @page {
        margin: 0;
    }

    body {
        font-family: Helvetica, Arial, sans-serif;
        font-size: 12px;
        color: #1f2937;
        line-height: 1.5;
        margin: 0;
    }

    /* TOP ACCENT BAR */
    .top-bar {
        background: linear-gradient(90deg, #1e40af, #2563eb);
        height: 8px;
        width: 100%;
    }

    .page-content {
        padding: 40px 45px;
    }

    /* HEADER */
    .header-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }
    .header-table td {
        border: none;
        padding: 0;
        vertical-align: middle;
    }
    .logo-cell img {
        height: 38px;
    }
    .logo-text {
        font-size: 22px;
        font-weight: bold;
        color: #1e40af;
        letter-spacing: -0.5px;
    }
    .doc-label {
        text-align: right;
    }
    .doc-label .badge {
        display: inline-block;
        background: #eff6ff;
        color: #1e40af;
        font-size: 10px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 6px 14px;
        border-radius: 20px;
    }
    .doc-label .doc-number {
        color: #9ca3af;
        font-size: 10px;
        margin-top: 6px;
    }

    /* TITLE BLOCK */
    .title-block {
        margin-bottom: 28px;
        padding-bottom: 24px;
        border-bottom: 2px solid #f3f4f6;
    }
    .proposal-title {
        font-size: 24px;
        font-weight: bold;
        color: #111827;
        margin-bottom: 6px;
    }
    .proposal-subtitle {
        color: #6b7280;
        font-size: 13px;
    }

    /* META INFO */
    .meta-box {
        background: linear-gradient(135deg, #f8fafc, #eff6ff);
        border-radius: 10px;
        padding: 20px 24px;
        margin-bottom: 28px;
    }
    .meta-box table {
        width: 100%;
        border-collapse: collapse;
    }
    .meta-box td {
        padding: 5px 0;
        font-size: 12px;
        border: none;
        width: 50%;
    }
    .meta-label {
        color: #6b7280;
        font-weight: bold;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        display: block;
        margin-bottom: 2px;
    }
    .meta-value {
        color: #111827;
        font-size: 13px;
    }

    /* SECTION TITLE */
    .section-title {
        font-size: 11px;
        font-weight: bold;
        color: #1e40af;
        margin: 0 0 14px 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .section-title .line {
        display: inline-block;
        width: 24px;
        height: 2px;
        background: #1e40af;
        margin-right: 8px;
        vertical-align: middle;
    }

    /* LINE ITEMS */
    table.items {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }
    table.items thead th {
        background: #111827;
        color: #ffffff;
        text-align: left;
        padding: 12px 16px;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }
    table.items thead th.price-col {
        text-align: right;
        width: 130px;
    }
    table.items tbody td {
        padding: 13px 16px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 12.5px;
        color: #374151;
    }
    table.items tbody td.price-col {
        text-align: right;
        font-weight: bold;
        color: #111827;
        white-space: nowrap;
    }
    table.items tbody tr:nth-child(even) td {
        background-color: #fafbfc;
    }

    .total-row td {
        background: linear-gradient(90deg, #1e293b, #1e40af) !important;
        color: #ffffff;
        font-weight: bold;
        font-size: 15px;
        padding: 16px;
        border-bottom: none;
    }
    .total-row .total-label {
        letter-spacing: 0.5px;
        font-size: 11px;
        text-transform: uppercase;
        opacity: 0.85;
    }

    /* NEXT STEPS */
    .next-steps {
        margin-top: 26px;
        padding: 18px 22px;
        background: #f0fdf4;
        border-radius: 10px;
        border-left: 4px solid #22c55e;
    }
    .next-steps-title {
        font-weight: bold;
        color: #15803d;
        margin-bottom: 6px;
        font-size: 12.5px;
    }
    .next-steps-body {
        color: #374151;
        font-size: 12px;
    }

    /* FOOTER */
    .footer {
        margin-top: 36px;
        padding-top: 18px;
        border-top: 1px solid #e5e7eb;
    }
    .footer .validity {
        color: #9ca3af;
        font-size: 9.5px;
        font-style: italic;
        margin-bottom: 12px;
        line-height: 1.5;
    }
    .footer .contact-bar {
        text-align: center;
        color: #1e40af;
        font-weight: bold;
        font-size: 11px;
        padding-top: 10px;
        border-top: 1px solid #f3f4f6;
    }
</style>
</head>
<body>

<div class="top-bar"></div>

<div class="page-content">

    <!-- HEADER -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ public_path('images/logo.png') }}" alt="Web Genius Zone">
                @else
                    <span class="logo-text">Web Genius Zone</span>
                @endif
            </td>
            <td class="doc-label">
                <span class="badge">Project Proposal</span>
                <div class="doc-number">Ref #{{ str_pad($lead->id, 5, '0', STR_PAD_LEFT) }}</div>
            </td>
        </tr>
    </table>

    <!-- TITLE -->
    <div class="title-block">
        <div class="proposal-title">{{ ucfirst($lead->project_type) }} — Project Proposal</div>
        <div class="proposal-subtitle">Prepared exclusively for {{ $lead->company ?? $lead->name ?? 'you' }}</div>
    </div>

    <!-- META INFO -->
    <div class="meta-box">
        <table>
            <tr>
                <td>
                    <span class="meta-label">Prepared For</span>
                    <span class="meta-value">{{ $lead->name ?? 'N/A' }}</span>
                </td>
                <td>
                    <span class="meta-label">Company</span>
                    <span class="meta-value">{{ $lead->company ?? 'N/A' }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="meta-label">Project Type</span>
                    <span class="meta-value">{{ ucfirst($lead->project_type) }}</span>
                </td>
                <td>
                    <span class="meta-label">Tech Stack</span>
                    <span class="meta-value">{{ ucfirst($lead->tech_stack ?? 'To be determined') }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="meta-label">Estimated Timeline</span>
                    <span class="meta-value">{{ $lead->timeline_weeks ?? 'TBD' }} weeks</span>
                </td>
                <td>
                    <span class="meta-label">Date Issued</span>
                    <span class="meta-value">{{ now()->format('F j, Y') }}</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- LINE ITEMS -->
    <div class="section-title"><span class="line"></span>Cost Breakdown</div>
    <table class="items">
        <thead>
            <tr>
                <th>Item / Feature</th>
                <th class="price-col">Price (USD)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lineItems as $item)
            <tr>
                <td>{{ $item['item'] }}</td>
                <td class="price-col">${{ number_format($item['price'], 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td><span class="total-label">Total Estimate</span></td>
                <td class="price-col">${{ number_format($total, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- NEXT STEPS -->
    <div class="next-steps">
        <div class="next-steps-title">✓ Next Steps</div>
        <div class="next-steps-body">
            Reply to the email this proposal was attached to, or reach out directly, to confirm scope
            and kick off your project. We're happy to hop on a quick call to walk through any
            adjustments before we begin.
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div class="validity">
            This is a preliminary estimate based on the information provided during our conversation.
            Final pricing may be adjusted following a detailed scoping call. This proposal is valid
            for 14 days from the date of issue.
        </div>
        <div class="contact-bar">Web Genius Zone &middot; webgeniuszone.com</div>
    </div>

</div>

</body>
</html>