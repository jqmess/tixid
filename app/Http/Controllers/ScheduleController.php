<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $cinemas = Cinema::all();
        $movies = Movie::all(); 

        
        $schedules = Schedule::with(['cinema', 'movie'])->get();
        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules')); // Perbaikan nama variabel
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => "required",
            'movie_id' => "required",
            'price' => "required|numeric",
            'hours.*' => "required|date_format:H:i"
        ],[
            'cinema_id.required' => 'Bioskop harus diisi',
            'movie_id.required' => 'Film harus diisi',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi lengkap atau min 1 angka',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit'
        ]);

        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        
        
        $hoursBefore = [];
        if (!empty($hours)) {
            $hoursBefore = is_string($hours) ? json_decode($hours, true) : $hours;

            $hoursBefore = is_array($hoursBefore) ? $hoursBefore : []; 
        }
        
        $mergeHours = array_merge($hoursBefore, $request->hours);
        $newHours = array_unique($mergeHours);

        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            'price' => $request->price,
            'hours' => $newHours,
        ]);

        if($createData){
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan jadwal');
        }else{
            return redirect()->back()->with('error', 'Gagal, silahkan coba lagi'); // Perbaikan kalimat
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema','movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours' => 'required|date_format:H:i' 
        ],[
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.required' => 'Jam Tayang harus diisi', 
            'hours.date_format' => 'Jam harus diisi dengan jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => [$request->hours], 
        ]);

        if ($updateData){
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengubah data');
        }else{
            return redirect()->back()->with('error', 'Gagal, silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) 
    {
        $deletData = Schedule::where('id', $id)->delete();
        if($deletData){
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menghapus jadwal');
        }else{
            return redirect()->back()->with('error', 'Gagal, silahkan coba lagi');
        }
    
    }

    public function trash()
    {
        $schedule = Schedule::onlyTrashed()->with(['cinema','movie'])->get();
        return view('staff.schedule.trash', compact('schedule'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);

        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);

        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus Data Selamanya');
    }
    //ss
     public function datafordatatables()
{
    $schedule = Schedule::query();

    return DataTables::of($schedules)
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
            $btnEdit = '<a href="' . route('staff.schedules.edit', $data['id']) .'" class="btn btn-warning me-1">Edit</a>';
            $btnDelete = '<form action="' . route('staff.schedules.delete', $data['id']) .'" method="POST" style="display:inline-block;">'
                . csrf_field()
                . method_field('DELETE')
                . '<button class="btn btn-danger" type="submit" onclick="return confirm(\'Yakin ingin menghapus data?\')">Delete</button>'
                . '</form>';

            $btnNonAktif = '';
            if ($data->actived == 1) {
                $btnNonAktif = '<form action="' . route('staff.schedules.nonaktif', $data['id']) . '" method="POST" style="display:inline-block;margin-left:6px;">'
                    . csrf_field()
                    . method_field('PUT')
                    . '<button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm(\'Yakin ingin menonaktifkan film?\')">Non-aktif</button>'
                    . '</form>';
            } else {
                $btnNonAktif = '<form action="' . route('staff.schedules.aktif', $data['id']) . '" method="POST" style="display:inline-block;margin-left:6px;">'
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
