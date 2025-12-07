<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BookmarkPDFController extends Controller
{
    public function generatePDF()
    {
        try {
            $user = Auth::user();
            $bookmarks = Bookmark::with('komik')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();


            // Transform data untuk PDF
            $bookmarksData = $bookmarks->map(function ($bookmark) {
                return (object) [
                    'id' => $bookmark->komik->id,
                    'slug' => $bookmark->komik->slug,
                    'jenis' => $bookmark->komik->jenis,
                    'title' => $bookmark->komik->title,
                    'img' => $bookmark->komik->img,
                    'chapter' => $bookmark->komik->chapter,
                    'created_at' => $bookmark->created_at,
                    'pivot' => (object) [
                        'created_at' => $bookmark->created_at
                    ]
                ];
            });

            $data = [
                'user' => $user,
                'bookmarks' => $bookmarksData,
                'generatedAt' => now()->format('d F Y, H:i:s'),
                'totalBookmarks' => $bookmarksData->count(),
                'forceSinglePage' => true // Tambahkan ini
            ];

            $pdf = Pdf::loadView('pdf.bookmark', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('isPhpEnabled', true)
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true)
                ->setOption('dpi', 96)
                ->setOption('defaultFont', 'sans-serif')
                ->setOption('chroot', public_path());

            // Set margins lebih konsisten
            $pdf->setOption('margin-top', 10);
            $pdf->setOption('margin-bottom', 10);
            $pdf->setOption('margin-left', 10);
            $pdf->setOption('margin-right', 10);

            $filename = 'koleksi-komik-' . $user->name . '-' . now()->format('Y-m-d') . '.pdf';

            return $pdf->stream($filename);

        } catch (\Exception $e) {
            Log::error('Error generating bookmark PDF: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menggenerate PDF'], 500);
        }
    }

    public function downloadPDF()
    {
        try {
            $user = Auth::user();
            $bookmarks = Bookmark::with('komik')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            // Set locale ke Indonesia
            Carbon::setLocale('id');

            // Transform data untuk PDF
            $bookmarksData = $bookmarks->map(function ($bookmark) {
                return (object) [
                    'id' => $bookmark->komik->id,
                    'slug' => $bookmark->komik->slug,
                    'jenis' => $bookmark->komik->jenis,
                    'title' => $bookmark->komik->title,
                    'img' => $bookmark->komik->img,
                    'chapter' => $bookmark->komik->chapter,
                    'created_at' => $bookmark->created_at,
                    'pivot' => (object) [
                        'created_at' => $bookmark->created_at
                    ]
                ];
            });

            $data = [
                'user' => $user,
                'bookmarks' => $bookmarksData,
                'generatedAt' => now()->isoFormat('D MMMM Y, H:i:s'),
                'totalBookmarks' => $bookmarksData->count(),
                'forceSinglePage' => true // Tambahkan ini
            ];

            $pdf = Pdf::loadView('pdf.bookmark', $data)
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

            $filename = 'koleksi-komik-' . $user->name . '-' . now()->format('Y-m-d') . '.pdf';

            return $pdf->download($filename)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            Log::error('Error downloading bookmark PDF: ' . $e->getMessage());
            return back()->with('error', 'Gagal mendownload PDF: ' . $e->getMessage());
        }
    }

    public function previewPDF()
    {
        try {
            $user = Auth::user();
            $bookmarks = Bookmark::with('komik')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            // Transform data untuk preview
            $bookmarksData = $bookmarks->map(function ($bookmark) {
                return (object) [
                    'id' => $bookmark->komik->id,
                    'slug' => $bookmark->komik->slug,
                    'jenis' => $bookmark->komik->jenis,
                    'title' => $bookmark->komik->title,
                    'img' => $bookmark->komik->img,
                    'chapter' => $bookmark->komik->chapter,
                    'created_at' => $bookmark->created_at,
                    'pivot' => (object) [
                        'created_at' => $bookmark->created_at
                    ]
                ];
            });

            $data = [
                'user' => $user,
                'bookmarks' => $bookmarksData,
                'generatedAt' => now()->format('d F Y, H:i:s'),
                'totalBookmarks' => $bookmarksData->count(),
                'isPreview' => true,
                'forceSinglePage' => true // Tambahkan ini
            ];

            return view('pdf.bookmark-collection', $data);

        } catch (\Exception $e) {
            Log::error('Error previewing bookmark PDF: ' . $e->getMessage());
            return response()->view('errors.pdf-preview', ['error' => $e->getMessage()], 500);
        }
    }
}