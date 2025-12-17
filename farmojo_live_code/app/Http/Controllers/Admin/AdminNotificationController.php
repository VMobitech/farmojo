<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdminNotificationController extends Controller
{
    
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = AdminNotification::with('users_data')->latest();

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('title', function ($row) {
                    return $row->title ?? '-';
                })
                ->editColumn('description', function ($row) {
                    return $row->description ?? '-';
                })
                ->editColumn('added_by', function ($row) {
                    if (empty($row->user_id) || $row->user_id == 0) {
                        return 'Admin';
                    }
                    return $row->users_data->name ?? 'Unknown User';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('j M Y g:i a');
                })
                ->addColumn('actions', function ($row) {
                    return '<form method="POST" action="' . route('notifications.destroy', $row->id) . '" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this notification?\');">
                                '. csrf_field() .'
                                '. method_field('DELETE') .'
                                <button type="submit" class="btn btn-danger btn-sm mx-1" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>';
                })

                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('admin.notifications.index');
    }

    public function destroy(AdminNotification $notification)
    {
        try {
            $notification->delete();
            return redirect()->route('notifications.index')
                            ->with('success', 'Notification deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('notifications.index')
                            ->with('error', 'Something went wrong while deleting the notification.');
        }
    }

    
    public function markAllRead(Request $request)
    {
        // $ids = $request->ids ?? [];
        // if(!empty($ids)){
            AdminNotification::where('status', 'unread')->update(['status' => 'read']);
        // }

        return response()->json(['success' => true]);
    }
    
    public function massDestroy(Request $request)
    {
        $ids = $request->ids;
        if ($ids) {
            AdminNotification::whereIn('id', $ids)->delete();
        }
        return response()->json(['message' => 'Selected notifications deleted successfully']);
    }

}
