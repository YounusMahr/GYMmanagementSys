<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiConfiguration;
use Illuminate\Http\Request;

class ApiConfigurationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        checkAdminHasPermissionAndThrowException('setting.view');
        
        // Get the first API configuration or create a new empty instance
        $apiConfig = ApiConfiguration::first();
        
        // If no configuration exists, create a new empty instance for the form
        if (!$apiConfig) {
            $apiConfig = new ApiConfiguration();
        }
        
        return view('admin.pages.api-configuration.index', compact('apiConfig'));
    }

    public function update(Request $request)
    {
        checkAdminHasPermissionAndThrowException('setting.update');
        
        $request->validate([
            'model' => 'required|string|max:255',
            'custom_model_name' => 'nullable|string|max:255|required_if:model,custom',
            'api_key' => 'required|string',
            'prompt' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ], [
            'model.required' => __('Model is required'),
            'custom_model_name.required_if' => __('Custom model name is required when model is set to custom'),
            'api_key.required' => __('API Key is required'),
            'status.required' => __('Status is required'),
            'status.in' => __('Status must be either active or inactive'),
        ]);

        // Get or create API configuration
        $apiConfig = ApiConfiguration::firstOrNew();
        
        // If model is custom, use custom_model_name, otherwise use model
        $modelValue = $request->model === 'custom' ? $request->custom_model_name : $request->model;
        
        $apiConfig->model = $request->model === 'custom' ? 'custom' : $request->model;
        $apiConfig->custom_model_name = $request->model === 'custom' ? $request->custom_model_name : null;
        $apiConfig->api_key = $request->api_key;
        $apiConfig->prompt = $request->prompt;
        $apiConfig->status = $request->status;
        $apiConfig->save();

        $notification = __('API Configuration updated successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }
}
