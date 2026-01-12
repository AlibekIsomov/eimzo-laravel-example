<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SignedDoc;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SignatureController extends Controller
{
    public function store(Request $request)
    {
        $pkcs7 = $request->pkcs7;
        $response = $this->verify($pkcs7);

        $result = $response->json();


        if (isset($result['status']) && $result['status'] == 1) {
            // $signerInfo = $result['subjectInfo'][0] ?? $result['subjectInfo'];

            $doc = new SignedDoc();
            $doc->user_id = auth()->id();
            $doc->pkcs = $pkcs7;
            // $doc->text = $request->original_text; 
            $doc->status = 1;
            // $doc->data = $result;
            $doc->save();

            return response()->json(['success' => true, 'message' => 'Hujjat imzolandi!']);
        }

        return response()->json([
            'success' => false, 
            'reason' => $result['message'] ?? 'Imzo haqiqiy emas',
        'details' => $result
        ], 400);
    }


    public function verify($pkcs7) {

        $tsResponse = Http::withHeaders([
        'X-Real-IP' => request()->ip(),
        'Host'      => 'localhost',
        'Accept'    => 'application/json',
    ])
    ->withBody($pkcs7, 'text/plain')
    ->post('http://localhost:8080/frontend/timestamp/pkcs7');

    $tsData = $tsResponse;
            Log::info($tsData);
    
    if (isset($tsData['pkcs7b64'])) {
        $verifyResponse = Http::withBody($tsData['pkcs7b64'], 'text/plain')->post('http://localhost:8080/backend/pkcs7/verify/attached');
            // dd($verifyResponse);
            Log::info($verifyResponse);
            return $verifyResponse;
        }

        return response()->json(['error' => 'Timestamp olishda xato', 'details' => $tsData]);
    }
}
