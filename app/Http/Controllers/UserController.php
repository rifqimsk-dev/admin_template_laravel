<?php

namespace App\Http\Controllers;

use App\Models\DataUser;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $title = 'Data User';
        return view('docs.datatable', compact('title'));
    }

    public function data()
    {
        return DataTables::of(DataUser::query())
            ->addIndexColumn() // menambah nomor urut otomatis
            ->addColumn('action', function($row){
                $editUrl = route('user.edit', $row->id);
                $deleteUrl = route('user.destroy', $row->id);

                return '
                    <a href="'.$editUrl.'" class="btn btn-sm btn-primary">Edit</a>
                    <button data-id="'.$row->id.'" class="btn btn-sm btn-danger btn-delete">Delete</button>
                ';
            })
            ->rawColumns(['action']) // penting agar HTML tidak di-escape
            ->make(true);
    }
}
