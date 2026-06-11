<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComunationRequest;
use App\Http\Requests\UpdateComunationRequest;
use App\Models\Comunation;
use Illuminate\Http\Request;

class ComunationController extends Controller
{

public function index(Request $request)
    {
        $search = $request->input('search');

        $comunations = Comunation::when($search, function ($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                ->orWhere('url', 'like', "%{$search}%");
        })->get();

        return view('comunations.index', [
            'comunations' => $comunations,
            'pageTitle' => 'وسائل التواصل',
            'hedarTitle' => 'إدارة روابط التواصل'
        ]);
    }

    public function create()
    {
        return view('comunations.create', [
            'pageTitle' => 'إضافة رابط',
            'hedarTitle' => 'إضافة وسيلة تواصل جديدة'
        ]);
    }


    public function store(StoreComunationRequest $request)
    {

        Comunation::create($request->validated());
        return redirect()->route('comunations.index')->with('success', 'تمت الإضافة بنجاح');
    }

    public function edit(Comunation $comunation)
    {
        return view('comunations.edit', [
            'comunation' => $comunation,
            'pageTitle' => 'تعديل وسيلة التواصل',
            'hedarTitle' => 'تعديل: ' . $comunation->title
        ]);
    }


    public function update(UpdateComunationRequest $request, Comunation $comunation)
    {

        $comunation->update($request->validated());
        return redirect()->route('comunations.index')->with('success', 'تم التحديث بنجاح');
    }

    public function destroy(Comunation $comunation)
    {
        $comunation->delete();
        return redirect()->route('comunations.index')->with('success', 'تم الحذف بنجاح');
    }
}
