<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class WebSocketController extends Controller
{
    /**
     * Validate WebSocket connection
     * Called by the Node.js WebSocket server to authenticate users
     */
    public function validateConnection(Request $request)
    {
        try {
            Log::info('WebSocket validation request', [
                'ip' => $request->ip(),
                'data' => $request->all()
            ]);
            
            $fileId = $request->input('fileId');
            $userId = $request->input('userId');
            $token = $request->input('token');
            
            // Validate required fields
            if (!$fileId || !$userId) {
                Log::warning('WebSocket validation failed: missing fields');
                return response()->json([
                    'valid' => false,
                    'message' => 'Missing required fields'
                ], 400);
            }
            
            // Find the file
            $file = File::find($fileId);
            if (!$file) {
                Log::warning('WebSocket validation failed: file not found', ['fileId' => $fileId]);
                return response()->json([
                    'valid' => false,
                    'message' => 'File not found'
                ], 404);
            }
            
            // Check if user has access to this file
            $hasAccess = $this->userHasAccessToFile($userId, $fileId);
            
            if (!$hasAccess) {
                Log::warning('WebSocket validation failed: no access', [
                    'userId' => $userId,
                    'fileId' => $fileId
                ]);
                return response()->json([
                    'valid' => false,
                    'message' => 'User does not have access to this file'
                ], 403);
            }
            
            // Get user info
            $user = \App\Models\User::find($userId);
            if (!$user) {
                Log::warning('WebSocket validation failed: user not found', ['userId' => $userId]);
                return response()->json([
                    'valid' => false,
                    'message' => 'User not found'
                ], 404);
            }
            
            Log::info('WebSocket validation successful', [
                'userId' => $userId,
                'userName' => $user->name,
                'fileId' => $fileId
            ]);
            
            return response()->json([
                'valid' => true,
                'userName' => $user->name,
                'userEmail' => $user->email
            ]);
            
        } catch (\Exception $e) {
            Log::error('WebSocket validation error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'valid' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }
    
    /**
     * Check if user has access to a file
     */
    private function userHasAccessToFile($userId, $fileId)
    {
        $file = File::find($fileId);
        
        if (!$file) {
            return false;
        }
        
        // Owner has access
        if ($file->user_id == $userId) {
            return true;
        }
        
        // Check if user is a collaborator
        $isCollaborator = DB::table('file_collaborators')
            ->where('file_id', $fileId)
            ->where('user_id', $userId)
            ->exists();
        
        return $isCollaborator;
    }
}
