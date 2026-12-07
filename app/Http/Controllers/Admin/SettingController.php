<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller {
    public function index() {
        return view('admin.settings', [
            'settings' => Setting::pluck('value','key')->toArray(),
        ]);
    }
    public function update(Request $request) {
        foreach ($request->except('_token','_method') as $key => $val) {
            Setting::set($key, $val);
        }
        return back()->with('success', 'Settings updated.');
    }
}