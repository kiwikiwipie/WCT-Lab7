
<select
    aria-label="Filter by company"
    class="block min-w-0 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm"
    id="company-filter"
>
    <option value="" selected>All Companies</option>

    @foreach ($companies_data as $id => $company)
        <option value="{{ $id }}">
            {{ $company['name'] }}
        </option>
    @endforeach
</select>
