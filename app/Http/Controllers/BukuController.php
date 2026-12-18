<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BukuController extends Controller
{
    public function index(): View
    {
        return view('buku.index', [
            'bukuList' => Buku::with('genre')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('buku.create', [
            'genreList' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $gambarCoverPath = $request->file('gambar_cover')->store('buku/cover', 'public');

        if (! is_string($gambarCoverPath)) {
            return back()->withErrors(['gambar_cover' => 'Cover buku gagal disimpan.'])->withInput();
        }

        $data['gambar_cover'] = $gambarCoverPath;

        try {
            Buku::create($data);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($gambarCoverPath);

            throw $exception;
        }

        return redirect()->route('buku');
    }

    public function edit(Buku $buku): View
    {
        return view('buku.edit', [
            'buku' => $buku,
            'genreList' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $storage = Storage::disk('public');
        $oldGambarCoverPath = $buku->gambar_cover;
        $newGambarCoverPath = null;

        if ($request->hasFile('gambar_cover')) {
            $newGambarCoverPath = $request->file('gambar_cover')->store('buku/cover', 'public');

            if (! is_string($newGambarCoverPath)) {
                return back()->withErrors(['gambar_cover' => 'Cover buku gagal disimpan.'])->withInput();
            }

            $data['gambar_cover'] = $newGambarCoverPath;
        } else {
            unset($data['gambar_cover']);
        }

        try {
            $buku->update($data);
        } catch (Throwable $exception) {
            if ($newGambarCoverPath !== null) {
                $storage->delete($newGambarCoverPath);
            }

            throw $exception;
        }

        if ($newGambarCoverPath !== null && $oldGambarCoverPath !== null && $oldGambarCoverPath !== '') {
            $storage->delete($oldGambarCoverPath);
        }

        return redirect()->route('buku');
    }

    public function buku(): View
    {
        return $this->index();
    }

    public function downloadCover(Buku $buku): StreamedResponse
    {
        $storage = Storage::disk('public');

        abort_unless(
            $buku->gambar_cover !== null
                && $buku->gambar_cover !== ''
                && $storage->exists($buku->gambar_cover),
            404,
        );

        $filename = Str::slug($buku->judul) ?: 'buku-'.$buku->id;
        $extension = pathinfo($buku->gambar_cover, PATHINFO_EXTENSION);
        $downloadName = $extension === '' ? $filename : $filename.'.'.$extension;

        return $storage->download($buku->gambar_cover, $downloadName);
    }
}
