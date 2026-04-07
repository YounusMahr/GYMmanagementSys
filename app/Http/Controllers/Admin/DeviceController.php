<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Services\HikvisionService;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DeviceController extends Controller
{
    use RedirectHelperTrait;

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Display a listing of devices
     */
    public function index()
    {
        $devices = Device::latest()->get();
        return view('admin.pages.devices.index', compact('devices'));
    }

    /**
     * Show the form for creating a new device
     */
    public function create()
    {
        return view('admin.pages.devices.create');
    }

    /**
     * Store a newly created device
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'ip_address' => 'required|ip',
            'username' => 'required|string|max:255',
            'password' => 'required|string',
            'port' => 'nullable|integer|min:1|max:65535',
        ]);

        try {
            $device = Device::create([
                'name' => $request->name,
                'ip_address' => $request->ip_address,
                'username' => $request->username,
                'password' => $request->password,
                'port' => $request->port ?? 80,
                'status' => $request->has('status') ? true : false,
                'isup_domain' => $request->isup_domain,
                'isup_port' => $request->isup_port,
                'isup_device_id' => $request->isup_device_id,
                'isup_encryption_key' => $request->isup_encryption_key,
            ]);

            return $this->redirectWithMessage('create', 'admin.devices.index', [], [
                'message' => __('Device created successfully'),
                'alert-type' => 'success',
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $this->redirectWithMessage('error', 'admin.devices.index', [], [
                'message' => __('Failed to create device'),
                'alert-type' => 'error',
            ]);
        }
    }

    /**
     * Show the form for editing the specified device
     */
    public function edit($id)
    {
        $device = Device::findOrFail($id);
        return view('admin.pages.devices.edit', compact('device'));
    }

    /**
     * Update the specified device
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'ip_address' => 'required|ip',
            'username' => 'required|string|max:255',
            'password' => 'nullable|string',
            'port' => 'nullable|integer|min:1|max:65535',
        ]);

        try {
            $device = Device::findOrFail($id);
            
            $data = [
                'name' => $request->name,
                'ip_address' => $request->ip_address,
                'username' => $request->username,
                'port' => $request->port ?? 80,
                'status' => $request->has('status') ? true : false,
                'isup_domain' => $request->isup_domain,
                'isup_port' => $request->isup_port,
                'isup_device_id' => $request->isup_device_id,
                'isup_encryption_key' => $request->isup_encryption_key,
            ];

            if ($request->filled('password')) {
                $data['password'] = $request->password;
            }

            $device->update($data);

            return $this->redirectWithMessage('update', 'admin.devices.index', [], [
                'message' => __('Device updated successfully'),
                'alert-type' => 'success',
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $this->redirectWithMessage('error', 'admin.devices.index', [], [
                'message' => __('Failed to update device'),
                'alert-type' => 'error',
            ]);
        }
    }

    /**
     * Remove the specified device
     */
    public function destroy($id)
    {
        try {
            $device = Device::findOrFail($id);
            $device->delete();

            return $this->redirectWithMessage('delete', 'admin.devices.index', [], [
                'message' => __('Device deleted successfully'),
                'alert-type' => 'success',
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $this->redirectWithMessage('error', 'admin.devices.index', [], [
                'message' => __('Failed to delete device'),
                'alert-type' => 'error',
            ]);
        }
    }

    /**
     * Test device connection
     */
    public function testConnection($id)
    {
        try {
            $device = Device::findOrFail($id);
            $hikvision = new HikvisionService($device);
            $result = $hikvision->testConnection();

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Device connection successful',
                    'data' => $result['data'] ?? null,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Failed to connect to device',
                    'error' => $result['error'] ?? null,
                    'http_code' => $result['http_code'] ?? null,
                    'url' => $result['url'] ?? null,
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}

