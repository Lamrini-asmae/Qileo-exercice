<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreBeneficiaryRequest;
use App\Models\Beneficiary;

class BeneficiaryController extends Controller
{
    public function store(StoreBeneficiaryRequest $request)
    {
       try {
        $beneficiary = Beneficiary::create($request->validated());

            return response()->json([
                'success' => true,
                'beneficiary' => $beneficiary
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Server error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
