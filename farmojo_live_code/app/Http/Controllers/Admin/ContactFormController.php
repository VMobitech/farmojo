<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class ContactFormController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Contact::select(['id', 'name', 'email', 'phone', 'created_at']);

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('j M Y g:i a') : '-';
                })
                ->addColumn('actions', function ($row) {
                    return '
                        <a href="'.route('contactform.show', $row).'" class="btn btn-info btn-sm" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="'.route('contactform.destroy', $row).'" method="POST" style="display:inline;">
                            '.csrf_field().method_field('DELETE').'
                            <button class="btn btn-danger btn-sm" onclick="return confirm(\'Delete this contact?\')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    ';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('admin.contactform.index');
    }

    public function show(Contact $contactform)
    {
        return view('admin.contactform.show', ['contactdata' => $contactform]);
    }

    public function destroy(Contact $contactform)
    {
        $contactform->delete();
        return redirect()->route('contactform.index')->with('success', 'Contact deleted successfully');
    }
    
    public function massDestroy(Request $request)
    {
        $ids = $request->ids;
        if ($ids) {
            Contact::whereIn('id', $ids)->delete();
        }
        return response()->json(['message' => 'Selected contacts deleted successfully']);
    }

    
    
}
