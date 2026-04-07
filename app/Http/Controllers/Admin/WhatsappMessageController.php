<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\WhatsappMessage;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\GlobalSetting\app\Models\WhatsappTemplate;

class WhatsappMessageController extends Controller
{
    use RedirectHelperTrait;

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        checkAdminHasPermissionAndThrowException('member.list');
        
        try {
            $whatsappMessages = WhatsappMessage::with(['whatsappTemplate', 'creator'])
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } catch (\Exception $e) {
            Log::error("Error loading WhatsApp messages: " . $e->getMessage());
            $whatsappMessages = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15, 1);
        }

        return view('admin.pages.whatsapp-messages.index', compact('whatsappMessages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        checkAdminHasPermissionAndThrowException('member.create');
        
        try {
            $members = Member::with('user')
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            Log::error("Error loading members: " . $e->getMessage());
            $members = collect([]);
        }

        try {
            $whatsappTemplates = WhatsappTemplate::orderBy('name', 'asc')->get();
        } catch (\Exception $e) {
            Log::error("Error loading WhatsApp templates: " . $e->getMessage());
            $whatsappTemplates = collect([]);
        }

        return view('admin.pages.whatsapp-messages.create', compact('members', 'whatsappTemplates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        checkAdminHasPermissionAndThrowException('member.store');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'user_selection_type' => 'required|in:all,new,custom,near_to_expire',
            'selected_user_ids' => 'required_if:user_selection_type,custom|array',
            'selected_user_ids.*' => 'exists:members,id',
            'whatsapp_template_id' => 'required_without:message|nullable|exists:whatsapp_templates,id',
            'message' => 'required_without:whatsapp_template_id|nullable|string',
            'number_of_messages' => 'required|integer|min:1|max:100',
            'days_before_expiry' => 'nullable|integer|min:0|max:365',
            'notes' => 'nullable|string|max:1000',
        ], [
            'name.required' => __('Campaign name is required'),
            'user_selection_type.required' => __('User selection type is required'),
            'selected_user_ids.required_if' => __('Please select at least one user'),
            'whatsapp_template_id.required_without' => __('WhatsApp template or custom message is required'),
            'message.required_without' => __('Custom message or WhatsApp template is required'),
            'whatsapp_template_id.exists' => __('Selected template does not exist'),
            'number_of_messages.required' => __('Number of messages is required'),
            'number_of_messages.min' => __('Number of messages must be at least 1'),
            'number_of_messages.max' => __('Number of messages cannot exceed 100'),
        ]);

        DB::beginTransaction();
        try {
            $data = [
                'name' => $request->name,
                'user_selection_type' => $request->user_selection_type,
                'whatsapp_template_id' => $request->whatsapp_template_id,
                'message' => $request->message,
                'number_of_messages' => $request->number_of_messages,
                'days_before_expiry' => $request->days_before_expiry,
                'notes' => $request->notes,
                'created_by' => auth('admin')->id(),
                'status' => 'pending',
            ];
            
            // Handle selected_user_ids based on selection type
            if ($request->user_selection_type === 'custom' && $request->has('selected_user_ids') && !empty($request->selected_user_ids)) {
                $data['selected_user_ids'] = $request->selected_user_ids;
            } else {
                $data['selected_user_ids'] = null;
            }

            $whatsappMessage = WhatsappMessage::create($data);

            DB::commit();
            return $this->redirectWithMessage(RedirectType::CREATE->value, 'admin.whatsapp-messages.edit', ['whatsapp_message' => $whatsappMessage->id], [
                'message' => __('WhatsApp message campaign created successfully'),
                'alert-type' => 'success',
            ]);
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::error('WhatsApp Message Campaign Creation Failed: ' . $ex->getMessage());
            Log::error('Stack Trace: ' . $ex->getTraceAsString());
            Log::error('Request Data: ' . json_encode($request->all()));
            return $this->redirectWithMessage(RedirectType::ERROR->value, notification: [
                'message' => __('Failed to create WhatsApp message campaign') . ': ' . $ex->getMessage(),
                'alert-type' => 'error',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        checkAdminHasPermissionAndThrowException('member.view');
        
        try {
            $whatsappMessage = WhatsappMessage::with(['whatsappTemplate', 'creator', 'updater'])
                ->findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('admin.whatsapp-messages.index')->with([
                'message' => __('WhatsApp message not found'),
                'alert-type' => 'error',
            ]);
        }

        // Get selected members if custom selection
        $selectedMembers = collect([]);
        if ($whatsappMessage->user_selection_type === 'custom' && $whatsappMessage->selected_user_ids) {
            try {
                $selectedMembers = Member::with('user')
                    ->whereIn('id', $whatsappMessage->selected_user_ids)
                    ->get();
            } catch (\Exception $e) {
                Log::error("Error loading selected members: " . $e->getMessage());
            }
        }

        return view('admin.pages.whatsapp-messages.show', compact('whatsappMessage', 'selectedMembers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        checkAdminHasPermissionAndThrowException('member.edit');
        
        try {
            $whatsappMessage = WhatsappMessage::findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('admin.whatsapp-messages.index')->with([
                'message' => __('WhatsApp message not found'),
                'alert-type' => 'error',
            ]);
        }

        try {
            $members = Member::with('user')
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            Log::error("Error loading members: " . $e->getMessage());
            $members = collect([]);
        }

        try {
            $whatsappTemplates = WhatsappTemplate::orderBy('name', 'asc')->get();
        } catch (\Exception $e) {
            Log::error("Error loading WhatsApp templates: " . $e->getMessage());
            $whatsappTemplates = collect([]);
        }

        return view('admin.pages.whatsapp-messages.edit', compact('whatsappMessage', 'members', 'whatsappTemplates'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        checkAdminHasPermissionAndThrowException('member.update');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'user_selection_type' => 'required|in:all,new,custom,near_to_expire',
            'selected_user_ids' => 'required_if:user_selection_type,custom|array',
            'selected_user_ids.*' => 'exists:members,id',
            'whatsapp_template_id' => 'required_without:message|nullable|exists:whatsapp_templates,id',
            'message' => 'required_without:whatsapp_template_id|nullable|string',
            'number_of_messages' => 'required|integer|min:1|max:100',
            'days_before_expiry' => 'nullable|integer|min:0|max:365',
            'status' => 'required|in:pending,active,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
        ], [
            'name.required' => __('Campaign name is required'),
            'user_selection_type.required' => __('User selection type is required'),
            'selected_user_ids.required_if' => __('Please select at least one user'),
            'whatsapp_template_id.required_without' => __('WhatsApp template or custom message is required'),
            'message.required_without' => __('Custom message or WhatsApp template is required'),
            'whatsapp_template_id.exists' => __('Selected template does not exist'),
            'number_of_messages.required' => __('Number of messages is required'),
            'number_of_messages.min' => __('Number of messages must be at least 1'),
            'number_of_messages.max' => __('Number of messages cannot exceed 100'),
            'status.required' => __('Status is required'),
        ]);

        DB::beginTransaction();
        try {
            $whatsappMessage = WhatsappMessage::findOrFail($id);
            
            $data = [
                'name' => $request->name,
                'user_selection_type' => $request->user_selection_type,
                'whatsapp_template_id' => $request->whatsapp_template_id,
                'message' => $request->message,
                'number_of_messages' => $request->number_of_messages,
                'days_before_expiry' => $request->days_before_expiry,
                'notes' => $request->notes,
                'status' => $request->status,
                'updated_by' => auth('admin')->id(),
            ];
            
            // Handle selected_user_ids based on selection type
            if ($request->user_selection_type === 'custom' && $request->has('selected_user_ids') && !empty($request->selected_user_ids)) {
                $data['selected_user_ids'] = $request->selected_user_ids;
            } else {
                $data['selected_user_ids'] = null;
            }

            $whatsappMessage->update($data);

            DB::commit();
            return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.whatsapp-messages.index', notification: [
                'message' => __('WhatsApp message campaign updated successfully'),
                'alert-type' => 'success',
            ]);
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, notification: [
                'message' => __('Failed to update WhatsApp message campaign'),
                'alert-type' => 'error',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        checkAdminHasPermissionAndThrowException('member.delete');
        
        DB::beginTransaction();
        try {
            $whatsappMessage = WhatsappMessage::findOrFail($id);
            $whatsappMessage->delete();

            DB::commit();
            return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.whatsapp-messages.index', notification: [
                'message' => __('WhatsApp message campaign deleted successfully'),
                'alert-type' => 'success',
            ]);
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, notification: [
                'message' => __('Failed to delete WhatsApp message campaign'),
                'alert-type' => 'error',
            ]);
        }
    }
}

