<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    /**
     * List all platform merchants and users
     */
    public function index(Request $request)
    {
        $query = User::with(['sites' => function ($q) {
            $q->select('id', 'user_id', 'business_name', 'slug', 'theme', 'subscription_status');
        }])->latest();

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role') && $request->role !== 'all') {
            if ($request->role === 'admin') {
                $query->whereIn('role', ['super_admin', 'admin']);
            } else {
                $query->where('role', 'tenant_owner');
            }
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->paginate(15)->withQueryString();

        $userStats = User::selectRaw("
            COUNT(*) as total_users,
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_users,
            SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as disabled_users,
            SUM(CASE WHEN role = 'tenant_owner' THEN 1 ELSE 0 END) as merchants_count
        ")->first();

        $totalUsers = (int) ($userStats->total_users ?? 0);
        $activeUsers = (int) ($userStats->active_users ?? 0);
        $disabledUsers = (int) ($userStats->disabled_users ?? 0);
        $merchantsCount = (int) ($userStats->merchants_count ?? 0);

        return view('dashboard.users', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'disabledUsers',
            'merchantsCount'
        ));
    }

    /**
     * Create a new merchant user from Admin panel
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:50',
            'password' => 'required|string|min:6',
            'role' => 'nullable|string|in:tenant_owner,admin',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? 'tenant_owner',
            'is_active' => true,
        ]);

        return back()->with('success', "تم إنشاء حساب «{$user->name}» بنجاح.");
    }

    /**
     * Toggle user active status
     */
    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'لا يمكنك تعطيل حسابك الشخصي أثناء تسجيل الدخول.']);
        }

        $user->update(['is_active' => !$user->is_active]);
        $msg = $user->is_active
            ? "تم تفعيل حساب «{$user->name}»."
            : "تم تعطيل حساب «{$user->name}» مؤقتاً.";

        return back()->with('success', $msg);
    }

    /**
     * Impersonate a merchant user for support
     */
    public function impersonate(Request $request, User $user)
    {
        $admin = Auth::user();
        if (!$admin || !$admin->isSuperAdmin()) {
            abort(403);
        }

        if ($user->id === $admin->id) {
            return back()->with('success', 'أنت مسجل دخولك بهذا الحساب بالفعل.');
        }

        if (!$user->is_active) {
            return back()->withErrors(['user' => 'لا يمكن الدخول بحساب معطل؛ فعّل الحساب أولاً.']);
        }

        $request->session()->put('impersonator_admin_id', $admin->id);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tenant.dashboard')
            ->with('success', "أنت تتصفح الآن لوحة التاجر «{$user->name}» بوضع الدعم الفني.");
    }

    /**
     * Return from impersonation back to Super Admin panel
     */
    public function leaveImpersonation(Request $request)
    {
        $adminId = $request->session()->get('impersonator_admin_id');
        if (!$adminId) {
            abort(403, 'لا توجد جلسة دعم نشطة.');
        }

        $admin = User::find($adminId);
        if (!$admin || !$admin->isSuperAdmin()) {
            $request->session()->forget('impersonator_admin_id');
            abort(403);
        }

        $request->session()->forget('impersonator_admin_id');
        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('sites.index')->with('success', 'تمت العودة إلى لوحة الإدارة العليا بنجاح.');
    }
}
