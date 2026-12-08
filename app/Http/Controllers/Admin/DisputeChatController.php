<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\DisputeChat;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Helpers\PermissionHelper;

use App\Repositories\Admin\ActionTrailRepositoryInterface;

class DisputeChatController extends Controller
{
    protected $actionTrailRepository;

    public function __construct( ActionTrailRepositoryInterface $actionTrailRepository)
    {    
        $this->actionTrailRepository = $actionTrailRepository;
    }
    /**
     * Get all chats for a dispute.
     */

    public function getChats(Request $request, Dispute $dispute)
    {
        $lastId = $request->input('last_id');
        $tenantId = getTenantId();

        $query = DisputeChat::where('dispute_id', $dispute->id)
            ->where('tenant_id', $tenantId)
            ->with('user')
            ->orderBy('id', 'asc');

        if ($lastId) {
            $query->where('id', '>', $lastId);
        }

        $chats = $query->get();

        return response()->json([
            'success' => true,
            'chats' => $chats->map(function ($chat) {
                return [
                    'id' => $chat->id,
                    'message' => $chat->message,
                    'user_name' => $chat->user->name ?? 'Unknown User',
                    'created_at' => $chat->created_at->format('Y-m-d H:i:s'),
                ];
            }),
        ]);
    }

    /**
     * Store a new chat message.
     */
    public function store(Request $request, Dispute $dispute)
    {
        try {
            if (!PermissionHelper::checkPermission('disputes', 'view')) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

         
            $validated = $request->validate([
                'message' => 'required|string|max:5000',
                'attachments.*' => 'nullable|file|max:10240', // 10MB per file
            ]);

            $user = auth()->user();
            $tenantId = getTenantId();
            $attachments = [];
            
            // Handle file uploads
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    try {
                        $path = $file->store('dispute-chats/' . $dispute->id, 'public');
                        $attachments[] = [
                            'name' => $file->getClientOriginalName(),
                            'path' => $path,
                            'size' => $file->getSize(),
                            'type' => $file->getClientMimeType(),
                        ];
                    } catch (\Exception $e) {
                        Log::error('File upload error', ['error' => $e->getMessage()]);
                    }
                }
            }
            $userType = 'admin';
            if (!$user->isSuperAdmin() && !$user->isAdmin()) {
                $userType = 'staff';
            }
            $chat = DisputeChat::create([
                'tenant_id' => $tenantId,
                'dispute_id' => $dispute->id,
                'user_id' => $user->id,
                'user_type' => $userType,
                'message' => $validated['message'],
                'attachments' => !empty($attachments) ? $attachments : null,
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name' => 'disput_chats',
                'reference_id' => $chat->id,
                'action' => 'add',
                'details' => $chat->toArray(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Chat message sent successfully',
                'chat' => [
                    'id' => $chat->id,
                    'dispute_id' => $chat->dispute_id,
                    'user_id' => $chat->user_id,
                    'user_type' => $chat->user_type,
                    'user_name' => $user->name ?? 'Admin',
                    'user_avatar' => $user->avatar ?? 'A',
                    'message' => $chat->message,
                    'attachments' => $chat->attachments ?? [],
                    'created_at' => $chat->created_at->format('Y-m-d H:i:s'),
                    'edited_at' => null,
                    'is_editable' => true,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Store chat error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to send message'], 500);
        }
    }

    /**
     * Update a chat message.
     */
    public function update(Request $request, DisputeChat $chat)
    {
        try {
            if (auth()->user()->id != $chat->user_id) {
                return response()->json(['error' => 'You can only edit your own messages'], 403);
            }

            // Check if message is still editable (within 30 minutes)
            if ($chat->created_at->addMinutes(30)->isPast()) {
                return response()->json(['error' => 'Message can no longer be edited'], 403);
            }

            $validated = $request->validate([
                'message' => 'required|string|max:5000',
            ]);
            $oldData = $chat->toArray();
            $chat->update([
                'message' => $validated['message'],
                'edited_at' => now(),
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name' => 'disput_chats',
                'reference_id' => $chat->id,
                'action' => 'edit',
                'old_details' => $oldData,
                'details' => $chat->toArray(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Message updated successfully',
                'chat' => [
                    'id' => $chat->id,
                    'message' => $chat->message,
                    'edited_at' => $chat->edited_at->format('Y-m-d H:i:s'),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Update chat error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to update message'], 500);
        }
    }

    /**
     * Delete a chat message.
     */
    public function destroy(DisputeChat $chat)
    {
        try {
            if (auth()->user()->id != $chat->user_id) {
                return response()->json(['error' => 'You can only delete your own messages'], 403);
            }

            // Delete attached files
            if ($chat->attachments) {
                foreach ($chat->attachments as $attachment) {
                    Storage::disk('public')->delete($attachment['path']);
                }
            }
            $oldData = $chat->toArray();

            $chat->delete();
            
            $this->actionTrailRepository->storeActionTrail([
                'table_name' => 'disput_chats',
                'reference_id' => $chat->id,
                'action' => 'delete',
                'old_details' => $oldData,
                'details' => $chat->toArray(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Message deleted successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Delete chat error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to delete message'], 500);
        }
    }

    /**
     * Store chat message from staff/employee side.
     */
    public function storeStaffChat(Request $request, Dispute $dispute)
    {
        try {
            $user = auth()->user();
            $tenantId = getTenantId();
            
            // Verify the employee has access to this dispute
            $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();
            if (!$employee || $dispute->employee_id != $employee->id) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $validated = $request->validate([
                'message' => 'required|string|max:5000',
                'attachments.*' => 'nullable|file|max:10240',
            ]);

            $attachments = [];

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    try {
                        $path = $file->store('dispute-chats/' . $dispute->id, 'public');
                        $attachments[] = [
                            'name' => $file->getClientOriginalName(),
                            'path' => $path,
                            'size' => $file->getSize(),
                            'type' => $file->getClientMimeType(),
                        ];
                    } catch (\Exception $e) {
                        Log::error('File upload error', ['error' => $e->getMessage()]);
                    }
                }
            }

            $chat = DisputeChat::create([
                'tenant_id' => $tenantId,
                'dispute_id' => $dispute->id,
                'user_id' => $user->id,
                'user_type' => 'staff',
                'message' => $validated['message'],
                'attachments' => !empty($attachments) ? $attachments : null,
            ]);

             $this->actionTrailRepository->storeActionTrail([
                'table_name' => 'disput_chats',
                'reference_id' => $chat->id,
                'action' => 'add',
                'details' => $chat->toArray(),
            ]);


            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully',
                'chat' => [
                    'id' => $chat->id,
                    'dispute_id' => $chat->dispute_id,
                    'user_id' => $chat->user_id,
                    'user_type' => $chat->user_type,
                    'user_name' => $employee->full_name,
                    'user_avatar' => $employee->initials,
                    'message' => $chat->message,
                    'attachments' => $chat->attachments ?? [],
                    'created_at' => $chat->created_at->format('Y-m-d H:i:s'),
                    'edited_at' => null,
                    'is_editable' => true,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Store staff chat error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to send message'], 500);
        }
    }

    /**
     * Get chats for staff side.
     */

    public function getStaffChats(Request $request, Dispute $dispute)
    {
        try {
           
            $user = auth()->user();
            $tenantId = getTenantId();
            $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

            if (!$employee || $dispute->employee_id != $employee->id) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized'
                ], 403);
            }

            $lastId = $request->input('last_id', 0);

            $query = DisputeChat::where('dispute_id', $dispute->id)
                ->where('tenant_id', $tenantId)
                ->with('user')
                ->orderBy('id', 'asc');

            // Only fetch new messages after last loaded message
            if ($lastId > 0) {
                $query->where('id', '>', $lastId);
            }

            $chats = $query->get();

            
            return response()->json([
                'success' => true,
                'chats' => $chats->map(function ($chat) {
                    return [
                        'id' => $chat->id,
                        'dispute_id' => $chat->dispute_id,
                        'user_id' => $chat->user_id,
                        'user_type' => $chat->user_type,
                        'user_name' => $chat->user->name ?? 'Unknown User',
                        'message' => $chat->message,
                        'attachments' => $chat->attachments ?? [],
                        'created_at' => $chat->created_at->format('Y-m-d H:i:s'),
                        'edited_at' => $chat->edited_at?->format('Y-m-d H:i:s'),
                        'is_editable' => auth()->id() == $chat->user_id
                            && (
                                !$chat->edited_at ||
                                now()->diffInMinutes($chat->created_at) <= 30
                            ),
                    ];
                }),
                'last_id' => $chats->max('id') ?? $lastId,
            ]);
        } catch (\Exception $e) {
            Log::error('Get staff chats error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Something went wrong'
            ], 500);
        }
    }

    // public function getStaffChats(Dispute $dispute)
    // {
    //     try {
    //         $user = auth()->user();
    //         $employee = Employee::where('phone', $user->mobile)->first();

    //         if (!$employee || $dispute->employee_id != $employee->id) {
    //             return response()->json(['error' => 'Unauthorized'], 403);
    //         }

    //         $chats = DisputeChat::where('dispute_id', $dispute->id)
    //             ->with('user')
    //             ->orderBy('created_at', 'asc')
    //             ->get();

    //         return response()->json([
    //             'success' => true,
    //             'chats' => $chats->map(function ($chat) {
    //                 return [
    //                     'id' => $chat->id,
    //                     'dispute_id' => $chat->dispute_id,
    //                     'user_id' => $chat->user_id,
    //                     'user_type' => $chat->user_type,
    //                     'user_name' => $chat->user_type === 'admin'
    //                         ? ($chat->user->name ?? 'Unknown Admin')
    //                         : ($chat->user->full_name ?? 'Unknown'),
    //                     'user_avatar' => $chat->user_type === 'admin'
    //                         ? ($chat->user->avatar ?? 'A')
    //                         : ($chat->user->initials ?? 'U'),
    //                     'message' => $chat->message,
    //                     'attachments' => $chat->attachments ?? [],
    //                     'created_at' => $chat->created_at->format('Y-m-d H:i:s'),
    //                     'edited_at' => $chat->edited_at?->format('Y-m-d H:i:s'),
    //                     'is_editable' => auth()->user()->id == $chat->user_id &&
    //                                    (!$chat->edited_at || now()->diffInMinutes($chat->created_at) <= 30),
    //                 ];
    //             }),
    //         ]);
    //     } catch (\Exception $e) {
    //         Log::error('Get staff chats error', ['error' => $e->getMessage()]);
    //         return response()->json(['error' => 'Something went wrong'], 500);
    //     }
    // }
}
