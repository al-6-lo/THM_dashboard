<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewRequest;
use Kreait\Firebase\Factory;
use Exception;


 
class PostController extends Controller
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
            $previous_patientsCollection = $database->collection('previous_patients')->documents(); 

            $previous_patientsData = [];
            foreach ($previous_patientsCollection as $document) {
                if ($document->exists()) {
                    $previous_patientData = $document->data();
                    $previous_patientsData[] = [
                    "doctorName"  => $previous_patientData['doctorName'] ?? 'N/A',
                    "phoneNumber" => $previous_patientData['phoneNumber'] ?? 'N/A',
                    "gender"      => $previous_patientData['gender'] ?? 'N/A',
                    "patientId"   => $previous_patientData['patientId'] ?? 'N/A',
                    "bedNumber"   => $previous_patientData['bedNumber'] ?? 'N/A',
                    "bedName"     => $previous_patientData['bedName'] ?? 'N/A',
                    "age"         => $previous_patientData['age'] ?? 'N/A',
                    "deletedAt"    => $previous_patientData['deletedAt'] ?? 'N/A',
                    "timestamp"   => $previous_patientData['timestamp'] ?? 'N/A'

                    ];
                } 
            }

            return view("page.Posts.index", [
                'previous_patients' => $previous_patientsData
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
        // return view("page.posts.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewRequest $request)
    {
        
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
       
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NewRequest $request, string $id)
    {
     
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $name)
    {
       
    }
}
