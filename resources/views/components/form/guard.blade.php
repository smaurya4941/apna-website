{{-- Spam protection for public forms, checked by App\Support\FormGuard. People and screen readers skip it. --}}
@use('App\Support\FormGuard')

<div class="hidden" aria-hidden="true">
    <label>Leave this field empty <input type="text" name="{{ FormGuard::TRAP }}" tabindex="-1" autocomplete="off"></label>
</div>
<input type="hidden" name="{{ FormGuard::TOKEN }}" value="{{ FormGuard::token(old(FormGuard::TOKEN)) }}">
