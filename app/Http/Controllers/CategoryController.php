<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    // LISTAR categorias
    public function index()
    {
        if (Auth::user() && Auth::user()->role->name === 'admin') {
            $categories = Category::withCount('notes')->get();
        } else {
            $categories = Category::where('user_id', Auth::id())
                ->withCount('notes')
                ->get();
        }

        $trashCount = Category::onlyTrashed()
            ->where('user_id', Auth::id())
            ->count();

        return view('categories.index', compact('categories', 'trashCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        Category::create([
            'name' => $request->name,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Categoria criada');
    }


    /** 
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        if (Auth::user()->role->name !== 'admin' && $category->user_id !== Auth::id()) {
            abort(403);
        }

        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        if (Auth::user()->role->name !== 'admin' && $category->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = Auth::user()->role->name === 'admin'
            ? Category::all()
            : Category::where('user_id', Auth::id())->get();

        return view('categories.edit', compact('category', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        if (Auth::user()->role->name !== 'admin' && $category->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required'
        ]);

        $category->update($request->only('name'));

        return redirect()->route('categories.index')->with('success', 'Categoria atualizada com sucesso.');
    }

     /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if (Auth::user()->role->name !== 'admin' && $category->user_id !== Auth::id()) {
            abort(403);
        }

        $notesCount = $category->notes()->count();

        // Deletar todas as notas associadas à categoria
        $category->notes()->delete();

        // Deletar a categoria
        $category->delete();

        if ($notesCount > 0) {
            return redirect()->route('categories.index')->with('success', 
                "Categoria apagada com sucesso. $notesCount nota(s) associada(s) também foi(foram) apagada(s).");
        }

        return redirect()->route('categories.index')->with('success', 'Categoria apagada com sucesso.');
    }

    /**
     * Display all trashed categories.
     */
    public function trash(Category $category)
    {
        if (Auth::user()->role->name === 'admin') {
            $categories = Category::onlyTrashed()->get();
        } else {
            $categories = Category::onlyTrashed()
                ->where('user_id', Auth::id())
                ->get();
        }

        $trashCount = $categories->count();

        return view('categories.trash', compact('categories', 'trashCount'));
    }

    /**
     * Restore a trashed category.
     */
    public function restore($id)
    {
        $query = Category::onlyTrashed();

        if (Auth::user()->role->name !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $category = $query->findOrFail($id);
        $category->restore();
        $notesCount = $category->notes()->count();

        if ($notesCount > 0) {
            return redirect()->route('categories.index')->with('success', 
                "Categoria restaurada com sucesso. Agora você pode restaurar as tarefas associadas a esta categoria.");
        }

        return redirect()->route('categories.index')->with('success', 'Categoria restaurada com sucesso.');
    }

    public function forceDelete($id)
    {
        $query = Category::withTrashed();

        if (Auth::user()->role->name !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $category = $query->findOrFail($id);

        $category->forceDelete(); 

         return redirect()
            ->route('categories.trash')
            ->with('danger','Categoria e todas as tarefas associadas foram apagadas permanentemente.');
    }

}
