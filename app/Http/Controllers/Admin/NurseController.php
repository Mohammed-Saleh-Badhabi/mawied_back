<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNurseRequest;
use App\Http\Requests\UpdateNurseRequest;
use App\Models\User;
use App\Services\NurseService;
use Illuminate\Http\Request;

class NurseController extends Controller
{
    protected NurseService $nurseService;


    public function __construct(NurseService $nurseService)
    {
        $this->nurseService = $nurseService;
    }

    public function index(Request $request)
    {

        $nurses = User::nurses()
            ->search($request->search)
            ->filterByStatus($request->status)
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('nurses.index', [
            'pageTitle' => 'الممرضين',
            'hedarTitle' => 'ادارة الممرضين',
            'nurses' => $nurses
        ]);
    }

    public function create()
    {
        return view('nurses.create', [
            'pageTitle' => 'إضافة ممرض',
            'hedarTitle' => 'إضافة ممرض جديد'
        ]);
    }

    public function store(StoreNurseRequest $request)
    {

        $this->nurseService->storeNurse($request->validated());

        return redirect()->route('nurses.index')->with('success', 'تم الحفظ بنجاح!');
    }

    public function edit(string $id)
    {
        $nurse = User::nurses()->findOrFail($id);

        return view('nurses.edit', [
            'nurse'      => $nurse,
            'pageTitle'  => 'تعديل بيانات ممرض',
            'hedarTitle' => 'تعديل بيانات: ' . $nurse->name,
        ]);
    }

    public function update(UpdateNurseRequest $request, string $id)
    {
        $nurse = User::nurses()->findOrFail($id);

        $nurse->update($request->validated());

        return redirect()->route('nurses.index')->with('success', 'تم التحديث بنجاح');
    }

    public function destroy(int $id)
    {
        $nurse = User::nurses()->findOrFail($id);


        $isDeleted = $this->nurseService->deleteNurse($nurse);

        if (!$isDeleted) {
            return redirect()->route('nurses.index')->with('error', 'لا يمكن حذف الممرض لأنه مرتبط بمواعيد.');
        }

        return redirect()->route('nurses.index')->with('success', 'تم حذف الممرض بنجاح');
    }

    public function exportPDF()
    {

        return $this->nurseService->generatePdf();
    }
}
