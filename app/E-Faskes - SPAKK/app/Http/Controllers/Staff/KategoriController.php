<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

/**
 * Category list for Admin and Petugas. Only an Admin adds, edits or deletes categories.
 * The routes already keep a Petugas to the list; every other method checks the role as well.
 */
class KategoriController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $tabel = DataTables::of(Kategori::withCount('alat'))->addIndexColumn();

            if (Auth::user()->isAdmin()) {
                $tabel->addColumn('aksi', fn ($row) => view('partials.aksi', [
                    'editUrl'   => route('admin.kategori.edit', $row->id),
                    'deleteUrl' => route('admin.kategori.destroy', $row->id),
                ])->render())->rawColumns(['aksi']);
            }

            return $tabel->make(true);
        }

        return view('staff.kategori.index');
    }

    public function create()
    {
        $this->hanyaAdmin();

        return view('admin.kategori.form', ['kategori' => new Kategori()]);
    }

    public function store(Request $request)
    {
        $this->hanyaAdmin();

        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:64', 'unique:kategori,nama_kategori'],
        ]);

        Kategori::create($data);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        $this->hanyaAdmin();

        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $this->hanyaAdmin();

        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:64', 'unique:kategori,nama_kategori,'.$kategori->id],
        ]);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $this->hanyaAdmin();

        if ($kategori->alat()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki alat kesehatan.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    private function hanyaAdmin(): void
    {
        abort_unless(Auth::user()->isAdmin(), 403);
    }
}
