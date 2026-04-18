<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReportMail;

class ReportController extends Controller
{
    public function __invoke(Request $request)
    {
        $volunteers = Volunteer::with(['user', 'serviceOpportunity.organization'])->get();

        if ($request->has('download') && $request->download === 'pdf') {
            $pdf = Pdf::loadView('reports.pdf', compact('volunteers'))->setPaper('letter', 'portrait');
            $filename = 'volunteers-report-' . now()->format('Y-m-d') . '.pdf';
            $pdfContent = $pdf->output();

            // Email the PDF
            Mail::to(auth()->user()->email)->send(new ReportMail($pdfContent, $filename));

            return $pdf->download($filename);
        }

        return view('reports.show', compact('volunteers'));
    }
}
