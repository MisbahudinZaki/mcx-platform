@props([
    'branches' => [], // array data branch
])

<div class="filter-header d-flex flex-wrap align-items-center gap-3">
    <div class="filter-dropdown">
        <select class="form-select filter-select" name="branch">
            <option selected>All Overseas Branch</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch }}">{{ $branch }}</option>
            @endforeach
        </select>
    </div>

    <div class="filter-date position-relative">
        <input type="text" id="filterDate" class="form-control filter-date-input" placeholder="Today" readonly>
        <i class="bi bi-calendar"></i>
    </div>
</div>