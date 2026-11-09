{{-- WhatsApp button. Expects: $url (null when the guardian has no phone), $title --}}
@if($url)
    <a href="{{ $url }}" target="_blank" rel="noopener" class="btn btn-sm text-white" style="background:#25D366" title="{{ $title }}">
        <i class="fab fa-whatsapp"></i>
    </a>
@else
    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="No guardian phone number on file">
        <i class="fab fa-whatsapp"></i>
    </button>
@endif
