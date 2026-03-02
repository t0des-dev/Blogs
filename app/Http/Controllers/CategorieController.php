<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
     public function index(Request $request)
        

    {
        $search = $request->search;
        $sortField = $request->sort ??'created_at';
        $sortDirection = $request->direction ?? 'desc';

        $categories = Categorie::when($search, function ($query) use ($search) {
        $query->where('name', 'like', "%{$search}%");
    })
        ->OrderBy($sortField , $sortDirection)
        ->paginate(3)
        ->withQueryString();
        return view('categories.index', compact(  
        'categories',
        'search',
        'sortField',
        'sortDirection'
        
        ));
        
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
    public function store(Request $request)
    {
        $request->validate([
            'name'=> 'required|min:3',
            'description'=> 'required|min:10'

        ]);
        Categorie::create($request->all());
        return redirect()->route('categories.index')->with('success','Cat is Add');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categorie $category)
    {
        return view('categories.edit', compact('category'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categorie $category)
    {
        $request->validate([
            'name'=>'required|min:3',
            'description'=>'required|min:10'

        ]);
        $category->update($request->all());

        return redirect()->route('categories.index')->with('success', 'تم تحديث الرسالة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $category)
    {
        $category->delete();
         return redirect()->route('categories.index')->with('success', 'تم حذف الرسالة بنجاح');
    }
}
