[InternetShortcut]
URL=file:///c%3A/Users/ALMASDAR/Herd/example-app/config/firebase.php

<?php

return [

    'credentials' => env('FIREBASE_CREDENTIALS', storage_path('app/thm1-95526-firebase-adminsdk-fbsvc-31f9b9da62.json')),

    'database' => [
        'url' => env('FIREBASE_DATABASE_URL', 'https://thm1-95526.firebaseio.com'),
    ],

    'storage' => [
        'default_bucket' => env('FIREBASE_STORAGE_BUCKET', 'thm1-95526.appspot.com'),
    ],

];
