<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DietPlan;
use App\Services\DietPlanService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DietPlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(): View
    {
        checkAdminHasPermissionAndThrowException('member.view');
        
        $dietPlans = DietPlan::with(['member.user', 'approvedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.pages.diet-plans.index', compact('dietPlans'));
    }

    public function show($id): View
    {
        checkAdminHasPermissionAndThrowException('member.view');
        
        $dietPlan = DietPlan::with(['member.user', 'approvedBy'])->findOrFail($id);
        
        return view('admin.pages.diet-plans.show', compact('dietPlan'));
    }

    public function approve(Request $request, $id): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('member.update');
        
        $dietPlan = DietPlan::findOrFail($id);
        
        $dietPlan->update([
            'status' => 'approved',
            'approved_by' => auth('admin')->id(),
            'approved_at' => now(),
        ]);

        $notification = __('Diet plan approved successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];
        
        return redirect()->back()->with($notification);
    }

    public function reject(Request $request, $id): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('member.update');
        
        $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);
        
        $dietPlan = DietPlan::findOrFail($id);
        
        $dietPlan->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by' => auth('admin')->id(),
            'approved_at' => now(),
        ]);

        $notification = __('Diet plan rejected successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];
        
        return redirect()->back()->with($notification);
    }

    /**
     * Generate plan content for a requested diet plan (admin backend).
     */
    public function generate(Request $request, $id, DietPlanService $dietPlanService)
    {
        checkAdminHasPermissionAndThrowException('member.update');

        $dietPlan = DietPlan::findOrFail($id);
        $result = $dietPlanService->generatePlanForRequest($dietPlan);

        if ($request->wantsJson() || $request->ajax()) {
            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'redirect' => route('admin.diet-plans.show', $id),
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 400);
        }

        if ($result['success']) {
            $notification = ['message' => $result['message'], 'alert-type' => 'success'];
            return redirect()->route('admin.diet-plans.show', $id)->with($notification);
        }

        $notification = ['message' => $result['message'], 'alert-type' => 'error'];
        return redirect()->back()->with($notification);
    }

    /**
     * Regenerate plan content for a pending or approved diet plan (admin backend).
     */
    public function regenerate(Request $request, $id, DietPlanService $dietPlanService)
    {
        checkAdminHasPermissionAndThrowException('member.update');

        $dietPlan = DietPlan::findOrFail($id);
        $result = $dietPlanService->regeneratePlan($dietPlan);

        if ($request->wantsJson() || $request->ajax()) {
            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'redirect' => route('admin.diet-plans.show', $id),
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 400);
        }

        if ($result['success']) {
            $notification = ['message' => $result['message'], 'alert-type' => 'success'];
            return redirect()->route('admin.diet-plans.show', $id)->with($notification);
        }

        $notification = ['message' => $result['message'], 'alert-type' => 'error'];
        return redirect()->back()->with($notification);
    }

    public function edit($id): View|RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('member.update');

        $dietPlan = DietPlan::with(['member.user', 'approvedBy'])->findOrFail($id);

        if ($dietPlan->status === 'requested') {
            $notification = ['message' => __('Generate the plan first from the view page.'), 'alert-type' => 'info'];
            return redirect()->route('admin.diet-plans.show', $id)->with($notification);
        }

        return view('admin.pages.diet-plans.edit', compact('dietPlan'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('member.update');
        
        $request->validate([
            'plan_content' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|string|max:500|required_if:status,rejected',
        ], [
            'plan_content.required' => __('Diet plan content is required'),
            'status.required' => __('Status is required'),
            'status.in' => __('Invalid status selected'),
            'rejection_reason.required_if' => __('Rejection reason is required when status is rejected'),
        ]);
        
        $dietPlan = DietPlan::findOrFail($id);
        
        $updateData = [
            'plan_content' => $request->plan_content,
            'status' => $request->status,
        ];

        // If status is being changed to approved or rejected, update approval info
        if ($request->status == 'approved' || $request->status == 'rejected') {
            $updateData['approved_by'] = auth('admin')->id();
            $updateData['approved_at'] = now();
        }

        // If status is rejected, add rejection reason
        if ($request->status == 'rejected') {
            $updateData['rejection_reason'] = $request->rejection_reason;
        } else {
            $updateData['rejection_reason'] = null;
        }

        // If status is pending, clear approval info
        if ($request->status == 'pending') {
            $updateData['approved_by'] = null;
            $updateData['approved_at'] = null;
            $updateData['rejection_reason'] = null;
        }
        
        $dietPlan->update($updateData);

        $notification = __('Diet plan updated successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];
        
        return redirect()->route('admin.diet-plans.index')->with($notification);
    }

    public function destroy($id): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('member.delete');
        
        $dietPlan = DietPlan::findOrFail($id);
        $dietPlan->delete();

        $notification = __('Diet plan deleted successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];
        
        return redirect()->route('admin.diet-plans.index')->with($notification);
    }
}
