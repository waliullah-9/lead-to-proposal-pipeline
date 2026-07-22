<?php

namespace App\Http\Controllers;

use App\Models\Lead;

class AdminController extends Controller
{
    public function index()
    {
        $leads = Lead::with('proposal')->latest()->paginate(20);
        return view('admin.leads-index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        $lead->load('proposal');
        return view('admin.leads-show', compact('lead'));
    }

    public function downloadProposal(Lead $lead)
    {
        $lead->load('proposal');

        if (!$lead->proposal) {
            abort(404);
        }

        $path = storage_path('app/' . $lead->proposal->pdf_path);

        if (!file_exists($path)) {
            abort(404, 'PDF file not found');
        }

        return response()->file($path);
    }

    public function export()
    {
        $leads = Lead::with('proposal')->latest()->get();

        $filename = 'leads_export_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($leads) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date', 'Name', 'Email', 'Company', 'Project Type', 'Status', 'Proposal Total', 'Timeline (weeks)', 'Budget']);

            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->created_at->format('Y-m-d H:i'),
                    $lead->name,
                    $lead->email,
                    $lead->company,
                    $lead->project_type,
                    $lead->status,
                    $lead->proposal ? $lead->proposal->total_estimate : '',
                    $lead->timeline_weeks,
                    $lead->budget_range,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}