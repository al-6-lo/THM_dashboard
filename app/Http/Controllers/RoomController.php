<?php

namespace App\Http\Controllers;
 

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Kreait\Firebase\Factory;
use Exception;



 
class RoomController extends Controller
{
    public function index()
    {
        try {
            $path = base_path('thm1-95526-firebase-adminsdk-fbsvc-31f9b9da62.json');
    
            if (!file_exists($path)) {
                throw new Exception('Firebase configuration file not found.');
            }
    
            $factory = (new Factory)
                ->withServiceAccount($path)
                ->createFirestore();
    
            $database = $factory->database();
    
            // 🔹 جلب بيانات الأسرّة من Firestore
            $bedsCollection = $database->collection('beds')->documents();
            $bedsData = [];
            foreach ($bedsCollection as $document) {
                if ($document->exists()) {
                    $bedData = $document->data();
                    $bedsData[] = [
                        "doctorName"  => $bedData['doctorName'] ?? 'N/A',
                        "phoneNumber" => $bedData['phoneNumber'] ?? 'N/A',
                        "gender"      => $bedData['gender'] ?? 'N/A',
                        "patientId"   => $bedData['patientId'] ?? 'N/A',
                        "bedNumber"   => $bedData['bedNumber'] ?? 'N/A',
                        "bedName"     => $bedData['bedName'] ?? 'N/A',
                        "age"         => $bedData['age'] ?? 'N/A',
                        "timestamp"   => $bedData['timestamp'] ?? 'N/A'
                    ];
                }
            }
    
            // 🔹 جلب أسماء الأطباء من كولكشن "users"
            $usersCollection = $database->collection('users')->documents();
            $doctors = [];
    
            foreach ($usersCollection as $user) {
                $userData = $user->data();
                if (isset($userData['Role']) && $userData['Role'] === 'Doctor') {
                    $doctors[] = $userData['Name']; // استخراج اسم الطبيب
                }
            }
    
            return view("page.rooms.index", [
                'beds' => $bedsData,
                'doctors' => $doctors // تم تمرير الأطباء للـ View
            ]);
    
        } catch (Exception $e) {  
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       
        return view("page.Course.create");
    }

    /**
     * Store a newly created resource in storage.
     */ 


     public function store(Request $request)
{
    try {
      
        // إعداد الاتصال مع Firebase
        $path = base_path('thm1-95526-firebase-adminsdk-fbsvc-31f9b9da62.json');
    
        if (!file_exists($path)) {
            throw new Exception('Firebase configuration file not found.');
        }
        
        $factory = (new Factory)
            ->withServiceAccount($path)
            ->createFirestore();
        
        $database = $factory->database();
    
        // 🔹 التحقق إذا كان السرير موجودًا بالفعل في قاعدة البيانات
        $existingBed = $database->collection('beds')
            ->where('bedNumber', '=', $request->bedNumber)
            ->limit(1)
            ->documents();

        // إذا كان السرير مكررًا، إرجاع رسالة تحذير
        if (!$existingBed->isEmpty()) {
            return redirect()->route('rooms.index')
                ->withInput()  // إرجاع البيانات المدخلة مع الرسالة
                ->with('error', 'Bed number already exists!');
        }

        // 🔹 الحصول على العداد من Firestore
$counterDoc = $database->collection('settings')->document('counter');
$counterSnapshot = $counterDoc->snapshot();

// التحقق مما إذا كان العداد موجودًا
$counter = $counterSnapshot->exists() ? $counterSnapshot->get('patientId') : 0;  // تعيين القيمة إذا كانت موجودة أو البدء من 0

// توليد patientId بناءً على العداد
$newPatientId = $counter + 1;  // إضافة واحد إلى العداد الحالي

// 🔹 إضافة السرير الجديد
$newBed = [
    'bedNumber'   => $request->bedNumber,
    'bedName'     => $request->bedName,
    'age'         => (int)$request->age,
    'gender'      => $request->gender,
    'phoneNumber' => $request->phoneNumber,
    'doctorName'  => $request->doctorName,
    'patientId'   => $newPatientId,  // استخدام patientId الجديد
    'timestamp'   => now()
];

// إضافة السرير إلى Firestore
$database->collection('beds')->add($newBed);

// تحديث العداد في Firestore ليصبح الرقم الجديد
$counterDoc->update([
    ['path' => 'patientId', 'value' => $newPatientId]  // تحديث الحقل patientId بالقيمة الجديدة
]);
        // إعادة التوجيه مع الرسالة
        return redirect()->route('rooms.index')->with('success', 'Bed added successfully!');
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

     
     
     

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit($patientId)
    {
        try {
            $firestore = app('firebase.firestore')->database();
            $collection = $firestore->collection('beds');
    
            // البحث باستخدام patientId كنص
            $query = $collection->where('patientId', '=', (string)$patientId);
            $documents = $query->documents();
    
            // إذا لم يتم العثور على نتائج، جرب البحث كرقم
            if ($documents->isEmpty()) {
                $query = $collection->where('patientId', '=', (int)$patientId);
                $documents = $query->documents();
            }
    
            // التحقق مجددًا بعد البحث
            if ($documents->isEmpty()) {
                throw new \Exception('السرير غير موجود مع patientId: ' . $patientId);
            }
    
            // جلب بيانات المريض
            $document = $documents->rows()[0];
            $bed = $document->data();
    
            return view('page.rooms.edit', compact('bed'));
        } catch (\Exception $e) {
            \Log::error('Error in edit: ' . $e->getMessage());
            return redirect()->route('rooms.index')->with('error', 'حدث خطأ أثناء جلب البيانات: ' . $e->getMessage());
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $patientId)
    {
        // التحقق من البيانات
        $validated = $request->validate([
            'bedNumber' => 'required',
            'bedName' => 'required',
            'age' => 'required|integer',
            'gender' => 'required',
            'phoneNumber' => 'required',
            'doctorName' => 'required'
        ]);
    
        try {
            $firestore = app('firebase.firestore')->database();
            $collection = $firestore->collection('beds');
    
            // البحث بكل الاحتمالات
            $query = $collection->where('patientId', '=', (string)$patientId);
            $documents = $query->documents();
    
            if ($documents->isEmpty()) {
                $query = $collection->where('patientId', '=', (int)$patientId);
                $documents = $query->documents();
            }
    
            if ($documents->isEmpty()) {
                \Log::error('Bed not found', ['patientId' => $patientId]);
                return back()->with('error', 'السرير غير موجود!')->withInput();
            }
    
            $document = $documents->rows()[0];
            
            // تسجيل البيانات قبل التحديث
            \Log::info('Updating bed with data:', $validated);
    
            // التحديث مع انتظار الاكتمال
            $document->reference()->update([
                ['path' => 'bedNumber', 'value' => $validated['bedNumber']],
                ['path' => 'bedName', 'value' => $validated['bedName']],
                ['path' => 'age', 'value' => (int)$validated['age']],
                ['path' => 'gender', 'value' => $validated['gender']],
                ['path' => 'phoneNumber', 'value' => $validated['phoneNumber']],
                ['path' => 'doctorName', 'value' => $validated['doctorName']],
                ['path' => 'timestamp', 'value' => new \DateTime()]
            ]);
    
            // إعادة جلب البيانات للتأكد من التحديث
            $updatedDoc = $document->reference()->snapshot();
            \Log::info('Updated document:', ['data' => $updatedDoc->data()]);
    
            return redirect()->route('rooms.edit', $patientId)
                   ->with('success', 'تم التحديث بنجاح!');
    
        } catch (\Exception $e) {
            \Log::error('Update failed: ' . $e->getMessage());
            return back()->with('error', 'فشل التحديث: ' . $e->getMessage())->withInput();
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($patientId)
    {
        try {
            $firestore = app('firebase.firestore')->database();
            $collection = $firestore->collection('beds');
    
            // تحسين البحث ليشمل التحقق من النوع
            $query = $collection->where('patientId', '=', (string)$patientId);
            $documents = $query->documents();
    
            if ($documents->isEmpty()) {
                // تحقق بديلة إذا فشل البحث الأول
                $allBeds = $collection->documents();
                $found = false;
    
                foreach ($allBeds as $doc) {
                    $data = $doc->data();
                    if (($data['patientId'] ?? '') == (string)$patientId) {
                        $found = true;
                        // نقل إلى المرضى السابقين
                        $firestore->collection('previous_patients')
                                ->add($data);
                        
                        // حذف المستند
                        $doc->reference()->delete();
                        break;
                    }
                }
    
                if (!$found) {
                    throw new \Exception('السرير غير موجود مع patientId: '.$patientId);
                }
            } else {
                // المعالجة الأصلية إذا وجد المستند
                $document = $documents->rows()[0];
                $firestore->collection('previous_patients') 
                        ->add($document->data());
                $document->reference()->delete();
            }
    
            return redirect()->route('rooms.index')
                           ->with('success', 'Bed Deleted Successfully  ');
    
        } catch (\Exception $e) {
            \Log::error('Error in destroy: '.$e->getMessage());
            return redirect()->route('rooms.index')
                           ->with('error', 'فشل في العملية: '.$e->getMessage());
        }
    }}