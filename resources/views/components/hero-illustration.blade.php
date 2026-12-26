{{-- Original drawing: an order placed on a phone arrives in the office system. Decoration only. --}}
<svg {{ $attributes }} viewBox="0 0 600 470" fill="none" aria-hidden="true" font-family="Figtree Variable, Figtree Fallback, sans-serif">
    <!-- Office system -->
    <rect x="60" y="20" width="520" height="350" rx="14" fill="#fff" stroke="#cbd5e1" stroke-width="2" />
    <path d="M60 58h520" stroke="#e2e8f0" stroke-width="2" />
    <g fill="#cbd5e1"><circle cx="82" cy="39" r="5" /><circle cx="99" cy="39" r="5" /><circle cx="116" cy="39" r="5" /></g>
    <path d="M61 59h109v310H74a13 13 0 0 1-13-13z" fill="#f8fafc" />
    <path d="M170 59v310" stroke="#e2e8f0" stroke-width="2" />
    <rect x="76" y="80" width="80" height="28" rx="6" fill="#2563eb" />
    <text x="88" y="99" fill="#fff" font-size="13" font-weight="600">Orders</text>
    <g fill="#475569" font-size="13"><text x="88" y="133">Products</text><text x="88" y="163">Customers</text><text x="88" y="193">Invoices</text><text x="88" y="223">Reports</text></g>
    <text x="194" y="98" fill="#0f172a" font-size="18" font-weight="700">Orders</text>
    <rect x="476" y="78" width="84" height="28" rx="6" fill="#fff" stroke="#cbd5e1" stroke-width="1.5" />
    <text x="492" y="97" fill="#0f172a" font-size="13" font-weight="600">Export</text>

    <rect x="188" y="122" width="374" height="50" rx="8" fill="#eff6ff" stroke="#2563eb" stroke-width="2" />
    @foreach ([[147, 'Desk lamp', 'New', '#1d4ed8', '#dbeafe'], [205, 'Office chair', 'Packed', '#475569', '#f1f5f9'], [257, 'Bookshelf', 'Shipped', '#475569', '#f1f5f9'], [309, 'Wall clock', 'Delivered', '#475569', '#f1f5f9']] as [$y, $item, $status, $ink, $fill])
        <rect x="202" y="{{ $y - 13 }}" width="26" height="26" rx="6" fill="{{ $fill }}" />
        <text x="242" y="{{ $y + 5 }}" fill="#0f172a" font-size="14" font-weight="600">{{ $item }}</text>
        <rect x="462" y="{{ $y - 13 }}" width="84" height="26" rx="13" fill="{{ $fill }}" />
        <text x="504" y="{{ $y + 4 }}" fill="{{ $ink }}" font-size="12" font-weight="600" text-anchor="middle">{{ $status }}</text>
        @unless ($loop->first || $loop->last)<path d="M188 {{ $y + 26 }}h374" stroke="#e2e8f0" stroke-width="1.5" />@endunless
    @endforeach

    <!-- Customer's phone -->
    <rect x="16" y="176" width="150" height="284" rx="24" fill="#0f172a" />
    <rect x="24" y="184" width="134" height="268" rx="17" fill="#fff" />
    <rect x="70" y="192" width="42" height="7" rx="3.5" fill="#0f172a" />
    <rect x="36" y="212" width="110" height="104" rx="10" fill="#eff6ff" />
    <path d="M91 234l24 30H67zM91 264v28M74 296h34" stroke="#2563eb" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
    <text x="36" y="342" fill="#0f172a" font-size="15" font-weight="700">Desk lamp</text>
    <text x="36" y="362" fill="#475569" font-size="12">Delivery in 2 days</text>
    <rect x="36" y="402" width="110" height="34" rx="8" fill="#2563eb" />
    <text x="91" y="424" fill="#fff" font-size="13" font-weight="600" text-anchor="middle">Place order</text>

    <!-- The order travels -->
    <path d="M150 419h170a24 24 0 0 0 24-24V182" stroke="#2563eb" stroke-width="2.5" stroke-dasharray="6 7" stroke-linecap="round" />
    <path d="m336 190 8-11 8 11" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
</svg>
