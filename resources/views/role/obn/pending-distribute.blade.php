@extends('layouts.app')

@section('header')
    <x-header 
        title="Pending Distribute"
        :customSubtitle="
            '<p class=\'page-subtitle\'>
                Your task to complete and deal transaction
            </p>'
        "
    />

@endsection

@section('content')

<div class="d-flex flex-row align-items-center justify-content-between">
    <div class="search-wrapper">
        <i class="bi bi-search"></i>
        <input 
            type="text" 
            id="tableSearchInput" 
            placeholder="Search by Deal ID or Counterparty Name"
            class="table-search-input"
        >
    </div>

    <div class="show-entries">
        <label for="showEntries">Show</label>
        <select id="showEntries">
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="30">30</option>
            <option value="50">50</option>
        </select>
    </div>
</div>


<x-table 
    :headers="['Deal ID', 'Counterparty', 'Maturity Date', 'Currency', 'Amount', 'Rate', 'Status', 'Action']" 
    :sortable-columns="['Deal ID', 'Maturity Date', 'Amount', 'Rate']"
>
    <tr>
        <td><a href="#">FO-2025-01</a></td>
        <td>PT Indo Sukses Makmur</td>
        <td>01 Sep 2025</td>
        <td>USD</td>
        <td>70,000.00</td>
        <td>7.25%</td>
        <td><span class="badge badge-warning">Pending</span></td>
        <td><button class="btn btn-distribute btn-accent" data-open="distributeModal">Distribute</button></td>
    </tr>
    <tr>
        <td><a href="#">FO-2025-02</a></td>
        <td>PT Indobaru Jaya</td>
        <td>01 Sep 2025</td>
        <td>USD</td>
        <td>75,000.00</td>
        <td>7.20%</td>
        <td><span class="badge badge-warning">Pending</span></td>
        <td><button class="btn btn-distribute btn-accent" data-open="distributeModal">Distribute</button></td>
    </tr>
    <tr>
        <td><a href="#">FO-2025-03</a></td>
        <td>PT Kopra Global Area</td>
        <td>01 Sep 2025</td>
        <td>USD</td>
        <td>80,000.00</td>
        <td>7.20%</td>
        <td><span class="badge badge-warning">Pending</span></td>
        <td><button class="btn btn-distribute btn-accent" data-open="distributeModal">Distribute</button></td>
    </tr>
    <tr>
        <td><a href="#">FO-2025-04</a></td>
        <td>Menuju Bahagia Inc.</td>
        <td>01 Sep 2025</td>
        <td>USD</td>
        <td>90,000.00</td>
        <td>7.35%</td>
        <td><span class="badge badge-warning">Pending</span></td>
        <td><button class="btn btn-distribute btn-accent" data-open="distributeModal">Distribute</button></td>
    </tr>
    <tr>
        <td><a href="#">FO-2025-05</a></td>
        <td>PT Pindad Indonesia</td>
        <td>01 Sep 2025</td>
        <td>USD</td>
        <td>30,000.00</td>
        <td>7.25%</td>
        <td><span class="badge badge-warning">Pending</span></td>
        <td><button class="btn btn-distribute btn-accent" data-open="distributeModal">Distribute</button></td>
    </tr>
    <tr>
        <td><a href="#">FO-2025-06</a></td>
        <td>PT Hyundai Indonesia</td>
        <td>01 Sep 2025</td>
        <td>USD</td>
        <td>30,000.00</td>
        <td>7.25%</td>
        <td><span class="badge badge-warning">Pending</span></td>
        <td><button class="btn btn-distribute btn-accent" data-open="distributeModal">Distribute</button></td>
    </tr>
</x-table>

