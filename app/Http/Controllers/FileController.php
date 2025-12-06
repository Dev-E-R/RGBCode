<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FileController extends Controller
{

    public function createFile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'extension' => 'required|string|max:20',
            'content' => 'nullable|string',
        ]);

        $extension = $request->input('extension');
        
        // Remove leading dot if present (e.g., ".php" becomes "php")
        $extension = ltrim($extension, '.');

        $file = new File();
        $file->name = $request->input('name');
        $file->extension = $extension;
        $file->content = $request->input('content', '');
        $file->user_id = Auth::id();
        $file->save();

        return redirect()->route('file.editor', ['id' => $file->id]);
    }
    /**
     * Update the file content
     */
    public function updateContent(Request $request, $id)
    {
        try {
            $request->validate([
                'content' => 'required|string',
            ]);

            $file = File::findOrFail($id);

            // Check if user is the owner or a collaborator
            $user = Auth::user();
            if ($file->user_id !== $user->id && !$file->collaborators->contains($user->id)) {
                \Log::warning('Usuario sin permisos intentó editar archivo', [
                    'user_id' => $user->id,
                    'file_id' => $file->id,
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para editar este archivo'
                ], 403);
            }

            $file->content = $request->input('content');
            $file->save();

            \Log::info('📝 Archivo actualizado', [
                'file_id' => $file->id,
                'user_id' => $user->id,
                'content_length' => strlen($file->content),
                'updated_at' => $file->updated_at->toDateTimeString()
            ]);

            // Ya no necesitamos broadcast de Laravel Echo
            // La sincronización se hace directamente desde el frontend al WebSocket
            
            return response()->json([
                'success' => true,
                'message' => 'Archivo guardado exitosamente',
                'updated_at' => $file->updated_at->toDateTimeString()
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('❌ Error de validación al guardar archivo', [
                'errors' => $e->errors()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::error('❌ Archivo no encontrado', [
                'file_id' => $id
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Archivo no encontrado'
            ], 404);
            
        } catch (\Exception $e) {
            \Log::error('❌ Error inesperado al guardar archivo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    /**
     * Get the current content of the file
     */
    public function getContent($id)
    {
        $file = File::findOrFail($id);

        // Check if user is the owner or a collaborator
        $user = Auth::user();
        if ($file->user_id !== $user->id && !$file->collaborators->contains($user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para ver este archivo'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'content' => $file->content,
            'updated_at' => $file->updated_at->toDateTimeString()
        ]);
    }

    /**
     * Get all collaborators of a file
     */
    public function getCollaborators($id)
    {
        $file = File::findOrFail($id);
        
        // Check if user is the owner
        $user = Auth::user();
        if ($file->user_id !== $user->id && !$file->collaborators->contains($user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para ver los colaboradores'
            ], 403);
        }

        $collaborators = $file->collaborators->map(function ($collaborator) {
            return [
                'id' => $collaborator->id,
                'name' => $collaborator->name,
                'email' => $collaborator->email,
            ];
        });

        return response()->json([
            'success' => true,
            'collaborators' => $collaborators,
            'owner' => [
                'id' => $file->creator->id,
                'name' => $file->creator->name,
                'email' => $file->creator->email,
            ]
        ]);
    }

    /**
     * Add a collaborator to the file
     */
    public function addCollaborator(Request $request, $id)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $file = File::findOrFail($id);
        
        // Only the owner can add collaborators
        $user = Auth::user();
        if ($file->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Solo el propietario puede agregar colaboradores'
            ], 403);
        }

        // Find the user to add
        $collaborator = \App\Models\User::where('email', $request->email)->first();

        // Check if user is trying to add themselves
        if ($collaborator->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes agregarte a ti mismo como colaborador'
            ], 400);
        }

        // Check if already a collaborator
        if ($file->collaborators->contains($collaborator->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Este usuario ya es colaborador'
            ], 400);
        }

        // Add collaborator
        $file->collaborators()->attach($collaborator->id);

        return response()->json([
            'success' => true,
            'message' => 'Colaborador agregado exitosamente',
            'collaborator' => [
                'id' => $collaborator->id,
                'name' => $collaborator->name,
                'email' => $collaborator->email,
            ]
        ]);
    }

    /**
     * Remove a collaborator from the file
     */
    public function removeCollaborator(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $file = File::findOrFail($id);
        
        // Only the owner can remove collaborators
        $user = Auth::user();
        if ($file->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Solo el propietario puede remover colaboradores'
            ], 403);
        }

        $file->collaborators()->detach($request->user_id);

        return response()->json([
            'success' => true,
            'message' => 'Colaborador removido exitosamente'
        ]);
    }

    /**
     * Get files where the user is a collaborator
     */
    public function getCollaborations()
    {
        $user = Auth::user();
        
        // Get files where user is a collaborator (not owner)
        $collaborationFiles = $user->collaboratingFiles()
            ->with('creator')
            ->orderBy('updated_at', 'desc')
            ->get();
        
        return view('user.collaborations', compact('collaborationFiles'));
    }
}
