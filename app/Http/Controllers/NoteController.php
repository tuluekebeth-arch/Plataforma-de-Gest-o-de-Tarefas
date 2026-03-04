<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Category;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        if (Auth::user()->role->name === 'admin') {
            $notes = Note::paginate(5);
            $trashCount = Note::onlyTrashed()->count();
        } else {
            $notes = Note::where('user_id', Auth::id())
                ->paginate(5);
            $trashCount = Note::onlyTrashed()
                ->where('user_id', Auth::id())
                ->count();
        }

        return view('notes.index', compact('notes', 'trashCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Auth::user()->role->name === 'admin'
            ? Category::all()
            : Category::where('user_id', Auth::id())->get();

        return view('notes.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoteRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('notes', 'public');
        }

        if (Auth::user()->role->name !== 'admin') {
            $belongsToUser = Category::where('id', $data['category_id'])
                ->where('user_id', Auth::id())
                ->exists();

            if (! $belongsToUser) {
                abort(403);
            }
        }

        Note::create($data);

        return redirect()->route('notes.index')
            ->with('success', 'Tarefa criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        if (Auth::user()->role->name !== 'admin' && $note->user_id !== Auth::id()) {
            abort(403);
        }

        return view('notes.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        if (Auth::user()->role->name !== 'admin' && $note->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = Auth::user()->role->name === 'admin'
            ? Category::all()
            : Category::where('user_id', Auth::id())->get();

        return view('notes.edit', compact('note', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNoteRequest $request, Note $note): RedirectResponse
    {
        if (Auth::user()->role->name !== 'admin' && $note->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validated();

        if (isset($data['category_id']) && Auth::user()->role->name !== 'admin') {
            $belongsToUser = Category::where('id', $data['category_id'])
                ->where('user_id', Auth::id())
                ->exists();

            if (! $belongsToUser) {
                abort(403);
            }
        }

        // Se o usuario enviou uma nova imagem
        if ($request->hasFile('image')) {

            // Apagar a imagem antiga (se existir)
            if ($note->image && Storage::disk('public')->exists($note->image)) {
                Storage::disk('public')->delete($note->image);
            }

            // Guardar a nova imagem
            $data['image'] = $request->file('image')->store('notes', 'public');
        }

        $note->update($data);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Tarefa atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        if (Auth::user()->role->name !== 'admin' && $note->user_id !== Auth::id()) {
            abort(403);
        }

        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('success', 'Tarefa enviada para a lixeira.');
    }

    /**
     * Display all trashed notes.
     */
    public function trash(Note $note)
    {
        if (Auth::user()->role->name === 'admin') {
            $notes = Note::onlyTrashed()->get();
        } else {
            $notes = Note::onlyTrashed()
                ->where('user_id', Auth::id())
                ->get();
        }

        $trashCount = $notes->count();

        return view('notes.trash', compact('notes', 'trashCount'));
    }

    /**
     * Restore a trashed note.
     */
    public function restore($id)
    {
        $query = Note::withTrashed();

        if (Auth::user()->role->name !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $note = $query->findOrFail($id);

        // Buscar a categoria, mesmo que esteja no lixo
        $category = Category::withTrashed()->find($note->category_id);

        if ($category && $category->trashed()) {
            return redirect()
                ->back()
                ->with('warning', 'Nao e possivel restaurar esta tarefa porque a categoria ainda esta no lixo. Restaure a categoria primeiro.');
        }

        $note->restore();

        return redirect()->back()->with('success', 'Tarefa restaurada com sucesso.');
    }

    public function forceDelete($id)
    {
        $query = Note::onlyTrashed();

        if (Auth::user()->role->name !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $note = $query->findOrFail($id);

        $note->forceDelete();

        return redirect()
            ->route('notes.trash')
            ->with('success', 'Tarefa apagada definitivamente.');
    }
}
