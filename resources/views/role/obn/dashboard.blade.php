@extends('layouts.app')

@section('header')
    <x-header 
        title="Dashboard"
        :customSubtitle="
            '<p class=\'page-subtitle\'>
                Latest update on 
                <span id=\'latest-update\'>'.now()->format('l, d M Y H:i').' (GMT +7)</span>
                <i class=\'fa-solid fa-arrows-rotate refresh-time\' onclick=\'refreshTime()\'></i>
            </p>'
        "
    />

    @endsection
    
    @section('content')
    
    <x-filter-header :branches="['Dili', 'Singapore', 'Shanghai', 'Hong Kong', 'Cayman Island', 'London']" class="mt-3" />
    
    <div class="dashboard-wrapper">
    
        <div class="main-content">
            

        <x-card>
            <div class="d-flex flex-row align-items-center justify-content-between">
                <div class="d-flex flex-column gap-3">
                    <span>Gap to Target</span>
                    <h2>11 November 2025</h2>
                </div>
                <div class="d-flex flex-column gap-3">
                    <span>Gap vs Target</span>
                    <h2>60%</h2>
                </div>
            </div>

            <div id="branchPerformanceChart"></div>
        </x-card>

        <div class="row row-cols-md-2 row-cols-1 g-3">
            <div class="col">
                <x-card extraClass="card-stat">
                    <div class="card-stat-header">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-cash"></i>
                            <h4>Current Cost of Fund</h4>
                        </span>
                        <span class="stat-detail">
                            <i class="bi bi-arrow-up-right"></i>
                            <span>+0.8% from last day</span>
                        </span>
                    </div>
    
                    <div class="card-stat-body">
                        <span class="counter stat-count">4.35<span class="stat-suffix">%</span></span>
                        <p>Average CoF from interoffice/MM data</p>
                    </div>
                </x-card>
            </div>
            <div class="col">
                <x-card extraClass="card-stat">
                    <div class="card-stat-header">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-cash"></i>
                            <h4>Available at Nostro (USD)</h4>
                        </span>
                    </div>
    
                    <div class="card-stat-body">
                        <span class="counter stat-count">38.5<span class="stat-suffix">M</span></span>
                        <p>Liquid cash available on HO accounts (local cc)</p>
                    </div>
                </x-card>
            </div>
            <div class="col">
                <x-card extraClass="card-stat">
                    <div class="card-stat-header">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-plus-slash-minus"></i>
                            <h4>Minimum Offered Rate</h4>
                        </span>
                    </div>
    
                    <div class="card-stat-body">
                        <span class="counter stat-count">4.60<span class="stat-suffix">%</span></span>
                        <p>Liquid cash available on HO accounts (local cc)</p>
                    </div>
                </x-card>
            </div>
            <div class="col">
                <x-card extraClass="card-stat">
                    <div class="card-stat-header">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-graph-up"></i>
                            <h4>Trade Finance Distributed (USD)</h4>
                        </span>
                    </div>
    
                    <div class="card-stat-body">
                        <span class="counter stat-count">95.8<span class="stat-suffix">M</span></span>
                        <p>Current TF volume in KLN balance sheet</p>
                    </div>
                </x-card>
            </div>
        </div>

        <x-card>
            <div class="d-flex flex-row align-items-center gap-2">
                <i class="fa-solid fa-calendar"></i>
                <h4>Maturity Date</h4>
            </div>

            <x-table 
                :headers="['Overseas Office', 'T+1', 'T+3', 'T+7']" 
                :sortable-columns="[1]"
            >
                <tr>
                    <td>Dili</td>
                    <td>USD 100,000.00</td>
                    <td>USD 100,000.00</td>
                    <td>USD 100,000.00</td>
                </tr>
                <tr> 
                    <td>Singapore</td>
                    <td>USD 100,000.00</td>
                    <td>USD 100,000.00</td>
                    <td>USD 100,000.00</td>
                </tr>
                <tr>
                    <td>Shanghai</td>
                    <td>USD 100,000.00</td>
                    <td>USD 100,000.00</td>
                    <td>USD 100,000.00</td>
                </tr> 
                <tr> 
                    <td>Hong Kong</td> 
                    <td>USD 100,000.00</td> 
                    <td>USD 100,000.00</td> 
                    <td>USD 100,000.00</td> 
                </tr> 
                <tr> 
                    <td>Cayman Island</td> 
                    <td>USD 100,000.00</td>
                    <td>USD 100,000.00</td> 
                    <td>USD 100,000.00</td> 
                </tr> 
                <tr> 
                    <td>London</td> 
                    <td>USD 100,000.00</td> 
                    <td>USD 100,000.00</td> 
                    <td>USD 100,000.00</td> 
                </tr>
            </x-table>
        </x-card>

        <x-card>
            <div class="d-flex flex-row align-items-start justify-content-between">
                <div class="d-flex flex-column gap-1">
                    <h4>Nostro Position Over Time</h4>
                    <h2>USD 38.5</h2>
                </div>

                <span class="stat-detail">
                    <i class="bi bi-arrow-up-right"></i>
                    <span>+0.8% from last day</span>
                </span>
            </div>

            <div id="positionForecastChart"></div>
        </x-card>

        <x-card>
            <div class="d-flex flex-column gap-3">

                {{-- Header --}}
                <div class="d-flex flex-row align-items-center gap-2">
                    <i class="bi bi-arrows-fullscreen"></i>
                    <h4 class="m-0">FX Exposure Composition</h4>
                </div>

                {{-- Horizontal Bar --}}
                <div class="exposure-bar-wrapper">
                    <div class="exposure-segment usd" style="--value: 60%">60%</div>
                    <div class="exposure-segment eur" style="--value: 15%">15%</div>
                    <div class="exposure-segment cny" style="--value: 10%">10%</div>
                    <div class="exposure-segment sgd" style="--value: 10%">10%</div>
                    <div class="exposure-segment other" style="--value: 5%">5%</div>
                </div>

                {{-- Legend --}}
                <div class="d-flex flex-column gap-2 exposure-legend">
                    <div class="legend-row">
                        <div class="legend-item">
                            <span class="dot usd"></span> USD
                        </div>
                        <span class="legend-value">60M</span>
                    </div>

                    <div class="legend-row">
                        <div class="legend-item">
                            <span class="dot eur"></span> EUR
                        </div>
                        <span class="legend-value">15M</span>
                    </div>

                    <div class="legend-row">
                        <div class="legend-item">
                            <span class="dot cny"></span> CNY
                        </div>
                        <span class="legend-value">10M</span>
                    </div>

                    <div class="legend-row">
                        <div class="legend-item">
                            <span class="dot sgd"></span> SGD
                        </div>
                        <span class="legend-value">10M</span>
                    </div>

                    <div class="legend-row">
                        <div class="legend-item">
                            <span class="dot other"></span> Other Currency
                        </div>
                        <span class="legend-value">5M</span>
                    </div>
                </div>

            </div>
        </x-card>

        </div>

        <div class="sidebar-content">
            <x-card>
                <div class="todo-flatpickr-container">

                    {{-- Header --}}
                    <div class="todo-header">
                        <div class="left">
                            <i class="bi bi-list-task"></i>
                            <span>To-Do</span>
                        </div>
                    </div>

                    {{-- Calendar --}}
                    <div id="todoCalendar"></div>

                    {{-- Task List (dummy) --}}
                    <div class="todo-task">
                        <div class="task-left">
                            <span class="dot blue"></span>
                            <div>
                                <div class="task-date">Monday, 29 Nov 2025</div>
                                <div class="task-title">Request Fund</div>
                                <div class="task-desc">From Cayman Island</div>
                            </div>
                        </div>
                        <button class="task-btn">Open Ticket</button>
                    </div>

                </div>
            </x-card>






        <x-card>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex flex-row gap-1 align-items-center">
                        <i class="fa-solid fa-calendar"></i>
                        <h4>Cut of Time & Holiday</h4>
                    </div>
                    <p id="latest-update">{{ now()->format('l, d M Y H:i') }} (GMT +7)</p>
                </div>
                <ul class="time-list">
                    <li class="time-item">
                        <div class="time-left">
                            <i class="fa-solid fa-check-circle"></i>
                            <span class="time-name">Dili</span>
                        </div>
                        <span class="time-right">13:00</span>
                    </li>
                    <li class="time-item">
                        <div class="time-left">
                            <i class="fa-solid fa-check-circle"></i>
                            <span class="time-name">Singapore, Shanghai,<br>Hong Kong</span>
                        </div>
                        <span class="time-right">14:00</span>
                    </li>
                    <li class="time-item">
                        <div class="time-left">
                            <i class="fa-solid fa-check-circle"></i>
                            <span class="time-name">Cayman Island, London</span>
                        </div>
                        <span class="time-right">18:00</span>
                    </li>
                </ul>
            </div>
        </x-card>

        {{-- Top Client Import --}}
        <x-card>
            <div class="top-client-card d-flex flex-column gap-3">
                <div class="top-client-header d-flex flex-row align-items-center justify-content-between">
                    <div class="d-flex flex-row align-items-center gap-1">
                        <i class="bi bi-building"></i>
                        <h4>Top Client Import</h4>
                    </div>
                    <a href="#" class="top-client-link">Show All</a>
                </div>

                <ul class="top-client-list">
                    <li>
                        <span class="top-client-rank">1</span>
                        <div class="top-client-item">
                            <p class="top-client-name">Toyotama Sukses</p>
                            <p class="top-client-sector">Manufacture</p>
                        </div>
                    </li>
                    <li>
                        <span class="top-client-rank">2</span>
                        <div class="top-client-item">
                            <p class="top-client-name">PT Mobilindo Jaya</p>
                            <p class="top-client-sector">Automotive</p>
                        </div>
                    </li>
                    <li>
                        <span class="top-client-rank">3</span>
                        <div class="top-client-item">
                            <p class="top-client-name">PT Indobaru</p>
                            <p class="top-client-sector">Food & Beverages</p>
                        </div>
                    </li>
                    <li>
                        <span class="top-client-rank">4</span>
                        <div class="top-client-item">
                            <p class="top-client-name">Rezeki Durian Runtuh</p>
                            <p class="top-client-sector">Agriculture</p>
                        </div>
                    </li>
                    <li>
                        <span class="top-client-rank">5</span>
                        <div class="top-client-item">
                            <p class="top-client-name">PT Kencana Indonesia</p>
                            <p class="top-client-sector">Oil & Gas</p>
                        </div>
                    </li>
                </ul>
            </div>
        </x-card>

        {{-- Top Client Export --}}
        <x-card>
            <div class="top-client-card d-flex flex-column gap-3">
                <div class="top-client-header d-flex flex-row align-items-center justify-content-between">
                    <div class="d-flex flex-row align-items-center gap-1">
                        <i class="bi bi-building"></i>
                        <h4>Top Client Export</h4>
                    </div>
                    <a href="#" class="top-client-link">Show All</a>
                </div>

                <ul class="top-client-list">
                    <li>
                        <span class="top-client-rank">1</span>
                        <div class="top-client-item">
                            <p class="top-client-name">Toyotama Sukses</p>
                            <p class="top-client-sector">Manufacture</p>
                        </div>
                    </li>
                    <li>
                        <span class="top-client-rank">2</span>
                        <div class="top-client-item">
                            <p class="top-client-name">PT Mobilindo Jaya</p>
                            <p class="top-client-sector">Automotive</p>
                        </div>
                    </li>
                    <li>
                        <span class="top-client-rank">3</span>
                        <div class="top-client-item">
                            <p class="top-client-name">PT Indobaru</p>
                            <p class="top-client-sector">Food & Beverages</p>
                        </div>
                    </li>
                    <li>
                        <span class="top-client-rank">4</span>
                        <div class="top-client-item">
                            <p class="top-client-name">Rezeki Durian Runtuh</p>
                            <p class="top-client-sector">Agriculture</p>
                        </div>
                    </li>
                    <li>
                        <span class="top-client-rank">5</span>
                        <div class="top-client-item">
                            <p class="top-client-name">PT Kencana Indonesia</p>
                            <p class="top-client-sector">Oil & Gas</p>
                        </div>
                    </li>
                </ul>
            </div>
        </x-card>
        
        <x-card>
            <div class="market-news-card">
                <div class="market-news-header">
                    <div class="d-flex flex-row align-items-center gap-1">
                        <i class="bi bi-shop"></i>
                        <h4>Market News</h4>
                    </div>
                    <a href="#" class="market-news-link">Show All</a>
                </div>

                <ul class="market-news-list">
                    <li>
                        <div class="market-news-content">
                            <p class="market-news-title">Perkuat Transformasi Digital untuk Dorong Ekonomi Nasional, Bank Mandiri...</p>
                            <p class="market-news-date">08 Nov 2025</p>
                        </div>
                        <img src="https://via.placeholder.com/50x50" alt="" class="market-news-thumb">
                    </li>

                    <li>
                        <div class="market-news-content">
                            <p class="market-news-title">Berkat Eksportir & Investor, Purbaya Sebut Tekanan Rupiah Kian Reda</p>
                            <p class="market-news-date">08 Nov 2025</p>
                        </div>
                        <img src="https://via.placeholder.com/50x50" alt="" class="market-news-thumb">
                    </li>

                    <li>
                        <div class="market-news-content">
                            <p class="market-news-title">Prabowo Minta Bahlil Hitung Cadangan Nikel Cs RI, Ini Data Terbarunya</p>
                            <p class="market-news-date">08 Nov 2025</p>
                        </div>
                        <img src="https://via.placeholder.com/50x50" alt="" class="market-news-thumb">
                    </li>
                </ul>
            </div>
        </x-card>

        </div>
    </div>

@endsection