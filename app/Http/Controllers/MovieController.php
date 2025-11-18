<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    public function home()
    {
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovie(Request $request)
    {
        $title = $request->search_movie;
        if ($title != "") {
            $movies = Movie::where('title', 'like', '%' . $title . '%')
                ->where('actived', 1)
                ->orderBy('created_at', 'DESC')
                ->get();
        } else {
            $movies = Movie::where('actived', 1)
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        return view('movies', compact('movies'));
    }

    public function index()
    {
        $movies = Movie::all();
        return view('admin.movies.index', compact('movies'));
    }

    public function movieSchedules($movie_id, Request $request)
    {
        $sortPrice = $request['sort-price'];

        if ($sortPrice) {
            $movie = Movie::where('id', $movie_id)
                ->with([
                    'schedules' => function ($q) use ($sortPrice) {
                        $q->orderBy('price', $sortPrice);
                    },
                    'schedules.cinema'
                ])
                ->first();
        } else {
            $movie = Movie::where('id', $movie_id)
                ->with(['schedules', 'schedules.cinema'])->first();
        }

        $sortAlfabet = $request['sort-alfabet'];
        if ($sortAlfabet == 'ASC') {
            $movie->schedules = $movie->schedules
                ->sortBy(function ($schedule) {
                    return $schedule->cinema->name;
                })
                ->values();
        } elseif ($sortAlfabet == 'DESC') {
            $movie->schedules = $movie->schedules
                ->sortByDesc(function ($schedule) {
                    return $schedule->cinema->name;
                })
                ->values();
        }

        $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            $movie->schedules = $movie->schedules->where('cinema_id', $searchCinema)->values();
        }

        $listCinema = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

        return view('schedule.detail-film', compact('movie', 'listCinema'));
    }

    public function create()
    {
        return view('admin.movies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required',
            'duration'    => 'required',
            'genre'       => 'required',
            'director'    => 'required',
            'age_rating'  => 'required|numeric',
            'poster'      => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10',
        ]);

        $gambar = $request->file('poster');
        $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        $path = $gambar->storeAs("poster", $namaGambar, "public");

        $createData = Movie::create([
            'title'       => $request->title,
            'duration'    => $request->duration,
            'genre'       => $request->genre,
            'director'    => $request->director,
            'age_rating'  => $request->age_rating,
            'poster'      => $path,
            'description' => $request->description,
            'actived'     => 1
        ]);

        return $createData
            ? redirect()->route('admin.movies.index')->with('success', 'Berhasil tambah data!')
            : redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
    }

    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required',
            'duration'    => 'required',
            'genre'       => 'required',
            'director'    => 'required',
            'age_rating'  => 'required|numeric',
            'description' => 'required|min:10',
        ]);

        $movie = Movie::findOrFail($id);
        $path = $movie->poster;

        if ($request->file('poster')) {
            $fileSebelumnya = storage_path("app/public/" . $movie->poster);
            if (file_exists($fileSebelumnya)) {
                unlink($fileSebelumnya);
            }

            $gambar = $request->file('poster');
            $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
            $path = $gambar->storeAs("poster", $namaGambar, "public");
        }

        $updateData = $movie->update([
            'title'       => $request->title,
            'duration'    => $request->duration,
            'genre'       => $request->genre,
            'director'    => $request->director,
            'age_rating'  => $request->age_rating,
            'poster'      => $path,
            'description' => $request->description,
            'actived'     => 1
        ]);

        return $updateData
            ? redirect()->route('admin.movies.index')->with('success', 'Berhasil update data!')
            : redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
    }

    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->delete();

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dihapus!');
    }

    public function nonaktif($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->update(['actived' => 0]);

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dinonaktifkan!');
    }

    public function aktif($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->update(['actived' => 1]);

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil diaktifkan!');
    }

    public function exportExcel()
    {
        $file_name = "data-film.xlsx";
        return Excel::download(new MovieExport, $file_name);
    }

    public function trash()
    {
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movies.trash', compact('movies'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        if ($movie) {
            $movie->restore();
            return redirect()->route('admin.movies.trash')->with('success', 'Film berhasil dikembalikan');
        }

        return redirect()->route('admin.movies.trash')->with('failed', 'Film tidak ditemukan');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        if ($movie) {
            $file = storage_path("app/public/" . $movie->poster);
            if (file_exists($file)) {
                unlink($file);
            }
            $movie->forceDelete();
            return redirect()->route('admin.movies.trash')->with('success', 'Film berhasil dihapus permanen');
        }

        return redirect()->route('admin.movies.trash')->with('failed', 'Film tidak ditemukan');
    }

    public function dataChart()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();

        $labels = ['Film aktif', 'Film Non aktif'];
        $data= [$movieActive, $movieNonActive];

        return response()->json([
            'labels'=> $labels,
            'data'=> $data
        ]);

    }
//cari data
   public function datafordatatables()
{
    $movies = Movie::query();

    return DataTables::of($movies)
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
            $jsonData = e(json_encode($data));
            $btnDetail = '<button class="btn btn-info me-1" onclick="showModal(' . $jsonData . ')">Detail</button>';
            $btnEdit = '<a href="' . route('admin.movies.edit', $data['id']) .'" class="btn btn-warning me-1">Edit</a>';
            $btnDelete = '<form action="' . route('admin.movies.delete', $data['id']) .'" method="POST" style="display:inline-block;">'.
                csrf_field().
                method_field('DELETE').
                '<button class="btn btn-danger" type="submit" onclick="return confirm(\'Yakin ingin menghapus data?\')">Delete</button>'.
                '</form>';

            $btnNonAktif = '';
            if ($data->actived == 1) {
                $btnNonAktif = '<form action="' . route('admin.movies.nonaktif', $data['id']) . '" method="POST" style="display:inline-block;margin-left:6px;">'.
                     csrf_field().
                     method_field('PATCH').
                     '<button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm(\'Yakin ingin menonaktifkan film?\')">Non-aktif</button>'.
                     '</form>';
            } else {
                $btnNonAktif = '<form action="' . route('admin.movies.aktif', $data['id']) . '" method="POST" style="display:inline-block;margin-left:6px;">'.
                    csrf_field().
                    method_field('PATCH').
                    '<button class="btn btn-sm btn-outline-success" type="submit" onclick="return confirm(\'Yakin ingin mengaktifkan film?\')">Aktifkan</button>'.
                    '</form>';
            }

            return '<div class="d-flex align-items-center">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        ->rawColumns(['imgposter', 'activedBadge', 'buttons'])
        ->make(true);
}
    
}
