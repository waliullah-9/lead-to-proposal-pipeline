<!DOCTYPE html>
<html>
<head>
    <title>{{ $lead->name ?? 'Lead #'.$lead->id }} — Web Genius Zone</title>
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
            max-width: 700px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #7d7d85;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 24px;
            transition: color 0.15s ease;
        }

        .back-link:hover {
            color: #60a5fa;
        }

        .lead-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 14px;
        }

        .lead-header h1 {
            font-size: 26px;
            font-weight: 700;
            margin: 0 0 4px 0;
            color: #f5f5f7;
        }

        .lead-header .email {
            color: #7d7d85;
            font-size: 14px;
        }

        .status-pill {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }

        .status-new { background: rgba(156, 163, 175, 0.15); color: #9ca3af; border: 1px solid rgba(156, 163, 175, 0.3); }
        .status-processing { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); }
        .status-proposal_sent { background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.3); }
        .status-won { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
        .status-lost, .status-follow_up { background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.25); }

        .card {
            background: linear-gradient(180deg, #17171a 0%, #121214 100%);
            border: 1px solid #26262c;
            border-radius: 16px;
            padding: 26px;
            margin-bottom: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.35);
        }

        .card h3 {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #7d7d85;
            margin: 0 0 18px 0;
            font-weight: 700;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 24px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-item.full-width {
            grid-column: 1 / -1;
        }

        .info-label {
            color: #6b6b73;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            color: #e4e4e7;
            font-size: 15px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .feature-list li {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.25);
            color: #93c5fd;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .proposal-card {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.12), rgba(37, 99, 235, 0.04));
            border: 1px solid rgba(37, 99, 235, 0.3);
        }

        .proposal-total {
            font-size: 32px;
            font-weight: 800;
            color: #f5f5f7;
            margin: 6px 0 18px 0;
        }

        .proposal-meta {
            display: flex;
            gap: 24px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn-pdf {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-pdf:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45);
        }

        .empty-note {
            color: #6b6b73;
            font-size: 14px;
            font-style: italic;
        }
    </style>
</head>
<body>
<div class="container">

    <a href="{{ route('admin.leads') }}" class="back-link">&larr; Back to Leads</a>

    <div class="lead-header">
        <div>
            <h1>{{ $lead->name ?? 'Lead #'.$lead->id }}</h1>
            <div class="email">{{ $lead->email }}</div>
        </div>
        <span class="status-pill status-{{ $lead->status }}">{{ str_replace('_', ' ', $lead->status) }}</span>
    </div>

    <div class="card">
        <h3>Project Details</h3>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Company</span>
                <span class="info-value">{{ $lead->company ?? '—' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Project Type</span>
                <span class="info-value">{{ ucfirst($lead->project_type) }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Timeline</span>
                <span class="info-value">{{ $lead->timeline_weeks ?? '—' }} weeks</span>
            </div>
            <div class="info-item">
                <span class="info-label">Budget Range</span>
                <span class="info-value">{{ $lead->budget_range ?? 'Not specified' }}</span>
            </div>
            <div class="info-item full-width">
                <span class="info-label">Requested Features</span>
                <ul class="feature-list">
                    @forelse($lead->features ?? [] as $feature)
                        <li>{{ $feature }}</li>
                    @empty
                        <span class="empty-note">No features listed</span>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    @if($lead->proposal)
    <div class="card proposal-card">
        <h3>Proposal</h3>
        <div class="proposal-total">${{ number_format($lead->proposal->total_estimate, 2) }}</div>
        <div class="proposal-meta">
            <div class="info-item">
                <span class="info-label">Status</span>
                <span class="info-value" style="text-transform: capitalize;">{{ $lead->proposal->status }}</span>
            </div>
            @if($lead->proposal->sent_at)
            <div class="info-item">
                <span class="info-label">Sent</span>
                <span class="info-value">{{ $lead->proposal->sent_at->format('M j, g:i A') }}</span>
            </div>
            @endif
        </div>
        <a href="{{ route('admin.leads.proposal.download', $lead) }}" target="_blank" class="btn-pdf">
            📄 View Proposal PDF
        </a>
    </div>
    @else
    <div class="card">
        <h3>Proposal</h3>
        <p class="empty-note">No proposal generated yet — the pipeline may still be processing.</p>
    </div>
    @endif

</div>
</body>
</html>