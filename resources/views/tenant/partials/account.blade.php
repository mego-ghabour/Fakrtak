                    <!-- TAB 10: ACCOUNT PROFILE & PASSWORD -->
                    <div id="tab-account" class="tab-content hidden space-y-6">
                        <div class="border border-[#e3e9f0] rounded-xl p-5 sm:p-6 bg-white space-y-5">
                            <div>
                                <h3 class="text-sm font-bold text-[#0f2537]">بيانات الحساب وكلمة المرور</h3>
                                <p class="text-xs text-[#4a6070]">قم بتحديث بيانات دخولك أو تغيير كلمة المرور الخاصة بحسابك.</p>
                            </div>
                            <form action="{{ route('tenant.profile.update') }}" method="POST" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">الاسم *</label>
                                        <input type="text" name="name" value="{{ $user->name }}" required class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] text-[#0f2537]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">البريد الإلكتروني للدخول *</label>
                                        <input type="email" name="email" value="{{ $user->email }}" required class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] text-[#0f2537] font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">رقم الجوال</label>
                                        <input type="text" name="phone" value="{{ $user->phone }}" class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] text-[#0f2537] font-mono dir-ltr">
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-[#eff3f8] grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">كلمة المرور الحالية</label>
                                        <input type="password" name="current_password" placeholder="اتركها فارغة إذا لم ترغب بالتغيير" class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] text-[#0f2537] dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">كلمة المرور الجديدة</label>
                                        <input type="password" name="new_password" placeholder="6 أحرف على الأقل" class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] text-[#0f2537] dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1.5">تأكيد كلمة المرور الجديدة</label>
                                        <input type="password" name="new_password_confirmation" placeholder="أعد كتابة كلمة المرور" class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] text-[#0f2537] dir-ltr">
                                    </div>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="px-5 h-9 bg-[#0f2537] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition">
                                        تحديث بيانات الحساب
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
