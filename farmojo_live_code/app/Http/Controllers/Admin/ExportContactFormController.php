<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExportContact;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class ExportContactFormController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ExportContact::select(['id', 'name', 'email', 'phone', 'created_at']);

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('j M Y g:i a') : '-';
                })
                ->addColumn('actions', function ($row) {
                    $viewBtn = '<a href="'.route('exportcontactform.show', $row->id).'" class="btn btn-info btn-sm" title="View"><i class="fas fa-eye"></i></a>';
                    $deleteBtn = '<form action="'.route('exportcontactform.destroy', $row->id).'" method="POST" style="display:inline;">'
                               . csrf_field()
                               . method_field('DELETE')
                               . '<button class="btn btn-danger btn-sm" onclick="return confirm(\'Delete this contact?\')">'
                               . '<i class="fas fa-trash"></i>'
                               . '</button>'
                               . '</form>';
                    return $viewBtn . ' ' . $deleteBtn;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('admin.exportcontactform.index');
    }

    public function show(ExportContact $exportcontactform)
    {
        return view('admin.exportcontactform.show', ['exportdata' => $exportcontactform]);
    }


    public function destroy(ExportContact $exportcontactform)
    {
        $exportcontactform->delete();
        return redirect()->route('exportcontactform.index')->with('success', 'Contact deleted successfully');
    }
    
    public function massDestroy(Request $request)
    {
        $ids = $request->ids;
        if ($ids) {
            ExportContact::whereIn('id', $ids)->delete();
        }
        return response()->json(['message' => 'Selected contacts deleted successfully']);
    }
}
