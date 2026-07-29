{{-- Tampilan: index --}}
@extends('layouts.app')

@section('title', 'Dashboard')

{{-- Bagian: content --}}
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-chart-pie me-2"></i>Global Supply Chain Risk Dashboard</h1>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Countries</h6>
                        <h2 class="mb-0">{{ $riskSummary['total'] }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-globe text-primary fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">High Risk Countries</h6>
                        <h2 class="mb-0 text-danger">{{ $riskSummary['high'] }}</h2>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded">
                        <i class="fas fa-triangle-exclamation text-danger fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Active Ports</h6>
                        <h2 class="mb-0">{{ $activePorts }} <small class="text-muted fs-6">/ {{ $totalPorts }}</small></h2>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="fas fa-ship text-info fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Avg Risk Score</h6>
                        <h2 class="mb-0">{{ number_format($riskSummary['average'], 1) }}</h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="fas fa-gauge-high text-warning fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">

    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-shield-halved me-2"></i>Risk Overview</h5>
                <a href="{{ route('analytics.index') }}" class="small">Details &rarr;</a>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span><span class="badge bg-success">&nbsp;</span> Low</span>
                    <strong>{{ $riskSummary['low'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span><span class="badge bg-warning">&nbsp;</span> Medium</span>
                    <strong>{{ $riskSummary['medium'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span><span class="badge bg-danger">&nbsp;</span> High</span>
                    <strong>{{ $riskSummary['high'] }}</strong>
                </div>
                <hr>
                <p class="small text-muted mb-1">Top high-risk countries</p>
                @forelse($highRiskCountries as $c)
                    <a href="{{ route('country.dashboard', $c->id) }}" class="d-flex justify-content-between text-decoration-none text-dark border-bottom py-1">
                        <span>{{ $c->flag_emoji }} {{ $c->name }}</span>
                        <span class="badge bg-danger">{{ number_format($c->latestRiskScore->total_risk ?? 0, 1) }}</span>
                    </a>
                @empty
                    <p class="text-muted small mb-0">No high risk countries right now.</p>
                @endforelse
            </div>
        </div>
    </div>


    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-money-bill-trend-up me-2"></i>Currency Overview</h5>
                <a href="{{ route('currency') }}" class="small">Details &rarr;</a>
            </div>
            <div class="card-body">
                @forelse($currencyOverview as $cur)
                    <div class="d-flex justify-content-between border-bottom py-1">
                        <span>{{ $cur['currency'] }} <span class="text-muted small">({{ $cur['country'] }})</span></span>
                        <span>
                            @if($cur['currency'] === ($latestRates['base'] ?? 'USD'))
                                {{ number_format(1, 4) }}
                            @elseif(isset($latestRates['rates'][$cur['currency']]))
                                {{ number_format($latestRates['rates'][$cur['currency']], 4) }}
                            @else
                                N/A
                            @endif
                        </span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No currency data available.</p>
                @endforelse
            </div>
        </div>
    </div>


    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-cloud-sun me-2"></i>Weather Summary</h5>
                <a href="{{ route('weather') }}" class="small">Details &rarr;</a>
            </div>
            <div class="card-body">
                <p class="text-muted small">Live monitoring for storms, heavy rain, extreme heat and wind speed across every tracked country.</p>
                <a href="{{ route('weather') }}" class="btn btn-sm btn-outline-primary w-100">
                    <i class="fas fa-map me-1"></i>Open Weather Map
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">

    <div class="col-lg-7 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-newspaper me-2"></i>Latest News</h5>
                <a href="{{ route('news.index') }}" class="small">View All &rarr;</a>
            </div>
            <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                @forelse($latestNews as $item)
                    <div class="news-item d-flex gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <!-- Thumbnail -->
                        <div class="news-thumb flex-shrink-0" style="width: 80px; height: 70px; border-radius: 8px; overflow: hidden; background: #f0f2f5;">
                            @if($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted" style="font-size: 24px;">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="news-content flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <strong class="small" style="line-height: 1.3;">
                                    {{ Str::limit($item->title, 65) }}
                                </strong>
                                @php
                                    $sentiment = $item->sentiment_result ?? 'Neutral';
                                    $badgeClass = $sentiment === 'Positive' ? 'success' : ($sentiment === 'Negative' ? 'danger' : 'secondary');
                                    $icon = $sentiment === 'Positive' ? 'fa-smile' : ($sentiment === 'Negative' ? 'fa-frown' : 'fa-meh');
                                @endphp
                                <span class="badge bg-{{ $badgeClass }} ms-2 flex-shrink-0">
                                    <i class="fas {{ $icon }}"></i> {{ $sentiment }}
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                                <!-- Category -->
                                @if($item->category)
                                    @php
                                        $categoryColors = [
                                            'business' => 'primary',
                                            'economy' => 'warning',
                                            'trade' => 'info',
                                            'logistics' => 'success',
                                            'politics' => 'danger',
                                            'technology' => 'dark',
                                        ];
                                        $catColor = $categoryColors[strtolower($item->category)] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $catColor }} bg-opacity-10 text-{{ $catColor }}" style="font-size: 10px; font-weight: 600;">
                                        {{ ucfirst($item->category) }}
                                    </span>
                                @endif

                                <!-- Country -->
                                @if($item->country)
                                    <span class="text-muted small">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $item->country->name }}
                                    </span>
                                @endif

                                <!-- Date -->
                                <span class="text-muted small">
                                    <i class="far fa-clock me-1"></i>{{ optional($item->published_at)->diffForHumans() }}
                                </span>
                            </div>

                            <!-- Read More Link -->
                            @if($item->url)
                                <a href="{{ $item->url }}" target="_blank" class="text-primary small text-decoration-none mt-1 d-inline-block">
                                    Read More <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0 text-center py-4">No news available at the moment.</p>
                @endforelse
            </div>
        </div>
    </div>


    <div class="col-lg-5 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-clock-rotate-left me-2"></i>Your Recent Activity</h5>
            </div>
            <div class="card-body">
                @forelse($recentActivities as $activity)
                    <div class="border-bottom py-2 small">
                        {{ ucfirst(str_replace('.', ' ', $activity->action)) }}
                        <span class="text-muted d-block">{{ $activity->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No recent activity recorded.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Internal Articles --}}
@if(isset($articles) && $articles->isNotEmpty())
<div class="row mt-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Articles</h5>
                <a href="{{ route('news.index') }}" class="small">View All &rarr;</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($articles as $article)
                        @php
                            // Ambil URL dari konten (cari link http/https)
                            preg_match('/https?:\/\/[^\s]+/', $article->content, $matches);
                            $articleUrl = $matches[0] ?? null;

                            // Tentukan sumber dari URL
                            $source = $article->author ?? 'Unknown';
                            if ($articleUrl) {
                                if (strpos($articleUrl, 'detik.com') !== false) $source = 'detikNews';
                                elseif (strpos($articleUrl, 'kompas.com') !== false) $source = 'Kompas';
                                elseif (strpos($articleUrl, 'cnbcindonesia.com') !== false) $source = 'CNBC Indonesia';
                                elseif (strpos($articleUrl, 'cnnindonesia.com') !== false) $source = 'CNN Indonesia';
                            }
                        @endphp

                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm article-card">
                                @if($article->image_url)
                                    <img src="{{ $article->image_url }}" class="card-img-top" style="height: 160px; object-fit: cover;" alt="{{ $article->title }}">
                                @endif
                                <div class="card-body">
                                    @if($article->category)
                                        <span class="badge bg-secondary mb-2">{{ $article->category }}</span>
                                    @endif
                                    <h6 class="card-title">{{ Str::limit($article->title, 50) }}</h6>
                                    <p class="card-text text-muted small">{{ Str::limit(strip_tags($article->content), 80) }}</p>

                                    <!-- Sumber & Waktu -->
                                    <div class="text-muted small mt-2">
                                        <i class="fas fa-newspaper me-1"></i> {{ $source }}
                                        <span class="mx-1">·</span>
                                        <i class="far fa-clock me-1"></i> {{ $article->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <div class="card-footer bg-white">
                                    @if($articleUrl)
                                        <a href="{{ $articleUrl }}" target="_blank" class="btn btn-sm btn-primary w-100">
                                            <i class="fas fa-external-link-alt me-1"></i> Baca Selengkapnya
                                        </a>
                                    @else
                                        <span class="text-muted small">Sumber: {{ $source }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@push('styles')
<style>
    /* News Item Styles */
    .news-item {
        transition: background 0.2s, margin 0.2s, padding 0.2s;
        border-radius: 8px;
        padding: 8px 4px;
    }

    .news-item:hover {
        background: #f8fafc;
        margin-left: -8px;
        padding-left: 12px;
        padding-right: 12px;
    }

    .news-item .news-thumb img {
        transition: transform 0.3s;
    }

    .news-item:hover .news-thumb img {
        transform: scale(1.05);
    }

    .news-item .news-content .badge {
        font-size: 10px;
        padding: 3px 8px;
    }

    /* Scrollbar styling */
    .card-body::-webkit-scrollbar {
        width: 4px;
    }

    .card-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .card-body::-webkit-scrollbar-thumb {
        background: #c1c7cd;
        border-radius: 4px;
    }

    .card-body::-webkit-scrollbar-thumb:hover {
        background: #a0a7ae;
    }

    /* Stat Card */
    .stat-card {
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
    }

    /* Article Card */
    .article-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .article-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
    }

    .article-card .card-img-top {
        transition: transform 0.3s;
    }

    .article-card:hover .card-img-top {
        transform: scale(1.02);
    }

    .article-card .btn-primary {
        transition: all 0.2s;
    }

    .article-card .btn-primary:hover {
        background: #1e40af;
        transform: scale(1.02);
    }
</style>
@endpush

@endsection
