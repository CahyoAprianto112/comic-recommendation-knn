<?php

namespace App\Http\Controllers;

use App\Models\Komik;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PopulerPDFController extends Controller
{


    public function downloadPDF()
    {
        try {
            $komiks = Komik::whereBetween('peringkat', [1, 9])
                ->orderBy('peringkat', 'asc')
                ->get();

            // Set locale ke Indonesia
            Carbon::setLocale('id');

            $data = [
                'komiks' => $komiks,
                'generatedAt' => now()->isoFormat('D MMMM Y, H:i:s'),
                'totalKomiks' => $komiks->count(),
                'forceSinglePage' => true
            ];

            $pdf = Pdf::loadView('pdf.populer', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('isPhpEnabled', true)
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true)
                ->setOption('dpi', 96)
                ->setOption('defaultFont', 'sans-serif')
                ->setOption('chroot', public_path())
                ->setOption('margin-top', 10)
                ->setOption('margin-bottom', 10)
                ->setOption('margin-left', 10)
                ->setOption('margin-right', 10);

            $filename = 'komik-terpopuler-' . now()->format('Y-m-d') . '.pdf';

            return $pdf->download($filename)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            Log::error('Error downloading popular komik PDF: ' . $e->getMessage());
            return back()->with('error', 'Gagal mendownload PDF: ' . $e->getMessage());
        }
    }

}