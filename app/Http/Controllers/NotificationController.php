<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NotificationModel;
use Illuminate\Support\Facades\DB; // Don't forget to import DB facade
use Illuminate\Support\Facades\Validator; // Good practice for validation


class NotificationController extends Controller
{
     public function device_token(Request $request)
    {
        // 1. Validate the incoming request data
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id', // Assuming 'users' table and 'id' column
            'device_token' => 'required|string|max:255|unique:device_tokens,device_token', // Ensure token is unique
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422); // Unprocessable Entity
        }

        try {
            // 2. Save the token to the database
            // Using DB facade's insert method
            $saved = DB::table('device_tokens')->insert([
                'user_id' => $request->user_id,
                'device_token' => $request->device_token,
                'created_at' => now(), // Add timestamps if your table has them
                'updated_at' => now(), // Add timestamps
            ]);

            if ($saved) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Device token saved successfully.',
                ], 201); // Created
            } else {
                // This might happen if there's an issue with the DB driver or connection
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to save device token.',
                ], 500); // Internal Server Error
            }

        } catch (\Exception $e) {
            // Catch any exceptions during the database operation
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while saving the device token.',
                'error_details' => $e->getMessage(), // For debugging, remove in production
            ], 500); // Internal Server Error
        }
    }
}