@if ('modal')
    <x-modal id="distributeModal">
    {{-- Header --}}
    <x-slot name="header">
        <div class="d-flex flex-column gap-1">
            <h4>Distribute Trade Asset</h4>
            <div class="distribute-id-wrapper">Deal ID: FO-2025-01</div>
        </div>
    </x-slot>

    {{-- Body --}}
    <x-card class="mb-3">
        <div class="d-flex flex-column gap-3">
            <h5>Trade Information</h5>

            <div class="row row-cols-lg-5 row-cols-1 g-3">
                <div class="col">
                    <div class="info-label">Counterparty</div>
                    <div class="info-value">PT Indo Sukses Makmur</div>
                </div>
                <div class="col">
                    <div class="info-label">Currency</div>
                    <div class="info-value">USD</div>
                </div>
                <div class="col">
                    <div class="info-label">Amount</div>
                    <div class="info-value">USD 180,000.00</div>
                </div>
                <div class="col">
                    <div class="info-label">Maturity Date</div>
                    <div class="info-value">01 Sep 2025</div>
                </div>
                <div class="col">
                    <div class="info-label">Target Yield</div>
                    <div class="info-value">4.60%</div>
                </div>
            </div>
        </div>
    </x-card>

    {{-- Table Section --}}
    <x-card>
        <x-table 
            :headers="['', 'Overseas Office', 'Status', 'Available Nostro', 'TF Exposure', 'Suggested Rate', 'CoF', 'CoF Margin', 'Remark', 'Match Confidence']"
        >
            {{-- Row 1 --}}
            <tr class="selected-row">
                <td><input type="radio" name="office" checked></td>
                <td>Bank Mandiri Singapore</td>
                <td><span class="status-dot green"></span> Available</td>
                <td>USD 30,8M</td>
                <td>USD 10,8M</td>
                <td>4,60%</td>
                <td>7,25%</td>
                <td>+0,5%</td>
                <td><span class="badge badge-recommend">Recommendation</span></td>
                <td>
                    <div class="confidence-bar green" style="--value: 0.9"></div>
                </td>
            </tr>

            {{-- Row 2 --}}
            <tr>
                <td><input type="radio" name="office"></td>
                <td>Bank Mandiri Shanghai</td>
                <td><span class="status-dot green"></span> Available</td>
                <td>USD 27,3M</td>
                <td>USD 10,8M</td>
                <td>4,60%</td>
                <td>7,30%</td>
                <td>+1,0%</td>
                <td>Best Maturity Match</td>
                <td>
                    <div class="confidence-bar green" style="--value: 0.85"></div>
                </td>
            </tr>

            {{-- Row 3 --}}
            <tr>
                <td><input type="radio" name="office"></td>
                <td>Bank Mandiri Hong Kong</td>
                <td><span class="status-dot green"></span> Available</td>
                <td>USD 45,3M</td>
                <td>USD 10,8M</td>
                <td>4,60%</td>
                <td>7,30%</td>
                <td>+2,0%</td>
                <td>Balanced Option</td>
                <td>
                    <div class="confidence-bar yellow" style="--value: 0.7"></div>
                </td>
            </tr>

            {{-- Row 4 --}}
            <tr>
                <td><input type="radio" name="office"></td>
                <td>Bank Mandiri Europe Limited</td>
                <td><span class="status-dot green"></span> Available</td>
                <td>USD 50,3M</td>
                <td>USD 10,8M</td>
                <td>4,60%</td>
                <td>7,30%</td>
                <td>+2,5%</td>
                <td>-</td>
                <td>
                    <div class="confidence-bar yellow" style="--value: 0.5"></div>
                </td>
            </tr>

            {{-- Row 5 --}}
            <tr>
                <td><input type="radio" name="office"></td>
                <td>Bank Mandiri Dili</td>
                <td><span class="status-dot green"></span> Available</td>
                <td>USD 40,0M</td>
                <td>USD 10,8M</td>
                <td>4,60%</td>
                <td>7,30%</td>
                <td>+3,0%</td>
                <td>-</td>
                <td>
                    <div class="confidence-bar orange" style="--value: 0.4"></div>
                </td>
            </tr>

            {{-- Row 6 --}}
            <tr>
                <td><input type="radio" name="office"></td>
                <td>Bank Mandiri Cayman</td>
                <td><span class="status-dot red"></span> Cut Off</td>
                <td>USD 18,0M</td>
                <td>USD 10,8M</td>
                <td>4,60%</td>
                <td>7,30%</td>
                <td>+4,0%</td>
                <td>-</td>
                <td>
                    <div class="confidence-bar red" style="--value: 0.25"></div>
                </td>
            </tr>
        </x-table>
    </x-card>

    {{-- Footer --}}
    <x-slot name="footer">
        <div class="d-flex flex-md-row flex-column gap-3 align-items-center justify-content-end">
            <button class="btn btn-secondary" data-close="distributeModal">Cancel</button>
            <button class="btn btn-accent">Confirm & Distribute</button>
        </div>
    </x-slot>
</x-modal>

@endif

@endsection