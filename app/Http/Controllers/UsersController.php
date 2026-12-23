<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

use App\Models\users;
use App\Models\roles;
use App\Models\user_roles;
use App\Models\role_access;
use App\Models\user_devices;
use App\Models\login_otps;
use Carbon\Carbon;
use App\Traits\SaveImage;
use App\Mail\SendMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Jenssegers\Agent\Agent;

class UsersController extends Controller
{
    //
    use SaveImage;

    public function index()
    {
        $users = users::join('user_roles', 'user_roles.user_id', '=', 'users.id')
            ->leftJoin('roles', 'roles.id', '=', 'user_roles.role_id')
            ->select('users.*', 'roles.name as role_name')
            ->get();

        // Online: last_activity within the last 3 minutes
        $limit = now()->subMinutes(3);

        foreach ($users as $user) {
            $user->is_online = $user->last_activity
                && \Carbon\Carbon::parse($user->last_activity)->gte($limit);
        }

        $roles = roles::get();

        return view('users.users', compact('roles', 'users'));
    }

    public function createValidation(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'username' => 'required|string|max:255|unique:users',
            'cnic_no' => 'nullable|string|max:255|unique:users',
            'phone_no' => 'nullable|string|max:255|unique:users',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422); // Unprocessable Entity status code
        }
    }
    
    public function loginScreen()
    {
        if (Auth::check()) {
            return redirect('/home');
        }
        return view('login');
    }

    public function createUser(Request $request)
    {
        // Uploads public folder mein jati hain, is liye file type check zaroori hai
        $file_rule = 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120';

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'username' => 'required|string|max:255|unique:users',
            'cnic_no' => 'nullable|string|max:255|unique:users',
            'phone_no' => 'nullable|string|max:255|unique:users',
            'role_id' => 'required|exists:roles,id',
            'att' => $file_rule,
            'cnic_front' => $file_rule,
            'cnic_back' => $file_rule,
        ]);

        $paths = ['att' => '', 'cnic_front' => '', 'cnic_back' => ''];

        foreach (array_keys($paths) as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $paths[$field] = $this->UserProfile($file, $file->getClientOriginalExtension());
            }
        }

        try {
            // Dono records ek saath banein, warna koi bhi na banay
            DB::transaction(function () use ($request, $paths) {
                $user = users::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'username' => $request->username,
                    'cnic_no' => $request->cnic_no,
                    'phone_no' => $request->phone_no,
                    'address' => $request->address,
                    'date' => $request->date,
                    'picture' => $paths['att'],
                    'cnic_front' => $paths['cnic_front'],
                    'cnic_back' => $paths['cnic_back'],
                    'created_by' => session('user_id'),
                ]);

                user_roles::create([
                    'user_id' => $user->id,
                    'role_id' => $request->role_id,
                    'created_by' => session('user_id'),
                ]);
            });
        } catch (\Exception $e) {
            report($e); // asal error log mein, user ko nahi
            return response()->json([
                'success' => false,
                'errors' => 'Failed to create user.',
            ], 422);
        }

        return redirect()->route('all-users')->with('success', 'User created successfully.');
    }

    public function updateUser(Request $request)
    {
        $user = users::where('id', $request->update_user_id)->firstOrFail();

        $file_rule = 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120';

        $request->validate([
            'update_email_add' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'update_cnic_no' => ['nullable', 'string', 'max:255', Rule::unique('users', 'cnic_no')->ignore($user->id)],
            'update_phone_no' => ['nullable', 'string', 'max:255', Rule::unique('users', 'phone_no')->ignore($user->id)],
            'update_role' => 'nullable|exists:roles,id',
            'update_att' => $file_rule,
            'update_cnic_front' => $file_rule,
            'update_cnic_back' => $file_rule,
        ]);

        $data = ['updated_by' => session('user_id')];

        // input field => database column
        $files = ['update_att' => 'picture', 'update_cnic_front' => 'cnic_front', 'update_cnic_back' => 'cnic_back'];

        foreach ($files as $input => $column) {
            if (!$request->hasFile($input)) {
                continue;
            }

            $old = $user->$column;
            $file = $request->file($input);
            $data[$column] = $this->UserProfile($file, $file->getClientOriginalExtension());

            // Nayi file save hone ke baad hi usi column ki purani file delete karo
            if ($old && File::isFile(public_path($old))) {
                File::delete(public_path($old));
            }
        }

        if ($request->filled('update_date')) {
            $data['date'] = $request->update_date;
        }
        if ($request->filled('update_emp_name')) {
            $data['name'] = $request->update_emp_name;
        }

        // Ye fields khali bhi ki ja sakti hain, lekin sirf jab form ne bheji hon
        $optional = [
            'update_phone_no' => 'phone_no',
            'update_email_add' => 'email',
            'update_cnic_no' => 'cnic_no',
            'update_add' => 'address',
        ];

        foreach ($optional as $input => $column) {
            if ($request->has($input)) {
                $data[$column] = $request->input($input);
            }
        }

        users::where('id', $user->id)->update($data);

        if ($request->filled('update_role')) {
            user_roles::where('user_id', $user->id)->update([
                'role_id' => $request->update_role,
                'updated_by' => session('user_id'),
            ]);
        }

        return redirect()->route('all-users')->with('success', 'User updated successfully.');
    }

    public function login(Request $request)
    {
        // Validate the request
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'browser_id' => 'required|string',
        ]);

        // Password aur OTP guess karne ki limit
        $throttleKey = 'login:' . strtolower($request->username) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()->withErrors([
                'error' => 'Too many attempts. Try again in ' . RateLimiter::availableIn($throttleKey) . ' seconds.',
            ]);
        }
        RateLimiter::hit($throttleKey, 60);

        // Sirf password check karo, abhi login NAHI karna
        $credentials = ['username' => $request->username, 'password' => $request->password, 'status' => 1];

        if (!Auth::validate($credentials)) {
            return back()->withErrors([
                'error' => 'Invalid Username or Password.',
            ]);
        }

        $user = Auth::getLastAttempted();

        $user_roles = user_roles::where('user_id', $user->id)
            ->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->select('user_roles.*', 'roles.name as role_name')
            ->first();

        if (!$user_roles) {
            return back()->withErrors([
                'error' => 'No role assigned. Please Contact Administration',
            ]);
        }

        $isDeviceRegistered = user_devices::where('user_id', $user->id)
            ->get()
            ->contains(fn ($device) => Hash::check($request->browser_id, $device->device_id));

        if (!$isDeviceRegistered) {
            $agent = new Agent();
            $browserName = $agent->browser();
            $browserVersion = $agent->version($browserName);

            if (!$request->filled('otp')) {
                return $this->sendLoginOtp($user, $browserName, $browserVersion);
            }

            $user_otp = login_otps::where('user_id', $user->id)
                ->where('created_at', '>=', now()->subMinutes(10))
                ->orderBy('id', 'desc')
                ->first();

            // OTP expire ho chuka ho to $user_otp null hota hai
            if (!$user_otp || !Hash::check($request->otp, $user_otp->otp)) {
                return back()->withErrors([
                    'error' => 'Invalid OTP. Please Contact Administration',
                    'not_registered' => 'Device not registered. OTP sent.',
                ]);
            }

            user_devices::create([
                'user_id' => $user->id,
                'device_id' => Hash::make($request->browser_id),
                'device_name' => $user->id,
                'browser' => $browserName . "(" . $browserVersion . ")",
                'date' => Carbon::today(),
            ]);

            // OTP dobara use na ho sake
            login_otps::where('user_id', $user->id)->delete();
        }

        // Saari checks pass hone ke baad login
        Auth::login($user);
        $request->session()->regenerate();
        RateLimiter::clear($throttleKey);

        // Mark the user as active (last_activity is used for Active Users and idle logout)
        DB::table('users')->where('id', $user->id)->update([
            'last_activity' => now(),
        ]);

        $user_access = role_access::where('role_id', $user_roles->role_id)
            ->leftjoin('modules', 'modules.id', '=', 'role_access.module_id')
            ->select('module_id', 'modules.slug as slug', 'add', 'edit', 'delete', 'view', 'att_add', 'att_delete', 'print', 'report')
            ->get()
            ->toArray();

        // Store user session data
        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role_name' => $user_roles->role_name,
            'user_role' => $user_roles->role_id,
            'user_access' => $user_access,
        ]);

        // Redirect to intended page
        return redirect()->intended('/home');
    }

    private function sendLoginOtp($user, $browserName, $browserVersion)
    {
        $otp = random_int(100000, 999999);
        $location = (array) $this->getUserLocation()->getData();

        $record = login_otps::create([
            'user_id' => $user->id,
            'otp' => Hash::make($otp),
        ]);

        try {
            $this->sendEmail($location + [
                'otp' => $otp,
                'browser' => $browserName,
                'version' => $browserVersion,
                'username' => $user->name,
            ]);
        } catch (\Exception $e) {
            report($e);
            $record->delete();

            return back()->withErrors([
                'error' => 'OTP email could not be sent. Please Contact Administration',
            ]);
        }

        return back()->withErrors([
            'not_registered' => 'Device not registered. OTP sent.',
        ]);
    }
    
    public function fingerprint(Request $request)
    {
        $request->validate([
            'fingerprint' => 'required|string|max:255',
        ]);

        // Save fingerprint to database or log
        // \Log::info('Fingerprint received: ' . $request->fingerprint);

        // Respond to the client
        return response()->json([
            'status' => 'success',
            'finger_print' => $request->fingerprint,
        ], 200);
    }

    public function delUserDevices($id)
    {
        if (user_devices::where('id', $id)->delete()) {
            return response()->json(['message' => 'Device deleted successfully.']);
        }

        return response()->json(['message' => 'Device not found.'], 404);
    }

    public function sendEmail($data)
    {
        Mail::to(['memonfabrication@hotmail.com', 'saad.shaukat123@gmail.com','memon.fabrication@gmail.com'])->send(new SendMail($data));
        return 0;

    }

    public function getUserLocation()
    {
        $ip = request()->ip();
        $data = [];

        // Location na mile to bhi login band nahi hona chahiye
        try {
            $data = Http::timeout(5)->get("https://ipinfo.io/{$ip}/json")->json() ?? [];
        } catch (\Exception $e) {
            report($e);
        }

        return response()->json([
            'ip' => $data['ip'] ?? $ip,
            'city' => $data['city'] ?? 'Unknown',
            'region' => $data['region'] ?? 'Unknown',
            'country' => $data['country'] ?? 'Unknown',
            'location' => $data['loc'] ?? 'Unknown', // Latitude, Longitude
        ]);
    }

    /* ===========================
       ACTIVE USERS: HEARTBEAT
    =========================== */

    // Called by custom.js every 60 seconds while the browser tab is open
    public function heartbeat(Request $request)
    {
        $userId = Auth::id();

        if (!$userId) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // DB::table avoids touching updated_at every minute
        DB::table('users')->where('id', $userId)->update([
            'last_activity' => now(),
        ]);

        return response()->noContent();
    }

    // Users with a heartbeat in the last 3 minutes
    public function getActiveUsers()
    {
        // same rule as HomeController: only roles 1 and 2
        if (!in_array(session('user_role'), [1, 2])) {
            abort(403);
        }

        $login_users = users::where('users.last_activity', '>=', now()->subMinutes(3))
            ->join('user_roles', 'user_roles.user_id', '=', 'users.id')
            ->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->select('users.name as user_name', 'roles.name as user_role')
            ->orderBy('users.name')
            ->distinct()
            ->get();

        return response(view('partials.active-users', compact('login_users')))
            ->header('Cache-Control', 'no-store');
    }

    public function logout(Request $request)
    {
        DB::table('users')->where('id', Auth::id() ?? session('user_id'))->update([
            'last_activity' => null,
        ]);

        // Log the user out
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to the login page
        return redirect()->route('login');
    }

    public function logoutBrowser(Request $request)
    {
        return $this->logout($request);
    }

    public function assignRole(Request $request, users $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        user_roles::updateOrCreate(
            ['user_id' => $user->id],
            ['role_id' => $request->role_id]
        );

        return redirect()->back()->with('success', 'Role assigned successfully!');
    }

    public function getUserDetails(Request $request){
        $user = users::where('id', $request->id)->first();
        $user_role=user_roles::where('user_id',$request->id)->first();

        // password hash browser ko nahi bhejna
        $user?->makeHidden(['password', 'remember_token']);

        return response()->json([
            'user' => $user,
            'user_role' => $user_role
        ]);
    }

    public function getRegDevices(Request $request){
        $user_devices = user_devices::leftjoin('users','users.id','=','user_devices.user_id')
        ->select('user_devices.*','users.name as user')
        ->orderBy('users.name', 'asc') // Add the orderBy clause
        ->get();
        return $user_devices;
    }

    public function deleteDevice($id){
        return $this->delUserDevices($id);
    }

    public function deactivateUser(Request $request)
    {
        users::where('id', $request->deactivate_user)->update([
            'status' => '0',
            'updated_by' => session('user_id'),
        ]);
        return redirect()->route('all-users');
    }

    public function activateUser(Request $request)
    {
        users::where('id', $request->activate_user)->update([
            'status' => '1',
            'updated_by' => session('user_id'),
        ]);
        return redirect()->route('all-users');
    }

    public function getAttachements(Request $request)
    {
        $user_att = users::where('id', $request->id)
        ->select('picture','cnic_front','cnic_back')
        ->get();

        return $user_att;
    }

    /* ===========================
       USER ATTACHMENTS
    =========================== */

    public function viewUserAtt($id, $type)
    {
        [, $path] = $this->userAttachment($id, $type);

        return response()->file($path);
    }

    public function downloadUserAtt($id, $type)
    {
        [$user, $path] = $this->userAttachment($id, $type);

        return response()->download($path, $type . '-' . $user->id . '.' . pathinfo($path, PATHINFO_EXTENSION));
    }

    public function deleteUserAtt($id, $type)
    {
        [$user, $path] = $this->userAttachment($id, $type);

        File::delete($path);

        users::where('id', $user->id)->update([
            $type => '',
            'updated_by' => session('user_id'),
        ]);

        return response()->json(['message' => 'File deleted successfully.']);
    }

    // $type sirf teen columns mein se ek ho sakta hai
    private function userAttachment($id, $type)
    {
        // CNIC sensitive hai: Active Users wala rule, sirf roles 1 aur 2
        abort_unless(in_array(session('user_role'), [1, 2]), 403);
        abort_unless(in_array($type, ['picture', 'cnic_front', 'cnic_back'], true), 404);

        $user = users::findOrFail($id);

        abort_unless($user->$type && File::isFile(public_path($user->$type)), 404, 'File not found on server');

        return [$user, public_path($user->$type)];
    }

    public function changeCredentials(Request $request){
        $user = users::where('id', $request->user_cred_id)->firstOrFail();

        $request->validate([
            'update_user_username' => ['nullable', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'update_user_password' => 'nullable|string|min:8',
        ]);

        $data = [];

        if ($request->filled('update_user_username')) {
            $data['username'] = $request->update_user_username;
        }
        if ($request->filled('update_user_password')) {
            $data['password'] = Hash::make($request->update_user_password);
        }

        if ($data) {
            users::where('id', $user->id)->update($data);
        }

        return redirect()->route('all-users');
    }

    public function getUserPassword(Request $request){
        $user_password = users::where('id', session('user_id'))->value('password');
        if (Hash::check($request->password, $user_password)) {
            return 1;
        }
        return 0;
    }

    public function updateUserPassowrd(Request $request){

        $request->validate([
            'new_password' => 'required|string|min:8',
        ]);

        users::where('id', session('user_id'))->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect('/home');
    }
}