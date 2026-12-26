@if ($faqs->isNotEmpty())
<x-section id="faq" title="Frequently asked questions" soft split>
    <x-faq-list :$faqs />
</x-section>
@endif
