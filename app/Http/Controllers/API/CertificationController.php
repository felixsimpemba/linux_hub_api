<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\JsonResponse;

class CertificationController extends Controller
{
    public function index(): JsonResponse
    {
        $certifications = Certification::all(['id', 'name', 'description']);

        return response()->json(['data' => $certifications]);
    }
}
