<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\User;
use App\Services\PatientService;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    protected PatientService $patientService;

    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }

    public function index(Request $request)
    {

        $patients = User::patients()
            ->search($request->search)
            ->filterByGender($request->gender)
            ->filterPatientByStatus($request->status)
            ->filterByAge($request->age)
            ->orderBy('name', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', [
            'pageTitle' => 'المرضى',
            'hedarTitle' => 'ادارة المرضى',
            'patients' => $patients
        ]);
    }

    public function create()
    {
        return view('patients.create', [
            'pageTitle' => 'patients',
            'hedarTitle' => 'إضافة مريض جديد',
        ]);
    }

    public function store(StorePatientRequest $request)
    {
        try {
            // توجيه البيانات لكلاس الخدمة
            $this->patientService->storePatient($request->validated(), $request->boolean('is_infectious'));
            return redirect()->route('patients.index')->with('success', 'تم الحفظ بنجاح');
        } catch (\Throwable $e) {
            return back()->with('error', 'حدث خطأ أثناء حفظ بيانات المريض: ' . $e->getMessage())->withInput();
        }
    }

    public function show(string $id)
    {
        $patient = User::patients()->findOrFail($id);

        return view('patients.show', [
            'pageTitle' => 'عرض مريض',
            'hedarTitle' => 'بيانات المريض: ' . $patient->name,
            'patient' => $patient,
        ]);
    }

    public function edit(string $id)
    {
        $patient = User::patients()->findOrFail($id);

        return view('patients.edit', [
            'patient' => $patient,
            'pageTitle' => 'تعديل مريض',
            'hedarTitle' => 'تعديل بيانات: ' . $patient->name,
        ]);
    }

    public function update(UpdatePatientRequest $request, string $id)
    {
        try {
            $patient = User::patients()->findOrFail($id);

            // توجيه البيانات لكلاس الخدمة للتعديل
            $this->patientService->updatePatient($patient, $request->validated());

            return redirect()->route('patients.index')->with('success', 'تم تحديث بيانات المريض بنجاح');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        $patient = User::patients()->findOrFail($id);

        // توجيه أمر الحذف للخدمة، واستقبال مصفوفة النتيجة (نجاح/خطأ مع الرسالة)
        $result = $this->patientService->deletePatient($patient);

        return redirect()->back()->with($result['status'], $result['message']);
    }

    public function generatePDF()
    {
        return $this->patientService->generatePDF();
    }
}
