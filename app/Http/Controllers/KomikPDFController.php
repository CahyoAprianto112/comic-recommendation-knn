<?php

namespace App\Http\Controllers;

use App\Models\Komik;
use App\Services\KomikRekomendasiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KomikPDFController extends Controller
{
    protected $recommendationService;

    public function __construct(KomikRekomendasiService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    public function generatePDF($slug)
    {
        try {
            $komik = Komik::where('slug', $slug)->firstOrFail();
            $recommendations = $this->recommendationService->getRecommendations($komik, 5);
            $stats = [];

            if ($recommendations->count() > 0) {
                $stats = $this->recommendationService->getRecommendationStats($komik, $recommendations);
            }


            $data = [
                'komik' => $komik,
                'recommendations' => $recommendations,
                'stats' => $stats,
                'generatedAt' => now()->format('d F Y, H:i:s'),
                'totalRecommendations' => $recommendations->count(),
                'forceSinglePage' => true, // Tambahkan flag ini
            ];

            $pdf = Pdf::loadView('pdf.komik-detail', $data)
                ->setPaper('a4', 'landscape')
                ->setOption('isPhpEnabled', true)
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true)
                ->setOption('dpi', 96)
                ->setOption('defaultFont', 'sans-serif')
                ->setOption('chroot', public_path());

            // Force single page by adjusting margin
            $pdf->setOption('margin-top', 10);
            $pdf->setOption('margin-bottom', 10);
            $pdf->setOption('margin-left', 10);
            $pdf->setOption('margin-right', 10);

            $filename = 'komik-' . $komik->slug . '-rekomendasi-' . now()->format('Y-m-d') . '.pdf';

            return $pdf->stream($filename);

        } catch (\Exception $e) {
            Log::error('Error generating PDF: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menggenerate PDF'], 500);
        }
    }

    public function downloadPDF($slug)
    {
        try {
            $komik = Komik::where('slug', $slug)->firstOrFail();
            $recommendations = $this->recommendationService->getRecommendations($komik, 5);
            $stats = $this->recommendationService->getRecommendationStats($komik, $recommendations);

            $data = [
                'komik' => $komik,
                'recommendations' => $recommendations,
                'stats' => $stats,
                'generatedAt' => now()->format('d F Y, H:i:s'),
                'totalRecommendations' => $recommendations->count(),
                'forceSinglePage' => true // Tambahkan flag ini
            ];

            $pdf = Pdf::loadView('pdf.komik-detail', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('margin-top', 10)
                ->setOption('margin-bottom', 10)
                ->setOption('margin-left', 10)
                ->setOption('margin-right', 10);

            $filename = 'komik-' . $komik->slug . '-rekomendasi-' . now()->format('Y-m-d') . '.pdf';

            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error downloading PDF: ' . $e->getMessage());
            return back()->with('error', 'Gagal mendownload PDF');
        }
    }

    public function previewPDF($slug)
    {
        try {
            $komik = Komik::where('slug', $slug)->firstOrFail();
            $recommendations = $this->recommendationService->getRecommendations($komik, 5);
            $stats = [];

            if ($recommendations->count() > 0) {
                $stats = $this->recommendationService->getRecommendationStats($komik, $recommendations);
            }

            $data = [
                'komik' => $komik,
                'recommendations' => $recommendations,
                'stats' => $stats,
                'generatedAt' => now()->format('d F Y, H:i:s'),
                'totalRecommendations' => $recommendations->count(),
                'isPreview' => true,
                'forceSinglePage' => true
            ];

            return view('pdf.komik-detail', $data);

        } catch (\Exception $e) {
            Log::error('Error previewing PDF: ' . $e->getMessage());
            return response()->view('errors.pdf-preview', ['error' => $e->getMessage()], 500);
        }
    }
}