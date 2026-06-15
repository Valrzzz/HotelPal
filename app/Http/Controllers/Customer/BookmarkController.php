<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    /**
     * Menampilkan daftar bookmark milik customer.
     */
    public function index()
    {
        $bookmarkedRoomTypes = auth()->user()->bookmarkedRoomTypes()
            ->withCount(['rooms' => function ($query) {
                $query->where('status', 'available');
            }])
            ->get();

        return view('customer.bookmarks', compact('bookmarkedRoomTypes'));
    }

    /**
     * Menambah/menghapus bookmark room type.
     */
    public function toggle(RoomType $roomType)
    {
        $user = auth()->user();
        $isBookmarked = $user->bookmarkedRoomTypes()->where('room_type_id', $roomType->id)->exists();

        if ($isBookmarked) {
            $user->bookmarkedRoomTypes()->detach($roomType->id);
            $status = 'removed';
            $message = 'Kamar berhasil dihapus dari bookmark.';
        } else {
            $user->bookmarkedRoomTypes()->attach($roomType->id);
            $status = 'added';
            $message = 'Kamar berhasil disimpan ke bookmark.';
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $status,
                'message' => $message,
                'count' => $user->bookmarkedRoomTypes()->count()
            ]);
        }

        return back()->with('success', $message);
    }
}
