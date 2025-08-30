<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;

class UserController extends Controller
{
   public function index()
    {
        return view('users.index');
    }

    public function getData()
    {
        $users = User::with('userDetail'); // Eloquent query builder

    return DataTables::of($users)
        ->addIndexColumn()
        ->addColumn('phone', fn($row) => $row->userDetail?->phone ?? '-')
        ->addColumn('address', fn($row) => $row->userDetail?->address ?? '-')
        // ->addColumn('action', fn($row) =>
        //     '<a href="/users/'.$row->id.'/edit" class="btn btn-sm btn-primary">Edit</a>'
        // )
        ->rawColumns(['action'])
        ->make(true);
    }
}
