<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komik;
use App\Models\Bookmark;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function toggle(Request $request, $komikId)
    {
        $user = Auth::user();
        $komik = Komik::findOrFail($komikId);

        $bookmark = Bookmark::where('user_id', $user->id)
            ->where('komik_id', $komikId)
            ->first();

        if ($bookmark) {
            $bookmark->delete();
            $isBookmarked = false;
            $message = 'Komik dihapus dari koleksi';
        } else {
            Bookmark::create([
                'user_id' => $user->id,
                'komik_id' => $komikId
            ]);
            $isBookmarked = true;
            $message = 'Komik ditambahkan ke koleksi';
        }

        // Selalu return JSON response untuk AJAX
        return response()->json([
            'success' => true,
            'is_bookmarked' => $isBookmarked,
            'message' => $message,
            'bookmark_count' => $komik->bookmarkCount()
        ]);
    }

    public function index()
    {
        $user = Auth::user();
        $bookmarks = Bookmark::with('komik')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        // Ubah struktur data untuk memudahkan di view
        $bookmarks->getCollection()->transform(function ($bookmark) {
            return (object) [
                'id' => $bookmark->komik->id,
                'slug' => $bookmark->komik->slug,
                'jenis' => $bookmark->komik->jenis,
                'title' => $bookmark->komik->title,
                'img' => $bookmark->komik->img,
                'chapter' => $bookmark->komik->chapter,
                'created_at' => $bookmark->created_at, // waktu bookmark dibuat
                'pivot' => (object) [
                    'created_at' => $bookmark->created_at
                ]
            ];
        });

        return view('komik.bookmark', compact('bookmarks'));
    }
}