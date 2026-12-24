@extends('layouts.admin')

@section('title', 'नई खबर लिखें | छत्तीसगढ़ न्यूज़ एक्सप्रेस एडमिन')
@section('page_title', 'नई खबर लिखें')

@section('page_actions')
    <a href="{{ route('admin.dashboard') }}" class="di-pill-btn">&larr; वापस</a>
@endsection

@section('content')
<form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Main Fields -->
        <div class="lg:col-span-8 space-y-5">
            <div class="di-admin-card space-y-4">
                <div>
                    <label for="title" class="di-admin-label">शीर्षक *</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required
                        placeholder="समाचार का शीर्षक लिखें..." class="di-admin-input" style="font-size: 15px; font-weight: 600;">
                </div>

                <div>
                    <label for="summary" class="di-admin-label">संक्षिप्त सार (वैकल्पिक)</label>
                    <textarea id="summary" name="summary" rows="2"
                        placeholder="1-2 पंक्तियों में मुख्य बात..." class="di-admin-textarea">{{ old('summary') }}</textarea>
                </div>

                <div>
                    <label for="content" class="di-admin-label">पूरा समाचार *</label>
                    <textarea id="content" name="content" rows="13" required
                        placeholder="यहाँ पूरा समाचार लिखें..." class="di-admin-textarea"></textarea>
                </div>
            </div>

            <!-- Media -->
            <div class="di-admin-card space-y-3">
                <div class="di-admin-label" style="margin-bottom: 0;">फ़ोटो (वैकल्पिक)</div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label for="image_file" style="display: block; font-size: 11.5px; color: var(--di-muted); margin-bottom: 4px;">फ़ाइल अपलोड (JPG/PNG/WEBP)</label>
                        <input type="file" id="image_file" name="image_file" accept="image/*" class="di-admin-input"
                            onchange="previewUploadedImage(this)">
                    </div>
                    <div>
                        <label for="image_url" style="display: block; font-size: 11.5px; color: var(--di-muted); margin-bottom: 4px;">या इमेज URL</label>
                        <input type="url" id="image_url" name="image_url" value="{{ old('image_url') }}"
                            placeholder="https://..." class="di-admin-input" oninput="previewUrlImage(this.value)">
                    </div>
                </div>

                <div id="image-preview-wrapper" class="hidden" style="padding-top: 6px;">
                    <img id="image-preview-img" src="" alt="पूर्वावलोकन"
                        style="width: 100%; max-height: 240px; object-fit: cover; border-radius: 8px; border: 1px solid var(--di-border);">
                    <button type="button" onclick="clearImagePreview()" class="di-action-btn di-btn-danger" style="margin-top: 8px;">फ़ोटो हटाएं</button>
                </div>
            </div>
        </div>

        <!-- Sidebar Details -->
        <div class="lg:col-span-4 space-y-5">
            <div class="di-admin-card space-y-4">
                <div>
                    <label for="category_id" class="di-admin-label">श्रेणी *</label>
                    <select id="category_id" name="category_id" required class="di-admin-select">
                        <option value="">श्रेणी चुनें</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="district_id" class="di-admin-label">ज़िला (वैकल्पिक)</label>
                    <select id="district_id" name="district_id" class="di-admin-select">
                        <option value="">राज्य स्तर / सभी ज़िले</option>
                        @foreach($districts as $dist)
                            <option value="{{ $dist->id }}" {{ old('district_id') == $dist->id ? 'selected' : '' }}>
                                {{ $dist->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="author_name" class="di-admin-label">रिपोर्टर / स्रोत नाम</label>
                    <input type="text" id="author_name" name="author_name"
                        value="{{ old('author_name', auth()->user()->name ?? 'संपादकीय डेस्क') }}"
                        class="di-admin-input">
                </div>

                <div>
                    <label for="source_url" class="di-admin-label">मूल स्रोत लिंक</label>
                    <input type="url" id="source_url" name="source_url" value="{{ old('source_url') }}"
                        placeholder="https://..." class="di-admin-input">
                </div>

                <div>
                    <label for="document_no" class="di-admin-label">दस्तावेज़ क्रमांक</label>
                    <input type="text" id="document_no" name="document_no" value="{{ old('document_no') }}"
                        placeholder="वैकल्पिक" class="di-admin-input">
                </div>

                <div>
                    <label for="tags" class="di-admin-label">टैग्स (कॉमा से अलग)</label>
                    <input type="text" id="tags" name="tags" value="{{ old('tags') }}"
                        placeholder="छत्तीसगढ़, रायपुर, विकास" class="di-admin-input">
                </div>

                <div>
                    <label for="published_at" class="di-admin-label">प्रकाशन समय</label>
                    <input type="datetime-local" id="published_at" name="published_at"
                        value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}" class="di-admin-input">
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px; padding-top: 8px; border-top: 1px solid var(--di-border); font-size: 13px;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="is_breaking" value="1" {{ old('is_breaking') ? 'checked' : '' }}>
                        <span>ब्रेकिंग चिह्नित करें</span>
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                        <span>फ़ीचर्ड चिह्नित करें</span>
                    </label>
                </div>

                <button type="submit" class="di-primary-btn" style="width: 100%; justify-content: center; border: none; cursor: pointer;">
                    प्रकाशित करें
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    function previewUploadedImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('image-preview-img').src = e.target.result;
                document.getElementById('image-preview-wrapper').classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewUrlImage(url) {
        if (url && url.length > 8) {
            document.getElementById('image-preview-img').src = url;
            document.getElementById('image-preview-wrapper').classList.remove('hidden');
        }
    }

    function clearImagePreview() {
        document.getElementById('image_file').value = '';
        document.getElementById('image_url').value = '';
        document.getElementById('image-preview-wrapper').classList.add('hidden');
    }
</script>
@endsection
