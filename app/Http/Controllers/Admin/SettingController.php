<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;
use App\Models\PolicyTermsCondition;
use App\Models\AdminUser;
use App\Models\TenantSetting;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Encoders\WebpEncoder;
use Illuminate\Support\Facades\Hash;
use App\Helpers\BuildSmsHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Repositories\Admin\ActionTrailRepositoryInterface;


class SettingController extends Controller
{
    protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->actionTrailRepository = $actionTrailRepository;
    }

     public function index(Request $request)
    {
        
        $tenant_id = getTenantId();
        $tenant=Tenant::where('id', $tenant_id)->with(['users'])->first();

         $tenantSetting = TenantSetting::firstOrCreate(
        ['tenant_id' => $tenant_id],
        [
            'offer_letter' => '',
            'salary_slip' => '',
        ]
       );

        $this->ensureDefaultPoliciesExist($tenant_id);

        // $policies = PolicyTermsCondition::where('tenant_id',$tenant_id)
        //             ->orderBy('id')
        //             ->get();


             $policies = PolicyTermsCondition::where('tenant_id', $tenant_id)
            ->orderBy('id')
            ->get();

        $termsPolicy = $policies->firstWhere('slug', 'terms-conditions');
        $ruleBookPolicy = $policies->firstWhere('slug', 'official-rule-book-code-of-conduct');
        $poshPolicy = $policies->firstWhere('slug', 'posh-policy');
        $travelPolicy = $policies->firstWhere('slug', 'travel-allowance-policy');

        // $activeTab = $request->get('tab', session('active_tab', 'panel'));
        $activeTab = $request->get('tab');

        if ($activeTab) {
            session(['active_tab' => $activeTab]);
        }

        $activeTab = session('active_tab', 'panel');



        return view('admin.setting.index', compact('tenant','policies', 'termsPolicy',
        'ruleBookPolicy',
        'poshPolicy',
        'travelPolicy' ,'tenantSetting'));
 
    }

    public function profileEdit(Request $request)
    {
        $tenant = Tenant::where('user_id', auth()->id())
            ->with('users')
            ->firstOrFail();

        return view('admin.setting.profile_edit', compact('tenant'));
    }

   

    public function profileUpdate(Request $request)
    {
        try {

            Log::info('Profile update started', [
                'user_id' => auth()->id(),
                'request' => $request->except(['password'])
            ]);

            $tenant = Tenant::where('user_id', auth()->id())
                ->with('users')
                ->firstOrFail();

            $request->validate([
                'domain' => 'nullable|unique:ecom_tenants,domain,' . $tenant->id,
                'sub_domain' => 'nullable|unique:ecom_tenants,sub_domain,' . $tenant->id,
            ]);

            $data = $request->all();

        
            // Process & Upload Image
            /*if ($request->hasFile('images')) {
                // $file = $request->file('images');

                    // Retrieve the file
                $file = $request->file('images');

                // Check if file is valid
                if (!$file || !$file->isValid()) {
                    
                }else{
                    $imageName = uniqid(time(), true) . '.webp';
                    $img = Image::read($file);
                
                    $imgPath = "logos/{$imageName}";
                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(),  [
                        'visibility' => 'public',
                        'ContentType' => 'image/webp'
                    ]);
                
                    $data['logo']=$imgPath;
                    $tenant->save();
                }            

            }*/

                //logo 
            if ($request->hasFile('images')) {

                $file = $request->file('images');

                if ($file && $file->isValid()) {

                    $imageName = uniqid(time(), true) . '.webp';

                    $img = Image::decode($file);

                    $imgPath = "logo/{$imageName}";

                    $encoded = $img->encode(
                        new WebpEncoder(quality: 90)
                    );

                    Storage::disk('s3')->put(
                        $imgPath,
                        (string) $encoded,
                        'public'
                    );

                    $data['logo'] = $imgPath;
                }
            }

            /*if ($request->hasFile('qrcodeimage')) {
                // Retrieve the file
                $file = $request->file('qrcodeimage');

                // Check if file is valid
                if (!$file || !$file->isValid()) {
                    
                }else{
                    $imageName = uniqid(time(), true) . '.webp';
                    $img = Image::read($file);
                    $img->resize(512, 512, function ($constraint) {
                        $constraint->aspectRatio();
                    });

                    // Create a date-wise folder structure for storing images

                    $imgPath = "logos/{$imageName}";
                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(),  [
                        'visibility' => 'public',
                        'ContentType' => 'image/webp'
                    ]);
                
                    $data['qr_code']=$imgPath;
                    $tenant->save();
                }            

            }*/

            if ($request->hasFile('qrcodeimage')) {

                $file = $request->file('qrcodeimage');

                if ($file && $file->isValid()) {

                    $imageName = uniqid(time(), true) . '.webp';

                    $img = Image::decode($file);

                    $img->resize(512, 512);

                    $imgPath = "qrcode/{$imageName}";

                    $encoded = $img->encode(
                        new WebpEncoder(quality: 90)
                    );

                    Storage::disk('s3')->put(
                        $imgPath,
                        (string) $encoded,
                        'public'
                    );

                    $data['qr_code'] = $imgPath;
                }
            }

            /*if ($request->hasFile('favicon')) {
                // $file = $request->file('images');

                    // Retrieve the file
                $file = $request->file('favicon');

                // Check if file is valid
                if (!$file || !$file->isValid()) {
                    
                }else{
                

                    $image = $request->file('favicon');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $imgPath = "logos/{$imageName}";

                    Storage::disk('s3')->putFileAs('logos', $image, $imageName, 'public');
                
                    $data['favicon']=$imgPath;
                    $tenant->save();
                }            

            }*/

            if ($request->hasFile('favicon')) {

                $file = $request->file('favicon');

                if ($file && $file->isValid()) {

                    $imageName = uniqid(time(), true) . '.webp';

                    $img = Image::decode($file);

                    $imgPath ="favicon/{$imageName}";

                    $encoded = $img->encode(
                        new WebpEncoder(quality: 90)
                    );

                    Storage::disk('s3')->put(
                        $imgPath,
                        (string) $encoded,
                        'public'
                    );

                    $data['favicon'] = $imgPath;
                }
            }

            /*if ($request->hasFile('dark_logo')) {
                    // Retrieve the file
                $file = $request->file('dark_logo');

                // Check if file is valid
                if (!$file || !$file->isValid()) {
                    
                }else{
                    $imageName = uniqid(time(), true) . '.webp';
                    $img = Image::read($file);
                
                    // Create a date-wise folder structure for storing images

                    $imgPath = "logos/{$imageName}";
                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(), 'public');
                
                    $data['dark_logo']=$imgPath;
                    $tenant->save();
                }            

            }*/

            if ($request->hasFile('dark_logo')) {

                $file = $request->file('dark_logo');

                if ($file && $file->isValid()) {

                    $imageName = uniqid(time(), true) . '.webp';

                    $img = Image::decode($file);

                    $imgPath = "dark_logo/{$imageName}";

                    $encoded = $img->encode(
                        new WebpEncoder(quality: 90)
                    );

                    Storage::disk('s3')->put(
                        $imgPath,
                        (string) $encoded,
                        'public'
                    );

                    $data['dark_logo'] = $imgPath;
                }
            }


            $tenant->update($data);

            Log::info('Profile updated successfully', [
                'tenant_id' => $tenant->id
            ]);

            // return redirect()
            //     ->route('admin.setting.index')
            //     ->with('success', 'Profile updated successfully.');

                return redirect()
                    ->route('admin.setting.index')
                    ->with('success', 'Profile updated successfully.')
                    ->with('active_tab', 'general');

        } catch (\Exception $e) {

            Log::error('Profile update failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong.');
        }
    }


     /*public function changePassword(Request $request)
    {
       
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        $admin = Auth::user();

        // Check if old password matches
        if (!Hash::check($request->old_password, $admin->password)) {
            return back()->withErrors(['old_password' => 'Old password is incorrect.']);
        }

        // Update password
        $admin->password = Hash::make($request->new_password);
        $result = $admin->save();
        
        
        $tenant = Tenant::where('user_id', $admin->id)->first();
        $user = AdminUser::where('id', $tenant->user_id)->first();

        $tenantId = (!empty($tenant)) ? $tenant->id : null;
        if (!empty($user->mobile_number)) {
            
        //    BuildSmsHelper::sendPasswordChangedSMS($user->id, $tenant, $user->id, $user->mobile_number);
        }
 
        return back()->with('success', 'Password changed successfully.');
    }*/

    public function changePassword(Request $request)
    {
          $request->validate([
                'old_password' => 'required',
                'new_password' => 'required|confirmed',
            ],[
                'new_password.confirmed' => 'New Password and Confirm Password do not match.',
                
            ]);

        
        try {

            Log::info('Password change started', [
                'user_id' => auth()->id()
            ]);
          
            
            $admin = Auth::user();

             $oldData = $admin->only([
                    'id',
                    'name',
                    'mobile',
                    'password',
                   
                ]);

            if (!Hash::check($request->old_password, $admin->password)) {

                Log::warning('Old password mismatch', [
                    'user_id' => $admin->id
                ]);

            

                return back()
                ->withErrors([
                    'old_password' => 'Old password is incorrect.'
                ])
                ->with('active_tab', 'company');
            }

            $admin->password = Hash::make($request->new_password);
            $result = $admin->save();

             $newData = $admin->fresh()->only([
                    'id',
                    'name',
                    'mobile',
                    'password',
                
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'admin_users',
                'reference_id' => $admin->id,
                'tenant_id'    => $admin->tenant_id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $newData,
            ]);

            $tenant = Tenant::where('user_id', $admin->id)->first();
            $user = AdminUser::where('id', $tenant->user_id)->first();

            $tenantId = (!empty($tenant)) ? $tenant->id : null;
            if (!empty($user->mobile_number)) {
                
            //    BuildSmsHelper::sendPasswordChangedSMS($user->id, $tenant, $user->id, $user->mobile_number);
            }

            Log::info('Password changed successfully', [
                'user_id' => $admin->id
            ]);

           
            return back()
            ->with('success', 'Password changed successfully.')
            ->with('active_tab', 'company');

        } catch (\Exception $e) {

            Log::error('Password change failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
                
            ]);
 
                return back()
                    ->with('error', 'Something went wrong.')
                    ->with('active_tab', 'company');
          
        }
    }

    // new code
    /*public function savePolicy(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'required|string',
            'description' => 'required',
        ]);

        try {

            $policy = PolicyTermsCondition::updateOrCreate(
                [
                    'tenant_id' => getTenantId(),
                    'slug'      => $request->slug,
                ],
                [
                    'title'       => $request->title,
                    'description' => $request->description,
                    'status'      => 'active',
                ]
            );

            $message = $policy->wasRecentlyCreated
                ? 'Policy added successfully.'
                : 'Policy updated successfully.';

            // return back()
            //     ->with('success', $message)
            //     ->with('active_tab', 'policy');

            return back()
            ->with('success', $message)
            ->with('active_tab', 'policy')
            ->with('active_policy_tab', $request->slug);
        } catch (\Exception $e) {

            Log::error($e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Something went wrong.')
                ->with('active_tab', 'policy');
        }
    }*/

    public function savePolicy(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string',
            'description' => 'required',
        ]);

        try {

            $policy = PolicyTermsCondition::where('tenant_id', getTenantId())
                ->where('slug', $request->slug)
                ->firstOrFail();

            $policy->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $activeTab = match ($request->slug) {
                'terms-conditions' => 'terms',
                'official-rule-book-code-of-conduct' => 'rulebook',
                'posh-policy' => 'posh',
                'travel-allowance-policy' => 'travel',
                default => 'terms',
            };

            return back()
                ->with('success', 'Policy updated successfully.')
                ->with('active_tab', $activeTab);

        } catch (\Exception $e) {

            Log::error($e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Policy not found.')
                ->with('active_tab', 'terms');
        }
    }

   // old code 
      /*  public function savePolicy(Request $request)
    {
        $request->validate([
            'id'          => 'nullable|integer',
            'title'       => 'required|string|max:255',
            'slug'        => 'required|string',
            'description' => 'required',
        ]);

        try {

            if ($request->filled('id')) {

                // UPDATE
                $policy = PolicyTermsCondition::where('tenant_id', getTenantId())
                            ->where('id', $request->id)
                            ->firstOrFail();

                $policy->update([
                    'title'       => $request->title,
                    'slug'        => $request->slug,
                    'description' => $request->description,
                    'status'      => 'active',
                ]);

                $message = 'Policy updated successfully.';
            } else {

                // ADD
                PolicyTermsCondition::create([
                    'tenant_id'   => getTenantId(),
                    'title'       => $request->title,
                    'slug'        => $request->slug,
                    'description' => $request->description,
                    'status'      => 'active',
                ]);

                $message = 'Policy added successfully.';
            }

            return back()
                ->with('success', $message)
                ->with('active_tab', 'policy');

        } catch (\Exception $e) {

            Log::error($e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Something went wrong.')
                ->with('active_tab', 'policy');
        }
    }*/
        
    // ***************update policy not add************
    private function ensureDefaultPoliciesExist($tenant_id)
    {
        $defaultPolicies = [
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'description' => 'Please read these terms and conditions carefully before using our service. These terms outline the rules and regulations for the use of our platform.',
            ],
            [
                'title' => 'Official Rule Book & Code of Conduct',
                'slug' => 'official-rule-book-code-of-conduct',
                'description' => 'This official rule book and code of conduct outlines the expected behavior, ethics, and professional standards for all employees. Adherence to these guidelines is mandatory.',
            ],
            [
                'title' => 'POSH Policy',
                'slug' => 'posh-policy',
                'description' => 'Prevention of Sexual Harassment (POSH) Policy ensures a safe and respectful workplace for all employees. This policy outlines the procedures for reporting and addressing complaints.',
            ],
            [
                'title' => 'Travel Allowance Policy',
                'slug' => 'travel-allowance-policy',
                'description' => 'This travel allowance policy outlines the guidelines and reimbursement procedures for business travel expenses incurred by employees during official duties.',
            ],
        ];

        foreach ($defaultPolicies as $policyData) {
            $exists = PolicyTermsCondition::where('tenant_id', $tenant_id)
                        ->where('slug', $policyData['slug'])
                        ->exists();
            if (!$exists) {
                PolicyTermsCondition::create([
                    'tenant_id'   => $tenant_id,
                    'title'       => $policyData['title'],
                    'slug'        => $policyData['slug'],
                    'description' => $policyData['description'],
                    'status'      => 'active',
                ]);

                Log::info('Default policy created automatically', [
                    'tenant_id' => $tenant_id,
                    'slug' => $policyData['slug'],
                    'title' => $policyData['title']
                ]);
            }
        }
    }

    public function panelUpdate(Request $request)
    {
        $request->validate([
            'paid' => 'nullable|numeric|min:0',
            'prefix' => 'nullable|string',
            'half_day_time' => 'nullable',
            'full_day_time' => 'nullable',
            'max_paid_leave_apply' => 'nullable|numeric|min:0',
        ]);
    
        try {
    
            Log::info('Panel Setting update started', [
                'tenant_id' => getTenantId(),
                'user_id' => auth()->id(),
            ]);
    
            $tenant = Tenant::findOrFail(getTenantId());
            $oldData = $tenant->only([
                        'id',
                        'name',
                        'phone',
                        'paid',
                        'prefix',
                        'half_day_time',
                        'full_day_time',
                        'max_paid_leave_apply',
                    ]);
            $tenant->update([
                'paid' => $request->paid,
                'prefix' => $request->prefix,
                'half_day_time' => $request->half_day_time,
                'full_day_time' => $request->full_day_time,
                'max_paid_leave_apply' => $request->max_paid_leave_apply,
            ]);
            $newData = $tenant->fresh()->only([
                    'id',
                    'name',
                    'phone',
                    'paid',
                    'prefix',
                    'half_day_time',
                    'full_day_time',
                    'max_paid_leave_apply',
                ]);
        
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'tenants',
                'reference_id' => $tenant->id,
                'tenant_id'    => $tenant->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $newData,
            ]);
    
            Log::info('Panel Setting updated successfully', [
                'tenant_id' => $tenant->id,
            ]);
    
            // return back()
            //     ->with('success', 'Panel Setting updated successfully.')
            //     ->with('active_tab', 'panel');
                return redirect()
                    ->route('admin.setting.index')
                    ->with('success', 'Panel updated successfully.')
                    ->with('active_tab', 'panel');
    
        }
            catch (\Exception $e) {
    
                Log::error('Panel Setting update failed', [
                    'tenant_id' => getTenantId(),
                    'user_id' => auth()->id(),
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);
    
                return back()
                    ->withInput()
                    ->with('error', 'Something went wrong.')
                    ->with('active_tab', 'panel');
            }
    
    
    }
    

      // Offer Letter Template Save
    public function saveOfferLetter(Request $request)
    {
    
        $request->validate([
            'offer_letter' => 'nullable',
        ]);

        try {

            TenantSetting::updateOrCreate(
                [
                    'tenant_id' => getTenantId(),
                ],
                [
                    'offer_letter' => $request->offer_letter,
                ]
            );

            return redirect()
                ->route('admin.setting.index')
                ->with('success', 'Offer Letter updated successfully.')
                ->with('active_tab', 'offer-letter');

        } catch (\Exception $e) {

            Log::error('Offer Letter Save Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong.')
                ->with('active_tab', 'offer-letter');
        }
    }

    // Salary Slip Template Save
    public function saveSalarySlip(Request $request)
    {

            $request->validate([
            'salary_slip' => 'nullable',
        ]);

        try {

            TenantSetting::updateOrCreate(
                [
                    'tenant_id' => getTenantId(),
                ],
                [
                    'salary_slip' => $request->salary_slip,
                ]
            );

            return redirect()
                ->route('admin.setting.index')
                ->with('success', 'Salary Slip updated successfully.')
                ->with('active_tab', 'salary-slip');

        } catch (\Exception $e) {

            Log::error('Salary Slip Save Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong.')
                ->with('active_tab', 'salary-slip');
        }
            
    }

    /*************************** END ***************************/ 
}