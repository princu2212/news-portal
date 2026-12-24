@extends('layouts.admin')

@section('title', 'श्रेणियां व ज़िले | छत्तीसगढ़ न्यूज़ एक्सप्रेस एडमिन')
@section('page_title', 'श्रेणियां व ज़िले')
@section('page_subtitle', 'नए जोड़ें, नाम बदलें या हटाएं')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Categories -->
    <div class="di-admin-card space-y-4">
        <h2 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--di-text);">श्रेणियां ({{ $categories->count() }})</h2>

        <form action="{{ route('admin.categories.store') }}" method="POST" style="display: flex; gap: 8px; flex-wrap: wrap;">
            @csrf
            <input type="text" name="name" required placeholder="नई श्रेणी का नाम" class="di-admin-input" style="flex: 1; min-width: 140px;">
            <input type="text" name="slug" placeholder="slug (वैकल्पिक)" class="di-admin-input" style="width: 140px;">
            <button type="submit" class="di-search-btn" style="height: 38px; border-radius: 8px; padding: 0 14px;">जोड़ें</button>
        </form>

        <div style="border-top: 1px solid var(--di-border);">
            @foreach($categories as $cat)
                <div style="display: flex; align-items: center; gap: 8px; padding: 10px 0; border-bottom: 1px solid var(--di-border);">
                    <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" style="display: flex; align-items: center; gap: 6px; flex: 1; min-width: 0;">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $cat->name }}" required class="di-admin-input" style="padding: 6px 10px; font-size: 13px;">
                        <span class="di-badge" style="flex-shrink: 0;">{{ $cat->news_articles_count }}</span>
                        <button type="submit" class="di-action-btn">सेव</button>
                    </form>
                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST"
                        onsubmit="return confirm('इस श्रेणी को हटाएं? इसके समाचार पहली उपलब्ध श्रेणी में चले जाएंगे।');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="di-action-btn di-btn-danger">हटाएं</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Districts -->
    <div class="di-admin-card space-y-4">
        <h2 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--di-text);">ज़िले ({{ $districts->count() }})</h2>

        <form action="{{ route('admin.districts.store') }}" method="POST" style="display: flex; gap: 8px; flex-wrap: wrap;">
            @csrf
            <input type="text" name="name" required placeholder="नए ज़िले का नाम" class="di-admin-input" style="flex: 1; min-width: 140px;">
            <input type="text" name="slug" placeholder="slug (वैकल्पिक)" class="di-admin-input" style="width: 140px;">
            <button type="submit" class="di-search-btn" style="height: 38px; border-radius: 8px; padding: 0 14px;">जोड़ें</button>
        </form>

        <div style="border-top: 1px solid var(--di-border);">
            @foreach($districts as $dist)
                <div style="display: flex; align-items: center; gap: 8px; padding: 10px 0; border-bottom: 1px solid var(--di-border);">
                    <form action="{{ route('admin.districts.update', $dist->id) }}" method="POST" style="display: flex; align-items: center; gap: 6px; flex: 1; min-width: 0;">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $dist->name }}" required class="di-admin-input" style="padding: 6px 10px; font-size: 13px;">
                        <span class="di-badge" style="flex-shrink: 0;">{{ $dist->news_articles_count }}</span>
                        <button type="submit" class="di-action-btn">सेव</button>
                    </form>
                    <form action="{{ route('admin.districts.destroy', $dist->id) }}" method="POST"
                        onsubmit="return confirm('इस ज़िले को हटाएं?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="di-action-btn di-btn-danger">हटाएं</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
