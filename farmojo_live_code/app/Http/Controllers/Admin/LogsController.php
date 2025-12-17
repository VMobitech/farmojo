<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logs;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class LogsController extends Controller
{
    protected $page_title;
    // protected $route_name;

    public function __construct()
    {
        $this->page_title = "Admin Logs ";
        // $this->route_name = "logs";
    }

    // LogsController.php
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Logs::leftJoin('users', 'logs.users_id', '=', 'users.id')
                ->select(
                    'logs.*',
                    'users.name as user_name',
                    'users.email as user_email'
                );

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('login_time', function ($row) {
                    return \Carbon\Carbon::parse($row->login_time)->format('d M Y h:i A');
                })
                ->make(true);
        }

        return view('admin.logs.index');
    }


}
