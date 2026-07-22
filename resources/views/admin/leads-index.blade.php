<!DOCTYPE html>
<html>
<head>
    <title>Leads Dashboard — Web Genius Zone</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background:
                radial-gradient(circle at 15% 10%, rgba(37, 99, 235, 0.08), transparent 35%),
                #0a0a0c;
            color: #eee;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 4px 0;
            color: #f5f5f7;
        }

        .page-header .subtitle {
            color: #7d7d85;
            font-size: 14px;
        }

        .stats-row {
            display: flex;
            gap: 14px;
            margin-bottom: 26px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: linear-gradient(180deg, #18181b 0%, #131315 100%);
            border: 1px solid #26262c;
            border-radius: 12px;
            padding: 16px 22px;
            min-width: 140px;
        }

        .stat-card .stat-label {
            color: #7d7d85;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .stat-card .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #f5f5f7;
        }

        .btn-export {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-export:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45);
        }

        .table-card {
            background: linear-gradient(180deg, #17171a 0%, #121214 100%);
            border: 1px solid #26262c;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #1c1c20;
            padding: 14px 20px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #8a8a92;
            font-weight: 600;
            border-bottom: 1px solid #26262c;
        }

        tbody td {
            padding: 16px 20px;
            font-size: 14px;
            color: #d4d4d8;
            border-bottom: 1px solid #1e1e22;
        }

        tbody tr {
            transition: background 0.15s ease;
        }

        tbody tr:hover {
            background: rgba(37, 99, 235, 0.06);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .name-cell {
            font-weight: 600;
            color: #f5f5f7;
        }

        .company-cell {
            color: #9ca3af;
            font-size: 13px;
        }

        .status-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
            letter-spacing: 0.3px;
        }

        .status-new {
            background: rgba(156, 163, 175, 0.15);
            color: #9ca3af;
            border: 1px solid rgba(156, 163, 175, 0.3);
        }

        .status-processing {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .status-proposal_sent {
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-won {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .status-lost, .status-follow_up {
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        .total-cell {
            font-weight: 700;
            color: #f5f5f7;
        }

        .no-total {
            color: #4b4b52;
        }

        .view-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #60a5fa;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
        }

        .view-link:hover {
            text-decoration: underline;
        }

        .pagination-wrap {
            margin-top: 24px;
        }
    </style>
</head>
<body>
<div class="container">

    <div class="page-header">
        <div>
            <h1>Leads</h1>
            <div class="subtitle">{{ $leads->total() }} total leads captured</div>
        </div>
        <a href="{{ route('admin.leads.export') }}" class="btn-export">
            ⬇ Export to CSV
        </a>
    </div>

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-label">Total Leads</div>
            <div class="stat-value">{{ $leads->total() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Proposals Sent</div>
            <div class="stat-value">{{ $leads->where('status', 'proposal_sent')->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pipeline Value</div>
            <div class="stat-value">${{ number_format($leads->sum(fn($l) => $l->proposal->total_estimate ?? 0)) }}</div>
        </div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Contact</th>
                    <th>Project</th>
                    <th>Status</th>
                    <th>Proposal Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($leads as $lead)
                <tr>
                    <td>{{ $lead->created_at->format('M j, g:i A') }}</td>
                    <td>
                        <div class="name-cell">{{ $lead->name ?? '—' }}</div>
                        <div class="company-cell">{{ $lead->company ?? '' }}</div>
                    </td>
                    <td>{{ $lead->project_type }}</td>
                    <td>
                        <span class="status-pill status-{{ $lead->status }}">{{ str_replace('_', ' ', $lead->status) }}</span>
                    </td>
                    <td>
                        @if($lead->proposal)
                            <span class="total-cell">${{ number_format($lead->proposal->total_estimate, 2) }}</span>
                        @else
                            <span class="no-total">—</span>
                        @endif
                    </td>
                    <td><a href="{{ route('admin.leads.show', $lead) }}" class="view-link">View →</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $leads->links() }}
    </div>

</div>
</body>
</html>