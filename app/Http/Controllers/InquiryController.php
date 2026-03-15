<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'message' => 'required|string',
        ]);

        Inquiry::create($validated);

        return response()->json(['message' => 'Inquiry sent successfully!']);
    }
}
