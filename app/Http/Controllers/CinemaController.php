<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //mengamblfata dar model
        //all() -> mengambil data di odle cinema/table cinema
        $cinemas = Cinema::all();
        //mengirimdata ke blade -> compact ('namavariabek')
        return view('admin.cinema.index', compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ],[
            'name.required'=> 'Nama Boskop harus diisi',
            'location.required'=> 'Lokasi Boskop harus diisi',
            'location.min'=> 'Lokasi Boskop diisi minimal 10 karakter',
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location' =>$request->location,
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasi membuat data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //($id) : mengambil data dari {id} routenya
        // find($id) : mencari data cinema yg d nya sesuai dengan isi $id
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama bioskop haru diisi',
            'name.min' => 'Nama bioskop harus diisi minmal 3 karakter' ,
            'location.required' => 'Lokasi bioskop harus diisi' ,
            'location.min' => 'Lokasi boskop harus diisi minimal 10 karakter' ,
        ]);
        //krisis date_add
        //where('id' , '$id') :mencaridata cinema yg idnya sesuai dengan isi $id
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        //perpindahan halaman
        if($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cinema $cinema ,$id)
    {
        $deleteData = Cinema::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal silahkan coba lagi');
        }
    }

    public function trash(){
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemas'));
    }
    //cari data

     public function datafordatatables()
{
    $cinemas = Cinema::query();

    return DataTables::of($cinemas)
        ->addIndexColumn()
            ->addColumn('buttons', function ($data) {
            $btnEdit = '<a href="' . route('admin.cinemas.edit', $data['id']) .'" class="btn btn-warning me-1">Edit</a>';
            $btnDelete = '<form action="' . route('admin.cinemas.delete', $data['id']) .'" method="POST" style="display:inline-block;">'.
                csrf_field().
                method_field('DELETE').
                '<button class="btn btn-danger" type="submit" onclick="return confirm(\'Yakin ingin menghapus data?\')">Delete</button>'.
                '</form>';
            return '<div class="d-flex align-items-center">'. $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['buttons', 'namaBioskop'])
        ->make(true);
        
      }
      public function listCinema()
      {
        $cinemas = cinema::all();
        return view('schedule.cinemas',compact('cinemas'));
      }

      public function cinemaSchedules($cinema_id)
    {
        $schedules = Schedule::where('cinema_id',$cinema_id)->with('movie')->whereHas('movie',function($q){
            $q->where('actived',1);
        })->get();
        return view('schedule.cinema-schedule',compact('schedules'));
    }

}
