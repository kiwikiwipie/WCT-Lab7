
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="min-w-0 md:col-span-6">
    </div>

    <div class="min-w-0 md:col-span-6">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-12">

            <div class="min-w-0 md:col-span-6">
                @includeUnless(empty($companies_data), 'contacts._company-selection')
            </div>

            <div class="min-w-0 md:col-span-6">

                <div class="flex items-stretch mb-4">

                    <input
                        aria-label="Search contacts"
                        class="block min-w-0 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm"
                        id="contact-search"
                        placeholder="Search..."
                        type="search"
                    />

                    <div class="flex shrink-0 gap-1 pl-1">

                        <button
                            aria-label="Reset filters"
                            class="rounded-md border px-3 py-2 text-sm text-gray-600"
                            data-reset-filters=""
                            type="button"
                        >
                            Reset
                        </button>

                        <button
                            aria-label="Search contacts"
                            class="rounded-md border px-3 py-2 text-sm text-gray-600"
                            data-search=""
                            id="button-addon2"
                            type="button"
                        >
                            Search
                        </button>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
