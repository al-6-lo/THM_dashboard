<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Kreait\Firebase\Factory;
use Exception;
use Illuminate\Http\Request;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Auth;


class UserController extends Controller 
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
            $usersCollection = $database->collection('users')->documents(); 

            $usersData = [];
            foreach ($usersCollection as $document) {
                if ($document->exists()) {
                    $userData = $document->data();
                    $usersData[] = [
                        'id' => $document->id() ?? uniqid(),  // إذا لم يكن هناك id، يتم إنشاء واحد عشوائي
                        'Email' => $userData['Email'] ?? 'N/A',
                        'Name' => $userData['Name'] ?? 'N/A',
                        'Role' => $userData['Role'] ?? 'N/A',
                        'Password' => $userData['Password'] ?? 'N/A',

                    ];
                } 
            }

            return view("page.user.index", [
                'users' => $usersData
            ]);

        } catch (Exception $e) {  
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function create()
    {
        return view('page.user.create');  
    }

    // /**
    //  * Store a newly created resource in storage.
    //  */

    
    public function store(Request $request)
    {
         // التحقق من الصلاحيات (للمشرفين فقط)
    // if (auth()->user()->Role !== 'Admin') {
    //     return back()->with('error', ' صلاحيات غير كافية!');

        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
            'name' => 'required|string|max:255',
            'role' => 'required|in:admin,doctor' // تبقى المدخلات صغيرة للتسهيل
        ]);
    
        try {
            // 1. الإنشاء في Firebase Auth
            $auth = app('firebase.auth');
            $user = $auth->createUser([
                'email' => $validated['email'],
                'password' => $validated['password'],
                'displayName' => $validated['name']
            ]);
    
            // 2. تحويل الدور لحروف كبيرة قبل الإضافة لـ Firestore
            $roleFormatted = ucfirst($validated['role']); // تحويل أول حرف كبير
            
            // 3. الإضافة إلى Firestore
            $firestore = app('firebase.firestore');
            $database = $firestore->database();
            
            $database->collection('users')
                ->document($user->uid)
                ->set([
                    'Email' => $validated['email'],
                    'Name' => $validated['name'],
                    'Role' => $roleFormatted, // هنا نستخدم القيمة المعدلة

                ]);
    
            return back()->with('success', '  Added Successfully');
    
        } catch (\Throwable $th) {
            if (isset($user) && $user->uid) {
                $auth->deleteUser($user->uid);
            }
            
            return back()->with('error', 'فشل الإضافة: '.$th->getMessage());
        }
    }
    // /**
    //  * Display the specified resource.
    //  */

    // public function show(string $id)
    // {
       
    // }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
   public function edit($id)
{
    try {
        $firestore = app('firebase.firestore')->database();
        $document = $firestore->collection('users')->document($id);
        $snapshot = $document->snapshot();

        if (!$snapshot->exists()) {
            throw new \Exception('المستخدم غير موجود مع id: ' . $id);
        }

        $user = $snapshot->data();
        $user['id'] = $id; // إضافة المعرف للبيانات

        return view('page.user.edit', compact('user')); // تأكد من المسار الصحيح
    } catch (\Exception $e) {
        \Log::error('Edit Error: ' . $e->getMessage());
        return redirect()->route('user.index')->with('error', 'حدث خطأ: ' . $e->getMessage());
    }
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'Email' => 'required|email',
            'Password' => 'nullable|min:6', // كلمة المرور اختيارية
            'Name' => 'required|string|max:255',
            'Role' => 'required|in:admin,doctor'
        ]);
    
        try {
            $auth = app('firebase.auth');
            $firestore = app('firebase.firestore')->database();
    
            // 🔹 جلب الوثيقة من Firestore
            $documentRef = $firestore->collection('users')->document($id);
            $snapshot = $documentRef->snapshot();
    
            if (!$snapshot->exists()) {
                return back()->with('error', 'المستخدم غير موجود!');
            }
    
            // 🔹 تحديث البيانات في Firestore
            $updateData = [
                ['path' => 'Email', 'value' => $validated['Email']],
                ['path' => 'Name', 'value' => $validated['Name']],
                ['path' => 'Role', 'value' => $validated['Role']],
                ['path' => 'updatedAt', 'value' => new \DateTime()]
            ];
            $documentRef->update($updateData);
    
            // 🔹 تحديث كلمة المرور في Firebase Authentication إذا تم إدخالها
            if (!empty($validated['Password'])) {
                $auth->updateUser($id, [
                    'password' => $validated['Password']
                ]);
            }
    
            return redirect()->route('user.edit', $id)->with('success', ' Updated Successfully');
        
        } catch (\Exception $e) {
            \Log::error('Update failed: ' . $e->getMessage());
            return back()->with('error', 'فشل التحديث: ' . $e->getMessage())->withInput();
        }
    }
    
    // /**
    //  * Remove the specified resource from storage.
    //  */ 
    
    public function destroy($id)  // الأفضل استخدام UID بدلاً من الإيميل
    {
        try {
            // حذف من Firebase Authentication
            $auth = app('firebase.auth');
            $auth->deleteUser($id);
    
            // حذف من Firestore
            $firestore = app('firebase.firestore')->database();
            $document = $firestore->collection('users')->document($id);
            
            if ($document->snapshot()->exists()) {
                $document->delete();
            }
    
            return redirect()->route('user.index')->with('success', 'User Deleted Successfully');
    
        } catch (UserNotFound $e) {
            return back()->with('error', 'المستخدم غير موجود!');
    
        } catch (AuthException $e) {
            return back()->with('error', 'خطأ في المصادقة: ' . $e->getMessage());
    
        } catch (\Exception $e) {
            return back()->with('error', 'خطأ غير متوقع: ' . $e->getMessage());
        }
    }
}