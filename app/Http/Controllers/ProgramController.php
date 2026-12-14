<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProgramController extends Controller
{
    /**
     * READ: Menampilkan daftar seluruh program
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->filled('edit')) {
            return redirect()->route('programs.edit', $request->query('edit'));
        }

        $member = Auth::user();

        return view('programs.index', [
            'pageTitle' => 'Daftar Program Latihan - TriGym',
            'metaDescription' => 'Kelola daftar program latihan TriGym yang dimuat langsung dari API program.',
            'metaRobots' => 'noindex, nofollow',
            'header' => 'dashboard',
            'footer' => 'app',
            'script' => 'programs',
            'bodyClass' => 'min-h-screen flex flex-col',
            'member' => $member,
        ]);
    }

    /**
     * FORM: Menampilkan form tambah program baru
     */
    public function create(): View
    {
        $member = Auth::user();

        return view('programs.create', [
            'pageTitle' => 'Tambah Program Latihan - TriGym',
            'metaDescription' => 'Tambahkan program latihan baru beserta deskripsinya ke katalog program TriGym.',
            'metaRobots' => 'noindex, nofollow',
            'header' => 'dashboard',
            'footer' => 'app',
            'bodyClass' => 'min-h-screen flex flex-col',
            'member' => $member,
        ]);
    }

    /**
     * CREATE: Menyimpan program baru ke database
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
        ]);

        Program::create($validated);

        return redirect()->route('programs.index')->with('success', 'Program berhasil ditambahkan.');
    }

    /**
     * FORM EDIT: Menampilkan form edit program
     */
    public function edit(int|string $id): View
    {
        $member = Auth::user();
        $program = Program::findOrFail($id);

        return view('programs.edit', [
            'pageTitle' => 'Edit Program: '.$program->nama.' - TriGym',
            'metaDescription' => 'Perbarui nama dan deskripsi program latihan '.$program->nama.' di TriGym.',
            'metaRobots' => 'noindex, nofollow',
            'header' => 'dashboard',
            'footer' => 'app',
            'bodyClass' => 'min-h-screen flex flex-col',
            'member' => $member,
            'program' => $program,
        ]);
    }

    /**
     * UPDATE: Menyimpan pembaruan program ke database
     */
    public function update(Request $request, int|string $id): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
        ]);

        $program = Program::findOrFail($id);
        $program->update($validated);

        return redirect()->route('programs.index')->with('success', 'Program berhasil diperbarui.');
    }

    /**
     * DELETE: Menghapus program dari database
     */
    public function destroy(int|string $id): RedirectResponse
    {
        $program = Program::findOrFail($id);
        $program->delete();

        return redirect()->route('programs.index')->with('success', 'Program berhasil dihapus.');
    }
}
