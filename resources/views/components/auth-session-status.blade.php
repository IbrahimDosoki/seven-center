@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'success-state', 'style' => 'display:block;margin-bottom:20px;padding:16px;']) }}>
        <div class="success-ico" style="width:40px;height:40px;margin-bottom:12px;">
            <i data-lucide="check" style="width:20px;height:20px;"></i>
        </div>
        <p style="font-size:13.5px;color:var(--success);font-weight:600;">
            {{ $status }}
        </p>
    </div>
@endif
