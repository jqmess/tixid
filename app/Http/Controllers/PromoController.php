<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    public function create()
    {
        return view('staff.promo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_promo' => 'required',
            'type' => 'required|in:percent,rupiah',
            'jumlah' => 'required|integer|min:1',
        ]);

        $createData = Promo::create([
        'promo_code' => $request->kode_promo,
        'discount' => $request->jumlah,
        'type' => $request->type,
        ]);

        if ($createData){
            return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil ditambahkan');
        }else{
            return redirect()->back()->with('error', 'Gagal menambahkan promo');
        }
    }

    public function edit($id)
    {    
        $promo = Promo::find($id);
        return view('staff.promo.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo, $id)
    {
        $request->validate([
            'kode_promo' => 'required',
            'type' => 'required|in:percent,rupiah',
            'jumlah' => 'required|integer|min:1',
        ]);

        $updateData = Promo::where('id',$id)->update([
        'promo_code' => $request->kode_promo,
        'discount' => $request->jumlah,
        'type' => $request->type,
        ]);

        if ($updateData){
            return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil ditambahkan');
        }else{
            return redirect()->back()->with('error', 'Gagal menambahkan promo');
        }

    }

    public function destroy($id)
    {
        $deleteData = Promo::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->back()->with('success', 'Berhasil Menghapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal Menghapus! coba lagi');
        }
    }
    public function datafordatatables()
{
    $promos = Promo::query();

    return DataTables::of($promos)
        ->addIndexColumn()
        ->addColumn('imgposter', function ($data) {
            $urlImage = asset('storage/' . $data->poster);
            return '<img src="' . $urlImage . '" alt="poster" style="max-width:80px;max-height:100px;"/>';
        })
        ->addColumn('activedBadge', function ($data) {
            if ($data->actived == 1) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-secondary">Non-aktif</span>';
            }
        })
        ->addColumn('buttons', function ($data) {
            $btnDetail = '<button class="btn btn-info me-1" onclick="showModal(' . $data['id'] . ')">Detail</button>';
            $btnEdit = '<a href="' . route('staff.promos.edit', $data['id']) .'" class="btn btn-warning me-1">Edit</a>';
            $btnDelete = '<form action="' . route('staffr.promos.delete', $data['id']) .'" method="POST" style="display:inline-block;">'
                . csrf_field()
                . method_field('DELETE')
                . '<button class="btn btn-danger" type="submit" onclick="return confirm(\'Yakin ingin menghapus data?\')">Delete</button>'
                . '</form>';

            $btnNonAktif = '';
            if ($data->actived == 1) {
                $btnNonAktif = '<form action="' . route('staff.promos.nonaktif', $data['id']) . '" method="POST" style="display:inline-block;margin-left:6px;">'
                    . csrf_field()
                    . method_field('PUT')
                    . '<button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm(\'Yakin ingin menonaktifkan film?\')">Non-aktif</button>'
                    . '</form>';
            } else {
                $btnNonAktif = '<form action="' . route('staff.promos.aktif', $data['id']) . '" method="POST" style="display:inline-block;margin-left:6px;">'
                    . csrf_field()
                    . method_field('PUT')
                    . '<button class="btn btn-sm btn-outline-success" type="submit" onclick="return confirm(\'Yakin ingin mengaktifkan film?\')">Aktifkan</button>'
                    . '</form>';
            }

            return '<div class="d-flex align-items-center">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        ->rawColumns(['imgposter', 'activedBadge', 'buttons'])
        ->make(true);
}

}