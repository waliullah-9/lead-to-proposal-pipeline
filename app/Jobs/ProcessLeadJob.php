<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Models\Proposal;
use App\Services\EstimationEngine;
use App\Mail\ProposalReady;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class ProcessLeadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Lead $lead;

    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    public function handle(EstimationEngine $engine): void
    {
        try {
            // 1. Estimate line items
            $lineItems = $engine->estimate($this->lead);
            $total = collect($lineItems)->sum('price');

            // 2. Generate PDF
            $pdf = Pdf::loadView('proposals.template', [
                'lead' => $this->lead,
                'lineItems' => $lineItems,
                'total' => $total,
            ]);

            $filename = 'proposal_' . $this->lead->id . '_' . time() . '.pdf';
            $path = storage_path('app/proposals/' . $filename);

            if (!file_exists(storage_path('app/proposals'))) {
                mkdir(storage_path('app/proposals'), 0755, true);
            }

            $pdf->save($path);

            // 3. Save proposal record
            $proposal = Proposal::create([
                'lead_id' => $this->lead->id,
                'pdf_path' => 'proposals/' . $filename,
                'total_estimate' => $total,
                'line_items' => $lineItems,
                'status' => 'draft',
            ]);

            // 4. Send email
            Mail::to($this->lead->email)->send(new ProposalReady($this->lead, $proposal, $path));

            $proposal->update(['status' => 'sent', 'sent_at' => now()]);
            $this->lead->update(['status' => 'proposal_sent']);

        } catch (\Exception $e) {
            Log::error('ProcessLeadJob failed', ['lead_id' => $this->lead->id, 'error' => $e->getMessage()]);
            $this->lead->update(['status' => 'new']); // revert so it can be retried/reviewed
            throw $e;
        }
    }
}