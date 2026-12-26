<a href="{{ config('company.whatsapp_url') }}?text={{ rawurlencode('Hi ' . config('company.name') . ', I would like to discuss a project.') }}"
   target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp" title="Chat with us on WhatsApp"
   class="fixed bottom-4 right-4 z-30 flex h-14 w-14 items-center justify-center rounded-full bg-green-700 text-white shadow-lg transition-colors hover:bg-green-800 sm:bottom-6 sm:right-6">
    <x-icon name="whatsapp" class="h-7 w-7" />
</a>
