@if(session('lead_success'))
    <div data-lead-feedback="1" class="{{ $successClass ?? 'bg-emerald-50 border border-emerald-200 text-emerald-900' }} p-4 rounded-xl text-sm font-bold text-center">
        <i class="fa-solid fa-circle-check ml-1.5"></i>
        <span>{{ session('lead_success') }}</span>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div data-lead-feedback="1" class="bg-rose-50 border border-rose-200 text-rose-900 p-4 rounded-xl text-xs font-bold text-right space-y-1">
        <div class="flex items-center gap-1.5">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>يرجى مراجعة البيانات المدخلة:</span>
        </div>
        <ul class="list-disc list-inside pr-4 font-normal space-y-0.5">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
