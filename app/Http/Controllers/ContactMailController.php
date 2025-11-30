<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMailRequest;
use App\Mail\CustomerEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactMailController extends Controller
{
    public function sendMailContact(ContactMailRequest $request)
    {

        try {
            $data = $request->validated();
            Mail::send(new CustomerEmail($data));
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "error sanding message" . $e,
            ], 500);
        }
    }
}
