@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .welcome-banner {
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-bottom: 28px;
            position: relative;
            min-height: 140px;
            display: flex;
            align-items: center
        }

        .banner-bg {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--navy) 0%, #2d3f6b 100%);
            z-index: 0
        }

        .banner-bg-img {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0.18;
            z-index: 1
        }

        .banner-content {
            position: relative;
            z-index: 2;
            padding: 28px 32px;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .banner-text h2 {
            font-family: var(--font-display);
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 4px
        }

        .banner-text p {
            font-size: 0.88rem;
            color: rgba(255, 255, 255, 0.65)
        }

        .banner-date {
            font-family: var(--font-display);
            font-size: 0.88rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.7);
            text-align: right
        }

        .info-card {
            background: var(--white);
            border-radius: var(--radius-md);
            padding: 24px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm)
        }

        .info-card p {
            color: var(--muted);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px
        }

        .info-card p i {
            color: var(--teal);
            font-size: 18px
        }

        @media(max-width:900px) {
            .banner-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px
            }

            .banner-date {
                text-align: left
            }
        }

        @media(max-width:600px) {
            .banner-content {
                padding: 20px
            }

            .banner-text h2 {
                font-size: 1.2rem
            }
        }
    </style>
@endpush

@section('content')

    <div class="welcome-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="banner-text">
                <h2>Welcome Back, {{ auth()->user()?->name }}</h2>
                <p>Check menu in sidebar</p>
            </div>
            <div class="banner-date" id="currentDate"></div>
        </div>
    </div>

    @if (session('success'))
        <div
            style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:14px 18px;margin-bottom:20px;display:flex;align-items:center;gap:10px;font-size:0.9rem;color:#166534">
            <i class="bi bi-check-circle-fill" style="font-size:18px"></i>
            {{ session('success') }}
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dateEl = document.getElementById('currentDate');
            if (!dateEl) return;

            const now = new Date();
            const options = {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            };
            dateEl.textContent = now.toLocaleDateString('en-GB', options);
        });
    </script>
@endpush
