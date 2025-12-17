<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgriGuidePdf;
use App\Models\AgriGuideCategory;
use App\Models\UserNotification;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\AppUser;


class AgriGuidePdfController extends Controller
{
    
    public function index(Request $request)
    {
        $categories = AgriGuideCategory::where('status', 'active')
            ->orderBy('priority_order')
            ->get();

        if ($request->ajax()) {
            $query = AgriGuidePdf::with(['category', 'users_data'])
                ->leftJoin('agri_guide_categories', 'agri_guide_categories.id', '=', 'agri_guide_pdfs.category_id')
                ->leftJoin('users', 'users.id', '=', 'agri_guide_pdfs.user_id')
                ->select('agri_guide_pdfs.*', 'agri_guide_categories.title as category_title', 'users.name as user_name');

            // Filters
            if ($request->filled('category')) {
                $query->where('agri_guide_categories.title', $request->category);
            }
            if ($request->filled('status')) {
                $query->where('agri_guide_pdfs.status', $request->status);
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('category', fn($row) => $row->category->title ?? $row->category_title ?? '—')
                ->editColumn('pdf_file', function ($row) {
                    if ($row->pdf_file) {
                        return '<a href="' . asset($row->pdf_file) . '" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-file-pdf"></i> View PDF
                                </a>';
                    }
                    return '<span class="badge badge-secondary">No File</span>';
                })
                ->editColumn('status', function ($row) {
                    return match (strtolower($row->status)) {
                        'approved' => '<span class="badge badge-success px-3 py-2">Approved</span>',
                        'pending' => '<span class="badge badge-warning px-3 py-2">Pending</span>',
                        default => '<span class="badge badge-danger px-3 py-2">Rejected</span>',
                    };
                })
                ->editColumn('users_data', fn($row) => $row->users_data->name ?? $row->user_name ?? 'Admin')
                ->editColumn('created_at', fn($row) => $row->created_at->format('j M Y g:i a'))
                ->addColumn('actions', function ($row) {
                    return '<a href="' . route('agriguide-pdfs.edit', $row->id) . '" class="btn btn-warning btn-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>';
                })
                ->rawColumns(['pdf_file', 'status', 'actions'])
                ->order(function ($query) use ($request) {
                    if ($request->has('order')) {
                        $order = $request->order[0];
                        $columns = [
                            'DT_RowIndex',    // index - not real DB column
                            'category_title',
                            'title',
                            'pdf_file',       // non-sortable
                            'status',
                            'user_name',
                            'created_at',
                            'actions'         // non-sortable
                        ];
                        $columnName = $columns[$order['column']] ?? 'created_at';
                        if (in_array($columnName, ['pdf_file', 'actions', 'DT_RowIndex'])) {
                            $columnName = 'created_at';
                        }
                        $query->orderBy($columnName, $order['dir']);
                    }
                })
                ->make(true);
        }

        return view('admin.agriguide_pdfs.index', compact('categories'));
    }


    public function create()
    {
        $categories = AgriGuideCategory::where('status', 'active')->orderBy('priority_order')->get();
        return view('admin.agriguide_pdfs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:agri_guide_categories,id',
            'title' => 'required|string|max:255',
            'pdf_file' => 'required|mimes:pdf|max:5120', // Max 5MB
            'status' => 'required|in:approved,rejected'
        ]);

        // Upload directly to public/uploads/agriguide
        $file = $request->file('pdf_file');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('uploads/agriguide');
        $file->move($destinationPath, $filename);

        AgriGuidePdf::create([
            'user_id' => '0',
            'category_id' => $request->category_id,
            'title' => $request->title,
            'pdf_file' => 'uploads/agriguide/' . $filename,
            'status' => $request->status,
        ]);

        return redirect()->route('agriguide-pdfs.index')->with('success', 'PDF uploaded successfully');
    }

    public function edit(AgriGuidePdf $agriguide_pdf)
    {
        $categories = AgriGuideCategory::where('status', 'active')->orderBy('priority_order')->get();
        return view('admin.agriguide_pdfs.edit', compact('agriguide_pdf', 'categories'));
    }

    public function update(Request $request, AgriGuidePdf $agriguide_pdf)
    {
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
            
                    $notificationTitle = "Agri Guide Update";
                    $notificationBody  = "Your Agri Guide Pdf with title '{$agriguide_pdf->title}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'category_id' => (string) $agriguide_pdf->category_id,
                            'category_title' => $categoryTitle ?? '',
                            'id'       => (string)$agriguide_pdf->id,
                            'user_id'  => (string)$agriguide_pdf->user_id,
                            'type'     => 'agriguide_pdf_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$agriguide_pdf->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }



        }

        return redirect()->route('agriguide-pdfs.index')->with('success', 'PDF updated successfully');
    }

    public function destroy(AgriGuidePdf $agriguide_pdf)
    {
        if ($agriguide_pdf->pdf_file) {
            $filePath = public_path($agriguide_pdf->pdf_file);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $agriguide_pdf->delete();

        return redirect()->route('agriguide-pdfs.index')->with('success', 'PDF deleted successfully');
    }
}
