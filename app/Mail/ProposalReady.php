<?php

namespace App\Mail;

use App\Models\Lead;
use App\Models\Proposal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProposalReady extends Mailable
{
    use Queueable, SerializesModels;

    public Lead $lead;
    public Proposal $proposal;
    public string $pdfPath;

    public function __construct(Lead $lead, Proposal $proposal, string $pdfPath)
    {
        $this->lead = $lead;
        $this->proposal = $proposal;
        $this->pdfPath = $pdfPath;
    }

    public function build()
    {
        return $this->subject('Your Project Proposal from Web Genius Zone')
            ->view('emails.proposal-ready')
            ->attach($this->pdfPath, [
                'as' => 'Project-Proposal.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}