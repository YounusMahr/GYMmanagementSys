<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignSubscriptionRequest;
use App\Http\Requests\MemberRequest;
use App\Models\Device;
use App\Models\Member;
use App\Services\DietPlanService;
use App\Services\HikvisionService;
use App\Services\LockerService;
use App\Services\MemberService;
use App\Traits\RedirectHelperTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MemberController extends Controller
{
    use RedirectHelperTrait;
    private $memberService;
    private $lockerService;
    private $dietPlanService;
    public function __construct(MemberService $memberService, LockerService $lockerService, DietPlanService $dietPlanService)
    {
        $this->middleware('auth:admin');
        $this->memberService = $memberService;
        $this->lockerService = $lockerService;
        $this->dietPlanService = $dietPlanService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        checkAdminHasPermissionAndThrowException('member.list');
        $members = $this->memberService->getAllMembers();
        return view('admin.pages.members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        checkAdminHasPermissionAndThrowException('member.create');
        
        try {
        $memberId = $this->memberService->getUniqueMemberId();
        } catch (\Exception $e) {
            $memberId = 'M-1';
        }
        
        try {
        $lockers = $this->lockerService->availableLockers();
        } catch (\Exception $e) {
            $lockers = collect([]);
        }

        try {
        $paymentGateways = getPaymentGateway();
        } catch (\Exception $e) {
            $paymentGateways = [];
        }
        
        try {
        $plans = getSubscriptionPlans();
        } catch (\Exception $e) {
            $plans = collect([]);
        }

        try {
            $referrers = \App\Models\User::where('user_type', 'member')->where('status', 'active')->pluck('name')->unique();
        } catch (\Exception $e) {
            $referrers = collect([]);
        }

        try {
            $trainers = \App\Models\Trainer::with('user')->where('status', 1)->get();
        } catch (\Exception $e) {
            $trainers = collect([]);
        }

        try {
            $bankInfo = \Modules\BasicPayment\app\Models\BasicPayment::where('key', 'bank_information')->first();
        } catch (\Exception $e) {
            $bankInfo = null;
        }

        try {
            $regFee = \Modules\Subscription\app\Models\RegistrationFee::first();
        } catch (\Exception $e) {
            $regFee = null;
        }

        return view('admin.pages.members.create', compact('memberId', 'lockers', 'paymentGateways', 'plans', 'referrers', 'trainers', 'bankInfo', 'regFee'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MemberRequest $request)
    {
        checkAdminHasPermissionAndThrowException('member.store');
        DB::beginTransaction();
        try {
            $data = $request->except('_token');
            if ($request->has('image')) {
                $data['image'] = file_upload($request->file('image'), null);
            }
            if ($data['bank_transaction'] !== null) {
                $data['transaction'] = $data['bank_transaction'];
            }

            $member = $this->memberService->createMember($data);

            DB::commit();
            return $this->redirectWithMessage(RedirectType::CREATE->value, 'admin.members.create', [], [
                'message' => __('Member Registered successfully'),
                'alert-type' => 'success',
            ]);
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, notification: [
                'message' => __('Member Registration failed'),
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
        $member = $this->memberService->getMemberById($id);
        $user = $member->user;
        $lockers = $this->lockerService->availableLockers();
        $paymentGateways = getPaymentGateway();
        $plans = getSubscriptionPlans();

        try {
            $regFee = \Modules\Subscription\app\Models\RegistrationFee::first();
        } catch (\Exception $e) {
            $regFee = null;
        }

        return view('admin.pages.members.show', compact('user', 'member', 'lockers', 'paymentGateways', 'plans', 'regFee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        checkAdminHasPermissionAndThrowException('member.edit');
        $member = $this->memberService->getMemberById($id);
        $lockers = $this->lockerService->availableLockers();
        return view('admin.pages.members.edit', compact('member', 'lockers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        checkAdminHasPermissionAndThrowException('member.update');

        $threeYearsAgo = Carbon::now()->subDays(356 * 3)->toDateString();
        $request->validate([
            'dob' => ['nullable', 'date', 'before_or_equal:' . $threeYearsAgo],
        ], [
            'dob.date' => __('Please enter a valid date of birth.'),
            'dob.before_or_equal' => __('The date must be a date before or equal to') . ' ' . $threeYearsAgo,
        ]);

        DB::beginTransaction();
        try {
            $member = $this->memberService->getMemberById($id);

            if ($request->has('image')) {
                $image = file_upload($request->file('image'), $member->user->image);
                $member->user->update(['image' => $image]);
            }

            $this->memberService->updateMember($member, $request->except('_token'));

            DB::commit();
            return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.members.index', [], [
                'message' => __('Member Updated successfully'),
                'alert-type' => 'success',
            ]);
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'admin.members.index', [], [
                'message' => __('Member Update failed'),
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
        $member = $this->memberService->getMemberById($id);
        $this->memberService->deleteMember($member);

        return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.members.index', [], [
            'message' => __('Member Deleted successfully'),
            'alert-type' => 'success',
        ]);
    }

    public function assignSubscription(AssignSubscriptionRequest $request)
    {
        checkAdminHasPermissionAndThrowException('subscription.assign');
        try {
            $data = $request->except('_token');
            $data['status'] = 1;
            $member = $this->memberService->getMemberById($request->member_id);

            // assign subscription

            $makeSubscription = $this->memberService->makeSubscription($member, $data);
            if ($makeSubscription) {
                return redirect()->back()->with([
                    'message' => __('Assigned Subscription Plan successfully'),
                    'alert-type' => 'success',
                ]);
            } else {
                return $this->redirectWithMessage(RedirectType::ERROR->value, 'admin.members.index', [], [
                    'message' => __('Something Went Wrong'),
                    'alert-type' => 'error',
                ]);
            }
        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'admin.members.index', [], [
                'message' => __('Something Went Wrong'),
                'alert-type' => 'error',
            ]);
        }

        // make subscription history

    }

    public function renewSubscription(AssignSubscriptionRequest $request)
    {
        checkAdminHasPermissionAndThrowException('subscription.assign');
        try {
            $data = $request->except('_token');
            $data['status'] = 1;
            $member = $this->memberService->getMemberById($request->member_id);


            // renew subscription
            $makeSubscription = $this->memberService->makeSubscription($member, $data);
            if ($makeSubscription) {
                return redirect()->back()->with([
                    'message' => __('Renewed Subscription Plan successfully'),
                    'alert-type' => 'success',
                ]);
            } else {
                return $this->redirectWithMessage(RedirectType::ERROR->value, 'admin.members.index', [], [
                    'message' => __('Something Went Wrong'),
                    'alert-type' => 'error',
                ]);
            }
        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'admin.members.index', [], [
                'message' => __('Something Went Wrong'),
                'alert-type' => 'error',
            ]);
        }
    }

    public function assignLocker(Request $request)
    {
        checkAdminHasPermissionAndThrowException('locker.assign');
        // check if member has any subscription

        $member = $this->memberService->getMemberById($request->member_id);

        if (!$member->subscription) {
            return redirect()->back()->with([
                'message' => __('Member has no subscription'),
                'alert-type' => 'error',
            ]);
        }

        $locker = $this->lockerService->getLockerById($request->locker_no);

        $assignLocker = $this->lockerService->assignLocker($locker, ['member_id' => $request->member_id]);

        if ($assignLocker) {
            return redirect()->back()->with([
                'message' => __('Locker assigned successfully'),
                'alert-type' => 'success',
            ]);
        } else {
            return redirect()->back()->with([
                'message' => __('Something Went Wrong'),
                'alert-type' => 'error',
            ]);
        }
    }

    public function changeStatus(Request $request)
    {
        checkAdminHasPermissionAndThrowException('member.update');
        $member = $this->memberService->getMemberById($request->id);
        $this->memberService->changeStatus($member);
        return response()->json([
            'message' => __('Member Status changed successfully'),
            'success' => true,
        ]);
    }

    /**
     * Upload face image to device
     */
    public function uploadFace(Request $request, $id)
    {
        checkAdminHasPermissionAndThrowException('member.update');
        
        $request->validate([
            'face_image' => 'required|image|mimes:jpeg,jpg|max:2048',
        ]);

        try {
            $member = $this->memberService->getMemberById($id);
            
            if (!$member->user->image) {
                return response()->json([
                    'success' => false,
                    'message' => __('Member does not have a profile image'),
                ], 400);
            }

            $imagePath = public_path($member->user->image);
            
            if (!file_exists($imagePath)) {
                return response()->json([
                    'success' => false,
                    'message' => __('Profile image file not found'),
                ], 400);
            }

            $result = $this->memberService->uploadFaceToDevice($member, $imagePath);
            
            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => __('Face image uploaded to device successfully'),
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? __('Failed to upload face image'),
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('Something went wrong'),
            ], 500);
        }
    }

    /**
     * Sync single member to device
     */
    public function syncToDevice($id)
    {
        checkAdminHasPermissionAndThrowException('member.update');
        
        try {
            $member = $this->memberService->getMemberById($id);
            $device = Device::where('status', true)->first();
            
            if (!$device) {
                return response()->json([
                    'success' => false,
                    'message' => __('No active device found'),
                ], 400);
            }

            $hikvision = new HikvisionService($device);
            
            // Extract numeric employeeNo (device requires numeric format)
            $rawEmployeeNo = $member->employee_no ?? $member->member_id ?? $member->id;
            $employeeNo = preg_replace('/[^0-9]/', '', (string)$rawEmployeeNo);
            if (empty($employeeNo)) {
                $employeeNo = (string)$rawEmployeeNo;
            }
            // Ensure employeeNo is a clean numeric string
            $employeeNo = (string)$employeeNo;
            
            Log::info("Syncing member to device", [
                'member_id' => $member->id,
                'raw_employee_no' => $rawEmployeeNo,
                'employee_no' => $employeeNo,
            ]);
            
            $userName = $member->user->name;
            
            // Try to create user first
            $result = $hikvision->createUser($employeeNo, $userName);
            
            // If creation fails with "checkUser" error, user already exists - use update instead
            if (!$result['success'] && 
                isset($result['error']) && 
                (stripos($result['error'], 'checkUser') !== false || 
                 stripos($result['error'], 'Invalid Content') !== false ||
                 stripos($result['error'], 'check user') !== false)) {
                // User exists, update instead
                Log::info("User exists on device, updating instead", [
                    'employeeNo' => $employeeNo,
                    'member_id' => $member->id,
                    'original_error' => $result['error'],
                ]);
                $result = $hikvision->updateUser($employeeNo, $userName);
            }
            
            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['error'] ?? __('Failed to sync member to device'),
                ], 400);
            }
            
            // Mark as synced
            $member->update(['is_synced' => true]);
            
            // Wait a moment for device to process user creation/update
            sleep(1);
            
            // Verify and fix validity period (fixes "Time Duration Failed" / "Invalid Time")
            $verifyResult = $hikvision->verifyAndFixUserValidity($employeeNo, $userName);
            if (!$verifyResult['success']) {
                // If verify fails, try direct modify
                $modifyResult = $hikvision->modifyUserInfo($employeeNo, $userName);
                if (!$modifyResult['success']) {
                    Log::warning("Failed to set validity period for user {$employeeNo}: " . ($modifyResult['error'] ?? 'Unknown error'));
                }
            }
            
            // Wait before setting authentication type
            sleep(1);
            
            // Set authentication type to "Same as Device" (fixes permission issues)
            $authResult = $hikvision->setAuthenticationType($employeeNo);
            if (!$authResult['success']) {
                Log::warning("Failed to set authentication type for user {$employeeNo}: " . ($authResult['error'] ?? 'Unknown error'));
            }
            
            // Wait before setting permission
            sleep(1);
            
            // Set user permission/access group (fixes "Permission Denied")
            $permissionResult = $hikvision->setUserPermission($employeeNo);
            if (!$permissionResult['success']) {
                Log::warning("Failed to set permission for user {$employeeNo}: " . ($permissionResult['error'] ?? 'Unknown error'));
            }
            
            // Wait a moment for device to process permission setup before face upload
            sleep(1);
            
            // Upload face image if available (only if user was created/updated successfully)
            $faceUploaded = false;
            $faceError = null;
            if ($member->user->image && file_exists(public_path($member->user->image))) {
                $faceResult = $hikvision->uploadFace($employeeNo, public_path($member->user->image));
                $faceUploaded = $faceResult['success'];
                
                if (!$faceUploaded) {
                    $faceError = $faceResult['error'] ?? 'Face upload failed';
                    Log::warning("Face upload failed after user sync", [
                        'member_id' => $member->id,
                        'employeeNo' => $employeeNo,
                        'error' => $faceError,
                    ]);
                }
            }
            
            $message = __('Member synced to device successfully');
            if ($faceUploaded) {
                $message .= ' ' . __('Face image uploaded');
            } elseif ($faceError) {
                $message .= ' (' . __('Face upload failed') . ': ' . $faceError . ')';
            }
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'face_uploaded' => $faceUploaded,
            ]);
        } catch (\Exception $e) {
            Log::error('Sync member to device error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('Something went wrong: ') . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync all active members to device
     */
    public function syncAllToDevice()
    {
        checkAdminHasPermissionAndThrowException('member.update');
        
        try {
            $device = Device::where('status', true)->first();
            
            if (!$device) {
                return response()->json([
                    'success' => false,
                    'message' => __('No active device found'),
                ], 400);
            }

            // Run the sync command
            \Artisan::call('hikvision:sync-users');
            $output = \Artisan::output();
            
            return response()->json([
                'success' => true,
                'message' => __('Sync process started. Check logs for details.'),
                'output' => $output,
            ]);
        } catch (\Exception $e) {
            Log::error('Sync all members error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('Something went wrong: ') . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate diet plan for a member (from admin)
     */
    public function generateDietPlan(Request $request, $memberId)
    {
        checkAdminHasPermissionAndThrowException('member.update');
        
        try {
            $member = Member::findOrFail($memberId);
            
            // Check if required fields are filled
            if (!$member->age && !$member->dob) {
                return response()->json([
                    'success' => false,
                    'message' => __('Please update member age in profile settings.')
                ], 400);
            }

            if (!$member->height || !$member->weight) {
                return response()->json([
                    'success' => false,
                    'message' => __('Please update member height and weight in profile settings.')
                ], 400);
            }

            // Check if there's already a pending plan
            $pendingPlan = \App\Models\DietPlan::where('member_id', $member->id)
                ->where('status', 'pending')
                ->first();

            if ($pendingPlan) {
                return response()->json([
                    'success' => false,
                    'message' => __('Member already has a pending diet plan.')
                ], 400);
            }

            // Generate diet plan
            $result = $this->dietPlanService->generateDietPlan($member);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => __('Diet plan generated successfully.'),
                    'diet_plan_id' => $result['diet_plan_id'] ?? null
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? __('Failed to generate diet plan.')
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Admin Generate Diet Plan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('Something went wrong: ') . $e->getMessage()
            ], 500);
        }
    }
}
