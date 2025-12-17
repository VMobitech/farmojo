<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\AgriGuidePdf;
use App\Models\AgriGuideCategory;
use App\Models\UserNotification;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;


class UserBasedAgriGuidePdfController extends Controller
{
    
    public function index(AppUser $user, Request $request)
    {
        if ($request->ajax()) {
            $query = AgriGuidePdf::where('user_id', $user->id)
                ->with(['category', 'users_data']);

            // Category filter
            if ($request->category_id) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('title', $request->category_id);
                });
            }

            // Status filter
            if ($request->status) {
                $query->where('status', strtolower($request->status));
            }

            // Global search
            if ($search = $request->get('search')['value']) {
                $query->where('title', 'like', "%{$search}%");
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('category', function ($row) {
                    return $row->category->title ?? '—';
                })
                ->editColumn('pdf_file', function ($row) {
                    if ($row->pdf_file) {
                        return '<a href="' . asset($row->pdf_file) . '" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-file-pdf"></i> View PDF
                                </a>';
                    }
                    return '<span class="badge badge-secondary">No File</span>';
                })
                ->editColumn('status', function ($row) {
                    if ($row->status === 'approved') {
                        return '<span class="badge badge-success px-3 py-2">Approved</span>';
                    } elseif ($row->status === 'pending') {
                        return '<span class="badge badge-warning px-3 py-2">Pending</span>';
                    }
                    return '<span class="badge badge-danger px-3 py-2">Rejected</span>';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('j M Y g:i a');
                })
                ->addColumn('actions', function ($row) use ($user) {
                    return '<a href="' . route('users.agriguide-pdfs.edit', [$user->id, $row->id]) . '" 
                            class="btn btn-warning btn-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>';
                })
                ->rawColumns(['pdf_file', 'status', 'actions'])
                ->make(true);
        }

        $categories = AgriGuideCategory::where('status', 'active')
            ->orderBy('priority_order')
            ->get();

        return view('admin.agriguide_pdfs.user_index', compact('categories', 'user'));
    }

    
    public function edit(AppUser $user, AgriGuidePdf $agriguide_pdf)
    {
        if ($agriguide_pdf->user_id != $user->id) {
            abort(404);
        }
        $categories = AgriGuideCategory::where('status', 'active')->orderBy('priority_order')->get();
        return view('admin.agriguide_pdfs.user_edit', compact('agriguide_pdf', 'categories', 'user'));
    }

    
    public function update(Request $request, AppUser $user, AgriGuidePdf $agriguide_pdf)
    {
        if ($agriguide_pdf->user_id != $user->id) {
            abort(404);
        }

        $request->validate([
            'category_id' => 'required|exists:agri_guide_categories,id',
            'title' => 'required|string|max:255',
            'pdf_file' => 'nullable|mimes:pdf|max:5120',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $originalStatus = $agriguide_pdf->status;

        $data = [
            'category_id' => $request->category_id,
            'title' => $request->title,
            'status' => $request->status,
        ];

        if ($request->hasFile('pdf_file')) {
            // Delete old file if exists
            $oldPath = public_path($agriguide_pdf->pdf_file);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }

            $file = $request->file('pdf_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/agriguide');
            $file->move($destinationPath, $filename);
            $data['pdf_file'] = 'uploads/agriguide/' . $filename;
        }

        $agriguide_pdf->update($data);

        //user notification
        if ($originalStatus !== $request->status && $agriguide_pdf->user_id != 0) {
            UserNotification::create([
                'user_id' => $agriguide_pdf->user_id,
                'message' => 'Your Agriguide Pdf with title "' . $agriguide_pdf->title . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($agriguide_pdf->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
                    
                    $categoryTitle = AgriGuideCategory::where('id', $agriguide_pdf->category_id)->value('title');
            
                    $title = "AgriGuide Update";
                    $body  = "Your AgriGuide Pdf with title '{$agriguide_pdf->title}' has been {$request->status}.";
            
            
                    $notification = Notification::create($title, $body);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) 
                        ->withData([
                            'category_id' => (string) $agriguide_pdf->category_id,
                            'category_title' => $categoryTitle ?? '',
                            'id'       => (string)$agriguide_pdf->id,
                            'user_id'  => (string)$agriguide_pdf->user_id,
                            'type'     => 'agriguide_pdf_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $title,  
                            'message'     => $body, 
                        ]);                
            
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$agriguide_pdf->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }

        }

        return redirect()->route('users.agriguide-pdfs.index', $user->id)->with('success', 'PDF updated successfully');
    }
}