@extends('layouts.admin')

@section('title', 'रखरखाव | छत्तीसगढ़ न्यूज़ एक्सप्रेस एडमिन')
@section('page_title', 'रखरखाव एवं सफाई')
@section('page_subtitle', 'डुप्लिकेट, पुरानी ख़बरें और जेनेरिक इमेज साफ़ करें')

@section('content')
<div style="display: flex; flex-direction: column; gap: 16px;">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="di-admin-stat">
            <div class="di-admin-stat-label">कुल समाचार</div>
            <div class="di-admin-stat-value">{{ number_format($totalArticles) }}</div>
        </div>
        <div class="di-admin-stat">
            <div class="di-admin-stat-label">डुप्लिकेट शीर्षक</div>
            <div class="di-admin-stat-value">{{ number_format($duplicateCount) }}</div>
        </div>
        <div class="di-admin-stat">
            <div class="di-admin-stat-label">जेनेरिक / असंबंधित इमेज</div>
            <div class="di-admin-stat-value">{{ number_format($genericImagesCount) }}</div>
        </div>
        <div class="di-admin-stat">
            <div class="di-admin-stat-label">पिछला RSS सिंक</div>
            <div class="di-admin-stat-value" style="font-size: 13px; font-weight: 700; margin-top: 8px;">{{ $lastSyncedAt }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Deduplicate -->
        <div class="di-admin-card space-y-3">
            <h2 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--di-text);">डुप्लिकेट हटाएं</h2>
            <p style="margin: 0; font-size: 13px; color: var(--di-muted);">समान शीर्षक वाले अतिरिक्त समाचार हटाकर केवल एक कॉपी रखें।</p>
            <form action="{{ route('admin.maintenance.duplicates') }}" method="POST"
                onsubmit="return confirm('सभी डुप्लिकेट समाचार हटाएं?');">
                @csrf
                <button type="submit" class="di-pill-btn di-btn-danger">डुप्लिकेट साफ़ करें ({{ $duplicateCount }})</button>
            </form>
        </div>

        <!-- Generic images -->
        <div class="di-admin-card space-y-3">
            <h2 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--di-text);">जेनेरिक इमेज साफ़ करें</h2>
            <p style="margin: 0; font-size: 13px; color: var(--di-muted);">PTI/Unsplash जैसी असंबंधित इमेज हटाएं ताकि डिफ़ॉल्ट न्यूज़ इमेज दिखे।</p>
            <form action="{{ route('admin.maintenance.generic-images') }}" method="POST"
                onsubmit="return confirm('जेनेरिक/असंबंधित इमेज लिंक हटाएं?');">
                @csrf
                <button type="submit" class="di-pill-btn">इमेज साफ़ करें ({{ $genericImagesCount }})</button>
            </form>
        </div>

        <!-- Old articles -->
        <div class="di-admin-card space-y-3">
            <h2 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--di-text);">पुरानी ख़बरें हटाएं</h2>
            <p style="margin: 0; font-size: 13px; color: var(--di-muted);">पिन की गई ख़बरों को सुरक्षित रखते हुए पुरानी ख़बरें हटाएं।</p>
            <form action="{{ route('admin.maintenance.old-articles') }}" method="POST" style="display: flex; gap: 8px; flex-wrap: wrap;"
                onsubmit="return confirm('चयनित अवधि से पुरानी ख़बरें हटाएं?');">
                @csrf
                <select name="days" class="di-admin-select" style="width: auto;">
                    <option value="30">30 दिन ({{ $olderThan30 }})</option>
                    <option value="60" selected>60 दिन ({{ $olderThan60 }})</option>
                    <option value="90">90 दिन</option>
                </select>
                <button type="submit" class="di-pill-btn di-btn-danger">हटाएं</button>
            </form>
        </div>
    </div>
</div>
@endsection
